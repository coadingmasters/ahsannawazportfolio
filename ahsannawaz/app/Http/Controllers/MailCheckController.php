<?php

namespace App\Http\Controllers;

use App\Support\Mail\MailCheck;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

/** The free email check. The logic is in app/Support/Mail, the names of the services in config/mailcheck.php. */
class MailCheckController extends Controller
{
    /** While the page is hidden (config/mailcheck.php) only the owner sees it. The way is a temporary one (302), so search engines keep the address. */
    public function show()
    {
        return self::open() ? view('mail-check.page') : redirect()->route('service', 'postal-smtp');
    }

    private static function open(): bool
    {
        return config('mailcheck.live') || Auth::check();
    }

    /** Gives the finished piece of the page. The domain is not saved: only the answer stays for two minutes. */
    public function check(Request $request)
    {
        abort_unless(self::open(), 404);
        [$domain, $selector] = array_map(fn ($text) => is_string($text) ? $text : '', [$request->input('domain'), $request->input('selector')]);
        $domain = MailCheck::clean($domain);
        $selector = strtolower(trim($selector));

        if (! $domain) {
            return response()->json(['message' => 'This does not look like a domain. Please type it like example.com.'], 422);
        }
        if (! preg_match('/^[a-z0-9_](?:[a-z0-9._-]{0,61}[a-z0-9_])?$/D', $selector)) {
            $selector = null;
        }

        $key = 'mailcheck:'.hash('sha256', $domain.'|'.$selector);
        if (! $report = Cache::get($key)) {
            $report = MailCheck::run($domain, $selector);
            isset($report['error']) || Cache::put($key, $report, 120);
        }

        return response()->view('mail-check.result', ['r' => $report])->header('X-Robots-Tag', 'noindex');
    }
}
