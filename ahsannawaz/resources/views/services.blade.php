<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'Services',
        'titleFull' => 'Laravel CRM, SaaS & API Development Services | Ahsan Nawaz',
        'description' => 'Custom Laravel CRM systems, multi-tenant SaaS, REST APIs, admin panels, email outreach, Stripe billing, security, servers and rescue work for agencies and founders.',
        'keywords' => 'Laravel CRM development, multi-tenant SaaS development, REST API development, Laravel admin panel, Stripe billing Laravel, fix Laravel application',
        'type' => 'website',
        'themeColor' => '#fdf4ea',
    ])
    @include('layouts.partials.premium-head')
    @styles('services')
</head>
@php
    $art = fn (string $name) => asset("images/about/{$name}.webp");
    $pic = fn (string $name) => asset("images/contact/{$name}.webp");
    $own = fn (string $name) => asset("images/services/{$name}.webp");
    $arrow = '<svg class="arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h17m-6-6 6 6-6 6"/></svg>';
    $swoosh = '<svg class="swoosh" viewBox="0 0 440 34" preserveAspectRatio="none" aria-hidden="true"><path d="M3 32C-3 29 1 24 8 22 120-6 300-10 440 22 300 0 140 2 14 31 9 33 6 33 3 32Z" fill="url(#g-gold)"/></svg>';
    $star = '<svg class="star" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1.5c.9 6.3 3.2 9.3 10 10.5-6.8 1.2-9.1 4.2-10 10.5-.9-6.3-3.2-9.3-10-10.5 6.8-1.2 9.1-4.2 10-10.500z"/></svg>';
    // Hand-written words: shapes that draw themselves, with the real words next to them for readers and search engines.
    $script = function (string $key, string $tone, string $class = '') {
        $word = config("lettering.{$key}");
        $paths = collect($word['letters'])->map(fn ($d, $i) => "<path pathLength=\"100\" style=\"--s:{$i}\" d=\"{$d}\"/>")->implode('');

        return "<svg class=\"script {$tone} {$class}\" preserveAspectRatio=\"none\" viewBox=\"{$word['box']}\" aria-hidden=\"true\">{$paths}</svg>";
    };

    // Picture, title (two lines), text, points, and which choice the contact form starts with.
    $services = [
        [$own('team'), ['Custom CRM', 'Systems'], 'Leads, pipelines and follow-up in one clean system.', ['Lead Management', 'Sales Pipeline', 'Follow-Up Reminders'], 'crm'],
        [$art('layers'), ['Multi-Tenant', 'SaaS'], 'Secure SaaS products ready for many teams.', ['Workspaces', 'Roles and Permissions', 'Subscriptions'], 'saas'],
        [$art('code'), ['REST APIs', 'and Integrations'], 'Connect your tools with reliable APIs.', ['API Development', 'Third-Party Integrations', 'Webhooks'], 'api'],
        [$art('chart'), ['Admin Panels', 'and Dashboards'], 'Clear control and insight at a glance.', ['Reports', 'User Management', 'Data Views'], 'admin'],
        [$pic('genv'), ['Email Outreach', 'Systems'], 'Campaigns, replies and tracking in one place.', ['Campaigns', 'Reply Tracking', 'Email Verification'], 'crm'],
        [$own('tools'), ['Fix and Rescue', 'Laravel'], 'Repair, speed up and extend existing systems.', ['Bug Fixes', 'Performance', 'New Features'], 'fix'],
        [$art('rocket'), ['SaaS MVP', 'Development'], 'From idea to a launch-ready product.', ['Idea to Launch', 'Core Features First', 'Clean Architecture'], 'saas'],
        [$own('card'), ['Stripe Billing', 'and Subscriptions'], 'Plans, checkout and billing without friction.', ['Plans and Pricing', 'Checkout', 'Invoices'], 'saas'],
        [$own('lock'), ['Login Security', 'and Access'], 'Protect accounts and control who sees what.', ['Two-Step Login', 'Role-Based Access', 'Secure Sessions'], 'fix'],
        [$pic('genv'), ['Postal SMTP', 'and Deliverability'], 'Send more emails that actually land.', ['SPF DKIM DMARC', 'Sending Servers', 'Inbox Placement'], 'fix'],
        [$own('db'), ['Database Design', 'and Speed'], 'Faster queries and data that scales.', ['MySQL and PostgreSQL', 'Redis and Queues', 'Query Optimization'], 'fix'],
        [$own('cloud'), ['Server Setup', 'and Deployment'], 'Reliable hosting, secured and monitored.', ['Linux VPS', 'Cloudflare and SSL', 'Backups and Monitoring'], 'fix'],
    ];

    // The seven example screens. The notes open with the three round + buttons.
    $screens = [
        'crm' => ['CRM Dashboard', ['Every lead has a stage and a next step.', 'New leads can come in from forms, imports or an API.', 'Drag a lead forward and its history stays with it.']],
        'email' => ['Email Campaigns', ['Each campaign has its own list, steps and sending times.', 'A follow-up stops by itself when someone replies.', 'Opens and replies are counted per step.']],
        'inbox' => ['Replies Inbox', ['Replies from all mailboxes land in one place.', 'Label a reply and the lead moves on.', 'Answer without leaving the system.']],
        'api' => ['REST API Console', ['Every request is checked with a token.', 'Clear answers and clear error messages.', 'Webhooks tell your other tools what changed.']],
        'reports' => ['Reports Dashboard', ['Pick a period and every chart follows.', 'Each role sees only its own reports.', 'Export the same numbers you see on screen.']],
        'security' => ['Login and Security', ['A second step at login keeps stolen passwords out.', 'Roles decide who can see and change what.', 'Old sessions can be closed with one click.']],
        'saas' => ['SaaS Workspace', ['Every team works in its own closed space.', 'Invite people and give each one a role.', 'Plans decide which features are switched on.']],
    ];
    $order = array_flip(array_keys($screens));
    $icon = [
        'dash' => '<path d="M3 5h18v14H3zM3 9h18M7 13h4v3H7zM14 13h4"/>',
        'pipe' => '<path d="M4 4h16v16H4zM8 8v8M12 8v4M16 8v6"/>',
        'camp' => '<path d="M4 10v4l10 4V6zM14 8c4 0 4 8 0 8M7 15v4h3v-3"/>',
        'chat' => '<path d="M3 5h12v8H8l-4 3v-3H3zM18 9h3v8h-1v3l-4-3h-6v-1"/>',
        'crm' => '<circle cx="8" cy="8" r="3"/><circle cx="17" cy="9" r="2.400"/><path d="M2.500 19c.4-4 2.500-5.500 5.500-5.500s5.100 1.500 5.500 5.500zM16 14c3 0 5 1.300 5.500 5H17"/>',
        'saas' => '<path d="m12 3 9 4.500-9 4.500-9-4.500zM3 12l9 4.500 9-4.500M3 16.500 12 21l9-4.500"/>',
        'mail' => '<path d="M2.500 5h19v14h-19zM3 5.500l9 7.500 9-7.500"/>',
        'api' => '<path d="m8 7-5 5 5 5M16 7l5 5-5 5M13.500 5l-3 14"/>',
        'bars' => '<path d="M4 20v-7h4v7zM10 20V8h4v12zM16 20V4h4v16z"/>',
        'lock' => '<path d="M12 2.500c3 2 6 2.500 8.500 2.500 0 8-2.500 13.500-8.500 16.500C6 18.500 3.500 13 3.500 5 6 5 9 4.500 12 2.500zM9 11h6v5H9zM10 11V9.500a2 2 0 0 1 4 0V11"/>',
    ];
    $views = [['Dashboard', 'dash', 'reports'], ['Pipeline', 'pipe', 'crm'], ['Campaigns', 'camp', 'email'], ['Replies', 'chat', 'inbox']];
    $kinds = [['CRM', 'crm', 'crm'], ['SaaS', 'saas', 'saas'], ['Email', 'mail', 'email'], ['APIs', 'api', 'api'], ['Dashboards', 'bars', 'reports'], ['Security', 'lock', 'security']];
    $side = fn (array $items, int $on = 0) => '<aside><img src="'.asset('images/brand/ai-mark-96.webp').'" alt="" loading="lazy" decoding="async">'.collect($items)->map(fn ($l, $i) => '<span'.($i === $on ? ' class="on"' : '').'><i></i>'.$l.'</span>')->implode('').'</aside>';

    $process = [
        [$art('target'), 'Understand', 'We talk about your goals, users and workflows, so the system supports your growth.'],
        [$own('doc'), 'Plan', 'I map the features, the structure and the right approach, easy to maintain and extend.'],
        [$art('code'), 'Build', 'Clean, secure development with clear progress — you always know what is happening.'],
        [$art('rocket'), 'Launch and Support', 'Testing, launch and ongoing support as you grow.'],
    ];
    $products = [
        ['h', 'Harboify', 'CRM and Email Outreach', 'https://harboify.com'],
        ['p', 'PargoAds', 'Campaign Platform', 'https://pargoads.com'],
        ['bag', 'Lootism', 'Deals Platform', null],
        ['cat', 'PurrQuery', 'Cat Guides and Tools', 'https://purrquery.com'],
    ];
    $faqs = [
        ['Can you build a CRM only for my agency workflow?', 'Yes. That is the main thing I build. We start from the way your team handles leads today, and the CRM gets the stages, fields and reminders you really use, without the parts you do not need.'],
        ['Can you add features to my existing Laravel app?', 'Yes, and often. I first read the code and tell you honestly what shape it is in. Then I add the feature, fix what blocks it, and leave the rest of your system working as before.'],
        ['How do we start a project together?', 'Send me a short message with your idea. I reply within 24 hours with questions or first thoughts. When the goal is clear, we agree on scope, timeline and price before any code is written.'],
    ];
@endphp
<body class="home about contact svp">
@include('layouts.partials.premium-header', ['active' => 'services'])
<svg width="0" height="0" class="defs" aria-hidden="true"><defs>
    <linearGradient id="g-burg" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#b30f32"/><stop offset=".5" stop-color="#8c0b2c"/><stop offset="1" stop-color="#5a0721"/></linearGradient>
    <linearGradient id="g-red" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#f04a58"/><stop offset=".5" stop-color="#cf1b36"/><stop offset="1" stop-color="#97102a"/></linearGradient>
    <linearGradient id="g-lip" x1="0" y1="0" x2="1" y2="0"><stop stop-color="#e2a65b"/><stop offset=".4" stop-color="#f7d9a3"/><stop offset=".75" stop-color="#fdeccb"/><stop offset="1" stop-color="#f1cd95"/></linearGradient>
</defs></svg>

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
<section class="hero ah sh" id="top" data-live>
    <div class="scene" aria-hidden="true">
        <span class="arc arc-1"></span>
        <div class="silk ah-swirl" data-p=".1"><img src="{{ $art('swirl') }}" alt="" width="700" height="700"></div>
        <i class="pearl k1"></i><i class="pearl k2"></i><i class="pearl k3"></i>
    </div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="pill in" style="--i:0">{!! $star !!}Services{!! $star !!}</p>
            <h1>
                <span class="ln sh-1"><span style="--i:1">Systems That</span></span>
                <span class="ln sh-1"><span style="--i:2">Help You</span></span>
                <span class="hand sh-3"><span class="sr">Close Deals.</span>{!! $script('deals', 'is-burg', 'now') !!}<i class="stop-dot" aria-hidden="true"></i></span>{!! $swoosh !!}
            </h1>
            <p class="lead in" style="--i:6">Custom Laravel CRM, SaaS and API development <br class="wide-only">for agencies and founders who want clean, <br class="wide-only">secure systems that grow.</p>
            <div class="cta in" style="--i:7">
                <a href="{{ route('contact') }}" class="btn btn-burg big" data-magnet>Start a Project <span class="coin">{!! $arrow !!}</span></a>
                <a href="{{ route('projects') }}" class="btn btn-line" data-magnet>View My Work <svg class="win" viewBox="0 0 20 16" aria-hidden="true"><path d="M7.500 1.500h-6v13h17v-5M11 1.500h7.500v4.500M18 2 10 9"/></svg></a>
            </div>
            <ul class="ticks in" style="--i:8">
                <li><svg viewBox="0 0 24 24"><path d="M21 9.500A9.500 9.500 0 1 1 16 3.400M8 11l4 4 9-11"/></svg>Clean Code</li>
                <li><svg viewBox="0 0 24 24"><path d="M5 10.500h14V21H5zM8 10.500V7a4 4 0 0 1 8 0v3.500M12 14.500v3"/></svg>Secure Build</li>
                <li><svg viewBox="0 0 24 24"><path d="M3 21v-6h3.500v6zM10 21V11h3.500v10zM17 21V7h3.500v14zM3 9.500 9 5l3.500 2L20 2m-4 0h4v4"/></svg>Built to Scale</li>
                <li><svg viewBox="0 0 24 24"><path d="m4 14 5 5L20.500 5"/></svg>Built for Growth</li>
            </ul>
        </div>

        <div class="stage" id="stage">
            <div class="o r2" data-m="26" data-p=".18"><img class="float f2" src="{{ $art('ring-b') }}" alt="" width="320" height="320"></div>
            <div class="o b1" data-m="20" data-p=".14"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="o b2" data-m="34" data-p=".12"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="o gate" data-m="6"><div class="gate-in">
                <div class="room"><span class="rays"></span></div>
                <div class="me" data-m="7"><img src="{{ $art('me') }}" srcset="{{ $art('me-480') }} 480w, {{ $art('me') }} 601w" sizes="(max-width: 860px) 56vw, 430px" width="601" height="1088" alt="Ahsan Nawaz, Laravel CRM and SaaS developer, in a black suit with his arms crossed" fetchpriority="high"></div>
            </div><span class="shine" aria-hidden="true"></span></div>
            <div class="o b4" data-m="30" data-p=".1"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o b5" data-m="36" data-p=".08"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o b3" data-m="42" data-p=".1"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="o chip sc-crm" data-m="24" style="--i:0"><div class="float f4"><div class="face"><img src="{{ $own('disc') }}" alt="" width="320" height="320"><b>Custom CRM</b><span>Tailored to your<br>workflow</span></div></div></div>
            <div class="o chip sc-saas" data-m="30" style="--i:1"><div class="float f5"><div class="face"><img src="{{ $own('layers') }}" alt="" width="320" height="320"><b>Multi-Tenant<br>SaaS</b><span>Built for many<br>teams</span></div></div></div>
            <div class="o chip sc-api" data-m="20" style="--i:2"><div class="float f4"><div class="face"><img src="{{ $own('code') }}" alt="" width="320" height="320"><b>REST APIs</b><span>Secure &amp; reliable</span></div></div></div>
        </div>
    </div>
    <div class="silk ah-waves" data-p=".03" aria-hidden="true"><img src="{{ $pic('flow') }}" alt="" width="1600" height="380"></div>
    <div class="wrap over" aria-hidden="true"><div class="o sh-plane" data-p="-.12"><img class="float f5" src="{{ $pic('plane') }}" alt="" width="320" height="320"></div></div>
</section>

{{-- ═════════ WHAT I OFFER ═════════ --}}
<section class="offer" id="services" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk of-l" data-p=".04"><img src="{{ $art('drape') }}" alt="" width="620" height="820\" loading="lazy" decoding="async"></div>
        <div class="silk of-r" data-p="-.04"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk of-l2" data-p="-.05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk of-r2" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820\" loading="lazy" decoding="async"></div>
        <div class="silk of-l3" data-p=".03"><img src="{{ $art('drape') }}" alt="" width="620" height="820\" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}What I Offer{!! $star !!}</span></p>
            <h2>What I Can Build <span class="hand"><span class="sr">For You.</span>{!! $script('foryou', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>{!! $swoosh !!}
            <p class="sub">Focused services, built around your business — not generic templates.</p></div>
        <div class="o of-b1" data-p=".12" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o of-b2" data-p=".18" aria-hidden="true"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="cards">
            @foreach ($services as $i => [$img, $title, $text, $points, $key])
                <a class="sv" href="{{ route('contact') }}?service={{ $key }}" data-r="rise" style="--i:{{ $i % 3 }}" data-tilt>
                    <svg class="lip" viewBox="0 0 293 60" preserveAspectRatio="none" aria-hidden="true"><path d="M70 0H275Q293 0 293 18V25C268 9 232 10 198 18 160 28 136 38 92 34Z" fill="url(#g-lip)"/><path d="M293 25C268 9 232 10 198 18 160 28 136 38 92 34" fill="none" stroke="#fff6e6" stroke-width="2"/></svg>
                    <span class="gem"><img src="{{ $img }}" alt="" width="320" height="320" loading="lazy" decoding="async"></span>
                    <h3>{{ $title[0] }}<br> {{ $title[1] }}</h3>
                    <p>{!! preg_replace('/\w+-\w+/', '<span class="nb">$0</span>', e($text)) !!}</p>
                    <ul>@foreach ($points as $n => $point)<li style="--n:{{ $n }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="11"/><path pathLength="1" d="m6.500 12.500 4 4L19 7"/></svg>{{ $point }}</li>@endforeach</ul>
                    <span class="to">{!! $arrow !!}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ SEE IT IN ACTION ═════════ --}}
<section class="show" id="examples" data-live>
    <div class="scene" aria-hidden="true">
        <canvas id="dust" data-dust="flow"></canvas>
        <div class="silk shw-l" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <div class="silk shw-r" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <div class="silk shw-f" data-p=".02"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <i class="spark sp-1"></i><i class="spark sp-2"></i><i class="spark sp-3"></i>
        <div class="o shw-b1" data-p=".16"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o shw-b2" data-p=".12"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o shw-b3" data-p=".1"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o shw-b4" data-p=".08"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o shw-b5" data-p=".14"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
    <svg class="edge show-top" viewBox="0 0 1024 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0Q512 50 1024 0" fill="none" stroke="url(#g-gold)" stroke-width="1.6"/></svg>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}See It in Action{!! $star !!}</span></p>
            <h2>Services You Can See, <span class="hand"><span class="sr">Not Just Read.</span>{!! $script('read', 'is-red') !!}<i class="stop-dot" aria-hidden="true"></i><svg class="wing w-l" viewBox="0 0 70 20" aria-hidden="true"><path pathLength="1" d="M1 8C14-2 24 6 36 11S60 14 69 8"/></svg><svg class="wing w-r" viewBox="0 0 70 20" aria-hidden="true"><path pathLength="1" d="M1 8C14-2 24 6 36 11S60 14 69 8"/></svg></span></h2>
            <p class="sub">A look inside the kind of systems I build for CRM, SaaS and outreach.</p></div>

        <div class="reel" id="reel" role="region" aria-roledescription="carousel" aria-label="Example screens" data-r="up">
            <button type="button" class="turn t-prev" aria-label="Previous screen"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 4.500 7.500 12l7.500 7.500"/></svg></button>
            <div class="deck" tabindex="0" aria-label="Example screens. Use the left and right arrow keys.">
                @foreach ($screens as $key => [$name, $notes])
                    <div class="scr" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ count($screens) }}: {{ $name }}. {{ implode(' ', $notes) }}" data-key="{{ $key }}" data-notes="{{ json_encode($notes) }}">
                        <div class="scr-in" aria-hidden="true">
                            <div class="scr-bar"><span><img src="{{ asset('images/brand/ai-mark-96.webp') }}" alt="" loading="lazy" decoding="async">{{ $name }}</span><i></i><i></i><i></i></div>
                            <div class="ui">
                            @switch($key)
                                @case('crm')
                                    {!! $side(['Dashboard', 'Leads', 'Pipeline', 'Campaigns', 'Settings'], 2) !!}
                                    <div class="ui-main"><div class="ui-find"><span>Search leads…</span><q>+ Add Lead</q></div>
                                        <div class="ui-title"><b>Sales Pipeline</b><small>This month <em class="up"></em></small></div>
                                        <div class="kan">@foreach (['New Lead', 'Contacted', 'Proposal', 'Closed Won'] as $i => $c)<div><b>{{ $c }}</b><p class="lead-c m{{ $i }}"><i class="av a{{ $i }}"></i><span><small>Sample lead</small><u class="w6"></u></span></p><u class="prog" style="--w:{{ 34 + $i * 20 }}%;--k:{{ $i }}"></u></div>@endforeach</div>
                                        <div class="duo d64"><div class="card-ui"><b>Activity</b><svg class="wave" viewBox="0 0 200 60" preserveAspectRatio="none"><path class="area" d="M0 50 20 42 38 46 56 32 74 40 92 26 110 34 128 18 146 28 164 14 182 22 200 5V60H0Z"/><path class="line" pathLength="100" d="M0 50 20 42 38 46 56 32 74 40 92 26 110 34 128 18 146 28 164 14 182 22 200 5"/></svg></div>
                                            <div class="card-ui"><b>Replies</b>@foreach (['Interested', 'Later', 'Question', 'Not now'] as $i => $l)<span class="row"><i class="dot"></i><small>{{ $l }}</small><u class="prog" style="--w:{{ 78 - $i * 16 }}%;--k:{{ $i }}"></u></span>@endforeach</div></div></div>
                                    @break
                                @case('email')
                                    {!! $side(['Dashboard', 'Campaigns', 'Lists', 'Templates', 'Reports'], 1) !!}
                                    <div class="ui-main"><div class="ui-find"><span>Search campaigns…</span><q>+ New Campaign</q></div>
                                        <div class="ui-title"><b>Email Campaigns</b><small>Sending <em class="ping"></em></small></div>
                                        <div class="rows">@foreach (['Welcome sequence', 'Follow-up, step 2', 'Product update', 'Old leads'] as $i => $l)<div class="card-ui line-r" style="--k:{{ $i }}"><i class="av a{{ $i }}"></i><span><b>{{ $l }}</b><small>Example campaign</small></span><u class="prog" style="--w:{{ 88 - $i * 19 }}%;--k:{{ $i }}"></u></div>@endforeach</div>
                                        <div class="card-ui grow"><b>Reply Tracking</b><svg class="wave" viewBox="0 0 200 50" preserveAspectRatio="none"><path class="area" d="M0 42 22 30 44 38 66 20 88 32 112 12 134 26 156 8 178 18 200 4V50H0Z"/><path class="line" pathLength="100" d="M0 42 22 30 44 38 66 20 88 32 112 12 134 26 156 8 178 18 200 4"/></svg></div></div>
                                    @break
                                @case('inbox')
                                    {!! $side(['Inbox', 'Interested', 'Follow up', 'Sent', 'Archive']) !!}
                                    <div class="ui-main split"><div class="mails">@foreach (['Sounds good', 'Can we talk?', 'Pricing question', 'Next month', 'Thank you'] as $i => $l)<div class="card-ui mail {{ $i ? '' : 'new' }}" style="--k:{{ $i }}"><i class="av a{{ $i % 4 }}"></i><span><b>{{ $l }}</b><u class="w8"></u></span></div>@endforeach</div>
                                        <div class="card-ui talk"><div class="ui-title"><b>Sounds good</b><q class="ghost">Interested</q></div><p class="say in-s" style="--k:0">Thanks for your message. Can you show me how it works?</p><p class="say out-s" style="--k:1">Of course. Here are two times for a short call.</p><p class="say in-s" style="--k:2">The first one is perfect.</p><div class="write"><span>Write a reply…</span><q>Send</q></div></div></div>
                                    @break
                                @case('api')
                                    {!! $side(['Overview', 'Endpoints', 'Tokens', 'Webhooks', 'Logs'], 1) !!}
                                    <div class="ui-main"><div class="ui-find"><span><b class="verb">GET</b>/api/v1/leads</span><q>Send</q></div>
                                        <div class="duo d46"><div class="ends">@foreach ([['GET', 'leads'], ['POST', 'leads'], ['PUT', 'leads/{id}'], ['GET', 'campaigns'], ['POST', 'webhooks'], ['DEL', 'tokens/{id}']] as $i => [$v, $l])<div class="card-ui" style="--k:{{ $i }}"><b class="verb v{{ $v }}">{{ $v }}</b><small>/{{ $l }}</small></div>@endforeach</div>
                                            <div class="term"><p><b>200 OK</b></p>@foreach (['{', '  "data": [{', '    "id": 1,', '    "name": "Sample lead",', '    "stage": "contacted",', '    "source": "website"', '  }],', '  "next_page": null', '}'] as $i => $l)<p style="--k:{{ $i }}">{{ $l }}</p>@endforeach<i class="caret"></i></div></div></div>
                                    @break
                                @case('reports')
                                    {!! $side(['Overview', 'Reports', 'Users', 'Data', 'Settings'], 1) !!}
                                    <div class="ui-main"><div class="ui-find"><span>Search reports…</span><q class="ghost">Last 6 months</q></div>
                                        <div class="ui-title"><b>Reports</b><small>Example data</small></div>
                                        <div class="duo d64"><div class="card-ui"><b>Leads per month</b><div class="bars">@foreach ([[38, 22], [52, 34], [46, 40], [70, 48], [62, 56], [92, 70]] as $i => [$a, $b])<span style="--k:{{ $i }}"><i style="--h:{{ $a }}%"></i><i style="--h:{{ $b }}%"></i></span>@endforeach</div></div>
                                            <div class="card-ui"><b>Lead sources</b><div class="pie"><svg viewBox="0 0 42 42">@foreach ([['#7a1433', 34, 0], ['#d9a75f', 28, 34], ['#c58a43', 22, 62], ['#efb6a2', 16, 84]] as [$c, $v, $o])<circle r="15.9" cx="21" cy="21" pathLength="100" stroke="{{ $c }}" stroke-dasharray="{{ $v - .8 }} 100" stroke-dashoffset="-{{ $o }}"/>@endforeach</svg></div></div></div>
                                        <div class="card-ui grow"><b>Growth</b><svg class="wave" viewBox="0 0 200 50" preserveAspectRatio="none"><path class="area" d="M0 46 24 40 48 42 72 32 96 34 120 22 144 26 168 12 200 4V50H0Z"/><path class="line" pathLength="100" d="M0 46 24 40 48 42 72 32 96 34 120 22 144 26 168 12 200 4"/></svg></div></div>
                                    @break
                                @case('security')
                                    {!! $side(['Overview', 'Security', 'Roles', 'Sessions', 'Audit log'], 1) !!}
                                    <div class="ui-main"><div class="ui-title big-t"><b>Login and Security</b><q class="ghost">Protected</q></div>
                                        <div class="duo d46"><div class="card-ui shield"><img src="{{ $own('lock') }}" alt="" width="320" height="320" loading="lazy" decoding="async"><b>Two-Step Login</b><span class="pin">@for ($i = 0; $i < 6; $i++)<i style="--k:{{ $i }}"></i>@endfor</span></div>
                                            <div class="rows">@foreach (['Two-step login', 'Role-based access', 'Close old sessions', 'Limit login attempts', 'Keep an audit log'] as $i => $l)<div class="card-ui line-r" style="--k:{{ $i }}"><span><b>{{ $l }}</b></span><em class="flip"></em></div>@endforeach</div></div>
                                        <div class="card-ui"><b>Roles</b>@foreach (['Owner', 'Manager', 'Team member'] as $i => $l)<span class="row"><i class="dot"></i><small>{{ $l }}</small><u class="prog" style="--w:{{ 100 - $i * 32 }}%;--k:{{ $i }}"></u></span>@endforeach</div></div>
                                    @break
                                @case('saas')
                                    {!! $side(['Dashboard', 'Team', 'Projects', 'Billing', 'Settings'], 1) !!}
                                    <div class="ui-main"><div class="ui-find"><span>Search…</span><q>+ Invite</q></div>
                                        <div class="ui-title"><b>Team Workspace</b><small>Workspace A <em class="ping"></em></small></div>
                                        <div class="duo">@foreach (['Owner', 'Manager', 'Developer', 'Support'] as $i => $l)<div class="card-ui line-r" style="--k:{{ $i }}"><i class="av a{{ $i }}"></i><span><b>{{ $l }}</b><u class="w8"></u></span></div>@endforeach</div>
                                        <div class="card-ui grow"><div class="ui-title"><b>Pro Plan</b><q class="ghost">Active</q></div>@foreach (['Team members', 'Projects', 'Storage'] as $i => $l)<span class="row tall"><small>{{ $l }}</small><u class="prog" style="--w:{{ 72 - $i * 18 }}%;--k:{{ $i }}"></u></span>@endforeach</div></div>
                                    @break
                            @endswitch
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="spots">
                @foreach (['a', 'b', 'c'] as $i => $n)<button type="button" class="spot p-{{ $n }}" data-note="{{ $i }}" aria-label="More about this screen, note {{ $i + 1 }}" aria-expanded="false"><i></i></button>@endforeach
                <p class="note" role="status"></p>
            </div>
            <button type="button" class="turn t-next" aria-label="Next screen"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4.500 16.500 12 9 19.500"/></svg></button>
            <div class="dots">
                @foreach ($screens as [$name])<button type="button" @class(['on' => $loop->first]) aria-label="Show {{ $name }}"><i></i></button>@endforeach
                <button type="button" class="hold" aria-label="Pause the slides"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="h-pause" d="M8 5v14M16 5v14"/><path class="h-play" d="M8 5l11 7-11 7z"/></svg></button>
            </div>
        </div>
        @foreach ([$views, $kinds] as $n => $set)
            <div class="tabs tb-{{ $n }}" role="group" aria-label="{{ $n ? 'Kind of system' : 'View' }}">
                @foreach ($set as $i => [$label, $ico, $key])<button type="button" data-go="{{ $order[$key] }}" aria-pressed="{{ $key === 'crm' ? 'true' : 'false' }}" data-r="key" style="--i:{{ $i }}"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icon[$ico] !!}</svg>{{ $label }}</button>@endforeach
            </div>
        @endforeach
        <p class="honest">{!! $star !!}Example screens with sample data.{!! $star !!}</p>
    </div>
    <svg class="edge show-bot" viewBox="0 0 1024 24" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0Q512 40 1024 0V25H0Z" fill="#fdf2e9"/><path d="M0 0Q512 40 1024 0" fill="none" stroke="url(#g-gold)" stroke-width="1.6"/></svg>
</section>

{{-- ═════════ WORKING TOGETHER ═════════ --}}
<section class="team" id="process" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk te-l" data-p=".06"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk te-l2" data-p=".03"><img src="{{ $art('drape') }}" alt="" width="620" height="820\" loading="lazy" decoding="async"></div>
        <div class="silk te-r" data-p=".03"><img src="{{ $art('drape') }}" alt="" width="620" height="820\" loading="lazy" decoding="async"></div>
        <div class="silk te-w" data-p=".02"><img src="{{ $pic('flow') }}" alt="" width="1600" height="380" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}Working Together{!! $star !!}</span></p>
            <h2>How We <span class="hand"><span class="sr">Work Together.</span>{!! $script('together', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2></div>
        <div class="o te-b1" data-p=".14" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o te-b2" data-p=".2" aria-hidden="true"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <ol class="podia">
            @foreach ($process as $i => [$img, $title, $text])
                <li>
                    <div class="stand" data-r="up" style="--i:{{ $i * 2 }}" aria-hidden="true"><img src="{{ $own('stand') }}" alt="" width="480" height="215" loading="lazy" decoding="async"></div>
                    <div class="plq" data-r="rise" style="--i:{{ $i * 2 + 1 }}" data-tilt><span class="gem"><img src="{{ $img }}" alt="" width="320" height="320" loading="lazy" decoding="async"></span><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
                    @unless ($loop->last)<div class="step-a" data-r="key" style="--i:{{ $i * 2 + 4 }}" aria-hidden="true"><img src="{{ $own('arrow') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div>@endunless
                </li>
            @endforeach
        </ol>
        <div class="o te-b3" data-p=".08" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o te-b4" data-p=".07" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o te-b5" data-p=".09" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o te-b6" data-p=".13" aria-hidden="true"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
</section>

{{-- ═════════ REAL PROOF ═════════ --}}
<section class="proof" id="work" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk pf-l" data-p=".07"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk pf-r" data-p="-.05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}Real Proof{!! $star !!}</span></p>
            <h2>Real Products <span class="hand"><span class="sr">Behind the Services.</span>{!! $script('behind', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2></div>
        <div class="goods">
            @foreach ($products as $i => [$img, $name, $text, $url])
                <a class="good" href="{{ $url ?? route('projects') }}" @if ($url) target="_blank" rel="noopener" @endif data-r="flip" style="--i:{{ $i * 1.5 }}" data-tilt><img src="{{ $own($img) }}" alt="" width="320" height="320" loading="lazy" decoding="async"><b>{{ $name }}</b><span>{{ $text }}</span></a>
            @endforeach
        </div>
        <div class="o pf-b" data-p=".12" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
</section>

{{-- ═════════ BEFORE YOU ASK ═════════ --}}
<section class="know sk" id="faq" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk kn-l" data-p=".08"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk kn-r" data-p="-.08"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}Good to Know{!! $star !!}</span></p><h2>Before <span class="hand"><span class="sr">You Ask.</span>{!! $script('youask', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>
            <p class="sub">Quick answers to common questions before we start.</p></div>
        <div class="qas">
            @foreach ($faqs as $i => [$q, $a])
                <div class="qa" data-r="flip" style="--i:{{ $i * 1.5 }}">
                    <h3><button type="button" aria-expanded="false" aria-controls="qa-{{ $i }}"><span class="q-ico" aria-hidden="true">?</span>{{ $q }}<span class="plus" aria-hidden="true"></span></button></h3>
                    <div class="ans" id="qa-{{ $i }}"><div><p>{{ $a }}</p></div></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ CALL TO ACTION ═════════ --}}
<section class="last sl" data-live>
    <div class="last-bg" aria-hidden="true">
        <span class="halo2"></span>
        <div class="silk la-fall" data-r="wipe"><img src="{{ $pic('fall') }}" alt="" width="900" height="420" loading="lazy" decoding="async"></div>
        <div class="silk la-river" data-r="wipe"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <i class="spark sp-5"></i><i class="spark sp-6"></i><i class="spark sp-7"></i>
    </div>
    <svg class="edge last-line" viewBox="0 0 1024 50" preserveAspectRatio="none" aria-hidden="true"><path d="M0 13C60 44 130 46 200 42 300 36 360 34 430 35 540 38 620 49 740 49 860 49 960 32 1024 2" fill="none" stroke="url(#g-gold)" stroke-width="2.200"/></svg>
    <div class="wrap">
        <div class="last-t" data-r="up">
            <p class="eyebrow">{!! $star !!}Have an Idea?{!! $star !!}</p>
            <h2>Tell Me What <span class="hand"><span class="sr">You Want to Build.</span>{!! $script('build', 'is-red') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>{!! $swoosh !!}
            <p class="say-it">Have a CRM, SaaS or API idea? Let’s turn it <br class="wide-only">into a system that works for your business.</p>
            <a href="{{ route('contact') }}" class="btn btn-burg big" data-magnet>Start a Project <span class="coin">{!! $arrow !!}</span></a>
        </div>
        <div class="trail tr-4" data-r="trail" aria-hidden="true"><svg viewBox="0 0 100 40"><path pathLength="1" d="M2 32C18 24 30 36 40 36 52 35 50 20 40 22 28 25 34 38 48 37 66 36 80 28 94 14"/></svg></div>
        <div class="o la-plane" data-p="-.05" aria-hidden="true"><div data-r="glide"><img class="float f5" src="{{ $pic('plane') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div></div>
        <div class="o la-plane2" data-p="-.08" aria-hidden="true"><div data-r="glide" style="--i:5"><img class="float f4" src="{{ $pic('plane') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div></div>
        <div class="o la-coin" aria-hidden="true"><div class="coin5" data-r="spin"><img src="{{ $pic('shake') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div></div>
        <div class="o la-b1" data-p=".08" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o la-b2" data-p=".14" aria-hidden="true"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
</section>
</main>

@include('layouts.partials.premium-footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/contact-page.js')
@js('js/services-page.js')
</body>
</html>
