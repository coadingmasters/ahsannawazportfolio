<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Visit;
use App\Support\Booking;
use App\Support\IndexNow;
use App\Support\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Counts the visits of the public pages for the dashboard. It keeps no IP
 * address and sets no cookie: people are told apart by a code that is made new
 * every day, so nobody can be followed from one day to the next.
 */
class VisitController extends Controller
{
    private const BOTS = '/bot|crawl|spider|slurp|headless|lighthouse|preview|monitor|curl|wget|python|scan/i';

    public function store(Request $request)
    {
        Newsletter::nudge();
        Booking::nudge();
        IndexNow::nudge();
        $agent = (string) $request->userAgent();
        $page = $this->page((string) $request->input('path'));

        // The owner, robots and unknown addresses are not visitors.
        if (! $page || Auth::check() || $agent === '' || preg_match(self::BOTS, $agent)) {
            return response()->noContent();
        }

        $visitor = substr(hash_hmac('sha256', implode('|', [
            now()->toDateString(), $request->ip(), $request->header('X-Forwarded-For'), $agent,
        ]), (string) config('app.key')), 0, 32);

        // "Still here": the page stays open, nothing new to count.
        if ($request->boolean('still')) {
            Visit::where('visitor', $visitor)->latest('id')->first()?->update(['seen_at' => now()]);

            return response()->noContent();
        }

        $load = (int) $request->input('load');

        Visit::create($page + [
            'visitor' => $visitor,
            'source' => $this->source((string) $request->input('from'), $request->getHost()),
            'country' => $this->country((string) $request->input('zone')),
            'load_ms' => $load > 0 && $load < 60000 ? $load : null,
            'seen_at' => now(),
        ]);

        if (random_int(1, 400) === 1) {
            Visit::where('created_at', '<', now()->subDays(config('stats.keep_days')))->delete();
        }

        return response()->noContent();
    }

    /** @return array{kind: string, item: ?string}|null */
    private function page(string $path): ?array
    {
        [$first, $slug] = array_pad(explode('/', trim($path, '/'), 2), 2, null);

        if ($slug !== null && $slug !== '') {
            return match (true) {
                // Counted under the saved address, the one the admin area knows.
                $first === 'projects' && ($project = Project::showcase()->firstWhere('slug', $slug)) => ['kind' => 'project', 'item' => $project->getOriginal('slug') ?? $slug],
                $first === 'blog' && Post::published()->where('slug', $slug)->exists() => ['kind' => 'post', 'item' => $slug],
                default => null,
            };
        }

        $page = config('stats.pages')[$first] ?? null;

        return $page ? ['kind' => $page[0], 'item' => null] : null;
    }

    /** The name of the site a visit came from. Nothing for a click inside this site. */
    private function source(string $from, string $here): ?string
    {
        $host = Str::lower((string) parse_url($from, PHP_URL_HOST));

        if ($host === '') {
            return 'Direct';
        }
        if ($host === Str::lower($here)) {
            return null;
        }

        foreach (config('stats.sources') as $part => $name) {
            if (str_starts_with($host, $part) || str_contains($host, '.'.$part)) {
                return $name;
            }
        }

        return Str::limit(Str::after($host, 'www.'), 37);
    }

    /** The country that a time zone belongs to, "Asia/Karachi" is PK. */
    private function country(string $zone): ?string
    {
        if (! in_array($zone, timezone_identifiers_list(\DateTimeZone::ALL_WITH_BC), true)) {
            return null;
        }

        $code = (new \DateTimeZone($zone))->getLocation()['country_code'] ?? '';

        return preg_match('/^[A-Z]{2}$/', $code) ? $code : null;
    }
}
