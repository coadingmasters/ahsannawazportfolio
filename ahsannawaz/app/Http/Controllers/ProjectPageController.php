<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProjectPageController extends Controller
{
    public function index(): View
    {
        $projects = Project::showcase();

        return view('projects', [
            'projects' => $projects,
            // The large card at the top, and the moving screens above it.
            'lead' => Project::front(1)->first(),
            'moving' => Project::front(6),
            // Only kinds there is a project of, in the order of the config file.
            'types' => collect(config('projects.types'))->only($projects->pluck('category')->unique()->all()),
        ]);
    }

    public function process(): View
    {
        return view('process', ['projects' => Project::showcase()->take(4)->values()]);
    }

    public function show(string $slug): View|RedirectResponse
    {
        $projects = Project::showcase();
        $project = $projects->firstWhere('slug', $slug);
        if (! $project) {
            // The saved address with a number at the end leads to the clean one.
            // Projects that were put together on one page lead there.
            $project = $projects->first(fn ($p) => $p->getOriginal('slug') === $slug)
                ?? $projects->firstWhere('slug', config("projects.moved.{$slug}", '')) ?? abort(404);

            return redirect()->route('project', $project->slug, 301);
        }
        $others = $projects->where('slug', '!=', $slug);

        return view('project', [
            'project' => $project,
            // The same kind first, then the rest.
            'related' => $others->sortBy(fn ($p) => $p->category === $project->category ? 0 : 1)->take(3)->values(),
        ]);
    }
}
