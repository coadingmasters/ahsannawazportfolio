<?php

namespace App\Http\Controllers;

use App\Models\CampaignSend;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use App\Support\Alerts;
use App\Support\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    public function join(Request $request)
    {
        $done = back()->with('joined', 'Thank you! Your address is on the list.')->withFragment('newsletter');

        // Bots fill the hidden field, people never see it.
        if ($request->filled('website')) {
            return $done;
        }

        $key = 'newsletter:'.$request->ip();
        $check = validator($request->only('email'), ['email' => 'required|email|max:150']);

        if ($check->fails() || RateLimiter::tooManyAttempts($key, 6)) {
            $why = $check->fails() ? 'Please enter a real email address.' : 'That was a lot of tries. Please come back in an hour.';

            return back()->withErrors(['email' => $why], 'newsletter')->withInput()->withFragment('newsletter');
        }

        RateLimiter::hit($key, 3600);

        // The answer is the same for a known address, so nobody can find out who is on the list.
        $email = Str::lower($request->input('email'));
        $reader = Subscriber::firstOrCreate(['email' => $email], [
            'source' => $this->source($request),
            // Somebody who wrote through the contact form told us the name already.
            'name' => ContactMessage::where('email', $email)->latest('id')->value('name'),
        ]);
        $reader->update(['left_at' => null]);
        Newsletter::welcome($reader);
        if ($reader->wasRecentlyCreated) {
            Alerts::later('reader', 'New newsletter reader', 'Somebody joined your list.', route('admin.subscribers.index', [], false));
        }

        return $done;
    }

    /** The page the form stands on. */
    private function source(Request $request): string
    {
        $path = trim((string) parse_url((string) $request->headers->get('referer'), PHP_URL_PATH), '/');

        return match (true) {
            $path === 'blog' => 'blog',
            str_starts_with($path, 'blog/') => 'article',
            default => 'website',
        };
    }

    /** The invisible picture in an email was loaded. */
    public function open(CampaignSend $send)
    {
        $this->seen($send);

        return response(base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'))
            ->header('Content-Type', 'image/gif')->header('Cache-Control', 'no-store, private');
    }

    /** A link in an email: count it and go there. */
    public function click(Request $request, CampaignSend $send)
    {
        $to = (string) $request->query('to');
        abort_unless(hash_equals(Newsletter::key($send->token, $to), (string) $request->query('key')) && preg_match('~^https?://~', $to), 404);
        $this->seen($send, true);

        return redirect()->away($to);
    }

    private function seen(CampaignSend $send, bool $click = false): void
    {
        $send->update(['opened_at' => $send->opened_at ?? now()] + ($click ? ['clicked_at' => $send->clicked_at ?? now()] : []));
        $send->subscriber?->update(['seen_at' => now()]);
    }

    public function ask(Subscriber $subscriber)
    {
        return view('newsletter-leave', ['subscriber' => $subscriber]);
    }

    public function leave(Subscriber $subscriber)
    {
        $subscriber->update(['left_at' => now()]);

        return view('newsletter-leave', ['subscriber' => $subscriber]);
    }
}
