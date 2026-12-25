<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignSend;
use App\Models\Post;
use App\Models\Subscriber;
use App\Support\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class SubscriberController extends Controller
{
    /** The whole newsletter on one page: numbers, chart, emails, list and automations. */
    public function index(Request $request)
    {
        // An automation opened for the first time gets its text here.
        $auto = $request->query('auto');
        $edit = isset(config('newsletter.automations')[$auto])
            ? Newsletter::template($auto)
            : ($request->query('edit') ? Campaign::find($request->integer('edit')) : null);
        $edit = $edit?->open ? $edit : null;

        $people = Subscriber::toBase()->get(['created_at', 'left_at', 'source']);
        $active = $people->whereNull('left_at');
        $campaigns = Campaign::withNumbers()->with('post')->where('status', '!=', 'auto')->latest('id')->when(! $request->query('all'), fn ($q) => $q->take(5))->get();
        $sent = CampaignSend::whereNotNull('sent_at')->toBase()->get(['sent_at', 'opened_at', 'clicked_at']);
        $months = in_array($request->integer('months'), [3, 6, 12], true) ? $request->integer('months') : 12;

        return view('admin.subscribers.index', [
            'edit' => $edit ?? new Campaign(['body' => '<p>Hi {first_name},</p><p><br></p>']),
            'campaigns' => $campaigns,
            'total' => Campaign::where('status', '!=', 'auto')->count(),
            'busy' => Campaign::withNumbers()->where('status', 'sending')->first(),
            'active' => $active->count(),
            'all' => $people->count(),
            'growth' => $this->growth($people, $months),
            'months' => $months,
            'rates' => ['open' => $this->rate($sent, 'opened_at'), 'click' => $this->rate($sent, 'clicked_at')],
            'sources' => $active->countBy(fn ($row) => $row->source ?: 'unknown')->sortDesc(),
            'subscribers' => $this->list($request),
            'posts' => Post::published()->latestFirst()->take(40)->get(),
            'auto' => Newsletter::auto(),
            'ready' => Newsletter::ready(),
            'paused' => Newsletter::paused(),
        ]);
    }

    private function list(Request $request)
    {
        $find = addcslashes(mb_substr((string) $request->query('find'), 0, 100), '%_\\');

        return Subscriber::latest()->latest('id')
            ->when($find !== '', fn ($q) => $q->where(fn ($q) => $q->where('email', 'like', "%{$find}%")->orWhere('name', 'like', "%{$find}%")))
            ->when($request->query('state') === 'active', fn ($q) => $q->whereNull('left_at'))
            ->when($request->query('state') === 'left', fn ($q) => $q->whereNotNull('left_at'))
            ->when($request->query('source') === 'unknown', fn ($q) => $q->whereNull('source'))
            ->when($request->query('source') && $request->query('source') !== 'unknown', fn ($q) => $q->where('source', $request->query('source')))
            ->paginate(8)->withQueryString()->fragment('people');
    }

    /** Per month: how many were on the list at its end, and how many joined in it. */
    private function growth(Collection $people, int $months): Collection
    {
        return collect(range($months - 1, 0))->map(function (int $back) use ($people) {
            $from = now()->startOfMonth()->subMonthsNoOverflow($back);
            [$start, $end] = [$from->toDateTimeString(), $from->copy()->addMonth()->toDateTimeString()];

            return [
                'label' => $from->format('M'),
                'full' => $from->format('F Y'),
                'total' => $people->filter(fn ($row) => $row->created_at < $end && (! $row->left_at || $row->left_at >= $end))->count(),
                'new' => $people->filter(fn ($row) => $row->created_at >= $start && $row->created_at < $end)->count(),
            ];
        });
    }

    /** All emails together, and month by month for the small curve. */
    private function rate(Collection $sent, string $what): array
    {
        $share = fn (Collection $rows) => $rows->isEmpty() ? null : round($rows->whereNotNull($what)->count() / $rows->count() * 100, 1);
        $line = $sent->sortBy('sent_at')->groupBy(fn ($row) => substr($row->sent_at, 0, 7))->map($share)->values()->all();

        return ['value' => $share($sent), 'line' => $line];
    }

    /** One step of the sending, asked for by the open page. */
    public function work()
    {
        $left = Newsletter::work();

        return response()->json(['left' => $left, 'paused' => Newsletter::paused()]);
    }

    public function automation(string $kind)
    {
        return response()->json(['is_active' => Newsletter::toggle($kind)]);
    }

    /** Everyone who wants the emails, with the personal link to leave the list. */
    public function export()
    {
        // A leading = + - @ would run as a formula in Excel.
        $safe = fn (?string $text) => preg_match('/^[=+\-@\t\r]/', (string) $text) ? "'{$text}" : (string) $text;

        return response()->streamDownload(function () use ($safe) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'name', 'joined', 'source', 'unsubscribe_link'], escape: '');
            foreach (Subscriber::active()->oldest()->lazy() as $person) {
                fputcsv($out, [$safe($person->email), $safe($person->name), $person->created_at->toDateString(), $person->source, route('newsletter.leave', $person->token)], escape: '');
            }
            fclose($out);
        }, 'newsletter-'.now()->toDateString().'.csv', ['Content-Type' => 'text/csv']);
    }

    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('success', 'Address deleted.');
    }
}
