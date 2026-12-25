<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::ordered()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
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
        $data = $this->read($request);

        // The public page shows the starter projects only while this table is
        // empty. Keep them when the first own project arrives.
        Project::saveStarters();
        Project::create($data);

        return redirect()->route('admin.projects.index')
            ->with('success', "Project \"{$data['title']}\" created successfully!");
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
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
            'shots'           => 'nullable|array|max:8',
            'shots.*'         => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'gallery'         => 'nullable|array',
            'gallery.*.title' => 'nullable|string|max:60',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active']   = $request->boolean('is_active', true);
        $data['sort_order']  = $data['sort_order'] ?? 0;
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
