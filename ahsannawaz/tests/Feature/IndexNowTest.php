<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Support\IndexNow;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IndexNowTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_search_engines_hear_only_about_public_pages_that_changed(): void
    {
        Http::preventStrayRequests();
        $status = 500;
        Http::fake(['api.indexnow.org/*' => function () use (&$status) {
            return Http::response('', $status);
        }]);
        $sent = fn () => Http::recorded()->map(fn ($pair) => $pair[0])->last();
        $write = fn (string $title, array $more = []) => Post::create($more + ['title' => $title, 'body' => '<p>Text</p>', 'category' => 'laravel', 'is_published' => true, 'published_at' => now()->subDay()]);

        // A fixed day after every date in IndexNow::PAGES, so the clock of the real day does not matter.
        $this->travelTo('2027-06-01 12:00:00');

        // On this computer nothing is sent.
        $write('First one');
        $this->assertSame(0, IndexNow::work());
        Http::assertNothingSent();

        config(['services.indexnow.on' => true]);
        $write('Still a draft', ['is_published' => false]);
        $write('For later', ['published_at' => now()->addHours(2)]);

        // An error is not the end: the next look sends the same again.
        $this->assertSame(0, IndexNow::work());
        $status = 202;
        $this->assertGreaterThan(20, IndexNow::work());
        /** @var Request $request */
        $request = $sent();
        $this->assertContains(route('post', 'first-one'), $request['urlList']);
        $this->assertContains(route('usa'), $request['urlList']);
        $this->assertStringNotContainsString('still-a-draft', $request->body());
        $this->assertStringNotContainsString('for-later', $request->body());
        $this->assertSame($request['key'], file_get_contents(public_path(basename($request['keyLocation']))));
        // Exactly the pages of the sitemap, without the legal pages and the overview.
        preg_match_all('~<loc>([^<]+)</loc>~', $this->get('/sitemap.xml')->assertOk()->getContent(), $map);
        $this->assertEqualsCanonicalizing(array_values(array_diff($map[1], [route('sitemap.page'), route('privacy'), route('terms')])), $request['urlList']);

        // Nothing new, nothing sent. A scheduled article is told when its time has come.
        $this->travel(1)->hours();
        $this->assertSame(0, IndexNow::work());
        $this->travel(2)->hours();
        $this->assertSame(2, IndexNow::work());
        $this->assertSame([route('post', 'for-later'), route('blog')], $sent()['urlList']);
    }
}
