{{-- The ticket of one booked call. Only the person with the link sees it. --}}
@php
    extract(App\Support\Draw::kit());
    $at = $call->at();
    $state = $call->cancelled_by ? 'off' : ($call->ends_at->isPast() ? 'past' : 'on');
    $head = ['off' => ['Your Call Is', 'Cancelled.'], 'past' => ['Thank You For', 'Our Call.'], 'on' => $fresh === 'moved' ? ['Your Call Has', 'a New Time.'] : ['Your Call Is', 'Booked.']][$state];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', ['title' => 'Your Call', 'description' => 'The details of your call with Ahsan Nawaz.', 'themeColor' => '#fdf4ea', 'robots' => 'noindex, nofollow'])
    @include('layouts.partials.premium-head')
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin-italic.woff2') }}">
    @styles('book')
</head>
<body class="home pk bk">
@include('layouts.partials.header')

<main id="main-content">
<section class="tk-top" id="top" data-live>
    @include('layouts.partials.hero-back')
    <canvas class="tk-dust" aria-hidden="true"></canvas>
    <div class="tk-in">
        <header class="po-head"><p class="pk-eye">{{ $call->topic_name }}</p><h1>{{ $head[0] }} <em>{{ $head[1] }}{!! $swoosh !!}</em></h1>
            <p>@if ($state === 'on')Hello {{ $call->first_name }}, I look forward to talking with you.@elseif ($state === 'off')Hello {{ $call->first_name }}, the time is free again. You can book a new one whenever you like.@else Hello {{ $call->first_name }}, I hope it was useful. Do you want to go on?@endif</p></header>

        <div @class(['tk', 'fresh' => $fresh, 'is-off' => $state !== 'on']) data-ticket data-tilt>
            <div class="tk-a">
                <p class="tk-by"><img src="{{ asset('images/brand/avatar.webp') }}" alt="" width="216" height="216"><span><b>Ahsan Nawaz</b><small>Laravel CRM and SaaS Developer</small></span></p>
                <p class="tk-day"><span><small>{{ $at->format('M') }}</small><b>{{ $at->format('j') }}</b></span><span class="w"><b>{{ $at->format('l') }}</b><small>{{ $at->format('F j, Y') }}</small></span></p>
                <dl>
                    <div><dt>Time</dt><dd>{{ $at->format('g:i A') }}</dd></div><div><dt>Length</dt><dd>{{ $call->minutes }} minutes</dd></div><div><dt>Shown in</dt><dd>{{ App\Models\Meeting::place($call->zone) }}</dd></div>
                </dl>
            </div>
            <div class="tk-b"><span class="tk-cut" aria-hidden="true"></span>
                @include('layouts.partials.clock')
                <p><small>Place</small><b>Google Meet</b></p>
                @if ($state === 'on')
                    @if ($link)<a class="pk-btn gold" href="{{ $link }}" target="_blank" rel="noopener">Join the Call <x-hi n="arrow"/></a>@else<p class="tk-link">The link will show here before the call.</p>@endif
                @endif
            </div>
            <span class="tk-seal" aria-hidden="true"><b>{{ $state === 'off' ? '×' : 'AN' }}</b></span>
        </div>

        @if ($state === 'on')
            <div class="tk-do">
                <a class="pk-btn burg" href="{{ App\Support\Booking::google($call) }}" target="_blank" rel="noopener"><x-hi n="cal"/>Google Calendar</a>
                <a class="pk-btn line" href="{{ route('call.ics', $call) }}"><x-hi n="down"/>Apple or Outlook</a>
                @if ($call->is_open)
                    <a class="pk-btn line" href="{{ route('call.change', $call) }}"><x-hi n="clock"/>Change the Time</a>
                    <button type="button" class="tk-x" data-ask>Cancel the call</button>
                @endif
            </div>
            @if ($call->is_open)
            <form class="tk-sure" method="POST" action="{{ route('call.cancel', $call) }}" hidden>@csrf<p>Do you really want to cancel this call?</p><button class="pk-btn burg">Yes, Cancel It</button><button type="button" class="pk-btn line" data-keep>Keep My Call</button></form>
            @endif
            <p class="tk-hint"><x-hi n="lock"/>@if (App\Support\Newsletter::ready())These details also go to {{ $call->email }}. No email after some minutes? Please look in spam, or save this page.@else Please save this page. It is your key to change or cancel the call.@endif</p>
        @else
            <div class="tk-do"><a class="pk-btn burg" href="{{ route('book') }}">Book a New Call <x-hi n="arrow"/></a><a class="pk-btn line" href="{{ route('contact') }}#contact">Write to Me <x-hi n="arrow"/></a></div>
        @endif
    </div>
</section>
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/book.js')
</body>
</html>
