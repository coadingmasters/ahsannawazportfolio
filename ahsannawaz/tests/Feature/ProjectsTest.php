<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** The Projects page, the case studies and the form that feeds them. */
class ProjectsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Project::query()->delete();
    }

    public function test_an_empty_table_shows_the_starter_projects_and_their_case_studies(): void
    {
        $this->get('/projects')->assertOk()->assertSee('Harboify')->assertSee('PargoAds');

        foreach (Project::showcase() as $project) {
            $this->assertSame(200, $this->get("/projects/{$project->slug}")->status(), $project->title);
            $this->get('/sitemap.xml')->assertSee("/projects/{$project->slug}", false);
        }

        $this->get('/projects/there-is-no-such-project')->assertNotFound();
    }

    public function test_a_project_from_the_admin_area_gets_its_own_page_and_keeps_the_starters(): void
    {
        $this->actingAs(User::query()->firstOrFail());
        $before = Project::showcase()->count();

        $this->post('/admin/projects', [
            'title' => 'Test Desk', 'tagline' => 'Help Desk System', 'description' => 'Tickets in one place.', 'category' => 'crm',
            'tech_stack' => 'Laravel, MySQL', 'features' => 'Tickets, Reports', 'is_active' => 1,
            'image' => UploadedFile::fake()->image('cover.jpg', 1200, 750),
            'shots' => [UploadedFile::fake()->image('ticket-list.png', 1200, 750)],
            'story' => ['problem_title' => 'Tickets got lost.', 'problems' => "Lost mail | Nobody saw it.\nNo owner | Nobody felt responsible."],
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.projects.index'));

        $project = Project::where('slug', 'test-desk')->firstOrFail();
        $this->assertSame($before + 1, Project::count());
        $this->assertCount(2, $project->story['problems']);
        $this->get('/projects')->assertSee('Test Desk')->assertSee('Harboify');
        $this->get('/projects/test-desk')->assertOk()->assertSee('Tickets got lost.')->assertSee('Nobody felt responsible.')->assertSee('Ticket List');

        // Hidden projects have no page; deleted ones leave no files behind.
        $project->update(['is_active' => false]);
        $this->get('/projects/test-desk')->assertNotFound();
        $files = $project->files();
        $this->assertCount(2, $files);
        $this->delete("/admin/projects/{$project->id}")->assertRedirect();
        Storage::disk('public')->assertMissing($files);
    }

    public function test_the_project_cards_on_the_other_pages_open_the_case_studies(): void
    {
        foreach (['/', '/about', '/services', '/skills'] as $page) {
            foreach (['harboify', 'pargoads', 'lootism', 'purrquery'] as $slug) {
                $this->get($page)->assertSee('href="'.route('project', $slug).'"', false);
            }
        }
    }

    public function test_the_form_takes_only_a_known_kind_and_real_links(): void
    {
        $this->actingAs(User::query()->firstOrFail());

        $this->post('/admin/projects', ['title' => 'X', 'description' => 'Y', 'category' => 'nonsense', 'live_url' => 'javascript:alert(1)'])
            ->assertSessionHasErrors(['category', 'live_url']);
        $this->assertSame(0, Project::count());
    }

    public function test_every_page_has_a_title_a_description_and_readable_structured_data(): void
    {
        foreach (['/' => null, '/about' => 'ProfilePage', '/services' => 'FAQPage', '/skills' => 'FAQPage', '/contact' => 'FAQPage', '/faq' => 'FAQPage', '/projects' => 'ItemList', '/projects/harboify' => 'CreativeWork', '/blog' => 'BreadcrumbList'] as $page => $type) {
            $html = $this->get($page)->assertOk()->getContent();
            $this->assertMatchesRegularExpression('/<title>.{20,75}<\/title>/', $html, $page);
            $this->assertMatchesRegularExpression('/name="description" content=".{60,190}"/', $html, $page);
            $this->assertSame(1, preg_match_all('/<h1[\s>]/', $html), $page);

            preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $found);
            $this->assertNotEmpty($found[1], $page);
            foreach ($found[1] as $json) {
                $this->assertSame('https://schema.org', json_decode($json, true)['@context'] ?? null, $page);
            }
            if ($type) {
                $this->assertStringContainsString("\"{$type}\"", implode($found[1]), $page);
            }
        }
    }
}
