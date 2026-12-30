<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Project;
use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Tells Bing and the other search engines of indexnow.org which pages are new or changed. Google does not take part:
 * it reads the sitemap. The key is public on purpose, the file public/{key}.txt shows that the site is ours.
 */
class IndexNow
{
    private const LAST = 'indexnow_at';

    /** Pages without a date in the database: the moment (UTC) they were new or changed a lot. */
    private const PAGES = ['demo' => '2026-12-30 07:00:00', 'mailcheck' => '2026-12-30 08:00:00'];

    /** After a visit to the website: looks once in ten minutes, so a scheduled article is told too. */
    public static function nudge(): void
    {
        if (config('services.indexnow.on') && Cache::add('indexnow:look', 1, 600)) {
            defer(fn () => self::work());
        }
    }

    /** Gives the number of addresses the search engines took. When it fails, the next look tries again. */
    public static function work(): int
    {
        if (! config('services.indexnow.on')) {
            return 0;
        }
        $now = now();
        $last = rescue(fn () => ($at = Setting::get(self::LAST)) ? Carbon::parse($at) : null, null, false);
        if (! $pages = self::changed($last)) {
            return 0;
        }

        $key = config('services.indexnow.key');
        $answer = rescue(fn () => Http::timeout(8)->asJson()->post('https://api.indexnow.org/indexnow', [
            'host' => parse_url(url('/'), PHP_URL_HOST), 'key' => $key, 'keyLocation' => url("{$key}.txt"), 'urlList' => $pages,
        ]), null, false);
        if (! $answer?->successful()) {
            return 0;
        }
        Setting::put(self::LAST, $now->toDateTimeString());

        return count($pages);
    }

    /** @return array<string, string> without the email check while it is hidden */
    private static function pages(): array
    {
        return config('mailcheck.live') ? self::PAGES : array_diff_key(self::PAGES, ['mailcheck' => '']);
    }

    /** @return list<string> the pages that changed since then; the first time every page a visitor can find */
    private static function changed(?Carbon $last): array
    {
        $posts = Post::published()->get()->filter(fn ($p) => ! $last || $p->updated_at > $last || $p->published_at > $last);
        $projects = Project::showcase()->filter(fn ($p) => ! $last || $p->updated_at > $last);

        return collect()
            ->concat($posts->map(fn ($p) => route('post', $p)))
            ->concat($posts->isEmpty() ? [] : [route('blog')])
            ->concat($projects->map(fn ($p) => route('project', $p->slug)))
            ->concat($projects->isEmpty() ? [] : [route('projects')])
            ->concat($last ? array_map('route', array_keys(array_filter(self::pages(), fn ($day) => $last < Carbon::parse($day) && Carbon::parse($day)->isPast()))) : [])
            ->concat($last ? [] : [url('/').'/', ...array_map('route', ['services', 'packages', 'usa', 'demo', ...(config('mailcheck.live') ? ['mailcheck'] : []), 'cost', 'hubspot', 'skills', 'process', 'about', 'book', 'contact', 'faq'])])
            ->concat($last ? [] : array_map(fn ($key) => route('service', $key), array_keys(config('details.services'))))
            ->concat($last ? [] : array_map(fn ($key) => route('package', $key), array_keys(config('details.packages'))))
            ->unique()->values()->all();
    }
}
