<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;

class ProjectPageController extends Controller
{
    public function index(): View
    {
        $projects = Project::showcase();
        $featured = $projects->where('is_featured', true);

        return view('projects', [
            'projects' => $projects,
            // The large card at the top, and the moving screens above it.
            'lead' => $featured->first() ?? $projects->first(),
            'moving' => ($featured->count() >= 3 ? $featured : $projects)->take(6)->values(),
            // Only kinds there is a project of, in the order of the config file.
            'types' => collect(config('projects.types'))->only($projects->pluck('category')->unique()->all()),
        ]);
    }

    public function process(): View
    {
        return view('process', ['projects' => Project::showcase()->take(4)->values()]);
    }

    public function show(string $slug): View
    {
        $projects = Project::showcase();
        $project = $projects->firstWhere('slug', $slug) ?? abort(404);
        $others = $projects->where('slug', '!=', $slug);

        return view('project', [
            'project' => $project,
            // The same kind first, then the rest.
            'related' => $others->sortBy(fn ($p) => $p->category === $project->category ? 0 : 1)->take(3)->values(),
        ]);
    }
}
