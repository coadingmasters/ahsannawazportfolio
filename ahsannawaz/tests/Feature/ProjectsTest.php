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

        // The problem and the solution show as soon as one of their fields is filled in.
        $this->put("/admin/projects/{$project->id}", ['title' => 'Test Desk', 'description' => 'Text', 'category' => 'crm', 'is_active' => 1, 'story' => ['problem_text' => 'Only the problem.', 'solution_text' => 'Only the solution.', 'steps' => 'First step | Do it.']]);
        $this->get('/projects/test-desk')->assertOk()->assertSee('Only the problem.')->assertSee('Only the solution.')->assertSee('First step');
        $project->refresh();

        // Hidden projects have no page; deleted ones leave no files behind.
        $project->update(['is_active' => false]);
        $this->get('/projects/test-desk')->assertNotFound();
        $files = $project->files();
        $this->assertCount(2, $files);
        $this->delete("/admin/projects/{$project->id}")->assertRedirect();
        Storage::disk('public')->assertMissing($files);
    }

    public function test_the_stories_of_gharro_and_harboify_fill_only_what_the_owner_did_not_write(): void
    {
        Storage::fake('local');
        $first = json_decode(file_get_contents(database_path('stories/before-2026-12-30.json')), true);
        $gharro = Project::create(['story' => null, 'tagline' => 'My own line'] + $first['Gharro.com']);
        $harboify = Project::create(['story' => ['problem_title' => 'My own problem.'] + $first['Harboify']['story']] + $first['Harboify']);
        $before = [$gharro->fresh()->toArray(), $harboify->fresh()->toArray()];

        $change = require database_path('migrations/2026_12_30_000003_tell_the_stories_of_gharro_and_harboify.php');
        $change->up();

        $this->assertSame('My own line', $gharro->fresh()->tagline);
        $this->assertSame('My own problem.', $harboify->fresh()->tell('problem_title'));
        $this->get('/projects/gharro-com')->assertOk()->assertSee('Chaudhry Muhammad Ahsan, CEO of Gharro.com')->assertSee('Wanted Requests with Map')->assertSee('images/screens/g-wanted-1200.webp', false);
        $this->get('/projects/harboify')->assertOk()->assertSee('Verify the List')->assertSee('planned for January 2027')->assertDontSee('Follow-Up Forgotten')->assertSee('images/screens/h-dash-1200.webp', false);

        // The form of the admin area shows every part, so saving it loses nothing.
        $form = $this->actingAs(User::query()->firstOrFail())->get("/admin/projects/{$gharro->id}/edit")->assertOk();
        foreach ([...Project::STORY_TEXTS, ...Project::STORY_LISTS] as $key) {
            $form->assertSee("story[{$key}]", false);
        }

        $change->down();
        $this->assertSame($before, [$gharro->fresh()->toArray(), $harboify->fresh()->toArray()]);
    }

    public function test_the_old_story_texts_are_replaced_and_saved_first(): void
    {
        Storage::fake('local');
        $old = ['overview' => 'Old overview.', 'problem_title' => 'Old problem', 'problems' => [['title' => 'Old', 'text' => 'Old']], 'solution_text' => 'Old solution', 'steps' => [['title' => 'Only step', 'text' => 'Old']],
            'intro' => 'My own intro.', 'parts' => [['title' => 'Lead Import and Lists', 'text' => 'CSV import']]];
        $harboify = Project::create(['title' => 'Harboify', 'role' => 'Lead Developer', 'description' => 'My own description.', 'features' => ['Mine'], 'tech_stack' => ['laravel', 'PHP'], 'category' => 'crm', 'story' => $old]);
        $other = Project::create(['title' => 'Something else', 'description' => 'Text', 'category' => 'crm', 'story' => $old]);
        $before = [$harboify->fresh()->toArray(), $other->fresh()->toArray()];

        $change = require database_path('migrations/2026_12_30_000004_replace_the_old_story_texts_of_gharro_and_harboify.php');
        $change->up();

        $now = $harboify->fresh();
        $this->assertSame(['Lead Developer', 'My own description.', ['Mine'], 'My own intro.'], [$now->role, $now->description, $now->features, $now->tell('intro')]);
        $this->assertSame(['laravel', 'PHP', 'MySQL', 'Redis', 'REST APIs'], $now->tech_stack);
        $this->assertCount(5, $now->story['steps']);
        $this->get('/projects/harboify')->assertOk()->assertSee('Verify the List')->assertSee('A sample website for prospects who have none')->assertDontSee('Old overview.')->assertDontSee('Only step');
        $this->assertSame($before[1], $other->fresh()->toArray());

        $change->down();
        $this->assertSame($before, [$harboify->fresh()->toArray(), $other->fresh()->toArray()]);
    }

    public function test_the_empty_parts_of_pargoads_are_filled_and_the_written_ones_stay(): void
    {
        $pargo = Project::create(['title' => 'PargoAds', 'description' => 'My own description.', 'category' => 'email', 'story' => ['overview' => 'My own overview.', 'intro' => 'My own intro.', 'parts' => []]]);
        $before = $pargo->fresh()->story;

        $change = require database_path('migrations/2026_12_30_000005_fill_the_empty_parts_of_pargoads.php');
        $change->up();

        $now = $pargo->fresh();
        $this->assertSame(['My own overview.', 'My own intro.', 'My own description.'], [$now->tell('overview'), $now->tell('intro'), $now->description]);
        $this->get('/projects/pargoads')->assertOk()->assertSee('Security Center')->assertSee('Failed logins are flagged');

        $change->down();
        $this->assertSame(array_filter($before), $pargo->fresh()->story);
    }

    public function test_the_script_has_no_address_patterns_that_look_like_links(): void
    {
        // Google reported https://…/* and https://…/admin* as pages, read out of the preload rules.
        $this->assertDoesNotMatchRegularExpression('~[\'"`]/[a-z/]*\*[\'"`]~', file_get_contents(public_path('js/premium.js')));
        $this->get('/about')->assertOk()->assertSee('Who You Will Work With')->assertSee('Arid Agriculture University Rawalpindi');
    }

    public function test_the_charity_project_gets_a_page_and_only_laravel_charity_is_hidden(): void
    {
        Storage::fake('public')->put('projects/uk.jpg', 'x');
        $row = ['description' => 'Old text.', 'category' => 'content', 'role' => 'Developer', 'tech_stack' => ['Laravel', 'PHP']];
        $uk = Project::create(['title' => 'Naeem Foundation (UK)', 'image' => 'projects/uk.jpg'] + $row);
        $canada = Project::create(['title' => 'Naeem Foundation (Canada)'] + $row);
        $charity = Project::create(['title' => 'Laravel Charity'] + $row);
        $before = [$uk->fresh()->toArray(), $canada->fresh()->toArray()];

        $change = require database_path('migrations/2026_12_30_000006_one_page_for_naeem_foundation.php');
        $change->up();

        $this->get('/projects/naeem-foundation')->assertOk()->assertSee('One Donation System for Two Countries')->assertSee('href="https://naeemfoundation.ca"', false)
            ->assertSee('href="https://naeemfoundation.co.uk"', false)->assertSee('images/screens/n-zakat-1200.webp', false)->assertDontSee('Old text.');
        $this->assertSame('projects/naeem-foundation-cover.jpg', Project::firstWhere('slug', 'naeem-foundation')->image);
        $this->get('/projects/laravel-charity')->assertRedirect(route('project', 'naeem-foundation'))->assertStatus(301);
        foreach (['naeem-foundation-uk', 'naeem-foundation-canada'] as $stays) {
            $this->get("/projects/{$stays}")->assertOk()->assertSee('Old text.');
        }
        $this->get('/sitemap.xml')->assertSee('/projects/naeem-foundation<', false)->assertSee('/projects/naeem-foundation-uk<', false)->assertDontSee('laravel-charity');
        $this->assertSame($before, [$uk->fresh()->toArray(), $canada->fresh()->toArray()]);

        $change->down();
        $this->assertSame([3, true], [Project::count(), $charity->fresh()->is_active]);
        Storage::disk('public')->assertMissing('projects/naeem-foundation-cover.jpg')->assertExists('projects/uk.jpg');
    }

    public function test_pargoads_and_purrquery_get_their_story_and_the_old_one_is_saved_first(): void
    {
        Storage::fake('local');
        $pargo = Project::create(['title' => 'PargoAds', 'role' => 'Lead Developer', 'description' => 'My own description.', 'category' => 'email', 'story' => ['overview' => 'Old overview.', 'gallery_text' => 'My screens.']]);
        $purr = Project::create(['title' => 'PurrQuery', 'description' => 'My own description.', 'category' => 'content', 'story' => ['overview' => 'Old overview.']]);
        $before = [$pargo->fresh()->toArray(), $purr->fresh()->toArray()];

        $change = require database_path('migrations/2026_12_30_000007_tell_the_stories_of_pargoads_and_purrquery.php');
        $change->up();

        $now = $pargo->fresh();
        $this->assertSame(['Lead Developer', 'My own description.', 'My screens.'], [$now->role, $now->description, $now->tell('gallery_text')]);
        $this->get('/projects/pargoads')->assertOk()->assertSee('PARGO Digital')->assertSee('Muhammad Rizwan')->assertSee('Too Many Places for One Email.')->assertDontSee('Old overview.');
        $this->get('/projects/purrquery')->assertOk()->assertSee('My Own Website for Cat Lovers')->assertSee('images/screens/c-deals-1200.webp', false)->assertDontSee('Old overview.');

        $change->down();
        $this->assertSame($before, [$pargo->fresh()->toArray(), $purr->fresh()->toArray()]);
    }

    public function test_lootism_gets_its_story_and_the_old_one_is_saved_first(): void
    {
        Storage::fake('local');
        $loot = Project::create(['title' => 'Lootism', 'description' => 'My own description.', 'category' => 'data', 'story' => ['overview' => 'Old overview.'],
            'gallery' => [['image' => 'projects/screens/a.png', 'title' => 'Screencapture Lootism Stores Hottopic 2026'], ['image' => 'projects/screens/b.png', 'title' => 'My own title']]]);
        $before = $loot->fresh()->toArray();

        $change = require database_path('migrations/2026_12_30_000009_tell_the_story_of_lootism.php');
        $change->up();
        $this->get('/projects/lootism')->assertOk()->assertSee('about 7.3 million deals')->assertSee('Remove Expired')->assertDontSee('Old overview.');
        $this->assertSame('My own description.', $loot->fresh()->description);
        $this->assertEquals([['image' => 'projects/screens/a.png', 'title' => 'Store Page'], ['image' => 'projects/screens/b.png', 'title' => 'My own title']], $loot->fresh()->gallery);

        $change->down();
        $this->assertSame($before, $loot->fresh()->toArray());
    }

    public function test_the_two_countries_of_naeem_foundation_get_a_story_and_real_screens_of_their_own(): void
    {
        Storage::fake('local');
        $row = ['description' => 'My own description.', 'category' => 'content', 'story' => ['overview' => 'Old overview.']];
        $uk = Project::create(['title' => 'Naeem Foundation (UK)'] + $row);
        $canada = Project::create(['title' => 'Naeem Foundation (Canada)'] + $row);
        $before = [$uk->fresh()->toArray(), $canada->fresh()->toArray()];

        $change = require database_path('migrations/2026_12_31_000001_stories_for_naeem_uk_and_canada.php');
        $change->up();
        $this->get('/projects/naeem-foundation-uk')->assertOk()->assertSee('data-t="aeem Foundation"', false)->assertSee('data-t="(UK)"', false)->assertSee('Confirm Gift Aid')->assertSee('images/screens/uk-centre-1200.webp', false)->assertDontSee('images/screens/ca-', false)->assertDontSee('Old overview.');
        $this->get('/projects/naeem-foundation-canada')->assertOk()->assertSee('Food Assistance Program')->assertSee('images/screens/ca-food-1200.webp', false)->assertDontSee('images/screens/uk-', false)->assertDontSee('Old overview.');
        $this->assertSame('My own description.', $uk->fresh()->description);

        $change->down();
        $this->assertSame($before, [$uk->fresh()->toArray(), $canada->fresh()->toArray()]);
    }

    public function test_laravel_course_becomes_dollar_bull_with_a_real_picture_and_the_old_address_leads_there(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        Storage::disk('public')->put('projects/old.jpg', 'x');
        $course = Project::create(['title' => 'Laravel Course', 'description' => 'Old text.', 'category' => 'content', 'tech_stack' => ['Laravel', 'PHP'], 'image' => 'projects/old.jpg', 'story' => ['overview' => 'Old overview.']]);
        $before = $course->fresh()->toArray();

        $change = require database_path('migrations/2026_12_31_000002_laravel_course_is_dollar_bull.php');
        $change->up();
        $this->get('/projects/dollar-bull-university')->assertOk()->assertSee('Make Copying Hard, and Easy to Trace.')->assertSee('images/screens/d-player-1200.webp', false)
            ->assertSee('storage/projects/dollar-bull-cover.webp', false)->assertDontSee('Old overview.');
        $this->get('/projects/laravel-course')->assertStatus(301)->assertRedirect(route('project', 'dollar-bull-university'));
        $this->get('/sitemap.xml')->assertSee('/projects/dollar-bull-university<', false)->assertDontSee('/projects/laravel-course<', false);
        $this->assertSame(['Laravel', 'PHP', 'Agora', 'Pusher'], $course->fresh()->tech_stack);
        Storage::disk('public')->assertExists('projects/old.jpg');

        $change->down();
        $this->assertSame($before, $course->fresh()->toArray());
    }

    public function test_laravel_is_added_to_the_tech_list_of_purrquery(): void
    {
        $purr = Project::create(['title' => 'PurrQuery', 'description' => 'Text', 'category' => 'content', 'tech_stack' => ['PHP', 'MySQL']]);
        $change = require database_path('migrations/2026_12_30_000008_purrquery_is_built_with_laravel.php');

        $change->up();
        $change->up();
        $this->assertSame(['Laravel', 'PHP', 'MySQL'], $purr->fresh()->tech_stack);
        $this->get('/projects/purrquery')->assertOk()->assertSee('Laravel and PHP');

        $change->down();
        $this->assertSame(['PHP', 'MySQL'], $purr->fresh()->tech_stack);
    }

    public function test_the_project_cards_on_the_other_pages_open_the_case_studies(): void
    {
        foreach (['/', '/about', '/services', '/skills'] as $page) {
            foreach (['harboify', 'pargoads', 'lootism', 'purrquery'] as $slug) {
                $this->get($page)->assertSee('href="'.route('project', $slug).'"', false);
            }
        }
    }

    public function test_projects_can_be_sorted_featured_copied_and_kept_as_a_draft(): void
    {
        $this->actingAs(User::query()->firstOrFail());
        Project::saveStarters();
        [$a, $b, $c] = Project::orderBy('sort_order')->take(3)->get()->all();

        $this->postJson('/admin/projects/order', ['ids' => [$c->id, $a->id, $b->id]])->assertOk();
        $this->assertSame([$c->id, $a->id, $b->id], Project::orderBy('sort_order')->take(3)->pluck('id')->all());

        $was = $a->is_featured;
        $this->postJson("/admin/projects/{$a->id}/featured")->assertOk()->assertJson(['is_active' => ! $was]);

        $this->post("/admin/projects/{$a->id}/copy")->assertRedirect();
        $copy = Project::latest('id')->first();
        $this->assertSame([$a->title.' copy', false], [$copy->title, $copy->is_active]);

        $this->put("/admin/projects/{$a->id}", ['title' => $a->title, 'slug' => 'new-address', 'description' => 'Text', 'category' => 'crm', 'is_active' => 1, 'go' => 'draft'])->assertSessionHasNoErrors();
        $this->assertSame(['new-address', false, 2], [$a->fresh()->slug, $a->fresh()->is_active, $a->fresh()->sort_order]);
        $this->put("/admin/projects/{$b->id}", ['title' => 'B', 'slug' => 'new-address', 'description' => 'Text', 'category' => 'crm'])->assertSessionHasErrors('slug');
        $this->get('/admin/projects?category=crm&state=draft')->assertOk()->assertSee('Draft');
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
