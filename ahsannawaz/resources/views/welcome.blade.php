<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'titleFull' => 'Laravel CRM & SaaS Developer | Ahsan Nawaz',
        'description' => 'Ahsan Nawaz builds custom Laravel CRM and SaaS systems for agencies: lead pipelines, email campaigns, REST APIs, admin panels and dashboards. Start a project.',
        'keywords' => 'Laravel CRM developer, SaaS developer, custom CRM development, multi-tenant SaaS, Laravel developer Pakistan, REST API developer, admin panel development',
        'type' => 'profile',
        'themeColor' => '#fdf4ea',
    ])
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin.woff2') }}">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/figtree-latin.woff2') }}">
    {{-- Entrance animations start hidden only when scripts run. If the script
         file never arrives, the class comes off again and everything shows. --}}
    <script>
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
            document.documentElement.classList.add('js');
            setTimeout(function () { if (!window.homeReady) document.documentElement.classList.remove('js'); }, 4000);
        }
    </script>
    @styles('welcome')
</head>
@php
    $art = fn (string $name) => asset("images/home/{$name}.webp");
    $nav = [
        ['Home', url('/'), 'home'], ['Work', '#work', 'work'], ['Services', '#services', 'services'],
        ['Process', '#process', 'process'], ['About', route('about'), ''], ['Contact', route('contact'), ''],
    ];
    $arrow = '<svg class="arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h17m-6-6 6 6-6 6"/></svg>';
    $swoosh = '<svg class="swoosh" viewBox="0 0 440 18" preserveAspectRatio="none" aria-hidden="true"><path d="M0 13C90 3 250-3 440 14 280 5 130 8 3 17Z" fill="url(#g-gold)"/></svg>';
    $products = [
        ['harboify', 'Harboify', 'CRM & Email Outreach'], ['pargoads', 'PargoAds', 'Campaign Platform'],
        ['lootism', 'Lootism', 'Deals Platform'], ['purrquery', 'PurrQuery', 'Cat Guides & Tools'],
    ];
    $services = [
        ['crm', 'burg', 'Custom CRM Systems', 'Leads, pipelines and follow-up in one clean system.', 'laravel'],
        ['layers', 'pale', 'Multi-Tenant SaaS', 'Secure, scalable SaaS for multiple teams & clients.', 'laravel'],
        ['code', 'gold', 'REST APIs & Integrations', 'Reliable APIs that connect your tools and data.', 'api'],
        ['dash', 'burg', 'Admin Panels & Dashboards', 'Powerful insights and control at a glance.', 'admin'],
    ];
    $steps = [
        ['search', 'Discover', 'We define goals, features & scope.', 'n1'], ['design', 'Design', 'Clean UI & system structure.', 'n2'],
        ['code', 'Build', 'Laravel development & integrations.', 'n3'], ['rocket', 'Launch & Support', 'Deploy, test & grow with confidence.', 'n4'],
    ];
    $stack = [['laravel', 'Laravel'], ['php', 'PHP'], ['mysql', 'MySQL'], ['api', 'REST API'], ['react', 'React'], ['js', 'JavaScript'], ['tailwind', 'Tailwind CSS'], ['stripe', 'Stripe']];
    $why = [
        ['target', 'Business First', 'I build around your workflow and revenue goals — not just features.'],
        ['shield', 'Clean, Secure Code', 'Structured Laravel code that is maintainable, secure and ready to scale.'],
        ['chat', 'Clear Communication', 'Direct updates, clear timelines and no confusion — just progress.'],
    ];
    // Bar heights for the drawn dashboards. Decoration only, so no figures are shown.
    $bars = [[46, 28], [54, 30], [84, 36], [50, 36], [74, 40], [98, 60]];
    $barsWide = [[30, 18], [82, 34], [48, 36], [66, 36], [54, 32], [84, 36], [80, 50], [68, 40], [100, 58]];
@endphp
<body class="home">
<svg width="0" height="0" class="defs" aria-hidden="true"><defs>
    <linearGradient id="g-gold" x1="0" x2="1"><stop stop-color="#f3d59b"/><stop offset=".3" stop-color="#b9782f"/><stop offset=".6" stop-color="#e9bb72"/><stop offset="1" stop-color="#d9a55c" stop-opacity=".25"/></linearGradient>
    <linearGradient id="g-ico" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#e3ab63"/><stop offset="1" stop-color="#9f6426"/></linearGradient>
    <linearGradient id="g-orbit" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#ffe6b0"/><stop offset=".35" stop-color="#c98433"/><stop offset=".65" stop-color="#ffdf9f"/><stop offset="1" stop-color="#a6651f"/></linearGradient>
</defs></svg>

<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header" id="mainHeader">
    <div class="wrap bar">
        <a href="{{ url('/') }}" class="brand" aria-label="Ahsan Nawaz, Laravel CRM and SaaS developer, home">
            <img src="{{ asset('images/brand/ai-header-580.webp') }}" srcset="{{ asset('images/brand/ai-header-290.webp') }} 290w, {{ asset('images/brand/ai-header-580.webp') }} 580w, {{ asset('images/brand/ai-header-870.webp') }} 870w" sizes="290px" width="290" height="51" alt="Ahsan Nawaz" fetchpriority="high">
        </a>
        <nav class="nav" id="nav" aria-label="Primary">
            @foreach ($nav as [$label, $href, $spy])
                <a href="{{ $href }}" @if ($spy) data-spy="{{ $spy }}" @endif @class(['on' => $spy === 'home'])>{{ $label }}</a>
            @endforeach
            <a href="{{ route('contact') }}" class="btn btn-burg nav-cta">Start a Project</a>
        </nav>
        <a href="{{ route('contact') }}" class="btn btn-burg hire" data-magnet>Hire Me <span class="coin">{!! $arrow !!}</span></a>
        <button class="burger" id="burger" aria-label="Menu" aria-expanded="false" aria-controls="nav"><i></i><i></i></button>
    </div>
    <span class="progress" id="progress" aria-hidden="true"></span>
</header>

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
<section class="hero" id="home" data-live>
    <div class="scene" aria-hidden="true">
        <span class="arc arc-1"></span><span class="arc arc-2"></span>
        <div class="silk silk-hero" data-p=".07"><img src="{{ $art('silk-cream') }}" alt="" width="1100" height="460"></div>
        <div class="silk silk-hero-r" data-p=".1"><img src="{{ $art('silk-gold') }}" alt="" width="860" height="860"></div>
    </div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="pill in" style="--i:0"><i class="bead"></i><b>Laravel</b> CRM &amp; SaaS Developer</p>
            <h1>
                <span class="ln l1"><span style="--i:1">I Build CRM &amp;</span></span>
                <span class="ln l2"><span style="--i:2">SaaS Systems</span></span>{!! $swoosh !!}
                <span class="ln l3"><span style="--i:3">That Help Agencies</span></span>
                <span class="ln l3"><span style="--i:4">Close Deals</span></span>{!! $swoosh !!}
            </h1>
            <p class="lead in" style="--i:5">Custom Laravel systems for leads, pipelines, campaigns and follow-up — built clean, secure and ready to grow.</p>
            <div class="cta in" style="--i:6">
                <a href="{{ route('contact') }}" class="btn btn-burg big" data-magnet>Start a Project <span class="coin line">{!! $arrow !!}</span></a>
                <a href="#work" class="btn btn-line" data-magnet>View My Work {!! $arrow !!}</a>
            </div>
            <ul class="ticks in" style="--i:7">
                <li><svg viewBox="0 0 24 24"><path d="m7 7-5 5 5 5M17 7l5 5-5 5M14 4l-4 16"/></svg>Clean Code</li>
                <li><svg viewBox="0 0 24 24"><path d="M12 2c3 2 6 3 9 3 0 8-2 14-9 17C5 19 3 13 3 5c3 0 6-1 9-3zM8 12l3 3 5-6"/></svg>Secure Build</li>
                <li><svg viewBox="0 0 24 24"><path d="M3 21v-5h3v5zM8.5 21v-8h3v8zM14 21V10h3v11zM19.5 21V7h2v14zM3 11l6-4 4 1 8-6"/></svg>Built to Scale</li>
            </ul>
        </div>

        <div class="stage" id="stage">
            <div class="o ring-a" data-m="14" data-p=".1"><img class="float f1" src="{{ $art('ring-a') }}" alt="" width="560" height="560"></div>
            <div class="o ring-b" data-m="26" data-p=".18"><img class="float f2" src="{{ $art('ring-b') }}" alt="" width="320" height="320"></div>
            <div class="o arch" data-m="6">
                <div class="arch-in">
                    <img src="{{ $art('ahsan-hero') }}" srcset="{{ $art('ahsan-hero-640') }} 640w, {{ $art('ahsan-hero') }} 1024w" sizes="(max-width: 860px) 80vw, 680px" width="1024" height="1280" alt="Ahsan Nawaz, Laravel CRM and SaaS developer, in a black suit with his arms crossed" fetchpriority="high">
                </div>
            </div>
            <div class="o ball-c" data-m="34" data-p=".14"><img class="float f3" src="{{ $art('ball-copper') }}" alt="" width="260" height="260"></div>

            {{-- A drawn example of the kind of system on offer, not a real client's screen. --}}
            <div class="o board-w" data-m="10" aria-hidden="true"><div class="board" id="board"><div class="ui ui-hero">
                <aside>@foreach (['Home', 'Leads', 'Pipeline', 'Campaigns', 'Follow-up', 'Clients', 'Reports', 'Settings'] as $i => $l)<span @class(['on' => $i === 0])><i></i>{{ $l }}</span>@endforeach</aside>
                <div class="ui-main">
                    <div class="ui-top"><b>Pipeline Overview</b><img src="{{ $art('ahsan-face') }}" alt="" width="96" height="96"></div>
                    <div class="kan">@foreach (['New Leads', 'In Discussion', 'Proposal', 'Won'] as $i => $c)<div><b>{{ $c }}</b><p><i class="av a{{ $i }}"></i><span><u></u><u></u></span></p><u class="w8"></u><u class="w6"></u><em></em></div>@endforeach</div>
                    <div class="duo">
                        <div class="card-ui"><b>Monthly Pipeline</b><div class="bars">@foreach ($bars as [$a, $b])<span><i style="--h:{{ $a }}%"></i><i style="--h:{{ $b }}%"></i></span>@endforeach</div></div>
                        <div class="card-ui"><b>Lead Sources</b><div class="pie"><svg viewBox="0 0 42 42">@foreach ([['#6d0f2c', 24, 0], ['#d9a75f', 20, 24], ['#c58a43', 18, 44], ['#e8c48c', 20, 62], ['#efb6a2', 18, 82]] as [$c, $v, $o])<circle r="15.9" cx="21" cy="21" pathLength="100" stroke="{{ $c }}" stroke-dasharray="{{ $v - .7 }} 100" stroke-dashoffset="-{{ $o }}"/>@endforeach</svg><ul><li>Email</li><li>Referral</li><li>Website</li><li>Social</li></ul></div></div>
                    </div>
                </div>
            </div></div></div>

            <div class="o glass g-lead" data-m="24" aria-hidden="true"><div class="float f4"><img src="{{ $art('people') }}" alt="" width="320" height="320"><b>Lead Pipeline</b><small>Deals in progress</small><span class="meter"><i></i></span></div></div>
            <div class="o glass g-camp" data-m="30" aria-hidden="true"><div class="float f5"><img src="{{ $art('envelope') }}" alt="" width="320" height="320"><b>Campaigns</b><small>Email &amp; Follow-up</small><span class="dots"><i></i><i></i><i></i><i></i></span></div></div>
            <p class="o tag3" data-m="18"><i class="bead"></i>Laravel <s>•</s> SaaS <s>•</s> CRM</p>
        </div>
    </div>
</section>

{{-- ═════════ PRODUCTS ═════════ --}}
<section class="products" data-live>
    <span class="dais d1" aria-hidden="true"></span><span class="dais d2" aria-hidden="true"></span>
    <div class="wrap">
        <h2 class="ruled" data-r="up"><span>Real products I have built</span></h2>
        <ul class="plates">
            @foreach ($products as $i => [$ico, $name, $what])
                <li class="plate p{{ $i }}" data-r="flip" style="--i:{{ $i }}" data-tilt>
                    <img class="bob" src="{{ $art($ico) }}" alt="" width="320" height="320"><b>{{ $name }}</b><span>{{ $what }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ═════════ SERVICES ═════════ --}}
<section class="services" id="services" data-live>
    <div class="scene" aria-hidden="true">
        <span class="hill hill-top"></span>
        <div class="silk silk-svc-l" data-p=".12"><img src="{{ $art('silk-pale') }}" alt="" width="700" height="1100" loading="lazy" decoding="async"></div>
        <div class="silk silk-svc-r" data-p="-.1"><img src="{{ $art('silk-gold') }}" alt="" width="860" height="860" loading="lazy" decoding="async"></div>
        <span class="hill hill-bot"></span>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>Services</span></p><h2>What I Build For You</h2>{!! $swoosh !!}</div>
        <div class="svc-row">
            @foreach ($services as $i => [$ico, $tone, $title, $text, $key])
                <a class="svc" href="{{ route('contact') }}?service={{ $key }}" data-r="rise" style="--i:{{ $i }}" data-tilt>
                    <span class="disc {{ $tone }}"><img src="{{ $art($ico) }}" alt="" width="320" height="320" loading="lazy" decoding="async"></span>
                    <h3>{{ $title }}</h3><p>{{ $text }}</p>{!! $arrow !!}
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ FEATURED WORK ═════════ --}}
<section class="work" id="work" data-live>
    <div class="scene" aria-hidden="true"><div class="hoops" data-p=".14"><i></i><i></i><i></i></div></div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>Featured Work</span></p><h2>Featured Work</h2>{!! $swoosh !!}</div>
        <p class="aside" data-r="left">Selected platforms built with Laravel — clean UI, solid logic.</p>

        {{-- The screens below are drawn illustrations with neutral labels. --}}
        <div class="work-grid">
            <a class="job" href="https://harboify.com" target="_blank" rel="noopener" data-r="left3" data-tilt>
                <span class="shot" aria-hidden="true"><span class="ui ui-harb">
                    <aside><strong><img src="{{ $art('harboify') }}" alt="" loading="lazy" decoding="async" width="320" height="320">Harboify</strong>@foreach (['Home', 'Leads', 'Sequences', 'Pipeline', 'Mailboxes', 'Inbox', 'Campaigns', 'Verification', 'Settings'] as $i => $l)<span @class(['on' => $i === 1])><i></i>{{ $l }}</span>@endforeach</aside>
                    <span class="ui-main"><span class="ui-bar"><small>Leads</small><em></em><img src="{{ $art('ahsan-face') }}" alt="" loading="lazy" decoding="async" width="96" height="96"></span>
                        <span class="ui-title"><b>CRM &amp; Email Outreach</b><q>+ New lead</q></span>
                        <span class="trio"><span class="card-ui"><b>Recent leads</b>@for ($i = 0; $i < 4; $i++)<span class="row"><i class="av a{{ $i }}"></i><u></u></span>@endfor</span><span class="card-ui"><b>Sequences</b>@foreach (['Intro', 'Follow-up', 'Reminder', 'Closing'] as $i => $l)<span class="row"><small>{{ $l }}</small><u class="prog" style="--w:{{ 80 - $i * 15 }}%"></u></span>@endforeach</span><span class="card-ui"><b>Replies</b><span class="bars">@foreach ([[24, 40], [52, 32], [62, 36], [98, 72]] as [$a, $b])<span><i style="--h:{{ $a }}%"></i><i style="--h:{{ $b }}%"></i></span>@endforeach</span></span></span>
                        <span class="tbl">@for ($i = 0; $i < 6; $i++)<span><i></i><small>{{ $i ? 'Contact' : 'Name' }}</small><small>{{ $i ? 'Company' : 'Company' }}</small><small>{{ $i ? 'Email step' : 'Step' }}</small><small>{{ $i ? 'Open' : 'State' }}</small>@if ($i)<q>Active</q>@else<small>Status</small>@endif</span>@endfor</span>
                    </span></span></span>
                <h3>Harboify — CRM &amp; Email Outreach</h3><span class="tags"><b>Laravel</b><i>SaaS</i><i>API</i></span>{!! $arrow !!}
            </a>
            <a class="job" href="https://pargoads.com" target="_blank" rel="noopener" data-r="right3" data-tilt>
                <span class="shot" aria-hidden="true"><span class="ui ui-light">
                    <aside><strong><img src="{{ $art('pargoads') }}" alt="" loading="lazy" decoding="async" width="320" height="320">PargoAds</strong>@foreach (['Dashboard', 'Campaigns', 'Contacts', 'Lists', 'Templates', 'Queues', 'Servers', 'Reports', 'Settings'] as $i => $l)<span @class(['on' => $i === 0])><i></i>{{ $l }}</span>@endforeach</aside>
                    <span class="ui-main"><span class="ui-bar"><small>Campaign Platform</small><em class="gold"></em><img src="{{ $art('ahsan-face') }}" alt="" loading="lazy" decoding="async" width="96" height="96"></span>
                        <span class="ui-title ttl"><b>PargoAds<small>Campaign Platform</small></b><q class="ghost">+ New</q></span>
                        <span class="wide"><span class="card-ui"><span class="bars">@foreach ($barsWide as [$a, $b])<span><i style="--h:{{ $a }}%"></i><i style="--h:{{ $b }}%"></i></span>@endforeach</span></span><span class="card-ui"><b>Delivery</b>@foreach (['Sent', 'Opened', 'Clicked', 'Bounced'] as $l)<span class="row"><i class="dot"></i><small>{{ $l }}</small></span>@endforeach</span></span>
                        <span class="tbl">@for ($i = 0; $i < 4; $i++)<span><i></i><small>{{ $i ? 'Campaign' : 'Name' }}</small><small>{{ $i ? 'Contact list' : 'List' }}</small><small>{{ $i ? 'Template' : 'Template' }}</small><small>{{ $i ? 'Queue' : 'Queue' }}</small>@if ($i)<q>Sending</q>@else<small>Status</small>@endif</span>@endfor</span>
                    </span></span></span>
                <h3>PargoAds — Campaign Platform</h3><span class="tags"><b>Laravel</b><i>SaaS</i></span>{!! $arrow !!}
            </a>
            <a class="job" href="{{ route('projects') }}" data-r="left3" data-tilt>
                <span class="shot" aria-hidden="true"><span class="ui ui-light">
                    <aside><strong><img src="{{ $art('lootism') }}" alt="" loading="lazy" decoding="async" width="320" height="320">Lootism</strong>@foreach (['Deals', 'Stores', 'Coupons', 'Categories', 'Products', 'Imports', 'Reviews', 'Settings'] as $i => $l)<span @class(['on' => $i === 0])><i></i>{{ $l }}</span>@endforeach</aside>
                    <span class="ui-main"><span class="ui-bar"><small>Deals Platform</small><em class="gold"></em><img src="{{ $art('ahsan-face') }}" alt="" loading="lazy" decoding="async" width="96" height="96"></span>
                        <span class="ui-title ttl"><b>Lootism<small>Deals and coupons</small></b><q class="ghost">+ Deal</q></span>
                        <span class="deals">@foreach ([1, 2, 3, 4, 2, 1, 4, 3] as $d)<span><img src="{{ $art("deal-{$d}") }}" alt="" loading="lazy" decoding="async" width="222" height="186"><q>Deal</q><b>Store deal</b><small>View coupon</small></span>@endforeach</span>
                    </span></span></span>
                <h3>Lootism — Deals Platform</h3><span class="tags"><b>Laravel</b><i>Deals</i></span>{!! $arrow !!}
            </a>
            <a class="job" href="https://purrquery.com" target="_blank" rel="noopener" data-r="right3" data-tilt>
                <span class="shot" aria-hidden="true"><span class="ui ui-light">
                    <aside><strong><img src="{{ $art('purrquery') }}" alt="" loading="lazy" decoding="async" width="320" height="320">PurrQuery</strong>@foreach (['Home', 'Guides', 'Cat Names', 'Breeds', 'Health', 'Tools', 'Articles', 'About'] as $i => $l)<span @class(['on' => $i === 0])><i></i>{{ $l }}</span>@endforeach</aside>
                    <span class="ui-main"><span class="ui-bar"><small>Home</small><em class="gold"></em><img src="{{ $art('ahsan-face') }}" alt="" loading="lazy" decoding="async" width="96" height="96"></span>
                        <span class="purr"><span class="hero-cat"><b>PurrQuery</b><u></u><u class="w6"></u><q>Read guides</q><img src="{{ $art('cat') }}" alt="" loading="lazy" decoding="async" width="321" height="222"></span><span class="card-ui"><b>Cat names</b><u></u><u></u><u class="w6"></u><q>Generate</q></span>
                        @foreach (['Guides', 'Free tools', 'Breeds & care'] as $l)<span class="card-ui"><img src="{{ $art('purrquery') }}" alt="" loading="lazy" decoding="async" width="320" height="320"><b>{{ $l }}</b><u></u><u></u><u class="w6"></u><q>Open</q></span>@endforeach</span>
                    </span></span></span>
                <h3>PurrQuery — Cat Guides &amp; Tools</h3><span class="tags"><b>PHP</b><i>Tools</i></span>{!! $arrow !!}
            </a>
        </div>
    </div>
</section>

{{-- ═════════ PROCESS ═════════ --}}
<section class="process" id="process" data-live>
    <svg class="edge edge-top" viewBox="0 0 1024 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 60V32C150 14 330 32 560 34S900 28 1024 2V60Z" fill="#0f0d0c"/><path d="M0 32C150 14 330 32 560 34S900 28 1024 2" fill="none" stroke="#c98f4c" stroke-opacity=".5"/></svg>
    <div class="scene" aria-hidden="true">
        <canvas id="dust"></canvas>
        <span class="lines"></span>
        <div class="silk silk-pr-l" data-p=".1"><img src="{{ $art('silk-burg') }}" alt="" width="1000" height="600" loading="lazy" decoding="async"></div>
        <div class="silk silk-pr-r" data-p="-.08"><img src="{{ $art('silk-gold') }}" alt="" width="860" height="860" loading="lazy" decoding="async"></div>
        <div class="o pr-ring" data-p=".16"><img class="float f1" src="{{ $art('ring-c') }}" alt="" width="620" height="620" loading="lazy" decoding="async"></div>
        <div class="o pr-ball" data-p=".26"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>Process</span></p><h2>From Idea To Launch</h2>{!! $swoosh !!}</div>
        <div class="orbit" data-r="orbit">
            <svg viewBox="0 0 720 340" aria-hidden="true">
                <g transform="rotate(-3 354 170)" fill="none">
                    <ellipse class="t1" cx="354" cy="172" rx="262" ry="138"/><ellipse class="t1" cx="380" cy="166" rx="236" ry="112"/><ellipse class="t1" cx="340" cy="176" rx="284" ry="150"/>
                    <ellipse class="glow" cx="354" cy="170" rx="246" ry="126" pathLength="100"/><ellipse class="main" cx="354" cy="170" rx="246" ry="126" pathLength="100"/>
                    <ellipse class="comet halo" cx="354" cy="170" rx="246" ry="126" pathLength="100"/><ellipse class="comet" cx="354" cy="170" rx="246" ry="126" pathLength="100"/><ellipse class="comet c2" cx="354" cy="170" rx="246" ry="126" pathLength="100"/>
                </g>
            </svg>
            <ol>
                @foreach ($steps as $i => [$ico, $title, $text, $pos])
                    <li class="node {{ $pos }}" style="--i:{{ $i }}"><img src="{{ $art($ico) }}" alt="" width="320" height="320" loading="lazy" decoding="async"><h3>{{ $title }}</h3><p>{{ $text }}</p></li>
                @endforeach
            </ol>
        </div>
    </div>
    <svg class="edge edge-bot" viewBox="0 0 1024 52" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0Q512 104 1024 0V52H0Z" fill="#fdf3e8"/><path d="M0 0Q512 104 1024 0" fill="none" stroke="#e2b478" stroke-opacity=".7"/></svg>
</section>

{{-- ═════════ TECH STACK ═════════ --}}
<section class="tech" id="stack" data-live>
    <div class="scene" aria-hidden="true">
        <div class="o te-ball" data-p=".2"><img class="float f2" src="{{ $art('ball-pearl') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div>
        <span class="tube tube-l"></span><span class="tube tube-r"></span>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>Tech Stack</span></p><h2>My Tech Stack</h2>{!! $swoosh !!}</div>
        <ul class="tiles">
            @foreach ($stack as $i => [$ico, $name])
                <li class="tile" data-r="flip" style="--i:{{ $i % 4 }}" data-tilt><img class="bob b-{{ $ico }}" src="{{ $art($ico) }}" alt="" width="320" height="320" loading="lazy" decoding="async"><b>{{ $name }}</b></li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ═════════ WHY ME ═════════ --}}
<section class="why" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk silk-why-l" data-p=".08"><img src="{{ $art('silk-cream') }}" alt="" width="1100" height="460" loading="lazy" decoding="async"></div>
        <div class="silk silk-why-r" data-p="-.06"><img src="{{ $art('silk-gold') }}" alt="" width="860" height="860" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>Why Me</span></p><h2>Why Agencies Work With Me</h2>{!! $swoosh !!}</div>
        <div class="why-row">
            @foreach ($why as $i => [$ico, $title, $text])
                <article class="reason" data-r="rise" style="--i:{{ $i }}" data-tilt>
                    <svg class="slab" viewBox="0 0 272 236" preserveAspectRatio="none" aria-hidden="true"><path class="s3" d="M34 14H84C120 14 150 38 236 44Q266 46 268 74V196Q268 220 240 226C190 238 120 226 60 220 24 216 8 206 6 184V46Q8 16 34 14Z"/><path class="s2" d="M34 10H84C120 10 150 34 236 40Q266 42 268 68V188Q268 212 240 218C190 230 120 218 60 212 24 208 8 198 6 176V42Q8 12 34 10Z"/><path class="s1" d="M46 22H92C126 22 150 44 230 50Q256 52 258 76V180Q258 202 234 208C188 220 124 208 66 202 34 199 20 190 18 170V52Q20 24 46 22Z"/></svg>
                    <span class="disc pale"><img src="{{ $art($ico) }}" alt="" width="320" height="320" loading="lazy" decoding="async"></span>
                    <h3>{{ $title }}</h3><p>{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ CALL TO ACTION ═════════ --}}
<section class="final" data-live>
    <svg class="edge edge-cta" viewBox="0 0 1024 82" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0Q512 160 1024 0V82H0Z" fill="#15110f"/><path d="M0 0Q512 160 1024 0" fill="none" stroke="url(#g-gold)" stroke-width="1.6"/></svg>
    <div class="scene" aria-hidden="true">
        <span class="lines"></span>
        <div class="silk silk-fi-l" data-p=".05"><img src="{{ $art('silk-gold') }}" alt="" width="860" height="860" loading="lazy" decoding="async"></div>
        <div class="silk silk-fi-r" data-p="-.05"><img src="{{ $art('silk-gold') }}" alt="" width="860" height="860" loading="lazy" decoding="async"></div>
        <div class="o fi-ring" data-p=".1"><img class="float f1" src="{{ $art('ring-d') }}" alt="" width="620" height="620" loading="lazy" decoding="async"></div>
        <div class="o fi-b1" data-p=".16"><img class="float f3" src="{{ $art('ball-copper') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o fi-b2" data-p=".22"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap" data-r="up">
        <h2>Let’s Build Your <em>Next System</em></h2>{!! $swoosh !!}
        <p>Tell me about your CRM, SaaS or API project.</p>
        <a href="{{ route('contact') }}" class="btn btn-burg big" data-magnet>Start a Project <span class="coin line">{!! $arrow !!}</span></a>
    </div>
</section>
</main>

<footer class="foot">
    <div class="wrap">
        <a href="{{ url('/') }}" class="foot-logo" aria-label="Ahsan Nawaz, home"><img src="{{ asset('images/brand/ai-footer-580.webp') }}" width="580" height="102" loading="lazy" decoding="async" alt="Ahsan Nawaz"></a>
        <nav aria-label="Footer">@foreach ($nav as [$label, $href, $spy])<a href="{{ $href }}">{{ $label }}</a>@endforeach</nav>
        <div class="social">
            <a href="{{ config('social.linkedin') }}" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M4.5 9H8v11H4.500zM6.250 3.800a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM10 9h3.300v1.500c.6-1 1.8-1.8 3.5-1.8 3 0 4.2 1.8 4.2 5V20h-3.500v-5.700c0-1.6-.5-2.6-1.9-2.6-1.5 0-2.1 1.1-2.1 2.600V20H10z"/></svg></a>
            <a href="{{ config('social.github') }}" target="_blank" rel="noopener" aria-label="GitHub"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.500a10.5 10.5 0 0 0-3.3 20.500c.5.1.7-.2.7-.5v-2c-2.9.6-3.5-1.2-3.5-1.2-.5-1.2-1.2-1.5-1.2-1.5-1-.7.1-.7.1-.7 1 .1 1.6 1.1 1.6 1.1 1 1.6 2.5 1.2 3.1.9.1-.7.4-1.2.7-1.4-2.4-.3-4.8-1.2-4.8-5.2 0-1.2.4-2.1 1.1-2.8-.1-.3-.5-1.4.1-2.9 0 0 .9-.3 2.9 1.100a10 10 0 0 1 5.3 0c2-1.4 2.9-1.1 2.9-1.1.6 1.5.2 2.6.1 2.9.7.7 1.1 1.7 1.1 2.8 0 4-2.5 4.9-4.8 5.2.4.3.7 1 .7 1.900v2.900c0 .3.2.6.7.5A10.5 10.5 0 0 0 12 1.500z"/></svg></a>
            <a href="{{ route('contact') }}" aria-label="Send a message"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M3 5h18a1 1 0 0 1 1 1v.6l-10 6-10-6V6a1 1 0 0 1 1-1zm-1 4 10 6 10-6v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/></svg></a>
        </div>
        <p class="copy"><span>&copy; {{ date('Y') }} Ahsan Nawaz</span></p>
    </div>
</footer>

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
</body>
</html>
