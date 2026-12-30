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

        $this->assertStringContainsString(' alt="Harboify replies page', \App\Support\PostHtml::show('<img src="https://ahsansystems.com/storage/posts/text/E3ELTgywDVG3s6GfnFcpcggo7EtaA9bxvJMBG8wD.png" alt="" />'));

        // A well written article stays exactly as it is.
        $good = '<p>Short text.</p><h2>One</h2><p>Is it good? It is.</p><pre><code>$a = 1;</code></pre><ul><li>Point</li></ul>';
        $this->assertSame($good, \App\Support\PostHtml::show($good));
    }

    public function test_the_rough_articles_are_written_new_and_the_old_texts_are_kept(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $rough = $this->write('Signs', '<p>Agency needs custom CRM when way you sell no longer fits.</p>', ['slug' => 'signs-your-agency-needs-a-custom-crm']);
        $own = $this->write('Pipeline', '<p>A text the owner wrote himself.</p>', ['slug' => 'crm-pipeline-stages-every-agency-should-have']);
        $video = $this->write('Paddle', '<p>Good text.</p><h2>Watch Related Video</h2><p><br /></p><p>On YouTube: https://www.youtube.com/results?search_query=a .</p><h2>Next</h2>');
        $before = [$rough->body, $video->body];

        $change = require database_path('migrations/2026_12_28_000002_rewrite_unreadable_articles.php');
        $change->up();

        $this->assertStringContainsString('Eight signs that a rented CRM no longer fits', $rough->fresh()->body);
        $this->assertSame($own->body, $own->fresh()->body);
        $this->assertSame('<p>Good text.</p><h2>Next</h2>', $video->fresh()->body);

        $change->down();
        $this->assertSame($before, [$rough->fresh()->body, $video->fresh()->body]);
    }

    public function test_two_articles_get_the_part_people_search_for(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        \App\Models\Post::whereIn('slug', ['speed-up-woocommerce-store', 'adding-paypal-checkout-to-a-laravel-saas'])->delete();
        $shop = $this->write('Slow shop', '<h2>3. Caching</h2><p>Stays.</p><h2>4. Cart&nbsp;fragments on every page</h2><p>and by default it runs on <em>every</em> page</p><h2>5. Images</h2><p>Small ones.</p><h2>Where to start</h2><p>Here.</p>', ['slug' => 'speed-up-woocommerce-store']);
        $pay = $this->write('PayPal', '<h2>Webhooks</h2><p>First.</p><h2>States, Access, and Failed Payments</h2><p>do not hide renewa</p><p>l terms inside</p>', ['slug' => 'adding-paypal-checkout-to-a-laravel-saas']);
        $before = [$shop->body, $pay->body];

        $change = require database_path('migrations/2026_12_29_000004_extend_two_articles.php');
        $change->up();
        $after = [$shop->fresh()->body, $pay->fresh()->body];

        preg_match_all('~<h2>(.*?)</h2>~u', $after[0], $chapters);
        $this->assertSame(['3. Caching', '4. Cart&nbsp;fragments on every page', '5. Images', 'Why Is Add to Cart Slow?', 'Where to start'], $chapters[1]);
        $this->assertStringNotContainsString('by default it runs on', $after[0]);
        $this->assertStringContainsString('Since version 7.8', $after[0]);
        preg_match_all('~<h2>(.*?)</h2>~u', $after[1], $chapters);
        $this->assertSame(['Webhooks', 'PayPal Checkout Code for Laravel', 'States, Access, and Failed Payments'], $chapters[1]);
        $this->assertStringContainsString('<p>do not hide renewal terms inside</p>', $after[1]);
        $this->assertStringContainsString("'custom_id' =&gt; (string) \$payment-&gt;id,", $after[1]);
        $this->get('/blog/adding-paypal-checkout-to-a-laravel-saas')->assertOk()->assertSee('verify-webhook-signature-post');

        // A second run changes nothing, and the way back works.
        $change->up();
        $this->assertSame($after, [$shop->fresh()->body, $pay->fresh()->body]);
        $change->down();
        $this->assertSame($before, [$shop->fresh()->body, $pay->fresh()->body]);
    }

    #[\PHPUnit\Framework\Attributes\TestWith(['2026_12_29_000005_add_gohighlevel_article_draft', 'gohighlevel-vs-hubspot-vs-custom-crm', 'What changes in 2027?'])]
    #[\PHPUnit\Framework\Attributes\TestWith(['2026_12_29_000006_add_ai_crm_article_draft', 'build-your-own-crm-with-ai', 'Security checklist before real data goes in'])]
    #[\PHPUnit\Framework\Attributes\TestWith(['2026_12_29_000008_add_saas_cost_article_draft', 'how-much-does-it-cost-to-build-a-saas-platform', 'How many customers do you need to earn it back?'])]
    #[\PHPUnit\Framework\Attributes\TestWith(['2026_12_30_000001_add_four_crm_article_drafts', 'what-does-a-crm-look-like', 'Screen 5: rules, the work that happens by itself'])]
    #[\PHPUnit\Framework\Attributes\TestWith(['2026_12_30_000001_add_four_crm_article_drafts', 'crm-requirements-checklist', 'CRM requirements template to copy'])]
    #[\PHPUnit\Framework\Attributes\TestWith(['2026_12_30_000001_add_four_crm_article_drafts', 'how-long-does-it-take-to-build-a-crm', 'What happens in each week? A plan for six weeks'])]
    #[\PHPUnit\Framework\Attributes\TestWith(['2026_12_30_000001_add_four_crm_article_drafts', 'crm-for-contractors', 'From first call to job won: the five steps'])]
    #[\PHPUnit\Framework\Attributes\TestWith(['2026_12_30_000002_add_four_email_article_drafts', 'dmarc-quarantine-reject-policy-not-enabled', 'Where to change it: your DNS company'])]
    #[\PHPUnit\Framework\Attributes\TestWith(['2026_12_30_000002_add_four_email_article_drafts', 'dmarc-none-vs-quarantine-vs-reject', 'The pct tag is gone. What now?'])]
    #[\PHPUnit\Framework\Attributes\TestWith(['2026_12_30_000002_add_four_email_article_drafts', 'spf-too-many-dns-lookups', 'How many lookups does each email service use?'])]
    #[\PHPUnit\Framework\Attributes\TestWith(['2026_12_30_000002_add_four_email_article_drafts', 'how-to-find-dkim-selector', 'Way 1: find the DKIM selector in an email header'])]
    public function test_a_new_article_waits_as_a_draft_and_opens_when_published(string $file, string $slug, string $chapter): void
    {
        $this->write('Some article', '<p>Text</p>');
        $change = require database_path("migrations/{$file}.php");
        $change->up();
        $change->up();

        $post = \App\Models\Post::where('slug', $slug)->sole();
        $this->assertSame('draft', $post->state);
        $this->get('/blog/'.$post->slug)->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee($post->slug);

        $post->update(['is_published' => true, 'published_at' => now()->subMinute()]);
        $html = $this->get('/blog/'.$post->slug)->assertOk()->assertSee($chapter)->assertSee($post->seo_title)->getContent();
        // Every official page has its place in the text.
        foreach (\App\Support\Sources::of($post->slug) as $source) {
            $this->assertSame(2, substr_count($html, 'href="'.$source['url'].'" target="_blank"'), $source['name']);
        }
        $change->down();
        $this->assertTrue($post->fresh()->exists);
    }

    public function test_the_sign_after_the_handwritten_word_of_a_title_stays_with_it(): void
    {
        $parts = fn (string $title) => (new \App\Models\Post(['title' => $title]))->title_parts;

        $this->assertSame(['How to Build a SaaS ', 'Platform?', ' Real Numbers for 2027'], $parts('How to Build a SaaS Platform? Real Numbers for 2027'));
        $this->assertSame(['Is It ', 'Laravel?', ''], $parts('Is It Laravel?'));
        $this->assertSame(['The ', 'Dashboard', ' You Need'], $parts('The Dashboard You Need'));
        $this->assertSame(['How to Do It', '', ''], $parts('How to Do It'));
    }

    public function test_the_new_articles_link_only_to_pages_that_exist(): void
    {
        config(['mailcheck.live' => true]);
        foreach (glob(database_path('articles/*.html')) as $file) {
            preg_match_all('~href="(/[^"]*)"~', file_get_contents($file), $links);
            $this->assertNotEmpty($links[1], $file);
            foreach (array_unique($links[1]) as $link) {
                if (str_starts_with($link, '/blog/')) {
                    $known = is_file(database_path('articles/'.basename($link).'.html')) || in_array(basename($link), [
                        'reply-tracking-missing-piece-email-outreach', 'designing-clean-crm-database-laravel', 'multi-tenant-saas-workspaces-roles-permissions',
                        'how-to-build-a-saas-mvp-in-laravel-step-by-step', 'stripe-vs-paypal-vs-paddle-for-your-saas', 'what-good-admin-dashboard-actually-needs',
                        'roles-and-permissions-in-laravel-without-the-mess', 'questions-to-ask-before-building-custom-crm',
                        'spf-dkim-dmarc-explained-simply', 'why-cold-emails-land-in-spam-and-how-to-fix-it',
                    ], true);
                    $this->assertTrue($known, "{$file}: {$link}");
                } elseif (! str_starts_with($link, '/projects/')) {
                    $this->get(html_entity_decode($link))->assertOk();
                }
            }
        }
    }

    /** The demo opens on the screen a link names (js/demo.js), and the pictures and searches of the four articles are there. */
    public function test_the_crm_articles_fit_to_the_demo_and_to_each_other(): void
    {
        $this->write('Some article', '<p>Text</p>');
        (require database_path('migrations/2026_12_30_000001_add_four_crm_article_drafts.php'))->up();
        $this->assertStringNotContainsString('id="read"', $this->get('/crm-demo')->assertOk()->getContent());

        $tabs = ['today', 'board', 'people', 'numbers', 'rules'];
        foreach (config('demo.read') as $slug) {
            $post = Post::where('slug', $slug)->sole();
            preg_match_all('~href="/crm-demo\?([^"#]+)~', $post->body, $links);
            foreach ($links[1] as $link) {
                parse_str(html_entity_decode($link), $to);
                $this->assertSame([], array_diff(array_keys($to), ['kind', 'tab', 'role']), $link);
                $this->assertTrue(! isset($to['kind']) || isset(config('demo.kinds')[$to['kind']]), $link);
                $this->assertTrue(! isset($to['role']) || isset(config('demo.roles')[$to['role']]), $link);
                $this->assertTrue(! isset($to['tab']) || in_array($to['tab'], $tabs, true), $link);
            }
            preg_match_all('~<img src="([^"]+)" alt="([^"]*)"~', $post->body, $pictures);
            foreach ($pictures[1] as $i => $picture) {
                $this->assertFileExists(public_path($picture));
                $this->assertNotSame('', $pictures[2][$i]);
            }
            $this->assertLessThanOrEqual(65, mb_strlen($post->seo_title));
            $this->assertLessThanOrEqual(158, mb_strlen($post->seo_description));
        }

        // While another article waits, its name stands there without a link. The link comes by itself.
        $open = fn (string $slug) => Post::where('slug', $slug)->sole()->update(['is_published' => true, 'published_at' => now()->subMinute()]);
        $page = fn () => $this->get('/blog/how-long-does-it-take-to-build-a-crm')->assertOk()->assertSee('CRM requirements checklist')->getContent();
        $open('how-long-does-it-take-to-build-a-crm');
        $body = fn () => strstr(strstr($page(), 'ar-body'), 'Frequently asked', true);
        $this->assertStringNotContainsString('/blog/crm-requirements-checklist"', $body());
        $open('crm-requirements-checklist');
        $this->assertStringContainsString('href="/blog/crm-requirements-checklist"', $body());

        $demo = strstr($this->get('/crm-demo')->getContent(), 'id="read"');
        $this->assertStringContainsString(route('post', 'crm-requirements-checklist'), $demo);
        $this->assertStringNotContainsString('/blog/crm-for-contractors', $demo);
    }

    /** The tool page names the articles as soon as they are published, and the numbers in them come from one count. */
    public function test_the_email_articles_fit_to_the_check_and_to_each_other(): void
    {
        config(['mailcheck.live' => true]);
        Post::whereIn('slug', config('mailcheck.read'))->delete();
        $this->write('Some article', '<p>Text</p>');
        (require database_path('migrations/2026_12_30_000002_add_four_email_article_drafts.php'))->up();
        $this->assertStringNotContainsString('id="read"', $this->get('/email-domain-check')->assertOk()->getContent());

        $posts = Post::whereIn('slug', config('mailcheck.read'))->get();
        $this->assertCount(4, $posts);
        foreach ($posts as $post) {
            $this->assertSame('email', $post->category);
            $this->assertStringContainsString('href="/email-domain-check', $post->body);
            $this->assertStringNotContainsString('{{', $post->body);
            $this->assertLessThanOrEqual(65, mb_strlen($post->seo_title));
            $this->assertLessThanOrEqual(158, mb_strlen($post->seo_description));
            preg_match_all('~<img src="([^"]+)" alt="([^"]+)"~', $post->body, $pictures);
            $this->assertCount(1, $pictures[1], $post->slug);
            $this->assertFileExists(public_path($pictures[1][0]));
        }

        $posts->firstWhere('slug', 'spf-too-many-dns-lookups')->update(['is_published' => true, 'published_at' => now()->subMinute()]);
        $page = strstr($this->get('/email-domain-check')->assertOk()->getContent(), 'id="read"');
        $this->assertStringContainsString(route('post', 'spf-too-many-dns-lookups'), $page);
        $this->assertStringNotContainsString('/blog/how-to-find-dkim-selector', $page);
    }

    public function test_a_picture_never_becomes_a_chapter_and_its_short_line_is_a_caption(): void
    {
        $show = fn (string $html) => \App\Support\PostHtml::show($html);

        // In a heading: the picture stands alone, an empty heading goes, the words of a heading stay.
        $this->assertStringNotContainsString('<h2>', $show('<h2><img src="/a.webp" alt="A" /></h2><h3><br /></h3><p>Text here.</p>'));
        $this->assertStringContainsString('<h2>Words</h2>', $show('<h2><img src="/a.webp" alt="A" />Words</h2><p>Text here.</p>'));

        // A line without a full stop, or in italics, is the caption and describes the picture when nothing else does.
        $html = $show('<p><img src="/a.webp" alt="" /></p><p>Build &lt;It&gt; Right</p><p>Text here.</p>');
        $this->assertStringContainsString('<p class="ar-cap">Build &lt;It&gt; Right</p>', $html);
        $this->assertStringContainsString('alt="Build &lt;It&gt; Right"', $html);
        $this->assertStringContainsString('<p class="ar-cap">Rent or build.</p>', $show('<img src="/a.webp" alt="A" /><p><em>Rent or build.</em></p>'));
        $this->assertStringNotContainsString('ar-cap', $show('<img src="/a.webp" alt="A" /><p>A normal sentence.</p>'));
    }

    public function test_the_two_new_articles_lose_the_leftovers_of_their_pictures(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $crm = $this->write('CRM', '<p>before CRM.</p><img src="/a.webp" alt="" /><p>decide.</p><h2>Rent or Build Your CRM — weigh control, cost and speed before you decide.<br /></h2><h2>Frequently asked questions</h2><p>In my <a href="/software-cost-calculator">software cost calculator</a> it is. I explain the parts in <a href="/blog/how-much-does-a-custom-crm-cost-for-an-agency">how much a custom CRM costs for an agency</a>.</p>', ['slug' => 'gohighlevel-vs-hubspot-vs-custom-crm']);
        $ai = $this->write('AI', '<h2><img src="/b.webp" alt="" /></h2><p>AI That Actually Helps</p><p>start with <a href="/blog/custom-crm-vs-hubspot-vs-salesforce">custom CRM vs HubSpot vs Salesforce</a>.</p>', ['slug' => 'build-your-own-crm-with-ai']);
        $before = [$crm->body, $ai->body];

        $change = require database_path('migrations/2026_12_29_000007_clean_picture_leftovers.php');
        $change->up();
        $this->assertStringContainsString('<img src="/a.webp" alt="" /><p><em>Rent or Build Your CRM — weigh control, cost and speed before you decide.</em></p><h2>Frequently', $crm->fresh()->body);
        $this->assertStringContainsString('/blog/build-your-own-crm-with-ai', $crm->fresh()->body);
        $this->assertStringContainsString('<p><img src="/b.webp" alt="" /></p><p>AI That', $ai->fresh()->body);
        $this->assertStringContainsString('/blog/gohighlevel-vs-hubspot-vs-custom-crm', $ai->fresh()->body);

        $change->down();
        $this->assertSame($before, [$crm->fresh()->body, $ai->fresh()->body]);
    }

    public function test_a_decision_table_in_one_line_becomes_a_list(): void
    {
        $this->assertSame(
            '<p>Decision table:</p><ul><li><strong>Expired card</strong> — ask for a new one.</li><li><strong>Lost card</strong> — stop trying.</li><li><strong>Bank says no</strong> — try later.</li></ul><p>Write one clear message.</p>',
            \App\Support\PostHtml::show('<p>Decision table: Expired card — ask for a new one. Lost card — stop trying. Bank says no — try later. Write one clear message.</p>')
        );
    }

    public function test_the_sitemap_names_the_pictures_of_an_article(): void
    {
        $this->write('With pictures', '<p>Text</p><img src="/storage/posts/text/a.png" alt="A" /><img src="https://other.example/b.png" alt="B" />');

        $xml = simplexml_load_string($this->get('/sitemap.xml')->assertOk()->getContent());
        $pictures = [];
        foreach ($xml->url as $page) {
            foreach ($page->children('http://www.google.com/schemas/sitemap-image/1.1')->image as $image) {
                $pictures[] = (string) $image->loc;
            }
        }
        $this->assertSame([url('/storage/posts/text/a.png')], array_values(array_filter($pictures, fn ($src) => str_contains($src, 'posts/text'))));
    }

    public function test_every_article_with_sources_names_real_pages_and_screens(): void
    {
        $pages = config('article-sources.pages');
        foreach (config('article-sources.articles') as $slug => $rows) {
            $sources = \App\Support\Sources::of($slug);
            $this->assertGreaterThan(1, count($sources), $slug);
            $this->assertCount(count($sources), array_unique(array_column($sources, 'url')), $slug);
            if ($screen = $rows['screen'] ?? null) {
                $this->assertFileExists(public_path("images/screens/{$screen}-600.webp"));
                $this->assertArrayHasKey($screen, config('screens'));
            }
        }
        foreach ($pages as [$name, $url]) {
            $this->assertStringStartsWith('https://', $url, $name);
        }
    }

    public function test_sources_are_linked_once_listed_and_named_in_the_schema(): void
    {
        $post = $this->write('MySQL', '<h2>EXPLAIN it</h2><p>Use <a href="/x">EXPLAIN</a> now.</p><pre><code>EXPLAIN select</code></pre><p>Then read EXPLAIN and EXPLAIN again.</p>', ['slug' => 'mysql-indexing-laravel']);
        $url = 'https://dev.mysql.com/doc/refman/8.4/en/using-explain.html';

        $html = $this->get(route('post', $post))->assertOk()->assertSee('Official Sources')
            ->assertSee('<p>Then read <a href="'.$url.'" target="_blank" rel="noopener">EXPLAIN</a> and EXPLAIN again.</p>', false)
            ->assertSee('<a href="/x">EXPLAIN</a>', false)->assertSee('<pre><code>EXPLAIN select</code></pre>', false)->getContent();
        $this->assertSame(2, substr_count($html, 'href="'.$url.'"'));

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $found);
        $article = collect(json_decode($found[1], true)['@graph'])->firstWhere('@type', ['Article', 'BlogPosting']);
        $this->assertContains($url, array_column($article['citation'], 'url'));

        $this->get(route('post', $this->write('No Sources', '<p>x</p>')))->assertOk()->assertDontSee('Official Sources')->assertDontSee('"citation"', false);
    }

    public function test_a_long_row_of_links_becomes_a_short_list(): void
    {
        $a = fn ($to) => '<a href="'.$to.'">'.basename($to).'</a>';
        $html = \App\Support\PostHtml::show('<p>It works. Explore more: '.implode(' ', array_map($a, ['/services', '/about', '/projects/harboify', '/blog/one', '/blog/two'])).' <br /></p><p>Read '.$a('/blog/one').' or '.$a('/contact').'.</p>');
        $this->assertSame('<p>It works.</p><div class="ar-more"><b>Read Next</b><ul><li>'.implode('</li><li>', array_map($a, ['/blog/one', '/blog/two', '/projects/harboify'])).'</li></ul></div><p>Read '.$a('/blog/one').' or '.$a('/contact').'.</p>', $html);
    }
}
