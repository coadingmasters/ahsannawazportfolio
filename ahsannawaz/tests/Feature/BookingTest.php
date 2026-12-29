<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Meeting;
use App\Models\Setting;
use App\Models\User;
use App\Support\Booking;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    // The database is built once for all tests, by whichever class runs first.
    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        // The hours these tests are written for. The site itself is open all day.
        config(['booking.defaults.days' => array_fill(1, 7, ['17:00', '23:00']), 'booking.defaults.notice' => 6]);
        // A Monday, 1 PM in Pakistan.
        Carbon::setTestNow('2027-02-01 08:00:00');
    }

    private function book(array $change = [])
    {
        return $this->postJson('/book-a-call', array_merge(['topic' => 'crm', 'start' => $this->at('2027-02-02 18:00'), 'zone' => 'America/New_York', 'name' => 'Jane Miller', 'email' => 'jane@example.com', 'note' => 'We lose leads.'], $change));
    }

    /** A time in Pakistan. */
    private function at(string $time): int
    {
        return Carbon::parse($time, 'Asia/Karachi')->getTimestamp();
    }

    private function mails(): array
    {
        return app('mailer')->getSymfonyTransport()->messages()->map(fn ($m) => $m->getOriginalMessage())->all();
    }

    public function test_a_whole_day_is_open_without_a_gap_or_a_time_twice(): void
    {
        Setting::put(Booking::KEY, json_encode(['days' => array_fill(1, 7, ['00:00', '00:00']), 'notice' => 2]));
        $free = Booking::free();

        $this->assertTrue(Booking::always());
        $this->assertSame($free->unique()->count(), $free->count());
        $this->assertSame([1800], $free->sliding(2)->map(fn ($two) => $two->last() - $two->first())->unique()->values()->all());
        $this->assertSame($this->at('2027-02-01 15:00'), $free->first());
        $this->assertCount(4, collect(Booking::next())->groupBy(fn ($t) => Carbon::createFromTimestamp($t, 'Asia/Karachi')->toDateString()));
        $this->get('/faq')->assertSee('Any day, any hour, any country');
        $this->get('/laravel-developer-usa')->assertSee('Call me at any hour')->assertSee('at any hour of any day');

        Setting::put(Booking::KEY, json_encode(['days' => array_fill(1, 6, ['00:00', '00:00'])]));
        $this->assertFalse(Booking::always());
        $this->get('/faq')->assertDontSee('any country');
    }

    public function test_the_free_times_follow_the_hours(): void
    {
        $free = Booking::free();

        // Every day, 5 PM to 11 PM, the last call starts half an hour before the end.
        $this->assertTrue($free->contains($this->at('2027-02-02 17:00')));
        $this->assertTrue($free->contains($this->at('2027-02-02 22:30')));
        $this->assertFalse($free->contains($this->at('2027-02-02 23:00')));
        $this->assertFalse($free->contains($this->at('2027-02-02 16:30')));
        $this->assertTrue($free->contains($this->at('2027-02-06 17:00')));
        $this->assertTrue($free->contains($this->at('2027-02-07 17:00')), 'Sunday is open');
        // Today only from six hours after now.
        $this->assertSame($this->at('2027-02-01 19:00'), $free->first());

        // A weekday the owner switches off is closed.
        $days = config('booking.defaults.days');
        unset($days['7']);
        Setting::put(Booking::KEY, json_encode(['days' => $days]));
        $this->assertFalse(Booking::free()->contains($this->at('2027-02-07 17:00')), 'Sunday is closed');
        $this->assertLessThan($this->at('2027-03-04 00:00'), $free->last());
    }

    public function test_a_day_off_and_hours_over_midnight(): void
    {
        Setting::put(Booking::KEY, json_encode(['off' => ['2027-02-02'], 'days' => ['2' => ['17:00', '23:00'], '3' => ['22:00', '01:00']]]));
        $free = Booking::free();

        $this->assertFalse($free->contains($this->at('2027-02-02 18:00')));
        $this->assertTrue($free->contains($this->at('2027-02-04 00:30')));
        $this->assertFalse($free->contains($this->at('2027-02-04 01:00')));
    }

    public function test_a_visitor_books_a_call_and_gets_the_ticket(): void
    {
        $url = $this->book()->assertOk()->json('url');
        $call = Meeting::sole();

        $this->assertSame(route('call', $call), $url);
        $this->assertSame(40, strlen($call->token));
        $this->assertSame('2027-02-02 13:00:00', $call->starts_at->toDateTimeString());
        $this->get($url)->assertOk()->assertSee('Tuesday')->assertSee('8:00 AM')->assertSee('New York time')->assertSee('noindex, nofollow', false);
    }

    public function test_the_same_time_is_never_given_twice(): void
    {
        $this->book()->assertOk();

        $this->book(['email' => 'other@example.com'])->assertStatus(409);
        // The break of 15 minutes also closes the next half hour.
        $this->book(['email' => 'other@example.com', 'start' => $this->at('2027-02-02 18:30')])->assertStatus(409);
        $this->book(['email' => 'other@example.com', 'start' => $this->at('2027-02-02 19:00')])->assertOk();
        $this->assertSame(2, Meeting::count());

        // Even past the checks, the database refuses it.
        $this->expectException(\Illuminate\Database\UniqueConstraintViolationException::class);
        Meeting::create(['topic' => 'crm', 'name' => 'X', 'email' => 'x@example.com', 'starts_at' => Carbon::createFromTimestampUTC($this->at('2027-02-02 18:00')), 'minutes' => 30, 'zone' => 'UTC']);
    }

    public function test_wrong_details_and_closed_times_are_refused(): void
    {
        $this->book(['name' => '', 'email' => 'nope', 'topic' => 'x', 'zone' => 'Moon/Base'])->assertStatus(422)->assertJsonValidationErrors(['name', 'email', 'topic', 'zone']);
        foreach (['2027-02-02 03:00', '2027-02-02 17:10', '2027-02-07 16:00', '2027-01-20 18:00', '2027-05-05 18:00', '2027-02-01 17:00'] as $time) {
            \Illuminate\Support\Facades\RateLimiter::clear('booking:127.0.0.1');
            $this->book(['start' => $this->at($time)])->assertStatus(409);
        }
        $this->assertSame(0, Meeting::count());
    }

    public function test_robots_and_too_many_calls_are_stopped(): void
    {
        $this->book(['website' => 'http://spam.example'])->assertOk();
        $this->assertSame(0, Meeting::count());

        $this->book()->assertOk();
        $this->book(['start' => $this->at('2027-02-03 18:00')])->assertOk();
        $this->book(['start' => $this->at('2027-02-04 18:00')])->assertStatus(422)->assertJsonFragment(['message' => 'You already have two calls with me. You can change them with the button in your email.']);
        $this->assertSame(2, Meeting::count());
    }

    public function test_the_visitor_moves_and_cancels_the_call(): void
    {
        $this->book()->assertOk();
        $call = Meeting::sole();
        $this->get(route('call.change', $call))->assertOk()->assertSee('Move My Call')->assertDontSee('What is the call about?');

        $this->postJson(route('call.move', $call), ['start' => $this->at('2027-02-03 20:00'), 'zone' => 'Europe/London'])->assertOk();
        $this->assertSame($this->at('2027-02-03 20:00'), $call->refresh()->starts_at->getTimestamp());
        $this->assertTrue(Booking::free()->contains($this->at('2027-02-02 18:00')), 'The old time is free again');

        $this->post(route('call.cancel', $call))->assertRedirect(route('call', $call));
        $this->assertSame('visitor', $call->refresh()->cancelled_by);
        $this->assertNull($call->slot);
        $this->assertTrue(Booking::free()->contains($this->at('2027-02-03 20:00')));
        $this->get(route('call', $call))->assertOk()->assertSee('Cancelled.')->assertSee('Book a New Call');
        $this->postJson(route('call.move', $call), ['start' => $this->at('2027-02-04 20:00'), 'zone' => 'UTC'])->assertStatus(422);
        $this->get(route('call.ics', $call))->assertNotFound();
    }

    public function test_nobody_finds_a_call_without_its_token(): void
    {
        $this->book()->assertOk();
        $this->get('/book-a-call/1')->assertNotFound();
        $this->get('/book-a-call/'.str_repeat('a', 40))->assertNotFound();
        $this->post('/book-a-call/'.Meeting::sole()->id.'/cancel')->assertNotFound();
    }

    public function test_both_sides_get_an_email_with_a_calendar_entry(): void
    {
        Setting::put(Booking::KEY, json_encode(['link' => 'https://meet.google.com/abc-defg-hij']));
        $this->book()->assertOk();
        [$visitor, $owner] = $this->mails();

        $this->assertSame('jane@example.com', $visitor->getTo()[0]->getAddress());
        $this->assertStringContainsString('8:00 AM (New York time)', $visitor->getHtmlBody());
        $this->assertStringContainsString('meet.google.com/abc-defg-hij', $visitor->getHtmlBody());
        $this->assertStringContainsString('DTSTART:20270202T130000Z', $visitor->getAttachments()[0]->getBody());
        $this->assertSame(config('legal.email'), $owner->getTo()[0]->getAddress());
        $this->assertSame('jane@example.com', $owner->getReplyTo()[0]->getAddress());
        $this->assertStringContainsString('6:00 PM', $owner->getHtmlBody());
        $this->assertStringContainsString('We lose leads.', $owner->getHtmlBody());
    }

    public function test_one_reminder_goes_out_in_the_last_hour(): void
    {
        $this->book()->assertOk();
        $this->assertSame(0, Booking::remind());

        Carbon::setTestNow('2027-02-02 12:10:00');
        $this->assertSame(1, Booking::remind());
        $this->assertSame(0, Booking::remind());
        $this->assertStringContainsString('Our call starts soon', last($this->mails())->getSubject());
    }

    public function test_the_calendar_file_is_correct(): void
    {
        $this->book()->assertOk();
        $file = $this->get(route('call.ics', Meeting::sole()))->assertOk()->assertHeader('Content-Type', 'text/calendar; charset=utf-8')->getContent();

        $this->assertStringContainsString("BEGIN:VEVENT\r\n", $file);
        $this->assertStringContainsString("DTEND:20270202T133000Z\r\n", $file);
        foreach (explode("\r\n", $file) as $line) {
            $this->assertLessThanOrEqual(75, strlen($line));
        }
    }

    public function test_the_page_is_ready_for_google_and_closes_when_booking_is_off(): void
    {
        $this->get('/book-a-call')->assertOk()->assertSee('Book a Free Laravel Consultation Call | Ahsan Nawaz')->assertSee('ReserveAction', false)->assertSee('FAQPage', false)->assertSee('bookTimes', false);
        $this->get('/sitemap.xml')->assertSee(route('book'));

        Setting::put(Booking::KEY, json_encode(['on' => false]));
        $this->get('/book-a-call')->assertOk()->assertSee('No Free Times Right Now')->assertDontSee('bookTimes', false);
        $this->book()->assertStatus(409);
    }

    public function test_the_owner_manages_the_calls(): void
    {
        $this->get('/admin/meetings')->assertRedirect('/admin/login');
        $this->book()->assertOk();
        $call = Meeting::sole();
        $this->actingAs(User::first());

        $this->get('/admin/meetings')->assertOk()->assertSee('Jane Miller')->assertSee('6:00 PM')->assertSee('We lose leads.')->assertSee('New York time');
        $this->assertTrue($call->refresh()->is_seen);

        $this->post(route('admin.meetings.note', $call), ['admin_note' => 'Big agency']);
        $this->assertSame('Big agency', $call->refresh()->admin_note);
        $this->get(route('call', $call))->assertDontSee('Big agency');

        // The owner may use any time, also outside the hours.
        $this->post(route('admin.meetings.move', $call), ['when' => '2027-02-07T10:00'])->assertSessionHas('success');
        $this->assertSame($this->at('2027-02-07 10:00'), $call->refresh()->starts_at->getTimestamp());
        $this->delete(route('admin.meetings.destroy', $call))->assertStatus(422);
        $this->post(route('admin.meetings.cancel', $call), ['say' => 'I am ill, sorry.']);
        $this->assertSame('owner', $call->refresh()->cancelled_by);
        $this->assertStringContainsString('I am ill, sorry.', last($this->mails())->getHtmlBody());
        $this->get('/admin/meetings?show=cancelled')->assertSee('cancelled by you');
        $this->delete(route('admin.meetings.destroy', $call))->assertSessionHas('success');
        $this->assertSame(0, Meeting::count());
    }

    public function test_the_owner_sets_the_hours(): void
    {
        $hours = ['on' => 1, 'open' => [7 => 1], 'from' => array_fill(1, 7, '10:00'), 'to' => array_fill(1, 7, '12:00'), 'minutes' => 60, 'gap' => 0, 'notice' => 1, 'ahead' => 14, 'off' => '2027-02-14,rubbish,2020-01-01', 'link' => 'https://meet.google.com/abc-defg-hij', 'notify' => 'me@example.com'];
        $this->post('/admin/meetings/hours', $hours)->assertRedirect('/admin/login');
        $this->actingAs(User::first())->post('/admin/meetings/hours', $hours)->assertSessionHasNoErrors()->assertSessionHas('success');

        $this->assertSame(['2027-02-14'], Booking::settings()['off']);
        $this->assertSame([$this->at('2027-02-07 10:00'), $this->at('2027-02-07 10:30'), $this->at('2027-02-07 11:00')], Booking::free()->all());
        $this->assertSame('me@example.com', Booking::owner());
        $this->post('/admin/meetings/hours', ['link' => 'javascript:alert(1)'] + $hours)->assertSessionHasErrorsIn('hours', 'link');
    }

    public function test_a_contact_message_also_comes_by_email(): void
    {
        $this->post('/contact', ['name' => 'Tom Reed', 'email' => 'tom@example.com', 'project' => 'crm', 'message' => 'Please call me about a CRM.'])->assertSessionHasNoErrors();

        $this->assertSame(1, ContactMessage::count());
        $mail = $this->mails()[0];
        $this->assertStringContainsString('Tom Reed', $mail->getSubject());
        $this->assertSame('tom@example.com', $mail->getReplyTo()[0]->getAddress());
        $this->assertStringContainsString('Please call me about a CRM.', $mail->getHtmlBody());
    }
}
