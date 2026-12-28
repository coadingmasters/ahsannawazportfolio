<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailPagesTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    /** @return array<string, array> the address of every detail page with its content */
    private function pages(): array
    {
        $all = [];
        foreach (['packages', 'services'] as $kind) {
            foreach (config("details.{$kind}") as $key => $detail) {
                $all["/{$kind}/{$key}"] = $detail;
            }
        }

        return $all;
    }

    public function test_every_page_has_its_own_title_text_heading_and_markup(): void
    {
        $titles = $texts = $questions = [];
        foreach ($this->pages() as $url => $detail) {
            $html = $this->get($url)->assertOk()
                ->assertSee('<title>'.e($detail['title']).'</title>', false)
                ->assertSee('<link rel="canonical" href="'.url($url).'">', false)
                ->assertSee(['"@type":"Service"', '"FAQPage"', '"BreadcrumbList"', '"United States"', 'index, follow'], false)
                ->getContent();
            $this->assertSame(1, substr_count($html, '<h1'), $url);
            preg_match('/<h1.*?<\/h1>/s', $html, $h1);
            $this->assertSame(trim(implode(' ', $detail['h1'])), trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($h1[0])))), $url);
            preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $json);
            $this->assertIsArray(json_decode($json[1], true), $url);

            $this->assertLessThanOrEqual(60, mb_strlen($detail['title']), $url);
            $this->assertGreaterThanOrEqual(120, mb_strlen($detail['desc']), $url);
            $this->assertLessThanOrEqual(158, mb_strlen($detail['desc']), $url);
            $this->assertCount(8, $detail['in'], $url);
            $this->assertCount(5, $detail['faq'], $url);
            $this->assertCount(5, $detail['screens'], $url);
            $this->assertSame(5, substr_count($html, 'aria-expanded="false" aria-controls="fq-'), $url);
            $titles[] = $detail['title'];
            $texts[] = $detail['desc'];
            array_push($questions, ...array_column($detail['faq'], 0));
        }

        $count = count($this->pages());
        $this->assertSame(17, $count);
        $this->assertCount($count, array_unique($titles));
        $this->assertCount($count, array_unique($texts));
        $this->assertSame(count($questions), count(array_unique($questions)));
    }

    public function test_every_page_is_linked_and_in_the_sitemap(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        $map = $this->get('/sitemap')->assertOk()->getContent();
        $lists = $this->get('/packages')->getContent().$this->get('/services')->getContent();
        foreach (array_keys($this->pages()) as $url) {
            $this->assertStringContainsString('<loc>'.url($url).'</loc>', $xml);
            $this->assertStringContainsString('href="'.url($url).'"', $map);
            $this->assertStringContainsString('href="'.url($url).'"', $lists, $url);
        }
        foreach (config('packages.services') as [, , , $key]) {
            $this->get(\App\Support\Packages::url($key))->assertOk();
        }
        foreach (array_keys(config('offer.services')) as $key) {
            $this->get("/services/{$key}")->assertOk();
        }
        foreach (['/packages/none', '/services/none', '/services/launch-website', '/packages/custom-crm'] as $url) {
            $this->get($url)->assertNotFound();
        }
    }

    public function test_the_visitor_can_ask_about_the_page_and_read_more(): void
    {
        $project = Project::create(['title' => 'Harboify', 'description' => 'A CRM.', 'category' => 'crm', 'is_active' => true]);
        $post = Post::create(['title' => 'Laravel CRM for Agencies', 'excerpt' => 'How a CRM helps.', 'body' => '<p>Text.</p>', 'is_published' => true, 'published_at' => now()->subDay()]);

        $this->get('/services/custom-crm')->assertSee(route('contact', ['package' => 'custom-crm']).'#contact', false)
            ->assertSee($project->url, false)->assertSee(route('post', $post), false);
        $this->get('/contact?package=custom-crm')->assertOk()->assertSee('I am interested in: Custom CRM Development.');
        $this->get('/whatsapp?package=custom-crm')->assertOk()->assertSee('I am interested in "Custom CRM Development" from your services.');
        $this->get('/whatsapp?package=business-system')->assertOk()->assertSee('from your packages.');
    }

    public function test_every_real_screen_has_its_two_pictures(): void
    {
        foreach (config('screens') as $key => $screen) {
            $this->assertCount(3, $screen);
            $this->assertFileExists(public_path("images/screens/{$key}-600.webp"));
            $this->assertFileExists(public_path("images/screens/{$key}-1200.webp"));
        }
        $used = collect([...config('details.packages'), ...config('details.services')])->pluck('screens')->flatten()->merge(collect(config('packages.packages'))->pluck('shot'));
        $this->assertSame([], $used->diff(array_keys(config('screens')))->all());
    }

    public function test_the_next_step_is_clear(): void
    {
        $this->get('/packages/business-system')->assertSee(['Start This Package', 'Get a fixed quote', 'Nothing is charged on this website.'])->assertSee('images/screens/h-dash-1200.webp', false);
        $this->get('/services/custom-crm')->assertSee('Start This Service');
    }
}
