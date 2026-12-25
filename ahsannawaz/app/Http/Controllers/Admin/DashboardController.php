<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Testimonial;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    /** Skill levels, weakest first — the order the ordinal colour ramp follows. */
    private const LEVELS = ['good', 'advanced', 'expert'];

    /** Months of history the growth wave covers. */
    private const WINDOW = 12;

    public function index()
    {
        $skills = Skill::all();
        $projects = Project::all();
        $posts = Post::all();
        $testimonials = Testimonial::all();
        $messages = ContactMessage::all();

        $stats = [
            'total_skills' => $skills->count(),
            'active_skills' => $skills->where('is_active', true)->count(),
            'total_projects' => $projects->count(),
            'active_projects' => $projects->where('is_active', true)->count(),
            'featured' => $projects->where('is_featured', true)->count(),
            'total_posts' => $posts->count(),
            'published_posts' => $posts->where('is_published', true)->count(),
            'testimonials' => $testimonials->count(),
            'unread' => $messages->where('is_read', false)->count(),
            'messages' => $messages->count(),
            'avg_percentage' => (int) round($skills->avg('percentage') ?? 0),
        ];

        // ── The growth wave. Three cumulative series over the same months, so
        // the layers stack into one rising shape rather than three unrelated
        // lines. Cumulative rather than per-month because content is added in
        // bursts: a per-month view of the same data is mostly empty gutters.
        // Messages are not a layer of the stream — they are not portfolio
        // content — but they are plotted in the KPI sparkline, so the series is
        // built alongside the others and joins them in the table view. No
        // number on this page should be reachable only by eye.
        $series = [
            'skills' => $this->monthly($skills),
            'projects' => $this->monthly($projects),
            'posts' => $this->monthly($posts),
            'messages' => $this->monthly($messages),
        ];

        // Month labels are shared, so read them off any one series.
        $months = $series['skills']->map(fn ($r) => ['label' => $r['label'], 'full' => $r['full']]);

        // ── Sparkline behind each KPI: that metric's own cumulative run.
        $spark = collect($series)->map(fn ($s) => $s->pluck('cumulative')->all())->all();

        // ── Skills per category, plotted as a radar: count and average
        // proficiency on the same axes, so a category that is broad but shallow
        // is visibly different from one that is narrow and strong.
        $skillsByCategory = $skills->groupBy('category')
            ->map(fn ($group, $category) => [
                'category' => $category,
                'count' => $group->count(),
                'avg' => (int) round($group->avg('percentage')),
            ])
            ->sortByDesc('count')
            ->values();

        // ── Proficiency mix. `level` is an ordered scale, so this is ordinal
        // and gets a single-hue ramp rather than categorical colours.
        $levelMix = collect(self::LEVELS)
            ->map(fn ($level) => [
                'level' => $level,
                'count' => $skills->where('level', $level)->count(),
            ])
            ->filter(fn ($row) => $row['count'] > 0)
            ->values();

        $projectsByCategory = $projects->groupBy('category')
            ->map(fn ($group, $category) => [
                'category' => $category,
                'count' => $group->count(),
                'featured' => $group->where('is_featured', true)->count(),
            ])
            ->sortByDesc('count')
            ->values();

        // ── Strongest skills, for the ranked list of dial pips.
        $topSkills = $skills->sortByDesc('percentage')->take(6)->values();

        // ── One merged feed, so "what changed lately" is a single read rather
        // than three lists to cross-reference.
        $recentActivity = $projects->map(fn ($p) => [
            'kind' => 'project',
            'icon' => '◧',
            'title' => $p->title,
            'meta' => $p->category,
            'at' => $p->created_at,
            'url' => route('admin.projects.edit', $p),
            'flag' => $p->is_featured ? 'Featured' : null,
        ])->concat($posts->map(fn ($p) => [
            'kind' => 'post',
            'icon' => '✎',
            'title' => $p->title,
            'meta' => $p->category,
            'at' => $p->created_at,
            'url' => route('admin.posts.edit', $p),
            'flag' => $p->is_published ? null : 'Draft',
        ]))->concat($testimonials->map(fn ($t) => [
            'kind' => 'testimonial',
            'icon' => '❝',
            'title' => $t->name,
            'meta' => 'testimonial',
            'at' => $t->created_at,
            'url' => route('admin.testimonials.edit', $t),
            'flag' => null,
        ]))
            ->sortByDesc('at')
            ->take(6)
            ->values();

        return view('admin.dashboard', compact(
            'stats',
            'series',
            'months',
            'spark',
            'skillsByCategory',
            'levelMix',
            'projectsByCategory',
            'topSkills',
            'recentActivity'
        ));
    }

    /**
     * Per-month and running totals across the trailing window.
     *
     * The running total starts from everything created *before* the window, so
     * a wave over the last twelve months does not open at zero and imply the
     * portfolio was empty then.
     *
     * @param  Collection<int, \Illuminate\Database\Eloquent\Model>  $items
     * @return Collection<int, array{label: string, full: string, count: int, cumulative: int}>
     */
    private function monthly(Collection $items): Collection
    {
        $start = Carbon::now()->startOfMonth()->subMonths(self::WINDOW - 1);

        // Bucket once by Y-m rather than filtering the set per month. Compared
        // on the formatted string because isSameMonth()'s year handling differs
        // between Carbon versions.
        $buckets = $items->groupBy(fn ($item) => $item->created_at?->format('Y-m') ?? '')
            ->map->count();

        $running = $items->filter(fn ($item) => $item->created_at && $item->created_at->lt($start))->count();

        return collect(range(0, self::WINDOW - 1))->map(function ($offset) use ($start, $buckets, &$running) {
            $month = $start->copy()->addMonths($offset);
            $count = $buckets->get($month->format('Y-m'), 0);
            $running += $count;

            return [
                'label' => $month->format('M'),
                'full' => $month->format('F Y'),
                'count' => $count,
                'cumulative' => $running,
            ];
        });
    }
}
