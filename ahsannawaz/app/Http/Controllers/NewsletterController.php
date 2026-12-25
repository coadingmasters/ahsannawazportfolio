<?php

namespace App\Http\Controllers;

use App\Models\Subscriber;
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
        Subscriber::firstOrCreate(['email' => Str::lower($request->input('email'))])->update(['left_at' => null]);

        return $done;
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
