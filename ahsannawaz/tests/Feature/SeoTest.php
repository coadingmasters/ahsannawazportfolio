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
            ->assertSee('Problem, solution and key features of Harboify, built with Laravel, PHP and MySQL.', false)
            ->getContent();

        preg_match('/<h1\b.*?<\/h1>/s', $html, $found);
        $this->assertSame('Harboify', $this->text($found[0]));
    }

    public function test_services_and_steps_are_the_same_on_every_page(): void
    {
        $this->project();
        $this->assertCount(12, config('offer.services'));
        $services = $this->get('/services')->assertSee('id="paypal-and-paddle"', false)->assertSee('id="fix-and-rescue-laravel"', false)->getContent();
        $this->assertSame(13, substr_count($services, '"@type":"Service"'));
        $this->get('/')->assertSee('See All 12 Services')->assertSee(route('services').'#postal-smtp', false);

        foreach (['/', '/services', '/projects', '/process'] as $page) {
            $this->get($page)->assertSeeInOrder(['Understand', 'Plan', 'Design', 'Build', 'Test and Launch', 'Support and Grow']);
        }
    }

    public function test_an_article_leads_to_a_service_and_a_project(): void
    {
        $project = $this->project();
        $post = Post::create(['title' => 'Laravel CRM for Agencies', 'excerpt' => 'How a CRM helps.', 'body' => '<p>Text.</p>', 'is_published' => true, 'published_at' => now()->subDay()]);

        $this->get(route('post', $post))->assertOk()->assertSee('Related Service')->assertSee(route('services').'#custom-crm', false)->assertSee('Related Project')->assertSee($project->url, false);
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

    public function test_every_service_and_step_has_its_picture(): void
    {
        $pictures = collect(config('offer.services'))->pluck(0)->push(config('offer.rescue')[0])->concat(collect(config('offer.steps'))->flatMap(fn ($step) => [$step[2], $step[3]]));
        $pictures->each(fn ($src) => $this->assertFileExists(public_path("images/{$src}.webp")));
        collect(config('offer.reading'))->each(fn ($to) => $this->assertArrayHasKey($to[0], config('offer.services')));
        $this->assertSame(array_keys(config('blog.topics')), array_values(array_intersect(array_keys(config('blog.topics')), array_keys(config('offer.reading')))));
    }
}
