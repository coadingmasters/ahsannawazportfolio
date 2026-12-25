<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPostsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function send(array $more = []): Post
    {
        $this->post('/admin/posts', $more + ['title' => 'A Test Article', 'body' => '<h2>One</h2><p>Text</p><script>alert(1)</script>', 'category' => 'crm', 'tags' => 'CRM, Agency, CRM'])
            ->assertSessionHasNoErrors()->assertRedirect();

        return Post::latest('id')->first();
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::firstOrFail());
    }

    public function test_a_published_article_shows_its_search_fields(): void
    {
        $post = $this->send(['go' => 'publish', 'seo_title' => 'My own search title', 'seo_description' => 'My own search text', 'keyword' => 'agency crm']);

        $this->assertSame([['CRM', 'Agency'], 1], [$post->tags, $post->read_minutes]);
        $this->assertStringNotContainsString('script', $post->body);
        $this->get("/blog/{$post->slug}")->assertOk()->assertSee('<title>My own search title</title>', false)->assertSee('My own search text')->assertSee('agency crm');
        $this->assertNotSame($post->slug, $this->send()->slug);   // the same title gets another address
    }

    public function test_every_published_article_is_on_the_blog_at_once(): void
    {
        foreach (range(1, 9) as $n) {
            $this->send(['title' => "Fresh Article {$n}", 'go' => 'publish', 'category' => 'career']);
        }

        $all = Post::published()->count();
        $page = $this->get('/blog')->assertOk()->assertSee("{$all} Articles, Newest First")->assertSee('Working With Clients');
        $this->assertSame($all, substr_count($page->getContent(), 'data-card'));

        Post::where('title', 'Fresh Article 9')->first()->update(['title' => 'A Changed Title']);
        $this->get('/blog')->assertSee('A Changed Title')->assertDontSee('Fresh Article 9');
    }

    public function test_drafts_and_scheduled_articles_are_only_for_the_owner(): void
    {
        $draft = $this->send(['go' => 'draft']);
        $later = $this->send(['title' => 'Later', 'go' => 'publish', 'published_at' => now('Asia/Karachi')->addDays(2)->format('Y-m-d\TH:i')]);
        $this->assertSame(['draft', 'scheduled'], [$draft->state, $later->state]);

        $this->get('/admin/posts?state=scheduled')->assertOk()->assertSee('Later');
        $this->get("/blog/{$draft->slug}")->assertOk();
        auth()->logout();
        $this->get("/blog/{$draft->slug}")->assertNotFound();
        $this->get("/blog/{$later->slug}")->assertNotFound();
        $this->get('/blog')->assertDontSee('Later');

        $this->travel(3)->days();
        $this->get("/blog/{$later->slug}")->assertOk();
    }

    public function test_a_picture_in_the_text_is_stored(): void
    {
        Storage::fake('public');
        $this->postJson('/admin/posts/picture', ['picture' => UploadedFile::fake()->image('a.jpg')])->assertOk()->assertJsonStructure(['url']);
        $this->assertCount(1, Storage::disk('public')->files('posts/text'));
        $this->postJson('/admin/posts/picture', ['picture' => UploadedFile::fake()->create('a.php', 5)])->assertStatus(422);
        $this->post('/admin/posts', ['title' => 'X', 'body' => 'Y', 'category' => 'nonsense', 'slug' => 'Bad Slug'])->assertSessionHasErrors(['category', 'slug']);
    }
}
