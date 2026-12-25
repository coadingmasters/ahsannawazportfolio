<?php

namespace App\Support;

use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Project;
use App\Models\Subscriber;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * The numbers of the dashboard. Everything comes from the database, nothing is
 * guessed: when there is no earlier period to compare with, there is no percentage.
 */
final class Stats
{
    public const RANGES = [1 => 'Today', 7 => '7 Days', 30 => '30 Days'];

    private CarbonImmutable $now;

    private CarbonImmutable $from;

    private Collection $visits;

    private Collection $before;

    public function __construct(public readonly int $days)
    {
        $this->now = CarbonImmutable::now(config('stats.timezone'));
        $this->from = $this->now->startOfDay()->subDays($days - 1);
        [$this->visits, $this->before] = [$this->rows($this->from, $this->now), $this->rows($this->from->subDays($days), $this->now->subDays($days))];
    }

    private function rows(CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        return DB::table('visits')->whereBetween('created_at', [$from->utc(), $to->utc()])->orderBy('id')
            ->get(['visitor', 'kind', 'item', 'source', 'country', 'created_at']);
    }

    public static function people(Collection $visits): int
    {
        return $visits->unique('visitor')->count();
    }

    /** "+24.6%", or nothing when there is nothing to compare with. */
    private static function change(int $now, int $before): ?float
    {
        return $before > 0 ? round(($now - $before) / $before * 100, 1) : null;
    }

    /**
     * The steps of a chart, each with its label and the rows that belong to it.
     *
     * @return Collection<int, array{label: string, full: string, rows: Collection}>
     */
    private function steps(Collection $rows, CarbonImmutable $from, int $count, bool $hours): Collection
    {
        $key = $hours ? 'Y-m-d H' : 'Y-m-d';
        [$utc, $here] = [new \DateTimeZone('UTC'), $this->now->getTimezone()];
        $groups = $rows->groupBy(fn ($row) => (new \DateTimeImmutable($row->created_at, $utc))->setTimezone($here)->format($key));

        return collect(range(0, $count - 1))->map(function (int $i) use ($from, $hours, $key, $groups, $count) {
            $at = $hours ? $from->addHours($i) : $from->addDays($i);

            return [
                'label' => $hours ? $at->format('g A') : ($count <= 7 ? $at->format('D') : $at->format('j M')),
                'full' => $hours ? $at->format('g:i A').' to '.$at->addHour()->format('g:i A') : $at->format('l, j F'),
                'rows' => $groups->get($at->format($key), collect()),
            ];
        });
    }

    private function range(Collection $rows): Collection
    {
        return $this->days === 1
            ? $this->steps($rows, $this->from, $this->now->hour + 1, true)
            : $this->steps($rows, $this->from, $this->days, false);
    }

    /** The four cards on top. */
    public function cards(): array
    {
        $projects = fn (Collection $rows) => $rows->where('kind', 'project');
        $messages = fn ($from, $to) => ContactMessage::whereBetween('created_at', [$from->utc(), $to->utc()])->toBase()->get(['created_at']);
        [$mail, $mailBefore] = [$messages($this->from, $this->now), $messages($this->from->subDays($this->days), $this->now->subDays($this->days))];
        $readers = Subscriber::whereNull('left_at')->toBase()->get(['created_at']);
        $joined = $readers->filter(fn ($row) => $row->created_at >= $this->from->utc()->toDateTimeString());
        $old = $readers->count() - $joined->count();
        $run = $old;

        $card = fn (int $now, int $before, Collection $line) => ['value' => $now, 'change' => self::change($now, $before), 'line' => $line->all()];

        return [
            'visitors' => $card(self::people($this->visits), self::people($this->before), $this->range($this->visits)->map(fn ($s) => self::people($s['rows']))),
            'projects' => $card($projects($this->visits)->count(), $projects($this->before)->count(), $this->range($projects($this->visits))->map(fn ($s) => $s['rows']->count())),
            'messages' => $card($mail->count(), $mailBefore->count(), $this->range($mail)->map(fn ($s) => $s['rows']->count())),
            'readers' => ['new' => $joined->count()] + $card($readers->count(), $old, $this->range($joined)->map(function ($s) use (&$run) {
                return $run += $s['rows']->count();
            })),
        ];
    }

    /** The big chart: people and project views in the last day, week or month. */
    public function traffic(string $span): Collection
    {
        [$from, $count, $hours] = match ($span) {
            '7' => [$this->now->startOfDay()->subDays(6), 7, false],
            '30' => [$this->now->startOfDay()->subDays(29), 30, false],
            default => [$this->now->startOfHour()->subHours(23), 24, true],
        };

        return $this->steps($this->rows($from, $this->now), $from, $count, $hours)->map(fn ($step) => [
            'label' => $step['label'],
            'full' => $step['full'],
            'visitors' => self::people($step['rows']),
            'projects' => $step['rows']->where('kind', 'project')->count(),
        ]);
    }

    public function online(): int
    {
        return DB::table('visits')->where('seen_at', '>=', now()->subMinutes(config('stats.online_minutes')))->distinct()->count('visitor');
    }

    /** @return Collection<int, array{name: string, count: int, share: int}> */
    public function pages(int $take = 4): Collection
    {
        $names = collect(config('stats.pages'))->mapWithKeys(fn ($page) => [$page[0] => $page[1]])
            ->put('project', 'Case studies')->put('post', 'Articles');

        return $this->shares($this->visits->countBy(fn ($row) => $names[$row->kind] ?? $row->kind), $take);
    }

    public function countries(int $take = 5): Collection
    {
        return $this->shares($this->visits->whereNotNull('country')->unique('visitor')->countBy('country'), $take)
            ->map(fn ($row) => $row + ['code' => $row['name'], 'country' => class_exists(\Locale::class) ? \Locale::getDisplayRegion('-'.$row['name'], 'en') : $row['name']]);
    }

    /** Where people came from, by the first page they opened. */
    public function sources(int $take = 5): Collection
    {
        $all = $this->visits->whereNotNull('source')->unique('visitor')->countBy('source')->sortDesc();
        $rest = $all->slice($take)->sum();

        return $this->shares($all->take($take)->when($rest, fn ($rows) => $rows->put('Other', $rest)), $take + 1);
    }

    private function shares(Collection $counts, int $take): Collection
    {
        $sum = max(1, $counts->sum());

        return $counts->sortDesc()->take($take)->map(fn ($count, $name) => [
            'name' => (string) $name, 'count' => $count, 'share' => (int) round($count / $sum * 100),
        ])->values();
    }

    /** From a visit to a message. Each step counts people, the last one messages. */
    public function funnel(): array
    {
        $people = fn (array $kinds) => self::people($this->visits->whereIn('kind', $kinds));
        $all = self::people($this->visits);
        $rows = [
            'Visitors' => $all,
            'Saw projects' => $people(['projects', 'project']),
            'Read a case study' => $people(['project']),
            'Opened Contact' => $people(['contact']),
            'Messages' => ContactMessage::where('created_at', '>=', $this->from->utc())->count(),
        ];

        return collect($rows)->map(fn ($count, $name) => ['name' => $name, 'count' => $count, 'share' => $all ? min(100, round($count / $all * 100, 1)) : 0])->values()->all();
    }

    /** The articles in the last seven days, next to the seven days before. */
    public function blog(): array
    {
        $from = $this->now->startOfDay()->subDays(6);
        $posts = fn ($a, $b) => $this->rows($a, $b)->where('kind', 'post');
        [$week, $last] = [$posts($from, $this->now), $posts($from->subDays(7), $this->now->subDays(7))];
        $titles = Post::published()->latestFirst()->get(['title', 'slug', 'published_at', 'created_at'])->toBase()->keyBy('slug');
        $top = $week->countBy('item')->only($titles->keys()->all())->sortDesc()->take(2);

        return [
            'steps' => $this->steps($week, $from, 7, false)->map(fn ($s) => ['label' => $s['label'], 'count' => $s['rows']->count()]),
            'before' => $this->steps($last, $from->subDays(7), 7, false)->map(fn ($s) => $s['rows']->count()),
            'total' => $week->count(),
            'change' => self::change($week->count(), $last->count()),
            // Without any reader this week, the two newest articles stand here with a zero.
            'top' => $titles->only($top->keys()->all())->sortByDesc(fn ($post) => $top[$post->slug])
                ->concat($titles->except($top->keys()->all()))->take(2)
                ->map(fn ($post) => ['title' => $post->title, 'url' => route('post', $post), 'views' => $top[$post->slug] ?? 0])->values(),
        ];
    }

    /**
     * How a number grew over the last months: all entries up to the end of each month.
     *
     * @param  Collection<int, \DateTimeInterface>  $dates
     */
    public static function growth(Collection $dates, int $months = 8): array
    {
        $start = now()->startOfMonth();

        return collect(range($months - 1, 0))->map(function (int $back) use ($dates, $start) {
            $end = $start->copy()->subMonthsNoOverflow($back - 1);

            return $dates->filter(fn ($date) => $date < $end)->count();
        })->all();
    }

    /** Views of one kind of page day by day, with the change against the days before. */
    public static function views(string $kind, int $days = 7): array
    {
        $stats = new self($days);
        $line = $stats->range($stats->visits->where('kind', $kind))->map(fn ($step) => $step['rows']->count())->all();

        return ['line' => $line, 'change' => self::change(array_sum($line), $stats->before->where('kind', $kind)->count())];
    }

    /** All project views so far: slug => number. */
    public static function projectViews(): Collection
    {
        return self::viewsOf('project');
    }

    /** All views so far of the projects or the articles: slug => number. */
    public static function viewsOf(string $kind): Collection
    {
        return DB::table('visits')->where('kind', $kind)->groupBy('item')->selectRaw('item, count(*) as n')->pluck('n', 'item');
    }

    /** The middle load time of the last seven days in seconds. */
    public function speed(): ?float
    {
        $times = DB::table('visits')->where('created_at', '>=', now()->subDays(7))->whereNotNull('load_ms')->orderBy('load_ms')->pluck('load_ms');

        return $times->isEmpty() ? null : round($times[intdiv($times->count(), 2)] / 1000, 1);
    }

    public static function since(): ?CarbonImmutable
    {
        $first = DB::table('visits')->min('created_at');

        return $first ? CarbonImmutable::parse($first, 'UTC')->setTimezone(config('stats.timezone')) : null;
    }

    /** What changed lately, newest first. */
    public static function activity(int $take = 5): Collection
    {
        $row = fn (string $icon, string $title, string $text, $at, string $url, bool $new = false) => compact('icon', 'title', 'text', 'at', 'url', 'new');
        $backup = Health::lastBackup();

        return collect()
            ->concat(ContactMessage::latest()->take($take)->get()->map(fn ($m) => $row('mail', 'Message received', $m->name.': '.str($m->message)->squish()->limit(60), $m->created_at, route('admin.messages.show', $m), ! $m->is_read)))
            ->concat(Post::latest('updated_at')->take($take)->get()->map(fn ($p) => $row('doc', $p->created_at->equalTo($p->updated_at) ? 'Article added' : 'Article updated', $p->title, $p->updated_at, route('admin.posts.edit', $p))))
            ->concat(Project::latest('updated_at')->take($take)->get()->map(fn ($p) => $row('folder', $p->created_at->equalTo($p->updated_at) ? 'Project added' : 'Project updated', $p->title, $p->updated_at, route('admin.projects.edit', $p))))
            ->concat(Subscriber::whereNull('left_at')->latest()->take($take)->get()->map(fn ($s) => $row('people', 'Newsletter reader', $s->email.' joined', $s->created_at, route('admin.subscribers.index'))))
            ->when($backup, fn ($all) => $all->push($row('gear', 'Database saved', 'A copy was made before the last update', $backup['at'], route('admin.dashboard').'#health')))
            ->sortByDesc('at')->take($take)->values();
    }
}
