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

    public function test_a_pasted_text_gets_its_format_back_and_loses_no_word(): void
    {
        $saved = '<p>Hello there.</p><p><br /></p><h2>Frequently Asked Questions</h2><p>How long does it take? Two weeks. Can I pay later? Yes, see <a href="/packages">the packages. All of them</a> first.</p>'
            .'<h2>How do I test it? Use a sandbox app with buyer and seller accounts, and test every refund before the switch to live credentials.Practical Setup Guide</h2>'
            .'<p>Step 1: Make the app. Step 2: Add the keys. Step 3: Test it.</p><p>APP_MODE=sandbox</p><p>php artisan migrate</p><p>☐ First thing</p><p>☐ Second thing</p>'
            .'<p>'.str_repeat('This sentence has exactly seven small words. ', 20).'</p><img src="/images/ahsannawaz.webp" alt="" />';
        $html = \App\Support\PostHtml::show($saved);

        $this->assertStringContainsString('<h3>How long does it take?</h3><p>Two weeks.</p><h3>Can I pay later?</h3><p>Yes, see <a href="/packages">the packages. All of them</a> first.</p>', $html);
        $this->assertStringContainsString('<h2>Practical Setup Guide</h2><ol><li>Make the app.</li><li>Add the keys.</li><li>Test it.</li></ol>', $html);
        $this->assertStringContainsString("<pre><code>APP_MODE=sandbox\nphp artisan migrate</code></pre>", $html);
        $this->assertStringContainsString('<ul><li>First thing</li><li>Second thing</li></ul>', $html);
        $this->assertStringContainsString('loading="lazy"', $html);
        $this->assertMatchesRegularExpression('/<img[^>]* alt="" width="\d+" height="\d+"/', $html);
        $this->assertDoesNotMatchRegularExpression('~<p>(<br />)?</p>~', $html);
        $plain = fn (string $text) => preg_replace('/Step \d:|☐|\s+/u', '', strip_tags($text));
        $this->assertSame($plain($saved), $plain($html));

        // A well written article stays exactly as it is.
        $good = '<p>Short text.</p><h2>One</h2><p>Is it good? It is.</p><pre><code>$a = 1;</code></pre><ul><li>Point</li></ul>';
        $this->assertSame($good, \App\Support\PostHtml::show($good));
    }
}
