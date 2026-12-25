<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\PostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Every deploy stops when one of these pages is broken. */
class SitePagesTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_every_public_page_opens(): void
    {
        $this->seed(PostSeeder::class);

        foreach (['/', '/about', '/services', '/skills', '/projects', '/blog', '/faq', '/contact', '/privacy-policy', '/terms-of-service', '/sitemap', '/sitemap.xml', '/up'] as $page) {
            $this->assertSame(200, $this->get($page)->status(), $page);
        }

        $this->get(route('post', Post::published()->firstOrFail()))->assertOk();
    }

    public function test_the_admin_area_opens_only_after_sign_in(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk();

        $this->actingAs(User::query()->firstOrFail());

        foreach (['/admin/dashboard', '/admin/projects', '/admin/skills', '/admin/posts', '/admin/testimonials', '/admin/settings'] as $page) {
            $this->assertSame(200, $this->get($page)->status(), $page);
        }
    }
}
