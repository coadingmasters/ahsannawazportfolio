@php
    // Shown in the questions section and, word for word, in the data for search engines.
    $faqs = [
        ['Can you work on my existing Laravel codebase?', 'Yes, and often. I first read the code and tell you honestly what shape it is in. Then I fix, extend or speed up what you need, while the rest keeps running.'],
        ['Can you handle server and email setup too?', 'Yes. I set up Linux servers with SSL, backups and monitoring, and email with Postal SMTP, SPF, DKIM and DMARC, so the app and its emails run on solid ground.'],
        ['Can you build the frontend as well as the backend?', 'Yes. I build the interface with React, Vue or plain HTML, CSS and JavaScript, and the Laravel backend behind it. One person for the whole system means nothing gets lost in between.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'Skills',
        'titleFull' => 'Laravel, CRM, SaaS, Stripe, PayPal and Postal SMTP Skills | Ahsan Nawaz',
        'description' => 'Backend, CRM and SaaS, payments, email servers, frontend, APIs, security and delivery skills behind real production systems.',
        'keywords' => 'Laravel developer skills, Stripe developer, PayPal integration developer, Postal SMTP expert',
        'type' => 'website',
        'themeColor' => '#fdf4ea',
        'faqs' => $faqs,
    ])
    @include('layouts.partials.premium-head')
    @styles('skills')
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

    $tech = fn (string $name) => asset("images/skills/{$name}.webp");
    $sprite = asset('images/skills/icons.svg');

    // Both come from the admin area, see App\Http\Controllers\Admin\SkillController.
    $strip = App\Models\SkillItem::strip();
    $groups = App\Models\SkillGroup::shown();

    $screens = [
        'backend' => ['Backend Logic', 'Laravel code with checks around it.'],
        'crm' => ['CRM Dashboard', 'A pipeline with leads moving from stage to stage.'],
        'checkout' => ['Payments Checkout', 'A checkout with Stripe and PayPal.'],
        'email' => ['Email Campaigns', 'Campaigns with follow-ups and reply tracking.'],
        'api' => ['REST API Console', 'Endpoints with tokens and clear answers.'],
        'security' => ['Login and Security', 'Two-step login, roles and safe sessions.'],
    ];
    $order = array_flip(array_keys($screens));
    $tabs = [
        [['Backend', 'api', 'backend'], ['CRM', 'db', 'crm'], ['Payments', 'card', 'checkout'], ['Email', 'mail', 'email'], ['APIs', 'link', 'api']],
        [['Laravel', 'laravel', 'backend'], ['CRM and SaaS', 'layers', 'crm'], ['Payments', 'invoice', 'checkout'], ['Email Servers', 'mail', 'email'], ['APIs', 'plug', 'api'], ['Security', 'shield', 'security']],
    ];

    $chain = [
        ['tmon', 'Frontend', 'React, Vue, JavaScript, HTML & CSS for clean, responsive interfaces.'],
        ['tlar', 'Laravel API', 'Business logic, APIs and integrations built in Laravel.'],
        ['tdb', 'Database', 'MySQL & PostgreSQL for structured, reliable data.'],
        ['tcard', 'Payments', 'Stripe, PayPal & Paddle for subscriptions and billing.'],
        ['tq', 'Queues', 'Redis & background jobs for speed and reliability.'],
        ['tenv', 'Email Server', 'Postal SMTP with proper setup for trusted delivery.'],
    ];
    // The dark ribbon behind those steps: upper and lower edge as curve points.
    $bands = [
        [[[0, 16], [50, 104], [130, 134], [240, 128], [360, 120], [420, 120], [520, 132], [640, 146], [740, 140], [840, 122], [920, 108], [980, 88], [1024, 44]],
         [[0, 176], [70, 204], [140, 204], [240, 194], [340, 186], [420, 184], [520, 196], [640, 210], [760, 206], [850, 184], [930, 164], [990, 150], [1024, 132]]],
        [[[700, 292], [800, 288], [900, 262], [1024, 168]], [[700, 293], [820, 306], [930, 308], [1024, 268]]],
    ];
    $curve = fn (array $points, string $move = 'M') => $move.implode(' ', $points[0]).'C'.implode(' ', array_merge(...array_slice($points, 1)));
    $wins = [
        ['tpay', 'Payments That Just Work', 'Secure checkout with Stripe, PayPal and Paddle — subscriptions, renewals and invoices handled automatically.'],
        ['tmail', 'Email That Lands in Inbox', 'SPF, DKIM and DMARC configured correctly so your emails are trusted, delivered and land where they should.'],
        ['team3', 'Systems Teams Actually Use', 'Clean dashboards, clear roles and smooth workflows — so your team gets more done with less confusion.'],
    ];
    $products = App\Models\Project::front();
    // A small drawing under each product. Others get one of the first two.
    $extras = [
        'harboify' => '<svg class="pic-l" viewBox="0 0 200 44" preserveAspectRatio="none"><path class="gr" d="M0 11H200M0 22H200M0 33H200"/><path class="ln-a" pathLength="100" d="M8 36 36 18 64 34 88 16 108 30 130 14 150 26 172 10 182 18 194 4"/></svg>',
        'pargoads' => '<span class="pic-b">'.collect([6, 12, 18, 28, 38, 46, 70, 40, 62, 96])->map(fn ($h, $i) => "<i style=\"--h:{$h}%;--k:{$i}\"></i>")->implode('').'</span>',
        'lootism' => '<svg class="pic-l" viewBox="0 0 200 44" preserveAspectRatio="none"><path class="gr" d="M0 11H200M0 22H200M0 33H200"/><path class="ln-a" pathLength="100" d="M6 36 30 24 52 32 76 18 98 28 122 10"/></svg><svg class="tag" viewBox="0 0 48 48"><path d="M27 4h14l5 14-22 26L2 26z" fill="#8c0b2c" stroke="#d9a55f" stroke-width="1.200"/><circle cx="35" cy="14" r="4" fill="#ffe9c6"/></svg>',
        'purrquery' => '<span class="paws"><svg><use href="'.$sprite.'#paw"/></svg><svg><use href="'.$sprite.'#paw"/></svg></span>',
    ];
@endphp
<body class="home about contact svp skp">
@include('layouts.partials.header')
<svg width="0" height="0" class="defs" aria-hidden="true"><defs>
    <linearGradient id="g-burg" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#b30f32"/><stop offset=".5" stop-color="#8c0b2c"/><stop offset="1" stop-color="#5a0721"/></linearGradient>
    <linearGradient id="g-pen" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#ffe3a6"/><stop offset=".55" stop-color="#e2a552"/><stop offset="1" stop-color="#b97a30"/></linearGradient>
    <linearGradient id="g-red" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#f04a58"/><stop offset=".5" stop-color="#cf1b36"/><stop offset="1" stop-color="#97102a"/></linearGradient>
    <linearGradient id="g-lip" x1="0" y1="0" x2="1" y2="0"><stop stop-color="#e2a65b"/><stop offset=".4" stop-color="#f7d9a3"/><stop offset=".75" stop-color="#fdeccb"/><stop offset="1" stop-color="#f1cd95"/></linearGradient>
</defs></svg>

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
<section class="hero hx hx-ski three" id="top" data-live>
    @include('layouts.partials.hero-back')
    <div class="hx-in">
        <div class="hx-copy">
            <p class="hx-pill lab in" style="--i:0"><i class="hx-dot red"></i>Skills</p>
            <h1>
                <span class="ln"><span style="--i:1">The Stack</span></span>
                <span class="ln"><span style="--i:2">Behind the</span></span>
                <span class="ln"><span style="--i:3"><em>Systems</em></span></span>{!! str_replace('class="swoosh"', 'class="swoosh" style="--x:.150em;--y:2.830em;--w:4.100em"', $swoosh) !!}
            </h1>
            <p class="hx-lead in" style="--i:5">Backend, payments, email servers, frontend and security. One developer for the full system.</p>
            <div class="hx-cta in" style="--i:6">
                <a href="{{ route('projects') }}" class="btn btn-burg" data-magnet>View Projects <x-hi n="arrow"/></a>
                <a href="{{ route('contact') }}" class="btn btn-line" data-magnet>Start a Project <x-hi n="arrow"/></a>
            </div>
        </div>

        {{-- Drawn examples without figures, not real results. --}}
        <div class="hx-stage">
            <div class="hx-trio" aria-hidden="true">
                <div class="tc-w tc-dash" data-m="8"><div class="hx-fly" style="--i:0"><div class="hx-top"><i></i><i></i><i></i><span class="hx-find"><x-hi n="search"/>Search…</span></div><div class="tc-d"><b>CRM Dashboard</b><div><div class="bb-chart">@include('layouts.partials.hero-wave')</div><ul>@foreach (['Leads' => 78, 'Deals' => 62] as $l => $w)<li>{{ $l }}<u style="--w:{{ $w }}%"></u></li>@endforeach</ul></div></div></div></div>
                <div class="tc-w tc-mail" data-m="14"><div class="hx-fly" style="--i:1"><p class="tc-h"><x-hi n="mail"/><b>Email Campaigns</b><span class="on"><i class="hx-dot"></i>Active</span></p>@foreach ([['mail', 'Welcome Sequence', 88], ['doc', 'Lead Nurture', 64], ['card', 'Invoices and Receipts', 46]] as [$icon, $l, $w])<p class="tc-r"><x-hi :n="$icon"/><b>{{ $l }}</b><u style="--w:{{ $w }}%"></u></p>@endforeach<p class="tc-f"><span><x-hi n="gear"/>Postal SMTP</span><span><x-hi n="shield"/>SPF DKIM DMARC</span></p></div></div>
                <div class="tc-w tc-pay" data-m="20"><div class="hx-fly" style="--i:2"><p class="tc-h"><x-hi n="lock"/><b>Secure Checkout</b><span class="on"><i class="hx-dot"></i>Example</span></p><div class="tc-plan"><b>CRM Subscription</b><small>Monthly plan</small></div>
                    <p class="tc-stripe"><x-hi n="card"/><em>stripe</em><span>Pay with Card</span></p><p class="tc-pp"><svg viewBox="0 0 24 24"><use href="{{ $sprite }}#paypal"/></svg><em>PayPal</em><span>Continue</span></p><p class="tc-or">or pay with <svg viewBox="0 0 24 24"><use href="{{ $sprite }}#paddle"/></svg>Paddle</p>
                    <p class="tc-f"><span><x-hi n="shield"/>SSL</span><span><x-hi n="bolt"/>Webhooks</span><span><x-hi n="doc"/>Invoices</span></p></div></div>
            </div>
            <div class="hx-me" data-m="-6">@include('layouts.partials.hero-me')</div>
            <div class="hx-chip upr hk1" style="--i:0" data-m="16" aria-hidden="true"><div><span class="disc-i"><x-hi n="card"/></span><span><b>Payments</b><small>Stripe and PayPal</small></span></div></div>
            <div class="hx-chip upr hk2" style="--i:1" data-m="22" aria-hidden="true"><div><span class="disc-i"><x-hi n="mail"/></span><span><b>Email Deliverability</b><small>Postal SMTP</small></span></div></div>
        </div>
    </div>
</section>

{{-- ═════════ THE TOOLS ═════════ --}}
@if ($strip->isNotEmpty())
<section class="belt" aria-label="Tools I work with" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk bt-l" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <div class="silk bt-r" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <i class="spark bs-1"></i><i class="spark bs-2"></i><i class="spark bs-3"></i><i class="spark bs-4"></i>
    </div>
    <svg class="edge belt-top" viewBox="0 0 1024 30" preserveAspectRatio="none" aria-hidden="true"><path d="M0 2C220 34 400 28 512 28S820 34 1024 0" fill="none" stroke="url(#g-gold)" stroke-width="1.800"/></svg>
    <div class="wrap">
        <span class="orn" data-r="rule" aria-hidden="true"><i></i></span>
        @foreach ($strip as $n => $row)
            <ul @class(['keysr', 'kr-'.$n, 'alone' => $strip->count() === 1])>
                @foreach ($row as $i => $skill)
                    <li data-r="flip" style="--i:{{ $i * .8 + $n * 3 }}" data-tilt>@if ($skill->art_url)<img @class(['up' => $skill->logo]) src="{{ $skill->art_url }}" alt="{{ $skill->name }} logo" width="320" height="320" loading="lazy" decoding="async">@else<x-skill-icon :skill="$skill" class="up"/>@endif<b>{{ $skill->name }}</b></li>
                @endforeach
            </ul>
        @endforeach
        <span class="orn low" data-r="rule" aria-hidden="true"><i></i></span>
    </div>
    <svg class="edge belt-bot" viewBox="0 0 1024 30" preserveAspectRatio="none" aria-hidden="true"><path d="M0 14C200 0 380 2 512 2S840 0 1024 14V31H0Z" fill="#fdf2e9"/><path d="M0 14C200 0 380 2 512 2S840 0 1024 14" fill="none" stroke="url(#g-gold)" stroke-width="1.800"/></svg>
</section>
@endif

{{-- ═════════ CORE EXPERTISE ═════════ --}}
@if ($groups->isNotEmpty())
<section class="offer core" id="skills" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk of-l" data-p=".04"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk of-r" data-p="-.04"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk of-l2" data-p="-.05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk of-r2" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}Core Expertise{!! $star !!}</span></p>
            <h2>What I Do <span class="hand w-best"><span class="sr">Best.</span>{!! $script('best', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>{!! $swoosh !!}
            <p class="sub">Focused skills for building secure, scalable <br class="wide-only">and complete products — not just isolated tasks.</p></div>
        <div class="o of-b1" data-p=".12" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="cards sgs">
            @foreach ($groups as $i => $group)
                <a @class(['sv', 'sg', 'long' => $group->items->count() > 7]) href="{{ route('contact') }}?service={{ $group->contact }}" data-r="rise" style="--i:{{ $i % 4 }}" data-tilt>
                    <span class="gem"><img src="{{ $group->picture_url }}" alt="{{ implode(' ', $group->lines) }} skills icon" width="320" height="320" loading="lazy" decoding="async"></span>
                    <h3 @class(['one' => count($group->lines) === 1])>@foreach ($group->lines as $line){{ $line }}@unless ($loop->last)<br> @endunless @endforeach</h3><span class="hr" aria-hidden="true"></span>
                    <ul>@foreach ($group->items as $n => $skill)
                        <li style="--n:{{ $n }}"><x-skill-icon :skill="$skill" @class(['own' => $skill->colour || $skill->logo])/><span>{{ $skill->name }}@if ($skill->is_featured)<i class="fav" title="One of my main skills">★</i>@endif</span>@if ($skill->facts || $skill->description)<span class="tip">@if ($skill->facts)<b>{{ $skill->facts }}</b>@endif {{ $skill->description }}</span>@endif</li>
                    @endforeach</ul>
                    <span class="to">{!! $arrow !!}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═════════ SKILLS IN ACTION ═════════ --}}
<section class="show act" id="examples" data-live>
    <div class="scene" aria-hidden="true">
        <canvas id="dust" data-dust="flow"></canvas>
        <div class="silk shw-f" data-p=".02"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <i class="spark sp-1"></i><i class="spark sp-2"></i><i class="spark sp-3"></i>
        <div class="o shw-b1" data-p=".16"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o shw-b3" data-p=".1"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o shw-b4" data-p=".08"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o shw-b5" data-p=".14"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
    <svg class="edge show-top" viewBox="0 0 1024 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0Q512 50 1024 0" fill="none" stroke="url(#g-gold)" stroke-width="1.6"/></svg>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}Skills in Action{!! $star !!}</span></p>
            <h2>Watch the <span class="hand w-stack"><span class="sr">Stack Work.</span>{!! $script('stack', 'is-gold') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>{!! $swoosh !!}
            <p class="sub">Real systems in motion — from backend logic <br class="wide-only">to dashboards, payments and email.</p></div>

        <div class="reel" id="reel" role="region" aria-roledescription="carousel" aria-label="Example screens" data-start="2" data-step="67" data-depth="3" data-turn="41" data-dim=".06" data-r="up">
            <div class="orbits" aria-hidden="true"><svg viewBox="0 0 1024 330">
                @foreach (['', 'translate(1024) scale(-1 1)'] as $t)<g transform="{{ $t }}">
                    <path class="ob-g" d="M176-28C40-62-52 8 10 62 26 78 46 88 70 94M72 206C-34 226-34 292 128 311"/><path class="ob" pathLength="100" d="M176-28C40-62-52 8 10 62 26 78 46 88 70 94"/><path class="ob" pathLength="100" d="M72 206C-34 226-34 292 128 311"/>
                    <path class="ob-c" pathLength="100" d="M176-28C40-62-52 8 10 62 26 78 46 88 70 94"/><path class="ob-c c2" pathLength="100" d="M72 206C-34 226-34 292 128 311"/><path class="ob-t" d="M136 312H262"/><path class="ob-a" d="M106 296 138 312 108 326 114 311Z"/><circle class="ob-d" cx="180" cy="312" r="3"/><circle class="ob-d" cx="172" cy="-29" r="4.500"/></g>@endforeach
            </svg></div>
            <button type="button" class="turn t-prev" aria-label="Previous screen"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 4.500 7.500 12l7.500 7.500"/></svg></button>
            <div class="deck" tabindex="0" aria-label="Example screens. Use the left and right arrow keys.">
                @foreach ($screens as $key => [$name, $about])
                    <div class="scr" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ count($screens) }}: {{ $name }}. {{ $about }}" data-key="{{ $key }}">
                        <div class="scr-in" aria-hidden="true">
                            <div class="scr-bar"><span><em></em>{{ $name }}</span></div>
                            <div class="ui">
                            @include('layouts.partials.example-screen')
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="turn t-next" aria-label="Next screen"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4.500 16.500 12 9 19.500"/></svg></button>
            <div class="dots">
                @foreach ($screens as $key => [$name])<button type="button" @class(['on' => $key === 'checkout']) aria-label="Show {{ $name }}"><i></i></button>@endforeach
                <button type="button" class="hold" aria-label="Pause the slides"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="h-pause" d="M8 5v14M16 5v14"/><path class="h-play" d="M8 5l11 7-11 7z"/></svg></button>
            </div>
        </div>
        @foreach ($tabs as $n => $set)
            <div class="tabs tb-{{ $n }}" role="group" aria-label="{{ $n ? 'Kind of work' : 'Part of the system' }}">
                @foreach ($set as $i => [$label, $ico, $key])<button type="button" data-go="{{ $order[$key] }}" aria-pressed="{{ $key === 'checkout' ? 'true' : 'false' }}" data-r="key" style="--i:{{ $i }}"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="{{ $sprite }}#{{ $ico }}"/></svg>{{ $label }}</button>@endforeach
            </div>
        @endforeach
        <p class="honest"><svg class="tri-p" viewBox="0 0 12 14" aria-hidden="true"><path d="M1 1v12l10-6z"/></svg>Example screens with sample data.</p>
    </div>
    <svg class="edge show-bot" viewBox="0 0 1024 24" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0Q512 40 1024 0V25H0Z" fill="#fdf2e9"/><path d="M0 0Q512 40 1024 0" fill="none" stroke="url(#g-gold)" stroke-width="1.6"/></svg>
</section>

{{-- ═════════ FULL SYSTEM VIEW ═════════ --}}
<section class="whole" id="process" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk wh-l" data-p=".05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk wh-r" data-p="-.05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="ribbon" data-r="wipe"><svg viewBox="0 0 1024 300" preserveAspectRatio="none">
            <defs><linearGradient id="g-rib" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#3a2a22"/><stop offset=".35" stop-color="#120b0a"/><stop offset=".7" stop-color="#2a1a14"/><stop offset="1" stop-color="#0c0706"/></linearGradient></defs>
            @foreach ($bands as [$from, $to])
                <path d="{{ $curve($from) }}L{{ $curve(array_reverse($to), '') }}Z" fill="url(#g-rib)"/>
                @foreach ([0, .1, .22, .36, .52, .7, .86, 1] as $n => $k)<path d="{{ $curve(array_map(fn ($a, $b) => [round($a[0] + ($b[0] - $a[0]) * $k), round($a[1] + ($b[1] - $a[1]) * $k)], $from, $to)) }}" fill="none" stroke="url(#g-orbit)" stroke-width="{{ in_array($n, [0, 7]) ? 2.4 : 1 }}" stroke-opacity="{{ [1, .3, .5, .16, .4, .14, .35, 1][$n] }}" vector-effect="non-scaling-stroke"/>@endforeach
                <path class="flow-l" pathLength="100" d="{{ $curve($from) }}"/><path class="flow-l fl-2" pathLength="100" d="{{ $curve($to) }}"/>
            @endforeach
        </svg></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}Full System View{!! $star !!}</span></p>
            <h2>One Developer, <span class="hand w-full"><span class="sr">Full System.</span>{!! $script('full', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>
            <p class="sub">Every part connected — from the interface you see to the servers and email that power it.</p></div>
        <ol class="chain">
            @foreach ($chain as $i => [$img, $title, $text])
                <li><div class="node-c" data-r="rise" style="--i:{{ $i * 2 }}" data-tilt><img src="{{ $tech($img) }}" alt="{{ $title }} icon" width="320" height="320" loading="lazy" decoding="async"><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
                    @unless ($loop->last)<div class="step-a" data-r="key" style="--i:{{ $i * 2 + 3 }}" aria-hidden="true"><img src="{{ $own('arrow') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div>@endunless</li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ═════════ SKILLS TO OUTCOMES ═════════ --}}
<section class="gain" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk gn-l" data-p=".05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk gn-r" data-p="-.05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}From Skills to Outcomes{!! $star !!}</span></p>
            <h2>Skills That Solve <span class="hand w-prob"><span class="sr">Real Problems.</span>{!! $script('problems', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>
            <p class="sub">Skills are only useful when they solve real business problems.</p></div>
        <div class="gains">
            @foreach ($wins as $i => [$img, $title, $text])<div class="gain-c" data-r="flip" style="--i:{{ $i * 2 }}" data-tilt><img src="{{ $tech($img) }}" alt="{{ $title }} icon" width="320" height="320" loading="lazy" decoding="async"><h3>{{ $title }}</h3><p>{{ $text }}</p></div>@endforeach
        </div>
    </div>
</section>

{{-- ═════════ REAL PRODUCTS ═════════ --}}
<section class="proof made-in" id="work" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk pf-l" data-p=".07"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk pf-r" data-p="-.05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}Real Proof{!! $star !!}</span></p>
            <h2>Proven in <span class="hand w-prod"><span class="sr">Real Products.</span>{!! $script('products', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2></div>
        <div class="goods" style="--many:{{ $products->count() }}">
            @foreach ($products as $i => $project)
                <a @class(['good', 'long' => mb_strlen($project->title) > 11, 'far' => mb_strlen($project->line) > 28]) href="{{ $project->url }}" data-r="flip" style="--i:{{ $i * 1.5 }}" data-tilt><x-pro-art :project="$project" :known="['harboify' => 'skills/th', 'pargoads' => 'skills/tp', 'lootism' => 'skills/tl', 'purrquery' => 'services/cat']"/><b>{{ $project->title }}</b><span>{{ $project->line }}</span><i class="extra" aria-hidden="true">{!! $extras[$project->key_name] ?? $extras[['harboify', 'pargoads'][$i % 2]] !!}</i></a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ BEFORE YOU ASK ═════════ --}}
<section class="know sk" id="faq" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk kn-l" data-p=".08"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk kn-r" data-p="-.08"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}Good to Know{!! $star !!}</span></p><h2><span class="hand w-ask"><span class="sr">Before You Ask.</span>{!! $script('before', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>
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
<section class="last sl qe" data-live>
    <div class="last-bg" aria-hidden="true">
        <div class="silk qe-l" data-r="wipe"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <div class="silk qe-r" data-r="wipe"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <i class="spark sp-5"></i><i class="spark sp-6"></i><i class="spark sp-7"></i>
    </div>
    <svg class="edge last-line" viewBox="0 0 1024 50" preserveAspectRatio="none" aria-hidden="true"><path d="M0 2C150 38 330 48 512 48S880 38 1024 2" fill="none" stroke="url(#g-gold)" stroke-width="2.200"/></svg>
    <div class="wrap">
        <div class="o qe-b1" data-p=".08" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o qe-b2" data-p=".12" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o qe-b3" data-p=".08" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o qe-b4" data-p=".12" aria-hidden="true"><img class="float f2" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o qe-b5" data-p=".1" aria-hidden="true"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="last-t head flat" data-r="up">
            <p class="eyebrow"><span>{!! $star !!}Have a System in Mind?{!! $star !!}</span></p>
            <h2>Have a System <span class="hand w-build"><span class="sr">to Build?</span>{!! $script('tobuild', 'is-gold') !!}</span></h2>
            <p class="say-it">Let’s turn your idea into a clean, secure system <br class="wide-only">that works for your business.</p>
            <a href="{{ route('contact') }}" class="btn btn-burg big" data-magnet>Start a Project <span class="coin">{!! $arrow !!}</span></a>
        </div>
    </div>
</section>
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/contact-page.js')
@js('js/screens.js')
</body>
</html>
