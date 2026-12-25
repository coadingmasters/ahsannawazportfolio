<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private const BROWSER = ['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/140 Safari/537.36'];

    private function admin(): static
    {
        return $this->actingAs(User::firstOrFail());
    }

    private function hit(array $data, array $headers = self::BROWSER)
    {
        return $this->post('/hit', $data, $headers)->assertNoContent();
    }

    public function test_a_visit_is_counted_without_the_ip_address(): void
    {
        $slug = Project::showcase()->first()->slug;
        $this->hit(['path' => '/', 'from' => 'https://www.google.com/', 'zone' => 'Asia/Karachi', 'load' => 900]);
        $this->hit(['path' => "/projects/{$slug}", 'from' => url('/')]);

        [$first, $second] = Visit::orderBy('id')->get()->all();
        $this->assertSame(['home', 'Google', 'PK', 900], [$first->kind, $first->source, $first->country, $first->load_ms]);
        $this->assertSame(['project', $slug, null], [$second->kind, $second->item, $second->source]);
        $this->assertSame($first->visitor, $second->visitor);
        $this->assertStringNotContainsString('127.0.0.1', Visit::all()->toJson());
    }

    public function test_robots_unknown_pages_and_the_owner_do_not_count(): void
    {
        $this->hit(['path' => '/'], ['User-Agent' => 'Googlebot/2.1']);
        $this->hit(['path' => '/admin/dashboard']);
        $this->hit(['path' => '/projects/not-there']);
        $this->admin()->hit(['path' => '/']);

        $this->assertSame(0, Visit::count());
    }

    public function test_still_here_adds_no_visit(): void
    {
        $this->hit(['path' => '/']);
        Visit::query()->update(['seen_at' => now()->subHour()]);
        $this->hit(['path' => '/', 'still' => 1]);

        $this->assertSame(1, Visit::count());
        $this->assertTrue(Visit::first()->seen_at->gt(now()->subMinute()));
    }

    public function test_the_admin_area_is_closed_for_visitors(): void
    {
        foreach (['dashboard', 'messages', 'media', 'search?q=laravel', 'projects', 'posts', 'skills', 'subscribers'] as $page) {
            $this->get("/admin/{$page}")->assertRedirect(route('admin.login'));
        }
    }

    public function test_every_admin_page_opens(): void
    {
        ContactMessage::create(['name' => 'Test Person', 'email' => 'a@example.com', 'subject' => 'Hello', 'message' => 'A test']);
        Project::saveStarters();
        $this->hit(['path' => '/blog']);
        $this->admin();

        foreach (['dashboard', 'dashboard?days=1&chart=7', 'dashboard?days=30&chart=30', 'dashboard?days=x&chart=y', 'messages', 'media', 'projects', 'projects/create', 'posts', 'posts/create', 'skills', 'skills/create', 'testimonials', 'testimonials/create', 'subscribers', 'settings'] as $page) {
            $this->get("/admin/{$page}")->assertOk()->assertSee('View Website');
        }
        $this->get('/admin/projects/'.Project::first()->id.'/edit')->assertOk();
        $this->get('/admin/search?q=test')->assertOk()->assertJsonFragment(['kind' => 'Message']);
    }

    public function test_a_message_can_be_read_and_deleted(): void
    {
        $mail = ContactMessage::create(['name' => '<b>Test</b>', 'email' => 'a@example.com', 'subject' => 'Hello', 'message' => '<script>1</script>']);
        $this->admin();

        $this->get('/admin/dashboard')->assertSee('1 unread message');
        $this->get("/admin/messages/{$mail->id}")->assertOk()->assertDontSee('<script>1</script>', false);
        $this->assertTrue($mail->fresh()->is_read);

        $this->post("/admin/messages/{$mail->id}/unread")->assertRedirect(route('admin.messages.index'));
        $this->assertFalse($mail->fresh()->is_read);

        $this->delete("/admin/messages/{$mail->id}")->assertRedirect(route('admin.messages.index'));
        $this->assertModelMissing($mail);
    }
}
