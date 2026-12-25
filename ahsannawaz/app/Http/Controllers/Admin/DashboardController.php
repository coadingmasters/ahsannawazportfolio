<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Project;
use App\Models\SkillItem;
use App\Support\Health;
use App\Support\Stats;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public const SPANS = ['24' => 'Last 24 Hours', '7' => 'Last 7 Days', '30' => 'Last 30 Days'];

    public function index(Request $request)
    {
        $days = (int) $request->query('days', 7);
        $stats = new Stats(isset(Stats::RANGES[$days]) ? $days : 7);
        $span = isset(self::SPANS[$request->query('chart')]) ? (string) $request->query('chart') : '24';

        return view('admin.dashboard', [
            'days' => $stats->days,
            'span' => $span,
            'cards' => $stats->cards(),
            'traffic' => $stats->traffic($span),
            'online' => $stats->online(),
            'pages' => $stats->pages(),
            'countries' => $stats->countries(),
            'sources' => $stats->sources(),
            'funnel' => $stats->funnel(),
            'blog' => $stats->blog(),
            'since' => Stats::since(),
            'projects' => Project::orderBy('sort_order')->latest('id')->take(5)->get(),
            'projectViews' => $stats->projectViews(),
            'activity' => Stats::activity(),
            'speed' => $stats->speed(),
            'certificate' => Health::certificateDays(),
            'backup' => Health::lastBackup(),
        ]);
    }

    /** The search field on top: projects, articles and messages. */
    public function search(Request $request)
    {
        $word = trim((string) $request->query('q'));

        if (mb_strlen($word) < 2) {
            return response()->json([]);
        }

        $like = '%'.addcslashes($word, '%_\\').'%';
        $find = fn (string $model, array $columns) => $model::where(fn ($query) => collect($columns)->each(fn ($column) => $query->orWhere($column, 'like', $like)))->latest()->take(5)->get();

        return response()->json([
            ...$find(Project::class, ['title', 'tagline', 'description'])->map(fn ($p) => ['kind' => 'Project', 'title' => $p->title, 'url' => route('admin.projects.edit', $p)]),
            ...$find(Post::class, ['title'])->map(fn ($p) => ['kind' => 'Article', 'title' => $p->title, 'url' => route('admin.posts.edit', $p)]),
            ...$find(SkillItem::class, ['name'])->map(fn ($s) => ['kind' => 'Skill', 'title' => $s->name, 'url' => route('admin.skills.edit', $s)]),
            ...$find(ContactMessage::class, ['name', 'email', 'subject', 'message'])->map(fn ($m) => ['kind' => 'Message', 'title' => "{$m->name}: {$m->subject}", 'url' => route('admin.messages.show', $m)]),
        ]);
    }
}
