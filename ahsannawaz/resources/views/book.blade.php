@php
    extract(App\Support\Draw::kit());
    $topics = config('booking.topics');
    $minutes = $meeting?->minutes ?? $set['minutes'];
    $move = (bool) $meeting;
    $faqs = [
        ['Is the call really free?', "Yes. The first {$minutes}-minute call costs nothing and you do not have to buy anything after it. If we fit, you get a clear quote. If not, you still leave with useful advice."],
        ['What do we talk about?', 'Your business, what is slow or missing today, and what the new system should do. I tell you honestly what is possible, what to build first and what you can leave out.'],
        ['Which time zone do the times use?', 'Yours. The page reads the time zone of your device and shows every time in it. You can change it above the calendar if you are travelling.'],
        ['How does the video call work?', 'We talk on Google Meet. On a computer it opens in your browser. On a phone, Google may ask you to install the free Meet app. You can keep the camera off if you like.'],
        ['Can I move or cancel the call?', 'Yes, at any time before it starts. After you book you get your own page with a button to choose a new time or to cancel.'],
        ['Should I prepare something?', 'No, but it helps to have one or two examples of what you like, and a list of the things that cost you the most time today.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('layouts.partials.seo', array_filter([
        'title' => $move ? 'Change Your Call' : 'Book a Free Call',
        'titleFull' => $move ? 'Change Your Call | Ahsan Nawaz' : 'Book a Free Laravel Consultation Call | Ahsan Nawaz',
        'description' => "Book a free {$minutes}-minute call with Laravel developer Ahsan Nawaz. Pick a day and time in your own time zone and talk about your website, CRM or SaaS.",
        'keywords' => 'free Laravel consultation, book a Laravel developer, CRM consultation call, SaaS development consultation',
        'themeColor' => '#fdf4ea',
        'robots' => $move ? 'noindex, nofollow' : null,
        'faqs' => $move ? null : $faqs,
        'schema' => $move ? null : [[
            '@type' => 'Service',
            '@id' => route('book').'#call',
            'name' => 'Free Laravel Consultation Call',
            'serviceType' => 'Laravel consultation',
            'description' => "A free {$minutes}-minute video call about a new website, a custom CRM, a SaaS product or an existing Laravel system.",
            'url' => route('book'),
            'provider' => ['@id' => url('/').'#person'],
            'areaServed' => 'Worldwide',
            'offers' => ['@type' => 'Offer', 'price' => 0, 'priceCurrency' => 'USD', 'url' => route('book')],
            'potentialAction' => ['@type' => 'ReserveAction', 'target' => route('book'), 'result' => ['@type' => 'Reservation', 'name' => 'Free call']],
        ]],
    ]))
    @include('layouts.partials.premium-head')
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin-italic.woff2') }}">
    @styles('book')
</head>
<body class="home pk bk">
@include('layouts.partials.header')

<main id="main-content">

<section class="bk-top" id="top" data-live>
    @include('layouts.partials.hero-back')
    <div class="bk-in">
        <div class="bk-copy">
            <p class="pk-eye in" style="--i:0">{{ $move ? 'Your Call' : 'Free Call' }}</p>
            <h1>
                @if ($move)
                    <span class="ln"><span style="--i:1">Choose a</span></span>
                    <span class="ln"><span style="--i:2"><em>New Time.{!! $swoosh !!}</em></span></span>
                @else
                    <span class="ln"><span style="--i:1">Book a Free Call,</span></span>
                    <span class="ln"><span style="--i:2"><em>Leave With a Plan.{!! $swoosh !!}</em></span></span>
                @endif
            </h1>
            <p class="bk-lead in" style="--i:4">@if ($move)Now it is on <b>{{ $meeting->at()->format('l, F j, g:i A') }}</b> ({{ App\Models\Meeting::place($meeting->zone) }}). Your old time stays yours until you choose a new one.@else{{ $minutes }} minutes about your website, CRM or SaaS. You talk with me, the developer who builds it.@endif</p>
            <div class="bk-scene" aria-hidden="true">
                <svg class="bk-orbit" viewBox="0 0 420 240" fill="none"><ellipse cx="210" cy="120" rx="200" ry="74" transform="rotate(-10 210 120)" stroke="#dca465" stroke-width="1.500"/><ellipse class="run" pathLength="100" cx="210" cy="120" rx="200" ry="74" transform="rotate(-10 210 120)" stroke="#fff3cf" stroke-width="3"/></svg>
                <div class="bk-tilt" data-p=".04" data-m="14">@include('layouts.partials.clock', ['class' => 'big'])</div>
                <img class="bk-o o1" src="{{ $pic('cal') }}" alt="" width="200" height="200" decoding="async"><img class="bk-o o2" src="{{ $solid('chat') }}" alt="" width="200" height="200" decoding="async"><img class="bk-o o3" src="{{ $art('ball-gold') }}" alt="" width="120" height="120" decoding="async"><img class="bk-o o4" src="{{ $pic('ball') }}" alt="" width="120" height="120" decoding="async">
                <p class="bk-now"><small data-now-t>Your time now</small><b data-now>&nbsp;</b></p>
            </div>
            <ul class="bk-trust in" style="--i:6">
                @foreach ([['clock', "{$minutes} Minutes", 'Always free'], ['screen', 'Google Meet', 'Video or voice'], ['cal', 'Easy to Change', 'Move or cancel']] as [$icon, $t, $s])<li><span><x-hi :n="$icon"/></span><p><b>{{ $t }}</b><small>{{ $s }}</small></p></li>@endforeach
            </ul>
        </div>

        <div class="bk-desk" id="book" data-r="desk">
            @if (! $set['on'] || $times->isEmpty())
                <div class="bk-shut"><img src="{{ $pic('cal') }}" alt="" width="200" height="200"><h2>No Free Times Right Now</h2><p>Please write to me and we find a time together.</p><p class="go"><a class="pk-btn burg" href="{{ route('contact') }}#contact">Write to Me <x-hi n="arrow"/></a>@if ($social['whatsapp'])<a class="pk-btn line" href="{{ App\Support\Social::chat($social) }}" data-talk="{{ route('chat') }}" target="_blank" rel="noopener"><x-soc n="whatsapp"/>WhatsApp</a>@endif</p></div>
            @else
            <form class="bk-form" id="bookForm" action="{{ $move ? route('call.move', $meeting) : route('book.store') }}" method="POST" novalidate data-times="{{ route('book.times', $move ? ['call' => $meeting->token] : []) }}" data-minutes="{{ $minutes }}" @if ($move) data-move data-zone="{{ $meeting->zone }}" @endif>
                <ol class="bk-steps" aria-label="Steps">
                    @foreach ($move ? ['New Time'] : ['Topic', 'Day and Time', 'Your Details'] as $label)<li @class(['now' => $loop->first]) @if ($loop->first) aria-current="step" @endif><button type="button" data-go="{{ $loop->index }}" @disabled(! $loop->first)><i>{{ $loop->iteration }}</i><span>{{ $label }}</span></button></li>@endforeach
                </ol>
                <div class="bk-stage">
                    @unless ($move)
                    {{-- 1. Topic --}}
                    <fieldset class="bk-face" data-face>
                        <legend class="bk-h">What is the call about?</legend>
                        <div class="bk-topics">
                            @foreach ($topics as $key => [$name, $icon, $line])
                                <label style="--n:{{ $loop->index }}"><input type="radio" name="topic" value="{{ $key }}" @checked(request('about') === $key)><span class="card"><img src="{{ $solid($icon) }}" alt="" width="200" height="200" decoding="async"><b>{{ $name }}</b><small>{{ $line }}</small><i class="ok"><x-hi n="tick"/></i></span></label>
                            @endforeach
                        </div>
                    </fieldset>
                    @endunless

                    {{-- 2. Day and time --}}
                    <div class="bk-face" data-face @unless ($move) hidden @endunless>
                        <div class="bk-zone"><label for="bk-zone">Times are shown in</label><span class="box"><x-hi n="globe"/><select id="bk-zone"></select></span></div>
                        <div class="bk-when">
                            <div class="bk-cal" role="group" aria-label="Choose a day">
                                <div class="rings" aria-hidden="true">@for ($i = 0; $i < 6; $i++)<i></i>@endfor</div>
                                <div class="bk-month"><button type="button" data-turn="-1" aria-label="Earlier month"><x-hi n="left"/></button><b aria-live="polite"></b><button type="button" data-turn="1" aria-label="Next month"><x-hi n="right"/></button></div>
                                <div class="bk-week" aria-hidden="true"></div>
                                <div class="bk-pages"><div class="bk-days"></div></div>
                            </div>
                            <div class="bk-hours">
                                <div class="bk-day">@include('layouts.partials.clock')<p><b data-day>&nbsp;</b><small data-left>&nbsp;</small></p></div>
                                <div class="bk-list" role="group" aria-label="Choose a time" data-lenis-prevent></div>
                            </div>
                        </div>
                        @if ($move)<div class="bk-foot"><a class="pk-btn line" href="{{ route('call', $meeting) }}">Keep the Old Time</a><button class="pk-btn burg" data-send disabled><span>Move My Call</span> <x-hi n="arrow"/></button></div>@endif
                    </div>

                    @unless ($move)
                    {{-- 3. Details --}}
                    <div class="bk-face" data-face hidden>
                        <div class="bk-pick"><img src="{{ $pic('cal') }}" alt="" width="200" height="200" decoding="async"><p><b data-pick-day></b><small data-pick-time></small></p><button type="button" data-go="1">Change</button></div>
                        <div class="bk-fields">
                            <div class="pot" aria-hidden="true"><label for="website">Website</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
                            <div class="fld"><label for="bk-name">Your Name</label><span class="box"><x-hi n="user"/><input id="bk-name" name="name" maxlength="100" autocomplete="name" placeholder="e.g. John Smith" required aria-describedby="e-name"></span><p class="oops" id="e-name"></p></div>
                            <div class="fld"><label for="bk-email">Your Email</label><span class="box"><x-hi n="mail"/><input id="bk-email" name="email" type="email" maxlength="150" autocomplete="email" placeholder="you@company.com" required aria-describedby="e-email"></span><p class="oops" id="e-email"></p></div>
                            <div class="fld bk-all"><label for="bk-note">What should I know before? <i>Not required</i></label><span class="box"><textarea id="bk-note" name="note" maxlength="2000" rows="3" placeholder="Your business, your idea, or what is not working today" data-lenis-prevent></textarea></span></div>
                        </div>
                        <div class="bk-foot"><p><x-hi n="lock"/>Only for this call. <a href="{{ route('privacy') }}">Privacy</a></p><button class="pk-btn burg" data-send><span>Book My Free Call</span> <x-hi n="arrow"/></button></div>
                    </div>
                    @endunless
                </div>
                <p class="bk-alert" role="alert"></p>
            </form>
            <noscript><p class="bk-alert on">Please turn on JavaScript to see the free times, or <a href="{{ route('contact') }}">write to me</a>.</p></noscript>
            <script type="application/json" id="bookTimes">@json($times)</script>
            @endif
        </div>
    </div>
</section>

@unless ($move)
{{-- ═════════ WHAT YOU GET ═════════ --}}
<section class="po bk-get" id="what-you-get" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">What You Get</p><h2>{{ $minutes }} Minutes, <em>Clear Answers{!! $swoosh !!}</em></h2></header>
        <div class="po-four">
            @foreach ([['search', 'Honest Advice', 'What is possible, what is not, and what you do not need.'], ['plan', 'A First Plan', 'What to build first, so you see results early.'], ['clock', 'A Time Frame', 'How long a project like yours usually takes.'], ['bill', 'The Next Step', 'You know what I need from you for a clear quote.']] as [$icon, $name, $text])
                <div class="bk-gift" data-r="rise" style="--i:{{ $loop->index * 1.6 }}"><img class="solid3" src="{{ $solid($icon) }}" alt="" width="200" height="200" loading="lazy" decoding="async"><b>{{ $name }}</b><small>{{ $text }}</small></div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ HOW THE CALL GOES ═════════ --}}
<section class="po po-how bk-how" id="how-it-goes" data-live>
    <div class="pk-wrap" data-track>
        <header class="po-head" data-r="up"><p class="pk-eye">The Call</p><h2>Simple From <em>Hello to Plan{!! $swoosh !!}</em></h2></header>
        <ol><span class="rail" data-bar aria-hidden="true"><i></i></span>
            @foreach ([['Pick a Time', 'cal', 'Choose a day and time that suits you.'], ['You Talk', 'chat', 'Tell me about your business and what costs you time.'], ['I Ask', 'search', 'A few simple questions, no technical words needed.'], ['You Know More', 'plan', 'We end with the next steps. You decide in peace.']] as [$name, $icon, $text])
                <li data-at="{{ $loop->index * .23 }}"><span class="dsc"><x-hi :n="$icon"/><i>{{ $loop->iteration }}</i></span><h3>{{ $name }}</h3><p>{{ $text }}</p></li>
            @endforeach
        </ol>
    </div>
</section>

@include('layouts.partials.faqs', ['askA' => 'Before You', 'askB' => 'Book'])

<section class="po po-end" data-live>
    <div class="pk-wrap"><div class="pk-end" data-r="up">
        <svg class="rays" viewBox="0 0 950 82" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M0 30C90 66 150 78 260 82M0 0C150 60 240 80 420 82M620 82C760 76 860 40 950 0M560 82C740 80 860 60 950 24"/><path class="run two" pathLength="100" d="M600 82C750 78 860 50 950 12"/></svg>
        <div><h2>Ready to Talk? <em>Pick Your Time.</em></h2><p>It takes about one minute. No payment, no account.</p></div>
        <p class="go"><a class="pk-btn gold" href="#book">Pick a Time <x-hi n="arrow"/></a><a class="pk-btn line" href="{{ route('contact') }}#contact">Write Instead <x-hi n="arrow"/></a></p>
    </div></div>
</section>
@endunless
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/book.js')
@js('js/select.js')
</body>
</html>
