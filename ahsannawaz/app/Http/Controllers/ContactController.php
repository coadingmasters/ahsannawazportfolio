<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    /** The choices under "What are you building?". */
    public const PROJECTS = [
        'crm' => 'Custom CRM',
        'saas' => 'SaaS MVP',
        'api' => 'REST API',
        'fix' => 'Fix My System',
    ];

    public const TIMELINES = [
        'As soon as possible',
        'Within 1 month',
        '1 to 3 months',
        'More than 3 months',
        'Not decided yet',
    ];

    public function show()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        // Honeypot — bots fill hidden fields, humans never see them.
        if ($request->filled('website')) {
            return back()->with('contact_success', 'Thanks! Your message has been sent.')
                ->withFragment('contact');
        }

        // Max 5 submissions per hour per IP.
        $key = 'contact:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $minutes = ceil(RateLimiter::availableIn($key) / 60);

            return back()
                ->withErrors(['contact' => "You've sent several messages already. Please try again in {$minutes} minute(s)."])
                ->withInput()
                ->withFragment('contact');
        }

        $validator = validator($request->all(), [
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:150',
            'project'  => ['required', Rule::in(array_keys(self::PROJECTS))],
            'timeline' => ['nullable', Rule::in(self::TIMELINES)],
            'message'  => 'required|string|min:10|max:5000',
        ], [
            'project.*'    => 'Please choose what you are building.',
            'timeline.in'  => 'Please choose a timeline from the list.',
            'message.min'  => 'Please add a little more detail (at least 10 characters).',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->withFragment('contact');
        }

        $data = $validator->validated();

        RateLimiter::hit($key, 3600);

        // The inbox has no column for the timeline, so it goes on top of the message.
        $timeline = $data['timeline'] ?? null;
        ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => self::PROJECTS[$data['project']] . ' project',
            'message' => ($timeline ? "Timeline: {$timeline}\n\n" : '') . $data['message'],
            'ip_address' => $request->ip(),
        ]);

        return back()
            ->with('contact_success', "Thanks {$data['name']}! Your message has been sent — I'll get back to you soon.")
            ->withFragment('contact');
    }
}
