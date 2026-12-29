<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['Fixing Slow MySQL Queries', 'A Laravel API From Start to End', 'Why SaaS Billing Is Hard', 'Moving a CRM Out of Spreadsheets'] as $i => $title) {
            Post::create(['title' => $title, 'slug' => Str::slug($title), 'excerpt' => 'What to look at first.', 'body' => '<h2>Start here</h2><p>'.str_repeat('Words about the work. ', 60 * ($i + 1)).'</p>', 'is_published' => true, 'published_at' => now()->subDays($i + 1)]);
        }
    }

    public function test_the_blog_shows_every_article_and_tells_search_engines_about_them(): void
    {
        $page = $this->get('/blog')->assertOk()->assertSee('"Blog"', false)->assertSee('"FAQPage"', false)->assertSee('"BreadcrumbList"', false);

        foreach (Post::published()->get() as $post) {
            $page->assertSee(route('post', $post), false);
        }
    }

    public function test_the_blog_opens_without_articles(): void
    {
        Post::query()->delete();

        $this->get('/blog')->assertOk()->assertSee('The first article is on its way.');
    }

    public function test_a_featured_article_stands_at_the_top(): void
    {
        $post = Post::published()->latestFirst()->get()->last();
        $post->update(['is_featured' => true]);

        $this->get('/blog')->assertOk()->assertSee('Featured Article')->assertViewHas('lead', fn ($lead) => $lead->is($post));
    }

    public function test_a_visitor_can_join_and_leave_the_email_list(): void
    {
        $this->post('/newsletter', ['email' => 'Reader@Example.com'])->assertSessionHas('joined');
        $this->post('/newsletter', ['email' => 'reader@example.com'])->assertSessionHas('joined');
        $this->assertSame(1, Subscriber::count());

        $reader = Subscriber::first();
        $this->get(route('newsletter.leave', $reader))->assertOk()->assertSee('noindex', false)->assertSee('reader@example.com');
        $this->assertNull($reader->fresh()->left_at);
        $this->post(route('newsletter.left', $reader))->assertOk()->assertSee('You Are Off the List');
        $this->assertNotNull($reader->fresh()->left_at);
        $this->get('/newsletter/leave/wrong')->assertNotFound();
    }

    public function test_bots_and_wrong_addresses_are_not_saved(): void
    {
        $this->post('/newsletter', ['email' => 'bot@example.com', 'website' => 'spam']);
        $this->post('/newsletter', ['email' => 'no address'])->assertSessionHasErrorsIn('newsletter', 'email');

        $this->assertSame(0, Subscriber::count());
    }

    public function test_only_the_admin_sees_the_email_list(): void
    {
        Subscriber::create(['email' => 'reader@example.com']);

        $this->get('/admin/subscribers')->assertRedirect();

        $this->actingAs(User::first());
        $this->get('/admin/subscribers')->assertOk()->assertSee('reader@example.com');
        $this->assertStringContainsString('reader@example.com', $this->get('/admin/subscribers/list.csv')->assertOk()->streamedContent());
    }

    /** An uploaded cover once lay over the author and the button of the card. */
    public function test_a_card_with_an_uploaded_cover_keeps_its_text_under_the_picture(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public')->put('posts/cover.webp', 'x');
        \App\Models\Post::query()->update(['image' => 'posts/cover.webp']);
        $article = \App\Models\Post::whereNotNull('published_at')->where('published_at', '<=', now())->firstOrFail();
        foreach (['/blog', route('post', $article)] as $page) {
            $this->get($page)->assertOk()->assertSee('class="jl-card has-pic"', false)->assertDontSee('class="jl-card"', false);
        }
        $this->assertMatchesRegularExpression('/\.has-pic \.jl-art\s*{[^}]*position:\s*relative/', file_get_contents(public_path('dist/css/page-post.css')));
    }
}
