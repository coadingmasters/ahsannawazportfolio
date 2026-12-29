@extends('admin.layout')

@php
    use App\Models\Meeting;

    $zone = config('booking.zone');
    $near = fn ($m) => match (true) {
        $m->starts_at->isPast() && $m->ends_at->isFuture() => 'Now',
        $m->at($zone)->isSameDay(now($zone)) => 'Today',
        $m->at($zone)->isSameDay(now($zone)->addDay()) => 'Tomorrow',
        default => null,
    };
    $wrong = $errors->getBag('hours');
@endphp

@section('title', 'Meetings')
@section('heading', 'Meetings')
@section('crumb', 'Your booked calls and the hours in which people can book. All times here are Pakistan time.')
@section('actions')
    <a href="{{ route('book') }}" class="btn btn-ghost" target="_blank" rel="noopener"><x-ai n="eyes"/> See the Booking Page</a>
@endsection

@section('content')
@if ($set['on'] && ! $set['link'])<p class="wk-alert mt-warn"><x-ai n="warn"/><span><b>Your Google Meet link is missing.</b> Visitors can book, but they do not see where to join. Open <a href="https://meet.google.com/" target="_blank" rel="noopener">meet.google.com</a>, click New meeting, then “Create a meeting for later”, and put the link under <a href="#hours">Your Hours</a>.</span></p>@endif
@if (! $mail)<p class="wk-alert mt-warn"><x-ai n="mailo"/><span><b>No emails go out yet.</b> Save your mailbox under <a href="{{ route('admin.settings.index') }}#mail">Settings</a>. Then you and your visitors get an email for every call.</span></p>@endif

<div class="se-two mt">
    <div class="mt-main">
        @if ($next)
            <section class="mt-next" aria-label="Your next call">
                <div class="d"><small>{{ $next->at($zone)->format('M') }}</small><b>{{ $next->at($zone)->format('j') }}</b></div>
                <div class="t"><p>{{ $near($next) ?? 'Next call' }}, {{ $next->starts_at->isPast() ? 'it is running' : $next->starts_at->diffForHumans(['parts' => 2]) }}</p><h2>{{ $next->at($zone)->format('l, g:i A') }}</h2><small>{{ $next->name }}, {{ $next->topic_name }}</small></div>
                @if ($set['link'])<a class="btn btn-gold" href="{{ $set['link'] }}" target="_blank" rel="noopener">Open Google Meet <x-ai n="out"/></a>@endif
            </section>
        @endif

        <section class="ash-card">
            <nav class="mt-tabs" aria-label="Which calls">
                @foreach (['coming' => 'Coming', 'past' => 'Past', 'cancelled' => 'Cancelled'] as $key => $name)<a href="{{ route('admin.meetings.index', $key === 'coming' ? [] : ['show' => $key]) }}" @if ($tab === $key) aria-current="page" @endif>{{ $name }} <i>{{ $count[$key] }}</i></a>@endforeach
            </nav>

            @forelse ($calls as $call)
                @php $at = $call->at($zone); @endphp
                <details class="mt-call" @if ($errors->getBag("call{$call->id}")->any()) open @endif>
                    <summary>
                        <span class="d"><small>{{ $at->format('D') }}</small><b>{{ $at->format('j') }}</b><small>{{ $at->format('M') }}</small></span>
                        <span class="w"><b>{{ $call->name }}@unless ($call->is_seen)<em>New</em>@endunless @if ($near($call) && ! $call->cancelled_by)<em class="g">{{ $near($call) }}</em>@endif</b><small>{{ $call->topic_name }}@if ($call->cancelled_by), cancelled by {{ $call->cancelled_by === 'owner' ? 'you' : 'the visitor' }}@endif</small></span>
                        <span class="h"><b>{{ $at->format('g:i A') }}</b><small>{{ $call->minutes }} min</small></span>
                        <x-ai n="down"/>
                    </summary>
                    <div class="in">
                        <dl>
                            <div><dt>Email</dt><dd><a href="mailto:{{ $call->email }}">{{ $call->email }}</a></dd></div>
                            <div><dt>Their time</dt><dd>{{ $call->at()->format('D, M j, g:i A') }} ({{ Meeting::place($call->zone) }})</dd></div>
                            <div><dt>Booked</dt><dd>{{ $call->created_at->diffForHumans() }}@if ($call->moves), moved {{ $call->moves }} {{ Str::plural('time', $call->moves) }}@endif</dd></div>
                        </dl>
                        @if ($call->note)<blockquote>{!! nl2br(e($call->note)) !!}</blockquote>@endif
                        <form class="wf" method="POST" action="{{ route('admin.meetings.note', $call) }}">@csrf<label for="note-{{ $call->id }}">Your Private Note</label><textarea class="input" id="note-{{ $call->id }}" name="admin_note" rows="3" maxlength="5000" placeholder="Only you can see this">{{ $call->admin_note }}</textarea><button class="btn btn-ghost btn-sm">Save Note</button></form>
                        @if ($call->is_open)
                            <div class="mt-do">
                                <form class="wf" method="POST" action="{{ route('admin.meetings.move', $call) }}">@csrf<label for="when-{{ $call->id }}">Move to (Pakistan time)</label><input class="input" id="when-{{ $call->id }}" type="datetime-local" name="when" value="{{ $at->format('Y-m-d\TH:i') }}" min="{{ now($zone)->format('Y-m-d\TH:i') }}" required>@if ($errors->getBag("call{$call->id}")->has('when'))<small class="field-error">{{ $errors->getBag("call{$call->id}")->first('when') }}</small>@endif<button class="btn btn-primary btn-sm">Move the Call</button></form>
                                <form class="wf" method="POST" action="{{ route('admin.meetings.cancel', $call) }}" data-confirm="Cancel the call with <b>{{ $call->name }}</b>?" data-yes="Yes, cancel it">@csrf<label for="say-{{ $call->id }}">Cancel, with a word to {{ $call->first_name }}</label><input class="input" id="say-{{ $call->id }}" name="say" maxlength="1000" placeholder="Not required"><button class="btn btn-danger btn-sm">Cancel the Call</button></form>
                            </div>
                        @else
                            <form method="POST" action="{{ route('admin.meetings.destroy', $call) }}" data-confirm="Delete the call with <b>{{ $call->name }}</b> for good?">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><x-ai n="trash"/> Delete</button></form>
                        @endif
                    </div>
                </details>
            @empty
                <div class="empty"><div class="e-ico"><x-ai n="clock"/></div><p>{{ ['coming' => 'No calls yet. When somebody books, it shows here.', 'past' => 'No past calls yet.', 'cancelled' => 'No cancelled calls.'][$tab] }}</p></div>
            @endforelse
            {{ $calls->links('admin.partials.pages') }}
        </section>
    </div>

    <form class="ash-card wk-form se-form mt-hours" id="hours" method="POST" action="{{ route('admin.meetings.hours') }}">
        @csrf
        <header><div class="with-ico"><span class="tile"><x-ai n="clock"/></span><div><h2>Your Hours</h2><p>{{ $set['on'] ? $open.' free times are open now.' : 'Booking is switched off.' }}</p></div></div></header>
        @if ($wrong->any())<p class="wk-alert" role="alert">Not saved yet. {{ $wrong->first() }}</p>@endif
        <x-switch name="on" label="People can book a call" text="Off: the page asks them to write to you" :on="$set['on']"/>
        <div class="mt-days">
            @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $i => $name)
                @php $n = $i + 1; $open_ = isset($set['days'][$n]); [$from, $to] = $set['days'][$n] ?? ['17:00', '23:00']; @endphp
                <div><label class="wf-switch"><b>{{ $name }}</b><input type="checkbox" role="switch" name="open[{{ $n }}]" value="1" @checked($open_)></label><input class="input" type="time" name="from[{{ $n }}]" value="{{ $from }}" aria-label="{{ $name }} from" required><span>to</span><input class="input" type="time" name="to[{{ $n }}]" value="{{ $to }}" aria-label="{{ $name }} to" required></div>
            @endforeach
        </div>
        <small class="hint">The same hour twice, for example 12:00 AM to 12:00 AM, means the whole day.</small>
        <div class="wk-fields">
            <div class="wf"><label for="mt-min">Length of a Call</label><select class="input" id="mt-min" name="minutes">@foreach (config('booking.lengths') as $m)<option value="{{ $m }}" @selected($set['minutes'] === $m)>{{ $m }} minutes</option>@endforeach</select></div>
            <div class="wf"><label for="mt-gap">Break After a Call</label><select class="input" id="mt-gap" name="gap">@foreach ([0, 5, 10, 15, 30, 45, 60] as $m)<option value="{{ $m }}" @selected($set['gap'] === $m)>{{ $m ? "{$m} minutes" : 'No break' }}</option>@endforeach</select></div>
            <div class="wf"><label for="mt-not">Book at the Latest</label><select class="input" id="mt-not" name="notice">@foreach ([1, 2, 3, 6, 12, 24, 48, 72] as $h)<option value="{{ $h }}" @selected($set['notice'] === $h)>{{ $h }} {{ Str::plural('hour', $h) }} before</option>@endforeach</select></div>
            <div class="wf"><label for="mt-ahead">Open for the Next</label><select class="input" id="mt-ahead" name="ahead">@foreach ([7, 14, 21, 30, 45, 60, 90] as $d)<option value="{{ $d }}" @selected($set['ahead'] === $d)>{{ $d }} days</option>@endforeach</select></div>
            <x-field name="link" label="Google Meet Link" type="url" :value="$set['link']" max="300" wide placeholder="https://meet.google.com/abc-defg-hij" hint="The same link for every call. Visitors see it on their ticket and in the email."/>
            <div class="wf wide"><label for="mt-off">Days Off</label><div class="mt-off" data-off><input class="input" type="date" id="mt-off" min="{{ now($zone)->toDateString() }}"><button type="button" class="btn btn-ghost btn-sm">Add</button><ul></ul><input type="hidden" name="off" value="{{ implode(',', $set['off']) }}"></div><small class="hint">On these days nobody can book. Calls that are already booked stay.</small></div>
            <x-field name="notify" label="Send Me the Emails To" type="email" :value="$set['notify']" max="150" wide :placeholder="config('legal.email')"/>
        </div>
        <button class="btn btn-primary se-save"><x-ai n="tick"/> Save My Hours</button>
    </form>
</div>
@endsection

@push('scripts')
    @js('js/admin-meet.js')
@endpush
