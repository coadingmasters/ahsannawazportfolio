<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;   // the first test class prepares the database for all the others

    private function project(array $more = []): Project
    {
        return Project::create($more + ['title' => 'Harboify', 'description' => 'A CRM.', 'category' => 'crm', 'is_active' => true, 'tech_stack' => ['Laravel', 'PHP', 'MySQL']]);
    }

    private function text(string $html): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES)));
    }

    public function test_every_main_page_has_its_title_and_one_heading(): void
    {
        $this->project();
        $pages = [
            '/' => ['Laravel CRM and SaaS Developer for Agencies | Ahsan Nawaz', 'I Build CRM and SaaS Systems That Close Deals.'],
            '/about' => ['About Ahsan Nawaz | Laravel CRM and SaaS Developer', 'The Developer Behind the Systems'],
            '/services' => ['Custom CRM, SaaS and Email System Development Services | Ahsan Nawaz', 'Systems That Help You Close Deals.'],
            '/packages' => ['Laravel Website, SaaS and CRM Packages | Ahsan Nawaz', 'One Developer. Every System Your Business Needs.'],
            '/skills' => ['Laravel, CRM, SaaS, Stripe, PayPal and Postal SMTP Skills | Ahsan Nawaz', 'The Stack Behind the Systems'],
            '/projects' => ['Laravel CRM, SaaS and Email Platform Projects | Ahsan Nawaz', 'Real Products. Real Systems.'],
            '/process' => ['Laravel CRM and SaaS Development Process | Ahsan Nawaz', 'From First Call to Launch, Without the Chaos.'],
            '/blog' => ['Laravel CRM, SaaS, Payments and Email Deliverability Blog | Ahsan Nawaz', 'Notes From Building Real Systems'],
            '/contact' => ['Hire a Laravel CRM and SaaS Developer | Contact Ahsan Nawaz', 'Let’s Build Your Next System'],
        ];
        $texts = [];

        foreach ($pages as $page => [$title, $heading]) {
            $html = $this->get($page)->assertOk()->assertSee("<title>{$title}</title>", false)->assertSee('rel="canonical"', false)->assertSee('og:image', false)->getContent();
            $this->assertSame(1, preg_match_all('/<h1\b.*?<\/h1>/s', $html, $found), $page);
            $this->assertSame(rtrim($heading, '.'), rtrim($this->text($found[0][0]), ' .'), $page);
            preg_match('/name="description" content="([^"]+)"/', $html, $text);
            $texts[] = $text[1];
            foreach (['services', 'projects', 'contact'] as $to) {
                $this->assertStringContainsString('href="'.route($to).'"', $html, $page);
            }
        }

        $this->assertCount(9, array_unique($texts));
    }

    public function test_a_project_page_says_what_it_is_and_reads_its_name_once(): void
    {
        $html = $this->get($this->project()->url)->assertOk()
            ->assertSee('<title>Harboify Case Study, CRM and SaaS | Ahsan Nawaz</title>', false)
            ->assertSee('content="Harboify: A CRM. Built with Laravel, PHP and MySQL."', false)
            ->getContent();

        preg_match('/<h1\b.*?<\/h1>/s', $html, $found);
        $this->assertSame('Harboify', $this->text($found[0]));
    }

    public function test_services_and_steps_are_the_same_on_every_page(): void
    {
        $this->project();
        $this->assertCount(12, config('offer.services'));
        $services = $this->get('/services')->assertSee('id="paypal-and-paddle"', false)->assertSee('id="fix-and-rescue-laravel"', false)->getContent();
        $this->assertSame(14, substr_count($services, '"@type":"Service"'));
        $this->get('/')->assertSee('See All 14 Services')->assertSee(route('service', 'postal-smtp'), false);

        foreach (['/', '/services', '/projects', '/process'] as $page) {
            $this->get($page)->assertSeeInOrder(['Understand', 'Plan', 'Design', 'Build', 'Test and Launch', 'Support and Grow']);
        }
    }

    public function test_an_article_leads_to_a_service_and_a_project(): void
    {
        $project = $this->project();
        $post = Post::create(['title' => 'Laravel CRM for Agencies', 'excerpt' => 'How a CRM helps.', 'body' => '<p>Text.</p>', 'is_published' => true, 'published_at' => now()->subDay()]);

        $this->get(route('post', $post))->assertOk()->assertSee('Related Service')->assertSee(route('service', 'custom-crm'), false)->assertSee('Related Project')->assertSee($project->url, false);
    }

    public function test_the_search_text_of_an_article_never_stops_in_the_middle(): void
    {
        $long = new Post(['excerpt' => 'Stores get slow for a handful of reasons: plugins, an unindexed table, uncached carts and large pictures in every list. Here is the order I check them in, with the tools for each one of them.']);
        $this->assertSame('Stores get slow for a handful of reasons: plugins, an unindexed table, uncached carts and large pictures in every list.', $long->search_text);
        $one = new Post(['excerpt' => 'Routes, resources, validation, authentication, pagination, error handling and versioning, and how to build a Laravel REST API that survives the long years with a real frontend']);
        $this->assertStringEndsWith('.', $one->search_text);
        $this->assertDoesNotMatchRegularExpression('/ (a|the|with)\\.$/', $one->search_text);
        $this->assertLessThanOrEqual(156, mb_strlen($one->search_text));
    }

    public function test_a_service_page_is_on_the_list_and_the_list_is_in_the_sitemap(): void
    {
        $cards = array_keys(config('offer.services') + config('offer.wide'));
        $this->assertEqualsCanonicalizing(array_keys(config('details.services')), $cards);
        $map = $this->get('/sitemap.xml')->assertOk()->getContent();
        foreach ($cards as $key) {
            $this->assertStringContainsString('<loc>'.route('service', $key).'</loc>', $map);
        }
        $this->assertStringContainsString('<loc>'.url('/').'/</loc>', $map);
        $this->get('/')->assertSee('<link rel="canonical" href="'.url('/').'/">', false);
    }

    public function test_an_address_with_a_number_leads_to_the_clean_one_and_nothing_is_changed(): void
    {
        $this->project(['slug' => 'harboify', 'is_active' => false]);
        $shown = $this->project(['slug' => 'harboify-2']);

        $this->get('/projects/harboify-2')->assertStatus(301)->assertRedirect(route('project', 'harboify'));
        $this->get('/projects/harboify')->assertOk()->assertSee('<link rel="canonical" href="'.route('project', 'harboify').'">', false);
        $this->get('/projects')->assertSee('href="'.route('project', 'harboify').'"', false)->assertDontSee('harboify-2');
        $this->get('/sitemap.xml')->assertDontSee('harboify-2');
        $this->assertSame('harboify-2', $shown->fresh()->slug);
        $this->get('/projects/not-there-2')->assertNotFound();
    }

    public function test_an_old_article_links_to_the_new_address_and_keeps_its_saved_text(): void
    {
        $this->project(['slug' => 'harboify-2']);
        $text = '<p>See <a href="https://ahsannawaz.purrquery.com/projects/harboify-2">Harboify</a>, <a href="https://ahsannawaz.purrquery.com">home</a> and <a href="https://purrquery.com/cats">PurrQuery</a>.</p>';
        $post = Post::create(['title' => 'Old Links', 'excerpt' => 'Text.', 'body' => $text, 'is_published' => true, 'published_at' => now()->subDay()]);

        $this->get(route('post', $post))->assertOk()->assertDontSee('ahsannawaz.purrquery.com')->assertDontSee('harboify-2')
            ->assertSee('href="'.route('project', 'harboify').'"', false)->assertSee('https://purrquery.com/cats', false);
        $this->assertSame($text, $post->fresh()->getRawOriginal('body'));
    }

    public function test_a_wrong_address_answers_404_with_ways_on_and_every_page_is_protected(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee('This Page Is')->assertSee('noindex', false)->assertSee(route('services'), false)
            ->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeaderMissing('Strict-Transport-Security');
        $this->get('https://localhost/about')->assertOk()->assertHeader('Strict-Transport-Security')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_every_main_page_invites_to_the_free_call(): void
    {
        $project = $this->project();
        foreach (['/', '/about', '/services', '/packages', '/skills', '/projects', '/process', '/blog', '/faq', '/services/custom-crm', '/projects/'.$project->slug] as $page) {
            $html = $this->get($page)->assertOk()->assertSee('Free Consultation')->getContent();
            $this->assertSame(1, substr_count($html, 'id="free-call"'), $page);
        }
    }

    public function test_every_service_and_step_has_its_picture(): void
    {
        $pictures = collect(config('offer.services'))->pluck(0)->push(config('offer.wide.fix-and-rescue-laravel')[0])->concat(collect(config('offer.steps'))->flatMap(fn ($step) => [$step[2], $step[3]]));
        $pictures->each(fn ($src) => $this->assertFileExists(public_path("images/{$src}.webp")));
        collect(config('offer.reading'))->each(fn ($to) => $this->assertArrayHasKey($to[0], config('offer.services')));
        $this->assertSame(array_keys(config('blog.topics')), array_values(array_intersect(array_keys(config('blog.topics')), array_keys(config('offer.reading')))));
    }

    public function test_the_name_of_the_site_and_its_owner_stand_together(): void
    {
        foreach (['home', 'about', 'faq'] as $page) {
            $html = $this->get(route($page))->assertOk()->assertSee('Ahsan Systems by Ahsan Nawaz')->assertSee('"alternateName":"Ahsan Systems"', false)->getContent();
            $this->assertStringContainsString('Ahsan Systems', $this->text(substr($html, strpos($html, '<body'))));
        }
        $this->get(route('faq'))->assertSee('Who is behind Ahsan Systems?');
    }

    public function test_no_two_projects_tell_google_the_same_text(): void
    {
        $texts = Project::showcase()->map(function ($project) {
            preg_match('/<meta name="description" content="([^"]+)"/', $this->get($project->url)->assertOk()->getContent(), $found);
            $this->assertLessThanOrEqual(160, mb_strlen(html_entity_decode($found[1])));

            return $found[1];
        });
        $this->assertCount($texts->count(), $texts->unique());
    }
}
