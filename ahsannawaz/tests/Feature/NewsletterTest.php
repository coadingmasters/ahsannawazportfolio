<?php

namespace Tests\Feature;

use App\Models\Campaign;
use App\Models\CampaignSend;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Subscriber;
use App\Models\User;
use App\Support\Newsletter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Nothing leaves the computer here: the mailer of the tests only keeps the emails in memory. */
class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    private function outbox()
    {
        return Mail::mailer('array')->getSymfonyTransport()->messages();
    }



    private function article(array $more = []): Post
    {
        return Post::create($more + ['title' => 'Sample article', 'slug' => 'sample-article-x', 'category' => 'laravel', 'body' => '<p>Text</p>', 'is_published' => true, 'published_at' => now()->subHour()]);
    }

    public function test_an_email_goes_to_everyone_once_and_counts_opens_and_clicks(): void
    {
        Subscriber::query()->delete();
        $anna = Subscriber::create(['email' => 'anna@example.com', 'name' => 'Anna <Test>']);
        $bob = Subscriber::create(['email' => 'bob@example.com']);
        Subscriber::create(['email' => 'left@example.com', 'left_at' => now()]);
        $post = $this->article();
        $this->actingAs(User::factory()->create());

        $this->post('/admin/campaigns', ['go' => 'send', 'subject' => 'Hello {first_name}', 'body' => '<p>Hi {first_name},</p><script>alert(1)</script><p>[article]</p><p><a href="https://example.com/x?a=1&amp;b=2">Link</a></p>', 'post_id' => $post->id])
            ->assertRedirect(route('admin.subscribers.index'))->assertSessionHasNoErrors();
        $this->assertCount(0, $this->outbox());
        $this->postJson('/admin/subscribers/work')->assertOk()->assertJson(['left' => 0]);
        $this->postJson('/admin/subscribers/work')->assertOk();

        $this->assertCount(2, $this->outbox());
        $mail = $this->outbox()[0]->getOriginalMessage();
        $this->assertSame('anna@example.com', $mail->getTo()[0]->getAddress());
        $this->assertSame('Hello Anna', $mail->getSubject());
        $this->assertStringContainsString($anna->token, $mail->getHeaders()->get('List-Unsubscribe')->getBodyAsString());
        $html = $mail->getHtmlBody();
        $this->assertStringContainsString('Hi Anna,', $html);
        $this->assertStringContainsString('Sample article', $html);
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('[article]', $html);
        $this->assertStringContainsString('Hi there,', $this->outbox()[1]->getOriginalMessage()->getHtmlBody());
        $campaign = Campaign::withNumbers()->first();
        $this->assertSame(['sent', 2], [$campaign->status, $campaign->sent_count]);

        // Open and click like a reader does.
        auth()->logout();
        preg_match('~src="([^"]+/newsletter/open/[^"]+)"~', $html, $pixel);
        $this->get($pixel[1])->assertOk()->assertHeader('Content-Type', 'image/gif');
        preg_match_all('~href="([^"]+/newsletter/go/[^"]+)"~', $html, $links);
        $to = collect($links[1])->map(fn ($l) => html_entity_decode($l))->first(fn ($l) => str_contains($l, 'example.com%2Fx'));
        $this->get($to)->assertRedirect('https://example.com/x?a=1&b=2');
        $this->get(str_replace('example.com%2Fx', 'evil.example%2Fx', $to))->assertNotFound();
        $campaign = Campaign::withNumbers()->first();
        $this->assertSame([50.0, 50.0], [$campaign->share('open'), $campaign->share('click')]);
        $this->assertNotNull($anna->fresh()->seen_at);

        // One click in the mail program.
        $this->post(route('newsletter.leave', $bob->token), ['List-Unsubscribe' => 'One-Click'])->assertOk();
        $this->assertNotNull($bob->fresh()->left_at);

        $this->actingAs(User::factory()->create())->get('/admin/subscribers')->assertOk()->assertSee('50%')->assertSee('Hello {first_name}', false);
        $this->put("/admin/campaigns/{$campaign->id}", ['subject' => 'x', 'body' => 'x'])->assertStatus(409);
    }

    public function test_drafts_plans_copies_and_the_test_email(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'owner@example.com', 'name' => 'Owner Test']));
        Subscriber::create(['email' => 'anna@example.com']);
        $form = ['subject' => 'Plan', 'body' => '<p>Hi {first_name}</p>'];

        $this->post('/admin/campaigns', $form + ['go' => 'test'])->assertSessionHas('success');
        $this->assertCount(1, $this->outbox());
        $this->assertStringStartsWith('[Test]', $this->outbox()[0]->getOriginalMessage()->getSubject());
        $this->assertSame(0, CampaignSend::count());
        $one = Campaign::first();
        $this->get("/admin/subscribers?edit={$one->id}")->assertOk()->assertSee('Edit Campaign');
        $this->get("/admin/campaigns/{$one->id}/preview")->assertOk()->assertSee('Hi Owner');

        $this->put("/admin/campaigns/{$one->id}", $form + ['go' => 'plan'])->assertSessionHasErrors('send_at');
        $this->put("/admin/campaigns/{$one->id}", $form + ['go' => 'plan', 'send_at' => '2020-01-01T10:00'])->assertSessionHasErrors('send_at');
        $this->put("/admin/campaigns/{$one->id}", $form + ['go' => 'plan', 'send_at' => now(config('stats.timezone'))->addDay()->format('Y-m-d\TH:i')])->assertSessionHasNoErrors();
        $this->assertSame('scheduled', $one->fresh()->status);
        Newsletter::work();
        $this->assertCount(1, $this->outbox());
        $this->travel(25)->hours();
        Newsletter::work();
        $this->assertCount(2, $this->outbox());
        $this->assertSame('sent', $one->fresh()->status);

        $this->post("/admin/campaigns/{$one->id}/copy")->assertRedirect();
        $copy = Campaign::latest('id')->first();
        $this->assertSame('draft', $copy->status);
        $this->delete("/admin/campaigns/{$copy->id}")->assertRedirect();
        $this->assertModelMissing($copy);
    }

    public function test_automations_are_off_until_they_are_switched_on(): void
    {
        $this->post('/newsletter', ['email' => 'first@example.com'], ['referer' => url('/blog')]);
        $this->article();
        Newsletter::work();
        $this->assertCount(0, $this->outbox());
        $this->assertSame('blog', Subscriber::firstWhere('email', 'first@example.com')->source);

        $this->actingAs(User::factory()->create());
        foreach (['welcome', 'article', 'back'] as $kind) {
            $this->postJson("/admin/subscribers/automations/{$kind}")->assertJson(['is_active' => true]);
        }
        $this->get('/admin/subscribers?auto=welcome')->assertOk()->assertSee('Save Text');
        auth()->logout();

        $this->post('/newsletter', ['email' => 'second@example.com']);
        $this->post('/newsletter', ['email' => 'second@example.com']);
        Newsletter::work();
        $this->assertCount(1, $this->outbox());
        $this->assertSame('second@example.com', $this->outbox()[0]->getOriginalMessage()->getTo()[0]->getAddress());

        // Only articles after the switch, and not before ten minutes are over.
        $this->travel(1)->minutes();
        $this->article(['title' => 'Brand new', 'slug' => 'brand-new', 'published_at' => now()]);
        Newsletter::work();
        $this->assertCount(1, $this->outbox());
        $this->travel(11)->minutes();
        Newsletter::work();
        Newsletter::work();
        $this->assertCount(3, $this->outbox());
        $this->assertStringContainsString('Brand new', $this->outbox()[2]->getOriginalMessage()->getSubject());

        // Quiet readers hear from us once.
        $quiet = Subscriber::firstWhere('email', 'first@example.com');
        foreach (range(1, 3) as $i) {
            Campaign::create(['subject' => "Old {$i}", 'status' => 'sent'])->sends()->create(['subscriber_id' => $quiet->id, 'sent_at' => now()]);
        }
        $this->travel(100)->days();
        Newsletter::work();
        Newsletter::work();
        $this->assertCount(4, $this->outbox());

        $this->actingAs(User::first())->postJson('/admin/subscribers/automations/article')->assertJson(['is_active' => false]);
    }

    public function test_the_page_the_list_and_the_mailbox(): void
    {
        $this->get('/admin/subscribers')->assertRedirect('/admin/login');
        $this->postJson('/admin/subscribers/work')->assertUnauthorized();
        $this->actingAs(User::factory()->create());
        Subscriber::create(['email' => 'anna@example.com', 'name' => '=Anna', 'source' => 'blog']);
        $this->get('/admin/subscribers?find=anna&state=active&source=blog&months=3&all=1')->assertOk()->assertSee('anna@example.com');
        $this->get('/admin/subscribers?find=nobody')->assertOk()->assertSee('Nobody fits');
        $this->assertStringContainsString("'=Anna", $this->get('/admin/subscribers/list.csv')->streamedContent());

        // A mailbox that does not answer is not saved.
        $box = ['mail_address' => 'a@example.com', 'mail_name' => 'A', 'mail_host' => '127.0.0.1', 'mail_port' => 2525, 'mail_password' => 'secret-test'];
        $this->post('/admin/settings/mail', $box)->assertSessionHasErrorsIn('mail', 'mail_host');
        $this->post('/admin/settings/mail', ['mail_password' => ''] + $box)->assertSessionHasErrorsIn('mail', 'mail_password');
        $this->assertNull(Setting::get(Newsletter::MAIL));
        $this->get('/admin/settings')->assertOk()->assertSee('Mailbox for the Newsletter')->assertDontSee('secret-test');
    }
}
