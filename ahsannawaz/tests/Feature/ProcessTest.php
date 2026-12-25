<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcessTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;   // the first test class prepares the database for all the others

    public function test_the_process_page_shows_the_six_steps_and_tells_search_engines(): void
    {
        $page = $this->get('/process')->assertOk()
            ->assertSeeInOrder(['Understand', 'Plan', 'Design', 'Build', 'Test and Launch', 'Support and Grow'])
            ->assertSee('<link rel="canonical" href="'.route('process').'"', false);

        preg_match('~<script type="application/ld\+json">(.*?)</script>~s', $page->getContent(), $found);
        $graph = collect(json_decode($found[1], true)['@graph']);

        $this->assertCount(6, $graph->firstWhere('@type', 'HowTo')['step']);
        $this->assertCount(3, $graph->firstWhere('@type', 'FAQPage')['mainEntity']);
        $this->assertNotNull($graph->firstWhere('@type', 'BreadcrumbList'));
    }

    public function test_the_projects_on_it_open_their_case_studies(): void
    {
        foreach (Project::showcase()->take(4) as $project) {
            $this->get('/process')->assertSee(route('project', $project->slug));
            $this->get(route('project', $project->slug))->assertOk();
        }
    }

    public function test_every_menu_and_the_sitemap_link_to_it(): void
    {
        $this->assertGreaterThanOrEqual(3, substr_count($this->get('/faq')->getContent(), 'href="'.route('process').'"'));
        $this->get('/sitemap.xml')->assertSee(route('process'));
        $this->get('/sitemap')->assertSee(route('process'));
    }
}
