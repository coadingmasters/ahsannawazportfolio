<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\Booking;
use App\Support\Packages;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsaPageTest extends TestCase
{
    use RefreshDatabase;

    // The database is built once for all tests, by whichever class runs first.
    protected bool $seed = true;

    private const PLACES = ['Eastern' => 'America/New_York', 'Pacific' => 'America/Los_Angeles'];

    public function test_google_can_read_and_find_the_page(): void
    {
        $html = $this->get('/laravel-developer-usa')->assertOk()
            ->assertSee('<title>Laravel Developer for US Businesses | Ahsan Nawaz</title>', false)
            ->assertSee('<link rel="canonical" href="'.url('/laravel-developer-usa').'">', false)
            ->assertSee(['index, follow', '"areaServed":{"@type":"Country","name":"United States"}', '"FAQPage"', '"BreadcrumbList"'], false)
            ->getContent();
        $this->assertSame(1, substr_count($html, '<h1'));
        preg_match('/name="description" content="([^"]+)"/', $html, $text);
        $this->assertGreaterThanOrEqual(120, strlen($text[1]));
        $this->assertLessThanOrEqual(158, strlen($text[1]));
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $json);
        $this->assertIsArray(json_decode($json[1], true));

        $link = 'href="'.route('usa').'"';
        foreach (['/', '/services', '/packages', '/projects', '/about', '/sitemap'] as $page) {
            $this->get($page)->assertSee($link, false);
        }
        $this->get('/sitemap.xml')->assertSee('<loc>'.route('usa').'</loc>', false);
    }

    public function test_it_says_openly_where_the_work_is_done_and_shows_a_price_only_when_there_is_one(): void
    {
        $this->get('/laravel-developer-usa')->assertSee('remotely from Pakistan')->assertSee('No. I live in Pakistan')->assertSee('In writing after a free call')->assertDontSee('From $');
        Setting::put(Packages::KEY, json_encode(['business-system' => 2400]));
        $this->get('/laravel-developer-usa')->assertSee('From $2,400');
    }

    public function test_the_board_shows_the_saved_hours_in_american_time(): void
    {
        Carbon::setTestNow('2027-02-01 08:00:00');
        $board = Booking::abroad(self::PLACES);
        $this->assertSame('Tuesday', $board['day']);
        $this->assertSame('7 AM – 1 PM', $board['places']['Eastern']['text']);
        $this->assertSame('4 AM – 10 AM', $board['places']['Pacific']['text']);

        // In July the clocks in the USA are one hour ahead.
        Carbon::setTestNow('2027-07-05 08:00:00');
        $this->assertSame('8 AM – 2 PM', Booking::abroad(self::PLACES)['places']['Eastern']['text']);

        // Hours over midnight in Pakistan, and over midnight at the place of the visitor.
        Carbon::setTestNow('2027-02-01 08:00:00');
        Setting::put(Booking::KEY, json_encode(['days' => array_fill(1, 7, ['19:00', '01:30'])]));
        $this->assertSame('9 AM – 3:30 PM', Booking::abroad(self::PLACES)['places']['Eastern']['text']);
        Setting::put(Booking::KEY, json_encode(['days' => array_fill(1, 7, ['09:00', '12:00'])]));
        $this->assertSame([[95.83, 100.0], [0.0, 8.33]], Booking::abroad(self::PLACES)['places']['Eastern']['parts']);

        // No calls, no board, and the page still works.
        Setting::put(Booking::KEY, json_encode(['on' => false]));
        $this->assertNull(Booking::abroad(self::PLACES));
        $this->get('/laravel-developer-usa')->assertOk()->assertDontSee('data-board', false);
    }
}
