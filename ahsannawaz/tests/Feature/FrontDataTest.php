<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\SkillItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** What is added in the admin area stands on every page, not only on its own one. */
class FrontDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Project::query()->delete();
    }

    public function test_the_pages_start_with_the_known_projects(): void
    {
        $this->assertSame(['Harboify', 'PargoAds', 'Lootism', 'PurrQuery'], Project::front()->pluck('title')->all());
        foreach (['/', '/about', '/services', '/skills'] as $page) {
            $this->get($page)->assertOk()->assertSeeInOrder(['Harboify', 'PargoAds', 'Lootism', 'PurrQuery'])->assertSee(route('project', 'harboify'));
        }
    }

    public function test_a_project_with_a_star_shows_on_all_pages(): void
    {
        Project::saveStarters();
        $project = Project::create(['title' => 'My Newest Work', 'description' => 'Text', 'category' => 'api', 'tagline' => 'A line of its own', 'features' => ['Bookings'], 'tech_stack' => ['Rust'], 'is_featured' => true, 'is_active' => true, 'sort_order' => 0]);

        foreach (['/', '/about', '/services', '/skills', '/projects', '/process'] as $page) {
            $this->get($page)->assertOk()->assertSee(['My Newest Work', 'A line of its own', $project->url]);
        }
        // The circle on the homepage holds all of them, with the problem and the solution of each one.
        $home = $this->get('/')->assertSee(['Bookings', 'Rust', '<b>PurrQuery', '6 real projects'], false)->assertSee(Project::firstWhere('title', 'Harboify')->tell('problem_text'))->getContent();
        $this->assertSame(Project::count(), substr_count($home, 'class="rp-card"'));

        $project->update(['is_active' => false]);
        $this->get('/')->assertDontSee('My Newest Work')->assertSee('PurrQuery');

        Project::query()->update(['is_active' => false]);
        foreach (['/', '/about', '/services', '/skills', '/projects', '/process'] as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_starred_skills_show_on_the_home_and_about_page(): void
    {
        SkillItem::query()->update(['is_featured' => false]);
        SkillItem::where('name', 'Mautic')->update(['is_featured' => true]);
        $this->get('/')->assertOk()->assertSee('<b>Mautic</b>', false);
        $this->get('/about')->assertOk()->assertSee('Mautic');
        SkillItem::query()->update(['is_active' => false]);
        $this->get('/')->assertOk()->assertDontSee('My Tech Stack');
        $this->get('/about')->assertOk();
        $this->get('/skills')->assertOk();
    }
}
