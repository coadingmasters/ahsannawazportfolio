<?php

namespace Tests\Feature;

use App\Models\SkillGroup;
use App\Models\SkillItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSkillsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function send(array $more = [])
    {
        return $this->post('/admin/skills', $more + ['name' => 'Test Skill', 'skill_group_id' => SkillGroup::value('id'), 'icon' => 'db', 'is_active' => 1]);
    }

    public function test_the_page_starts_with_the_skills_it_had(): void
    {
        $this->get('/skills')->assertOk()->assertSeeInOrder(['Laravel', 'REST APIs', 'Backend<br>', 'Multi-Tenant SaaS', 'Technical SEO'], false);
        $this->assertSame([8, 18, [10, 8]], [SkillGroup::count(), SkillItem::whereNotNull('strip_order')->count(), SkillItem::strip()->map->count()->all()]);
        $this->assertSame([['CRM', 'and SaaS'], ['APIs and', 'Integrations'], ['Frontend']], SkillGroup::whereIn('name', ['CRM and SaaS', 'APIs and Integrations', 'Frontend'])->orderBy('sort_order')->get()->map->lines->sortBy(fn ($l) => ['CRM' => 0, 'APIs and' => 1, 'Frontend' => 2][$l[0]])->values()->all());
        $this->get('/admin/skills')->assertRedirect();
        $this->post('/admin/skills/order/strip', ['ids' => [1]])->assertRedirect('/admin/login');
    }

    public function test_a_skill_goes_live_and_can_be_hidden_and_deleted(): void
    {
        Storage::fake('public');
        $this->actingAs(User::firstOrFail());
        $svg = fn (string $in) => UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 9 9">'.$in.'</svg>');

        foreach (['<script>alert(1)</script>', '<path onload="x()"/>', '<a href="javascript:x()"/>', '<image href="https://example.com/x.png"/>'] as $bad) {
            $this->send(['logo' => $svg($bad)])->assertSessionHasErrors('logo');
        }
        $this->send(['logo' => $svg('<defs><path id="a" d="M0 0h9"/></defs><use href="#a"/>'), 'level' => 'expert', 'years' => 3, 'description' => 'Short words', 'is_featured' => 1, 'on_strip' => 1])->assertSessionHasNoErrors();
        $skill = SkillItem::latest('id')->first();
        Storage::disk('public')->assertExists($skill->logo);
        $this->assertSame(19, $skill->strip_order);
        $this->get('/skills')->assertSee(['Test Skill', 'Expert, 3 years', 'Short words', $skill->logo]);
        $this->getJson('/admin/search?q=Test+Sk')->assertJsonFragment(['kind' => 'Skill']);
        $this->get("/admin/skills/{$skill->id}/edit")->assertOk()->assertSee('Short words');

        $this->put("/admin/skills/{$skill->id}", ['name' => 'Test Skill', 'skill_group_id' => $skill->skill_group_id, 'is_active' => 0])->assertSessionHasNoErrors();
        $this->get('/skills')->assertDontSee('Test Skill');
        $this->delete("/admin/skills/{$skill->id}");
        Storage::disk('public')->assertMissing($skill->logo);
    }

    public function test_cards_can_be_added_sorted_hidden_and_deleted(): void
    {
        $this->actingAs(User::firstOrFail());
        $this->get('/admin/skills/groups/create')->assertOk();
        $this->post('/admin/skills/groups', ['name' => 'My New Card', 'picture' => 'nodes', 'contact' => 'api', 'is_active' => 1])->assertSessionHasNoErrors();
        $group = SkillGroup::latest('id')->first();
        $this->get('/skills')->assertDontSee('New Card');   // empty cards are not shown
        $this->send(['skill_group_id' => $group->id]);
        $this->get('/skills')->assertSee(['New Card', 'Test Skill']);

        $ids = SkillGroup::orderBy('sort_order')->pluck('id')->reverse()->values()->all();
        $this->postJson('/admin/skills/order/groups', ['ids' => $ids])->assertOk();
        $this->assertSame($group->id, SkillGroup::shown()->first()->id);
        $this->postJson('/admin/skills/order/users', ['ids' => $ids])->assertNotFound();

        $this->postJson("/admin/skills/groups/{$group->id}/toggle")->assertJson(['is_active' => false]);
        $this->get('/skills')->assertDontSee('Test Skill');
        $this->get("/admin/skills/groups/{$group->id}/edit")->assertOk();
        $this->delete("/admin/skills/groups/{$group->id}");
        $this->assertSame([8, 0], [SkillGroup::count(), SkillItem::where('name', 'Test Skill')->count()]);

        SkillGroup::query()->update(['is_active' => false]);
        $this->get('/skills')->assertOk()->assertDontSee('class="keysr', false)->assertDontSee('Core Expertise');
        $this->get('/sitemap.xml')->assertOk();
    }
}
