<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Support\Stats;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        return $this->board($request);
    }

    public function create(Request $request)
    {
        return $this->board($request);
    }

    public function edit(Request $request, Project $project)
    {
        return $this->board($request, $project);
    }

    /** The list, the numbers and the form are one page. Without a project the form is empty. */
    private function board(Request $request, ?Project $project = null)
    {
        $all = Project::orderBy('sort_order')->latest('id')->get();
        $month = now()->startOfMonth();
        $views = Stats::projectViews();

        $list = $all
            ->when($request->query('category'), fn ($rows, $key) => $rows->where('category', $key))
            ->when($request->query('state'), fn ($rows, $key) => match ($key) {
                'published' => $rows->where('is_active', true),
                'draft' => $rows->where('is_active', false),
                'featured' => $rows->where('is_featured', true),
                default => $rows,
            })->values();
        $page = max(1, min((int) $request->query('page', 1), (int) ceil($list->count() / 5) ?: 1));

        return view('admin.projects.index', [
            'project' => $project,
            'all' => $all,
            'projects' => (new LengthAwarePaginator($list->forPage($page, 5)->values(), $list->count(), 5, $page, ['path' => route('admin.projects.index')]))
                ->appends($request->only('category', 'state')),
            'views' => $views,
            'week' => Stats::views('project'),
            'fresh' => [$all->where('created_at', '>=', $month)->count(), $all->where('is_active', true)->where('created_at', '>=', $month)->count()],
        ]);
    }

    /** The new order after rows were dragged. Rows that are not on the page keep their place. */
    public function order(Request $request)
    {
        $ids = $request->validate(['ids' => 'required|array', 'ids.*' => 'integer|distinct|exists:projects,id'])['ids'];
        $order = Project::orderBy('sort_order')->latest('id')->pluck('id');
        $places = $order->filter(fn ($id) => in_array($id, $ids))->keys();
        $places->each(fn ($place, $i) => $order[$place] = (int) $ids[$i]);

        DB::transaction(fn () => $order->each(fn ($id, $i) => Project::whereKey($id)->update(['sort_order' => $i + 1])));

        return response()->json(['ok' => true]);
    }

    public function toggleFeatured(Project $project)
    {
        $project->update(['is_featured' => ! $project->is_featured]);

        return response()->json(['is_active' => $project->is_featured]);
    }

    /** A hidden copy with the same texts. Pictures are not copied, each project keeps its own. */
    public function copy(Project $project)
    {
        $copy = $project->replicate(['slug', 'image', 'logo', 'gallery']);
        $copy->fill(['title' => Str::limit($project->title, 190, '').' copy', 'is_active' => false, 'is_featured' => false, 'sort_order' => Project::max('sort_order') + 1])->save();

        return redirect()->route('admin.projects.edit', $copy)->with('success', 'The copy is ready. It is hidden until you publish it.');
    }

    /** Copies the projects the public page starts with, so they can be edited here. */
    public function starters()
    {
        $count = Project::saveStarters();

        return redirect()->route('admin.projects.index')
            ->with('success', $count ? "{$count} projects are ready to edit!" : 'You already have projects, so nothing was copied.');
    }

    public function store(Request $request)
    {
        // The public page shows the starter projects only while this table is
        // empty. Keep them when the first own project arrives.
        $data = DB::transaction(function () use ($request) {
            Project::saveStarters();

            return $this->read($request);
        });
        Project::create($data);

        return redirect()->route('admin.projects.index')
            ->with('success', "Project \"{$data['title']}\" created successfully!");
    }

    public function update(Request $request, Project $project)
    {
        $before = $project->files();
        $project->update($this->read($request, $project));
        // Files that were replaced or taken out are not needed any more.
        Storage::disk('public')->delete(array_diff($before, $project->files()));

        return redirect()->route('admin.projects.index')
            ->with('success', "Project \"{$project->title}\" updated successfully!");
    }

    public function destroy(Project $project)
    {
        Storage::disk('public')->delete($project->files());
        $title = $project->title;
        $project->delete();
        return redirect()->route('admin.projects.index')
            ->with('success', "Project \"{$title}\" deleted successfully!");
    }

    public function toggleActive(Project $project)
    {
        $project->update(['is_active' => !$project->is_active]);
        return response()->json(['is_active' => $project->is_active]);
    }

    /**
     * Delete several projects at once from the index checkboxes.
     */
    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'integer|exists:projects,id',
        ], [
            'ids.required' => 'Select at least one project to delete.',
        ]);

        $projects = Project::whereIn('id', $data['ids'])->get();

        foreach ($projects as $project) {
            // Don't orphan the uploaded images.
            Storage::disk('public')->delete($project->files());
            $project->delete();
        }

        $count = $projects->count();

        return redirect()->route('admin.projects.index')
            ->with('success', $count . ' ' . Str::plural('project', $count) . ' deleted successfully!');
    }

    /** Checks the form and turns it into what the table keeps. */
    private function read(Request $request, ?Project $project = null): array
    {
        $data = $request->validate([
            'title'           => 'required|string|max:200',
            'slug'            => ['nullable', 'string', 'max:190', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/', Rule::unique('projects')->ignore($project)],
            'tagline'         => 'nullable|string|max:120',
            'description'     => 'required|string',
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'logo'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
            'tech_stack'      => 'nullable|string',
            'features'        => 'nullable|string|max:300',
            'role'            => 'nullable|string|max:60',
            'platform'        => 'nullable|string|max:60',
            'focus'           => 'nullable|string|max:60',
            'live_url'        => 'nullable|url:http,https|max:500',
            'github_url'      => 'nullable|url:http,https|max:500',
            'category'        => ['required', Rule::in(array_keys(config('projects.types')))],
            'is_featured'     => 'nullable|boolean',
            'sort_order'      => 'nullable|integer|min:0',
            'is_active'       => 'nullable|boolean',
            'story'           => 'nullable|array',
            'story.*'         => 'nullable|string|max:5000',
            'story.also_url'  => 'nullable|url:http,https|max:255',
            'shots'           => 'nullable|array|max:8',
            'shots.*'         => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery'         => 'nullable|array',
            'gallery.*.title' => 'nullable|string|max:60',
        ], ['slug.regex' => 'Use small letters, numbers and single dashes, for example my-project.']);

        // An empty address is made from the title.
        if (blank($data['slug'] ?? null)) {
            unset($data['slug']);
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active']   = $request->input('go') !== 'draft' && $request->boolean('is_active', true);
        $data['sort_order']  = $data['sort_order'] ?? $project->sort_order ?? Project::max('sort_order') + 1;
        $data['tech_stack']  = $this->parseList($request->tech_stack);
        $data['features']    = $this->parseList($request->features);
        $data['story']       = $this->parseStory($data['story'] ?? []);

        // Without a new file the old one stays.
        foreach (['image' => 'projects', 'logo' => 'projects/logos'] as $name => $folder) {
            unset($data[$name]);
            if ($request->hasFile($name)) {
                $data[$name] = $request->file($name)->store($folder, 'public');
            }
        }

        // Screenshots: kept ones with their titles, then the new ones.
        $data['gallery'] = collect($project?->gallery ?? [])
            ->reject(fn ($shot, $i) => $request->boolean("gallery.{$i}.remove"))
            ->map(fn ($shot, $i) => ['image' => $shot['image'], 'title' => $request->input("gallery.{$i}.title", $shot['title'] ?? '') ?? ''])
            ->concat(collect($request->file('shots', []))->map(fn ($file) => [
                'image' => $file->store('projects/screens', 'public'),
                'title' => Str::headline(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)),
            ]))
            ->values()->all();
        unset($data['shots']);

        return $data;
    }

    private function parseList(?string $input): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $input ?? ''))));
    }

    /** Parts that are lists have one entry per line: "Title | text". */
    private function parseStory(array $input): ?array
    {
        $story = [];

        foreach (Project::STORY_TEXTS as $key) {
            $story[$key] = trim($input[$key] ?? '');
        }

        foreach (Project::STORY_LISTS as $key) {
            $story[$key] = Str::of($input[$key] ?? '')->split('/\R/')
                ->map(fn ($line) => array_pad(array_map('trim', explode('|', $line, 2)), 2, ''))
                ->filter(fn ($pair) => $pair[0] !== '')
                ->map(fn ($pair) => ['title' => $pair[0], 'text' => $pair[1]])
                ->values()->all();
        }

        return array_filter($story) ?: null;
    }
}
