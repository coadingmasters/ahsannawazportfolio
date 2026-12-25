<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SkillGroup;
use App\Models\SkillItem;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** The skills page: cards (groups), their skills and the logo strip. All on one page with the form at the side. */
class SkillController extends Controller
{
    public function index()
    {
        return $this->board();
    }

    public function create()
    {
        return $this->board();
    }

    public function edit(SkillItem $skill)
    {
        return $this->board($skill);
    }

    public function createGroup()
    {
        return $this->board(form: 'group');
    }

    public function editGroup(SkillGroup $group)
    {
        return $this->board(group: $group, form: 'group');
    }

    private function board(?SkillItem $skill = null, ?SkillGroup $group = null, string $form = 'skill')
    {
        $groups = SkillGroup::with('items')->orderBy('sort_order')->orderBy('id')->get();
        $skills = $groups->flatMap->items;

        return view('admin.skills.index', [
            'skill' => $skill,
            'group' => $group,
            'form' => $form,
            'groups' => $groups,
            'skills' => $skills,
            'shown' => $groups->where('is_active', true)->flatMap->items->where('is_active', true),
            'strip' => $skills->whereNotNull('strip_order')->sortBy([['strip_order', 'asc'], ['id', 'asc']])->values(),
        ]);
    }

    public function store(Request $request)
    {
        $skill = SkillItem::create($this->read($request));

        return redirect()->route('admin.skills.edit', $skill)->with('success', "Skill \"{$skill->name}\" is saved".($skill->is_active && $skill->group->is_active ? ' and on the website.' : '.'));
    }

    public function update(Request $request, SkillItem $skill)
    {
        $old = $skill->logo;
        $skill->update($this->read($request, $skill));
        if ($old && $old !== $skill->logo) {
            Storage::disk('public')->delete($old);
        }

        return redirect()->route('admin.skills.edit', $skill)->with('success', "Skill \"{$skill->name}\" is saved.");
    }

    public function destroy(SkillItem $skill)
    {
        $skill->delete();

        return redirect()->route('admin.skills.index')->with('success', "Skill \"{$skill->name}\" is deleted.");
    }

    public function storeGroup(Request $request)
    {
        $group = SkillGroup::create($this->readGroup($request) + ['sort_order' => SkillGroup::max('sort_order') + 1]);

        return redirect()->route('admin.skills.create', ['group' => $group->id])->with('success', "Category \"{$group->name}\" is ready. Add its first skill now, a card without skills is not shown.");
    }

    public function updateGroup(Request $request, SkillGroup $group)
    {
        $group->update($this->readGroup($request));

        return redirect()->route('admin.skills.groups.edit', $group)->with('success', "Category \"{$group->name}\" is saved.");
    }

    public function destroyGroup(SkillGroup $group)
    {
        // One by one, so their uploaded logos go too.
        DB::transaction(function () use ($group) {
            $group->items->each->delete();
            $group->delete();
        });

        return redirect()->route('admin.skills.index')->with('success', "Category \"{$group->name}\" is deleted.");
    }

    public function toggleGroup(SkillGroup $group)
    {
        $group->update(['is_active' => ! $group->is_active]);

        return response()->json(['is_active' => $group->is_active]);
    }

    /** The new order after dragging: cards, skills on a card, or the logo strip. */
    public function order(Request $request, string $what)
    {
        [$table, $column] = ['groups' => ['skill_groups', 'sort_order'], 'items' => ['skill_items', 'sort_order'], 'strip' => ['skill_items', 'strip_order']][$what];
        $ids = $request->validate(['ids' => 'required|array', 'ids.*' => "integer|distinct|exists:{$table},id"])['ids'];

        DB::transaction(function () use ($ids, $table, $column) {
            foreach ($ids as $i => $id) {
                DB::table($table)->where('id', $id)->update([$column => $i + 1, 'updated_at' => now()]);
            }
        });

        return response()->json(['ok' => true]);
    }

    private function read(Request $request, ?SkillItem $skill = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:60',
            'skill_group_id' => 'required|integer|exists:skill_groups,id',
            'icon' => ['nullable', Rule::in(array_keys(config('skills.icons')))],
            'logo' => ['nullable', 'file', 'extensions:png,svg,webp,jpg,jpeg', 'mimes:png,svg,webp,jpg,jpeg', 'max:1024', $this->safeSvg(...)],
            'level' => ['nullable', Rule::in(array_keys(config('skills.levels')))],
            'years' => 'nullable|integer|min:0|max:60',
            'description' => 'nullable|string|max:160',
        ]);

        $data['icon'] ??= $skill?->icon ?? 'badge';
        $data['level'] ??= null;
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        // A new skill, or one that moved to another card, goes to the end.
        if ((int) $data['skill_group_id'] !== $skill?->skill_group_id) {
            $data['sort_order'] = SkillItem::where('skill_group_id', $data['skill_group_id'])->max('sort_order') + 1;
        }
        $data['strip_order'] = $request->boolean('on_strip') ? $skill?->strip_order ?? SkillItem::max('strip_order') + 1 : null;

        unset($data['logo']);
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('skills', 'public');
        } elseif ($request->boolean('no_logo')) {
            $data['logo'] = null;
        }

        return $data;
    }

    /** An SVG can carry scripts. Only plain drawings are kept. */
    private function safeSvg(string $name, mixed $file, \Closure $fail): void
    {
        if ($file instanceof UploadedFile && str_contains((string) $file->getMimeType(), 'svg')
            && preg_match('/<\s*(script|foreignObject|iframe|embed|object|animate|set|!DOCTYPE|!ENTITY|\?xml-stylesheet)|\bon\w+\s*=|(javascript|data)\s*:|href\s*=\s*["\']?\s*[^#"\'\s]/i', $file->get())) {
            $fail('This SVG has parts that are not a plain drawing. Please use a PNG or another SVG.');
        }
    }

    private function readGroup(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:60',
            'picture' => ['required', Rule::in(array_keys(config('skills.pictures')))],
            'contact' => ['required', Rule::in(array_keys(config('skills.contacts')))],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}
