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

        foreach (['/', '/about', '/services', '/packages', '/laravel-developer-usa', '/skills', '/projects', '/blog', '/faq', '/contact', '/privacy-policy', '/terms-of-service', '/sitemap', '/sitemap.xml', '/up'] as $page) {
            $this->assertSame(200, $this->get($page)->status(), $page);
        }

        $this->get(route('post', Post::published()->firstOrFail()))->assertOk();
    }

    public function test_the_admin_area_opens_only_after_sign_in(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk()->assertSee('Show password')->assertSee('noindex, nofollow');

        $this->actingAs(User::query()->firstOrFail());

        foreach (['/admin/dashboard', '/admin/projects', '/admin/skills', '/admin/posts', '/admin/testimonials', '/admin/settings'] as $page) {
            $this->assertSame(200, $this->get($page)->status(), $page);
        }
    }

    public function test_the_sign_in_form_opens_the_admin_area_only_with_the_right_password(): void
    {
        $user = \App\Models\User::first();
        $user->forceFill(['password' => \Illuminate\Support\Facades\Hash::make('right-password')])->save();

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong-password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/admin/login', ['email' => $user->email, 'password' => 'right-password', 'remember' => '1'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_every_page_brings_its_own_scrollbar_without_waiting_for_a_file(): void
    {
        foreach (['/', '/about', '/services', '/skills', '/projects', '/packages', '/laravel-developer-usa', '/process', '/blog', '/contact', '/faq', '/book-a-call', '/privacy-policy', '/terms-of-service', '/sitemap', '/whatsapp', '/no-such-page'] as $page) {
            $this->get($page)->assertSee('id="pageBar"', false)->assertSee('window.barReady = true', false);
        }
    }

    /** Search Console found the whole text of the legal pages in "@type" (December 2026). */
    public function test_every_page_names_real_types_in_its_schema(): void
    {
        config(['mailcheck.live' => true]);
        $pages = ['/', '/about', '/services', '/packages', '/laravel-developer-usa', '/crm-demo', '/email-domain-check', '/software-cost-calculator', '/hubspot-vs-custom-crm', '/skills', '/projects', '/process', '/blog', '/faq', '/contact', '/book-a-call', '/privacy-policy', '/terms-of-service'];
        preg_match_all('~<loc>([^<]+)</loc>~', $this->get('/sitemap.xml')->getContent(), $all);
        foreach (array_unique([...array_map(fn ($page) => url($page), $pages), ...$all[1]]) as $url) {
            preg_match_all('~<script type="application/ld\+json">(.*?)</script>~s', $this->get($url)->assertOk()->getContent(), $blocks);
            $this->assertNotEmpty($blocks[1], $url);
            $walk = function (array $part) use (&$walk, $url) {
                foreach ((array) ($part['@type'] ?? []) as $type) {
                    $this->assertIsString($type, $url);
                    $this->assertMatchesRegularExpression('/^[A-Z][A-Za-z]+$/', $type, $url);
                }
                array_map($walk, array_filter($part, 'is_array'));
            };
            array_map(fn ($block) => $walk(json_decode($block, true, 512, JSON_THROW_ON_ERROR)), $blocks[1]);
        }
    }

    public function test_header_phone_menu_and_footer_lead_to_the_cost_tool_the_us_page_and_the_call(): void
    {
        config(['mailcheck.live' => true]);
        foreach (['/', '/skills', '/blog', '/privacy-policy'] as $page) {
            $html = $this->get($page)->assertOk()->getContent();
            foreach (['hd-sub' => '</header>', 'dw-sub' => '</nav>', 'ft-low' => '</footer>'] as $from => $to) {
                $part = strstr(strstr($html, 'class="'.$from), $to, true);
                foreach (['demo', 'mailcheck', 'cost', 'hubspot', 'usa', 'book'] as $name) {
                    $this->assertStringContainsString('href="'.route($name).'"', $part, "$page $from $name");
                }
            }
        }
        $this->assertMatchesRegularExpression('~class="on"[^>]*>Tools<~', $this->get('/software-cost-calculator')->getContent());
    }
}
