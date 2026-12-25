<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'About',
        'titleFull' => 'About Ahsan Nawaz | Laravel CRM & SaaS Developer',
        'description' => 'Meet Ahsan Nawaz, the Laravel CRM and SaaS developer behind Harboify, PargoAds, Lootism and PurrQuery. Clean, secure systems for leads, campaigns and follow-up.',
        'keywords' => 'about Ahsan Nawaz, Laravel CRM developer, SaaS developer, Laravel developer Pakistan, Harboify, PargoAds, Lootism, PurrQuery',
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
@endphp
<body class="home about">
@include('layouts.partials.header')

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
<section class="hero ah" id="top" data-live>
    <div class="scene" aria-hidden="true">
        <span class="arc arc-1"></span>
        <div class="silk ah-swirl" data-p=".1"><img src="{{ $art('swirl') }}" alt="" width="700" height="700"></div>
        <div class="silk ah-waves" data-p=".05"><img src="{{ $art('waves') }}" alt="" width="1600" height="340"></div>
        <div class="silk ah-waves w2" data-p=".09"><img src="{{ $art('waves') }}" alt="" width="1600" height="340"></div>
        <i class="pearl k1"></i><i class="pearl k2"></i><i class="pearl k3"></i>
    </div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="pill in" style="--i:0">{!! $star !!}About Me</p>
            <h1>
                <span class="ln h-1"><span style="--i:1">The Developer</span></span>
                <span class="ln h-2"><span style="--i:2">Behind the</span></span>
                <span class="ln h-3"><span style="--i:3">Systems.</span></span>{!! $swoosh !!}
            </h1>
            <p class="lead in" style="--i:5">I am Ahsan Nawaz, a Laravel CRM and SaaS developer who builds clean, secure systems for leads, pipelines, campaigns and follow-up.</p>
            <div class="cta in" style="--i:6">
                <a href="{{ route('contact') }}" class="btn btn-burg big" data-magnet>Start a Project {!! $arrow !!}</a>
                @if ($hasCv)
                    <a href="{{ route('cv.download') }}" class="btn btn-line get-cv" data-magnet>Download CV <span class="ringed"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3.500v12m-5-5 5 5 5-5M4.500 20.500h15"/></svg></span></a>
                @else
                    <a href="{{ url('/#work') }}" class="btn btn-line" data-magnet>View My Work <span class="ringed">{!! $arrow !!}</span></a>
                @endif
            </div>
            <ul class="ticks in" style="--i:7">
                <li><svg viewBox="0 0 24 24"><path d="M12 2c3 2 6 3 9 3 0 8-2 14-9 17C5 19 3 13 3 5c3 0 6-1 9-3zM8 12l3 3 5-6"/></svg>Clean Code</li>
                <li><svg viewBox="0 0 24 24"><path d="M5 10.5h14V21H5zM8 10.5V7a4 4 0 0 1 8 0v3.5M12 14.5v3"/></svg>Secure Build</li>
                <li><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5"/><path d="m7.5 12.3 3 3 6-6.5"/></svg>Built to Scale</li>
                <li><svg viewBox="0 0 24 24"><path d="M6 4h12l4 5.5L12 21 2 9.5zM2 9.5h20M8.5 9.5 12 21l3.5-11.5L12 4z"/></svg>Built for Growth</li>
            </ul>
        </div>

        <div class="stage" id="stage">
            <div class="o r1" data-m="14" data-p=".1"><img class="float f1" src="{{ $art('ring-a') }}" alt="" width="560" height="560"></div>
            <div class="o r2" data-m="26" data-p=".18"><img class="float f2" src="{{ $art('ring-b') }}" alt="" width="320" height="320"></div>
            <div class="o b1" data-m="20" data-p=".14"><img class="float f3" src="{{ $art('ball-burg') }}" alt="" width="260" height="260"></div>
            <div class="o gate" data-m="6"><div class="gate-in">
                <div class="room" data-m="-9"><img src="{{ $art('room') }}" alt="" width="716" height="1280"></div>
                <div class="me" data-m="7"><img src="{{ $art('me') }}" srcset="{{ $art('me-480') }} 480w, {{ $art('me') }} 601w" sizes="(max-width: 860px) 56vw, 430px" width="601" height="1088" alt="Ahsan Nawaz, Laravel CRM and SaaS developer, in a black suit with his arms crossed" fetchpriority="high"></div>
            </div><span class="shine" aria-hidden="true"></span></div>
            <div class="o b2" data-m="34" data-p=".12"><img class="float f3" src="{{ $art('ball-burg') }}" alt="" width="260" height="260"></div>
            <div class="o chip c-lar" data-m="24" style="--i:0"><div class="float f4"><div class="face">
                <svg class="lar" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.642 5.43a.364.364 0 01.014.1v5.149c0 .135-.073.26-.189.326l-4.323 2.49v4.934a.378.378 0 01-.188.326L9.93 23.949a.316.316 0 01-.066.027c-.008.002-.016.008-.024.01a.348.348 0 01-.192 0c-.011-.002-.02-.008-.03-.012-.02-.008-.042-.014-.062-.025L.533 18.755a.376.376 0 01-.189-.326V2.974c0-.033.005-.066.014-.098.003-.012.01-.02.014-.032a.369.369 0 01.023-.058c.004-.013.015-.022.023-.033l.033-.045c.012-.01.025-.018.037-.027.014-.012.027-.024.041-.034H.53L5.043.05a.375.375 0 01.375 0L9.93 2.647h.002c.015.01.027.021.04.033l.038.027c.013.014.02.03.033.045.008.011.02.021.025.033.01.02.017.038.024.058.003.011.01.021.013.032.01.031.014.064.014.098v9.652l3.76-2.164V5.527c0-.033.004-.066.013-.098.003-.01.01-.02.013-.032a.487.487 0 01.024-.059c.007-.012.018-.02.025-.033.012-.015.021-.03.033-.043.012-.012.025-.02.037-.028.014-.01.026-.023.041-.032h.001l4.513-2.598a.375.375 0 01.375 0l4.513 2.598c.016.01.027.021.042.031.012.01.025.018.036.028.013.014.022.03.034.044.008.012.019.021.024.033.011.02.018.04.024.06.006.01.012.021.015.032zm-.74 5.032V6.179l-1.578.908-2.182 1.256v4.283zm-4.51 7.75v-4.287l-2.147 1.225-6.126 3.498v4.325zM1.093 3.624v14.588l8.273 4.761v-4.325l-4.322-2.445-.002-.003H5.04c-.014-.01-.025-.021-.04-.031-.011-.01-.024-.018-.035-.027l-.001-.002c-.013-.012-.021-.025-.031-.04-.01-.011-.021-.022-.028-.036h-.002c-.008-.014-.013-.031-.02-.047-.006-.016-.014-.027-.018-.043a.49.49 0 01-.008-.057c-.002-.014-.006-.027-.006-.041V5.789l-2.18-1.257zM5.23.81L1.47 2.974l3.76 2.164 3.758-2.164zm1.956 13.505l2.182-1.256V3.624l-1.58.91-2.182 1.255v9.435zm11.581-10.95l-3.76 2.163 3.76 2.163 3.759-2.164zm-.376 4.978L16.21 7.087 14.63 6.18v4.283l2.182 1.256 1.58.908zm-8.65 9.654l5.514-3.148 2.756-1.572-3.757-2.163-4.323 2.489-3.941 2.27z"/></svg>
                <b>Laravel CRM</b><small>Leads • Pipelines • Follow-up</small></div></div></div>
            <div class="o chip c-saas" data-m="30" style="--i:1"><div class="float f5"><div class="face"><img src="{{ $art('layers') }}" alt="" width="320" height="320"><b>SaaS Products</b><small>Multi-tenant • Scalable</small></div></div></div>
            <div class="o chip c-rest" data-m="20" style="--i:2"><div class="float f4"><div class="face"><img src="{{ $art('chain') }}" alt="" width="320" height="320"><b>REST APIs</b><small>Clean • Secure • Connected</small></div></div></div>
            <div class="o b3" data-m="38" data-p=".08"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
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
            <li class="stop s1" data-at=".12"><span class="orb"><img src="{{ $art('cap') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></span><b class="when">2021 to 2025</b><h3>BSCS</h3><p>Arid Agriculture<br>University Rawalpindi</p></li>
            <li class="mark m1" data-at=".32" aria-hidden="true"></li>
            <li class="stop s2" data-at=".48"><span class="orb"><img src="{{ $art('code') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></span><h3>Building<br>Real Products</h3><p>CRM, SaaS, deals and<br>content platforms.</p></li>
            <li class="mark m2" data-at=".64" aria-hidden="true"></li>
            <li class="stop s3" data-at=".8"><span class="orb"><img src="{{ $art('rocket') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></span><b class="when">Now</b><h3>Laravel CRM and<br>SaaS Systems</h3><p>for agencies and founders.</p></li>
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
                    <span class="medal"><img src="{{ $art($ico) }}" alt="" width="320" height="320" loading="lazy" decoding="async"></span>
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
                    <span class="medal {{ $tone }}"><img src="{{ $art($ico) }}" alt="" width="320" height="320" loading="lazy" decoding="async"></span>
                    <h3>{{ $title }}</h3><p>{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ CALL TO ACTION ═════════ --}}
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
