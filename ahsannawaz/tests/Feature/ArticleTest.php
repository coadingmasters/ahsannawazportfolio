<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;   // the first test class prepares the database for all the others

    private function write(string $title, string $body, array $more = []): Post
    {
        return Post::create($more + ['title' => $title, 'excerpt' => 'What to look at first.', 'body' => $body, 'is_published' => true, 'published_at' => now()->subDay()]);
    }

    public function test_an_article_shows_its_chapters_its_neighbours_and_its_schema(): void
    {
        $old = $this->write('Fixing Slow MySQL Queries', '<p>Text.</p>', ['published_at' => now()->subDays(9)]);
        $post = $this->write('A Laravel API From Start to End', '<h2>Setup</h2><p>One</p><h2>Setup</h2><blockquote>One thing works. Another one does not.</blockquote><h2>&amp; more</h2>', ['published_at' => now()->subDays(5)]);
        $new = $this->write('Why SaaS Billing Is Hard', '<p>Text.</p>');

        $html = $this->get(route('post', $post))->assertOk()
            ->assertSee('href="#setup"', false)->assertSee('id="setup-2"', false)
            ->assertSee('Previous Article')->assertSee(route('post', $old), false)
            ->assertSee('Next Article')->assertSee(route('post', $new), false)
            ->assertSee('<em class="jl-pen">Another one does not.</em>', false)
            ->getContent();

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $found);
        $article = collect(json_decode($found[1], true)['@graph'])->firstWhere('@type', ['Article', 'BlogPosting']);
        $this->assertSame($post->title, $article['headline']);
        $this->assertSame(route('post', $post), $article['mainEntityOfPage']);
    }

    public function test_an_article_works_alone_and_without_chapters(): void
    {
        $this->get(route('post', $this->write('PHP 8.4', '<p>Short.</p>')))->assertOk()->assertDontSee('Previous Article')->assertDontSee('id="related"', false);
    }

    public function test_drafts_and_later_articles_stay_hidden(): void
    {
        $this->get(route('post', $this->write('Draft Text', '<p>x</p>', ['is_published' => false])))->assertNotFound();
        $this->get(route('post', $this->write('Later Text', '<p>x</p>', ['published_at' => now()->addDay()])))->assertNotFound();
    }
}
