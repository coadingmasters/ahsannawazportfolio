<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'About',
        'titleFull' => 'About Ahsan Nawaz | Laravel CRM and SaaS Developer',
        'description' => 'Ahsan Nawaz is the Laravel CRM and SaaS developer behind Ahsan Systems, Harboify, PargoAds and Lootism, working remotely with agencies worldwide.',
        'keywords' => 'Laravel developer, CRM developer, SaaS developer, Ahsan Nawaz',
        'type' => 'profile',
        'themeColor' => '#fdf4ea',
    ])
    @include('layouts.partials.premium-head')
    @styles('about')
</head>
@php
    $art = fn (string $name) => asset("images/about/{$name}.webp");
    $arrow = '<svg class="arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h17m-6-6 6 6-6 6"/></svg>';
    $swoosh = '<svg class="swoosh" viewBox="0 0 440 18" preserveAspectRatio="none" aria-hidden="true"><path d="M0 13C90 1 250-2 440 16 280 5 130 7 6 18 2 18-1 16 0 13Z" fill="url(#g-gold)"/></svg>';
    $star = '<svg class="star" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1.5c.9 6.3 3.2 9.3 10 10.5-6.8 1.2-9.1 4.2-10 10.5-.9-6.3-3.2-9.3-10-10.5 6.8-1.2 9.1-4.2 10-10.5z"/></svg>';
    $story = [
        'I build real products — not just code. My work focuses on Laravel systems that solve practical business problems, from CRM and email outreach to campaign platforms, deals and content tools.',
        'I think like a founder. I care about how a system will be used, how it will grow, and how it helps a business run more clearly and more efficiently every day.',
        'For me, good development is about business outcomes. Clean structure, secure logic and a clear user experience come first — because the right system makes work easier, not harder.',
    ];
    $products = App\Models\Project::front();
    $best = [
        ['net', 'Custom CRM', 'Systems', 'Leads, pipelines and follow-up in one clean system.', 'laravel'],
        ['layers', 'Multi-Tenant', 'SaaS', 'Secure, scalable SaaS for multiple teams & clients.', 'laravel'],
        ['chain', 'REST APIs', 'and Integrations', 'Reliable APIs that connect your tools and data.', 'api'],
        ['chart', 'Admin Panels', 'and Dashboards', 'Powerful insights and control at a glance.', 'admin'],
    ];
    $beyond = [
        ['target', 'burg', 'Languages', 'English, Urdu and Punjabi.'],
        ['shield', 'dark', 'Working Remotely', 'With agencies and founders.'],
        ['bulb', 'burg', 'Founder Mindset', 'Business outcomes first, not just features.'],
    ];
    // Facts only. They have to agree with the FAQ, the terms and the page for the United States.
    $brief = [
        ['Who I am', 'My name is Ahsan Nawaz and I live in Pakistan. I studied computer science (BSCS, 2021 to 2025) at Arid Agriculture University Rawalpindi. Ahsan Systems is the name I work under. There is no sales team behind it: you talk to the person who writes your code.'],
        ['What I work on now', 'Two projects show it best. <a href="'.url('/projects/harboify').'">Harboify</a> is our own CRM for small agencies, with email checks before and after sending. <a href="'.url('/projects/gharro-com').'">Gharro.com</a> is a property portal for a real estate owner in Islamabad, and we still work on it together.'],
        ['How a project starts', 'With a free call of 30 minutes, or a message. I ask how your team works today and what costs you the most time. Then you get the scope, the timeline and the price in writing, before any work starts.'],
        ['Working across time zones', 'You can book a call at any hour, also in the middle of your working day in the <a href="'.route('usa').'">United States</a>. During the project you get a short written update every week and a private link that always shows the current state.'],
        ['When the code is not mine', 'A good part of my work is systems that somebody else built. I read the code first and tell you honestly what shape it is in, what can be repaired and what is cheaper to build again.'],
        ['After the launch', 'The code, the database and the notes to run it are yours once the project is paid. Bugs in the delivered work are fixed free for 30 days, and I stay available for the next step.'],
    ];
@endphp
<body class="home about">
@include('layouts.partials.header')

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
<section class="hero hx hx-abo three" id="top" data-live>
    @include('layouts.partials.hero-back')
    <div class="hx-in">
        <div class="hx-copy">
            <p class="hx-pill lab in" style="--i:0"><i class="hx-dot red"></i>About</p>
            <h1>
                <span class="ln"><span style="--i:1">The Developer</span></span>
                <span class="ln"><span style="--i:2">Behind the</span></span>
                <span class="ln"><span style="--i:3"><em>Systems</em></span></span>{!! str_replace('class="swoosh"', 'class="swoosh" style="--x:.050em;--y:2.830em;--w:4.200em"', $swoosh) !!}
            </h1>
            <p class="hx-lead in" style="--i:5">I am Ahsan Nawaz, the developer behind Ahsan Systems. I build CRM and SaaS products <b>for agencies and teams.</b></p>
            <div class="hx-cta in" style="--i:6">
                <a href="{{ route('projects') }}" class="btn btn-burg" data-magnet>View Projects <x-hi n="arrow"/></a>
                <a href="{{ route('contact') }}" class="btn btn-line" data-magnet>Start a Project <x-hi n="arrow"/></a>
                @if ($hasCv)<a href="{{ route('cv.download') }}" class="btn btn-line get-cv" data-magnet>Download CV <x-hi n="down"/></a>@endif
            </div>
            <p class="hx-tags in" style="--i:7">Laravel<i></i>CRM<i></i>SaaS<i></i>Real Products</p>
        </div>

        <div class="hx-stage">
            <div class="hx-mid" data-m="8"><div class="hx-board jo">
                <div class="jo-h"><span class="disc-i"><x-hi n="cap"/></span><p><b>My Journey</b><small>Education to Real-World Products</small></p></div>
                <div class="jo-way"><p><span class="disc-i"><x-hi n="cap"/></span><b>BSCS</b><small>2021 to 2025</small></p><i aria-hidden="true"><u></u></i><p><span class="disc-i"><x-hi n="case"/></span><b>Building Products</b><small>For Agencies and Teams</small></p></div>
                <div class="jo-two">
                    <div><h2 class="jo-t">Real Products</h2><ul>@foreach ($products as $project)<li><a href="{{ $project->url }}">@include('layouts.partials.project-logo')<span><b>{{ $project->title }}</b><small>{{ $project->line }}</small></span><x-hi n="right"/></a></li>@endforeach</ul></div>
                    <div class="jo-l"><h2 class="jo-t">Languages</h2><ul>@foreach (['English', 'Urdu', 'Punjabi'] as $l)<li><x-hi n="globe"/><b>{{ $l }}</b></li>@endforeach</ul></div>
                </div>
            </div></div>
            <div class="hx-me" data-m="-6">
                @include('layouts.partials.hero-me')
            </div>
            <div class="hx-chip hk1" style="--i:0" data-m="16" aria-hidden="true"><div><span class="disc-i"><x-hi n="globe"/></span><span><b>Remote</b><small>Worldwide</small></span></div></div>
            <div class="hx-chip hk2" style="--i:1" data-m="22" aria-hidden="true"><div><span class="disc-i"><x-hi n="gear"/></span><span><b>CRM and SaaS</b><small>Laravel Developer</small></span></div></div>
        </div>
    </div>
</section>

{{-- ═════════ MY STORY ═════════ --}}
<section class="tale" id="story" data-live>
    <span class="crest" aria-hidden="true"></span>
    <div class="scene" aria-hidden="true">
        <div class="silk ta-swirl" data-p=".12"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk ta-swirl ta-2" data-p="-.08"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head lined" data-r="up"><p class="eyebrow"><span>{!! $star !!}My Story{!! $star !!}</span></p><h2>My <em>Story</em></h2>{!! $swoosh !!}</div>

        <div class="album">
            <div class="o al-ring1" data-p=".1"><img class="float f1" src="{{ $art('ring-a') }}" alt="" width="560" height="560" loading="lazy" decoding="async"></div>
            <div class="o al-ring2" data-p=".16"><img class="float f2" src="{{ $art('ring-c') }}" alt="" width="620" height="620" loading="lazy" decoding="async"></div>
            <div class="o al-frame" data-r="swing"><div class="frame"><div class="pic">
                <img src="{{ $art('office') }}" alt="" width="840" height="1098" loading="lazy" decoding="async">
                <img class="man" src="{{ $art('me-480') }}" alt="Ahsan Nawaz at his desk" width="480" height="869" loading="lazy" decoding="async">
                <img class="desk" src="{{ $art('desk') }}" alt="" width="840" height="297" loading="lazy" decoding="async">
            </div></div></div>
            {{-- A drawn example screen with neutral labels, not a client's data. --}}
            <div class="o al-dash" data-r="swing2" style="--i:3" aria-hidden="true"><div class="float f5"><div class="slate"><div class="ui ui-harb">
                <aside>@foreach (['Overview', 'Leads', 'Pipeline', 'Campaigns', 'Inbox', 'Clients', 'Tasks', 'Reports', 'Team', 'Settings'] as $i => $l)<span @class(['on' => $i === 1 || $i === 7])><i></i>{{ $l }}</span>@endforeach</aside>
                <div class="ui-main">
                    <div class="ui-top"><b>Key Metrics</b><i></i></div>
                    <div class="tri">
                        <div class="card-ui"><b>Next step</b><p class="call">Follow up with new leads<br>and confirm the demo</p><u></u><u class="w6"></u></div>
                        <div class="card-ui"><b>Activity</b>@foreach (['Emails', 'Calls', 'Meetings', 'Replies'] as $i => $l)<span class="row"><i class="dot"></i><small>{{ $l }}</small><u class="prog" style="--w:{{ 82 - $i * 16 }}%"></u></span>@endforeach</div>
                        <div class="card-ui"><b>Sources</b><div class="pie"><svg viewBox="0 0 42 42">@foreach ([['#7a1433', 27, 0], ['#54504e', 13, 27], ['#d9a75f', 32, 40], ['#c58a43', 28, 72]] as [$c, $v, $o])<circle r="15.9" cx="21" cy="21" pathLength="100" stroke="{{ $c }}" stroke-dasharray="{{ $v - .7 }} 100" stroke-dashoffset="-{{ $o }}"/>@endforeach</svg></div></div>
                    </div>
                    <div class="two">
                        <div class="card-ui"><b>Pipeline</b><svg class="wave" viewBox="0 0 200 52" preserveAspectRatio="none"><path class="area" d="M0 40 22 28 44 36 66 20 92 34 118 10 142 24 168 14 200 4V52H0Z"/><path class="line" pathLength="100" d="M0 40 22 28 44 36 66 20 92 34 118 10 142 24 168 14 200 4"/></svg><div class="bars">@foreach ([[34, 22], [46, 36], [70, 48], [40, 28], [78, 30], [52, 46], [60, 88]] as [$a, $b])<span><i style="--h:{{ $a }}%"></i><i style="--h:{{ $b }}%"></i></span>@endforeach</div></div>
                        <div class="card-ui"><b>Growth</b><u class="w6"></u><svg class="wave tall" viewBox="0 0 200 100" preserveAspectRatio="none"><path class="area" d="M0 88 18 80 34 84 50 66 66 74 84 58 100 64 118 48 134 56 150 42 164 46 178 22 200 6V100H0Z"/><path class="line" pathLength="100" d="M0 88 18 80 34 84 50 66 66 74 84 58 100 64 118 48 134 56 150 42 164 46 178 22 200 6"/></svg></div>
                    </div>
                </div>
            </div></div></div></div>
            <div class="o al-ball" data-p=".2"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
            <div class="o al-pearl" data-p=".26"><img class="float f3" src="{{ $art('ball-pearl') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div>
            <div class="o al-code" data-r="pop" style="--i:6"><div class="float f4"><div class="face"><img src="{{ $art('codeb') }}" alt="" width="320" height="320" loading="lazy" decoding="async"><p>Clean Code.<br>Secure Build.<br>Built to Scale.</p></div></div></div>
        </div>

        <div class="words">
            @foreach ($story as $i => $p)
                <p data-r="left" style="--i:{{ $i * 2 }}"><i class="seal"></i>{{ $p }}</p>
                @if ($i < 2)<span class="rule" data-r="rule" style="--i:{{ $i * 2 + 1 }}" aria-hidden="true"></span>@endif
            @endforeach
            <div class="sign" data-r="sign">
                <svg viewBox="-40 60 5400 1240" role="img" aria-label="Ahsan Nawaz, signature">@foreach (config('signature.strokes') as $i => $d)<path pathLength="100" style="--s:{{ $i }}" d="{{ $d }}"/>@endforeach</svg>
                <span class="sign-line" aria-hidden="true"></span>
                <small>Laravel CRM &amp; SaaS Developer</small>
                @if ($hasCv)<a href="{{ route('cv.download') }}" class="cv">Download my CV {!! $arrow !!}</a>@endif
            </div>
        </div>
    </div>
</section>

{{-- ═════════ PRODUCTS ═════════ --}}
<section class="made" id="products" data-live>
    <span class="crest" aria-hidden="true"></span>
    <div class="scene" aria-hidden="true">
        <div class="silk ma-l" data-p=".1"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk ma-r" data-p="-.1"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}Real Products I Have Built{!! $star !!}</span></p><h2>Real Products I Have Built</h2>{!! $swoosh !!}</div>
        <div class="made-row" style="--many:{{ $products->count() }}">
            @foreach ($products as $i => $project)
                <a @class(['tablet', 'long' => mb_strlen($project->title) > 11, 'far' => mb_strlen($project->line) > 28]) href="{{ $project->url }}" data-r="flip" style="--i:{{ $i }}" data-tilt>
                    <x-pro-art :project="$project" :known="['harboify' => 'about/harboify', 'pargoads' => 'about/pargoads', 'lootism' => 'about/lootism', 'purrquery' => 'about/purrquery']" class="bob"/><b>{{ $project->title }}</b><span>{{ $project->line }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ JOURNEY ═════════ --}}
<section class="road" id="journey" data-live>
    <div class="scene" aria-hidden="true">
        <canvas id="dust" data-dust="flow"></canvas>
        <div class="silk ro-l" data-p=".03"><img src="{{ $art('jour') }}" alt="" width="620" height="620" loading="lazy" decoding="async"></div>
        <div class="silk ro-r" data-p=".03"><img src="{{ $art('jour') }}" alt="" width="620" height="620" loading="lazy" decoding="async"></div>
        <div class="o ro-b1" data-p=".2"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o ro-b2" data-p=".3"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o ro-b3" data-p=".14"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o ro-ring" data-p=".18"><img class="float f1" src="{{ $art('ring-c') }}" alt="" width="620" height="620" loading="lazy" decoding="async"></div>
    </div>
    <svg class="edge road-top" viewBox="0 0 1024 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0-1V0Q512 96 1024 0V-1Z" fill="#fdf5ed"/><path d="M0 0Q512 96 1024 0" fill="none" stroke="url(#g-gold)" stroke-width="1.6"/></svg>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}Journey{!! $star !!}</span></p><h2>My <em>Journey</em></h2>{!! $swoosh !!}</div>
        <ol class="stops" data-track>
            <li class="beam" data-bar aria-hidden="true"><i></i></li>
            <li class="stop s1" data-at=".12"><span class="orb"><img src="{{ $art('cap') }}" alt="Graduation cap for the BSCS degree" width="320" height="320" loading="lazy" decoding="async"></span><b class="when">2021 to 2025</b><h3>BSCS</h3><p>Arid Agriculture<br>University Rawalpindi</p></li>
            <li class="mark m1" data-at=".32" aria-hidden="true"></li>
            <li class="stop s2" data-at=".48"><span class="orb"><img src="{{ $art('code') }}" alt="Code window for building real products" width="320" height="320" loading="lazy" decoding="async"></span><h3>Building<br>Real Products</h3><p>CRM, SaaS, deals and<br>content platforms.</p></li>
            <li class="mark m2" data-at=".64" aria-hidden="true"></li>
            <li class="stop s3" data-at=".8"><span class="orb"><img src="{{ $art('rocket') }}" alt="Rocket for Laravel CRM and SaaS systems" width="320" height="320" loading="lazy" decoding="async"></span><b class="when">Now</b><h3>Laravel CRM and<br>SaaS Systems</h3><p>for agencies and founders.</p></li>
        </ol>
    </div>
    <svg class="edge road-bot" viewBox="0 0 1024 14" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0Q512 16 1024 0V15H0Z" fill="#fdf3ea"/></svg>
</section>

{{-- ═════════ WHAT I DO BEST ═════════ --}}
<section class="best" id="best" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk be-l" data-p=".1"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk be-r" data-p="-.08"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}What I Do Best{!! $star !!}</span></p><h2>What I Do Best</h2>{!! $swoosh !!}</div>
        <div class="best-row">
            @foreach ($best as $i => [$ico, $a, $b, $text, $key])
                <a class="skill" href="{{ route('contact') }}?service={{ $key }}" data-r="rise" style="--i:{{ $i }}" data-tilt>
                    <span class="medal"><img src="{{ $art($ico) }}" alt="{{ $a }} {{ $b }} icon" width="320" height="320" loading="lazy" decoding="async"></span>
                    <h3>{{ $a }}<br>{{ $b }}</h3><p>{{ $text }}</p>{!! $arrow !!}
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ TECH STACK ═════════ --}}
<section class="kit" id="stack" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk ki-l" data-p=".1"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk ki-r" data-p="-.1"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}Tech Stack{!! $star !!}</span></p><h2>My Tech Stack</h2>{!! $swoosh !!}</div>
        <ul class="keys">
            @foreach (App\Models\SkillItem::top()->pluck('name') as $i => $name)
                <li data-r="key" style="--i:{{ $i % 4 * 1.3 + intdiv($i, 4) * 2 }}" data-tilt><i class="bead"></i>{{ $name }}</li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ═════════ BEYOND THE CODE ═════════ --}}
<section class="why more" id="beyond" data-live>
    <span class="crest" aria-hidden="true"></span>
    <div class="scene" aria-hidden="true">
        <div class="silk mo-l" data-p=".06"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk mo-r" data-p="-.06"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="o mo-ring1" data-p=".14"><img class="float f1" src="{{ $art('ring-c') }}" alt="" width="620" height="620" loading="lazy" decoding="async"></div>
        <div class="o mo-ring2" data-p=".2"><img class="float f2" src="{{ $art('ring-c') }}" alt="" width="620" height="620" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}Personal Touch{!! $star !!}</span></p><h2>Beyond the Code</h2>{!! $swoosh !!}</div>
        <div class="more-row">
            @foreach ($beyond as $i => [$ico, $tone, $title, $text])
                <article class="trait" data-r="rise" style="--i:{{ $i }}" data-tilt>
                    <span class="medal {{ $tone }}"><img src="{{ $art($ico) }}" alt="{{ $title }} icon" width="320" height="320" loading="lazy" decoding="async"></span>
                    <h3>{{ $title }}</h3><p>{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ IN PLAIN WORDS ═════════ --}}
<section class="brief" id="plain-words" data-live>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}In Plain Words{!! $star !!}</span></p><h2>Who You Will Work With</h2>{!! $swoosh !!}</div>
        <div class="brief-row">
            @foreach ($brief as $i => [$title, $text])
                <article data-r="rise" style="--i:{{ $i % 3 }}"><h3>{{ $title }}</h3><p>{!! $text !!}</p></article>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ CALL TO ACTION ═════════ --}}
@include('layouts.partials.free-call')

<section class="final fin" data-live>
    <div class="fin-bg" aria-hidden="true">
        <div class="silk fn-burg" data-p=".04"><img src="{{ $art('burg') }}" alt="" width="1000" height="640" loading="lazy" decoding="async"></div>
        <div class="silk fn-l" data-p=".06"><img src="{{ $art('gold') }}" alt="" width="900" height="480" loading="lazy" decoding="async"></div>
        <div class="silk fn-r" data-p=".06"><img src="{{ $art('gold') }}" alt="" width="900" height="480" loading="lazy" decoding="async"></div>
        <div class="o fn-ring" data-p=".1"><img class="float f1" src="{{ $art('ring-d') }}" alt="" width="620" height="620" loading="lazy" decoding="async"></div>
        <div class="o fn-b1" data-p=".16"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o fn-b2" data-p=".22"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
    <svg class="edge fin-line" viewBox="0 0 1024 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0Q512 168 1024 14" fill="none" stroke="url(#g-gold)" stroke-width="2"/></svg>
    <div class="wrap" data-r="up">
        <h2>Let’s Build Something<em>Great Together</em></h2>{!! $swoosh !!}
        <p>Tell me about your CRM, SaaS or API project.</p>
        <a href="{{ route('contact') }}" class="btn btn-burg big" data-magnet>Start a Project {!! $arrow !!}</a>
    </div>
</section>
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
</body>
</html>
