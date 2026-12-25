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
        'titleFull' => 'Laravel, PHP, Payments & Email Server Skills | Ahsan Nawaz',
        'description' => 'The stack behind my CRM and SaaS work: Laravel, PHP, MySQL, PostgreSQL, Redis, React, Vue, Stripe, PayPal, Postal SMTP, Cloudflare and Linux servers.',
        'keywords' => 'Laravel skills, PHP developer, Stripe integration, Postal SMTP, PostgreSQL, Redis, React, Vue, Linux VPS',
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
    $logo = fn (string $name) => asset("images/home/{$name}.webp");
    $sprite = asset('images/skills/icons.svg');

    $strip = [
        [[$tech('laravel'), 'Laravel'], [$tech('php'), 'PHP'], [$tech('mysql'), 'MySQL'], [$tech('postgresql'), 'PostgreSQL'], [$tech('redis'), 'Redis'], [$tech('clickhouse'), 'ClickHouse'], [$logo('react'), 'React'], [$tech('vue'), 'Vue'], [$tech('js'), 'JavaScript'], [$tech('wordpress'), 'WordPress']],
        [[$tech('stripe'), 'Stripe'], [$tech('paypal'), 'PayPal'], [$tech('paddle'), 'Paddle'], [$pic('genv'), 'Postal SMTP'], [$tech('cloudflare'), 'Cloudflare'], [$tech('linux'), 'Linux VPS'], [$tech('git'), 'Git'], [$own('code'), 'REST APIs']],
    ];

    // Picture, title, [icon, name] points, and which choice the contact form starts with.
    $groups = [
        [$art('code'), ['Backend', 'Development'], [['php', 'PHP'], ['laravel', 'Laravel'], ['api', 'REST APIs'], ['mysql', 'MySQL'], ['postgresql', 'PostgreSQL'], ['redis', 'Redis'], ['clickhouse', 'ClickHouse']], 'crm'],
        [$own('db'), ['CRM', 'and SaaS'], [['people', 'Custom CRM'], ['layers', 'Multi-Tenant SaaS'], ['rocket', 'SaaS MVP'], ['dash', 'Dashboards'], ['badge', 'Roles and Permissions']], 'saas'],
        [$own('card'), ['Payments', 'and Billing'], [['stripe', 'Stripe'], ['paypal', 'PayPal'], ['paddle', 'Paddle'], ['laravel', 'Laravel Cashier'], ['repeat', 'Subscriptions'], ['hook', 'Webhooks'], ['invoice', 'Invoices']], 'saas'],
        [$tech('srv'), ['Servers', 'and Email'], [['linux', 'Linux VPS'], ['mail', 'Postal SMTP'], ['shield', 'SPF DKIM DMARC'], ['mautic', 'Mautic'], ['send', 'Acelle'], ['mailok', 'Email Verification'], ['queue', 'Queues']], 'fix'],
        [$tech('mon'), ['Frontend'], [['react', 'React'], ['vue', 'Vue'], ['js', 'JavaScript'], ['html', 'HTML'], ['css', 'CSS'], ['bootstrap', 'Bootstrap'], ['wordpress', 'WordPress']], 'fix'],
        [$tech('nodes'), ['APIs and', 'Integrations'], [['api', 'REST APIs'], ['plug', 'Third-Party APIs'], ['hook', 'Webhooks'], ['card', 'Payment Gateways'], ['link', 'CRM Integrations']], 'api'],
        [$own('lock'), ['Security', 'and Access'], [['lock', 'Login Security'], ['phone', 'Two-Step Login'], ['badge', 'Role-Based Access'], ['globe', 'DNS and SSL'], ['cloudflare', 'Cloudflare']], 'fix'],
        [$art('rocket'), ['Delivery', 'and Quality'], [['db', 'Database Design'], ['search', 'Technical SEO'], ['git', 'Git'], ['deploy', 'Deployment'], ['tools', 'Maintenance'], ['gauge', 'Performance']], 'fix'],
    ];
    // These show their own colours; the rest sit on a burgundy seal.
    $colours = ['postgresql' => '#31648c', 'redis' => '#c01f2a', 'stripe' => '#635bff', 'paypal' => '#0b2f7d', 'paddle' => '#4b9b28', 'react' => '#149eca', 'vue' => '#35a873', 'wordpress' => '#3b2a26', 'cloudflare' => '#ee7d1b', 'js' => '#c99a10', 'git' => '#c8371f', 'linux' => '#17110f'];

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
    $products = [
        [$tech('th'), 'Harboify', 'CRM and Email Outreach', 'https://harboify.com', '<svg class="pic-l" viewBox="0 0 200 44" preserveAspectRatio="none"><path class="gr" d="M0 11H200M0 22H200M0 33H200"/><path class="ln-a" pathLength="100" d="M8 36 36 18 64 34 88 16 108 30 130 14 150 26 172 10 182 18 194 4"/></svg>'],
        [$tech('tp'), 'PargoAds', 'Campaign Platform', 'https://pargoads.com', '<span class="pic-b">'.collect([6, 12, 18, 28, 38, 46, 70, 40, 62, 96])->map(fn ($h, $i) => "<i style=\"--h:{$h}%;--k:{$i}\"></i>")->implode('').'</span>'],
        [$tech('tl'), 'Lootism', 'Deals Platform', null, '<svg class="pic-l" viewBox="0 0 200 44" preserveAspectRatio="none"><path class="gr" d="M0 11H200M0 22H200M0 33H200"/><path class="ln-a" pathLength="100" d="M6 36 30 24 52 32 76 18 98 28 122 10"/></svg><svg class="tag" viewBox="0 0 48 48"><path d="M27 4h14l5 14-22 26L2 26z" fill="#8c0b2c" stroke="#d9a55f" stroke-width="1.200"/><circle cx="35" cy="14" r="4" fill="#ffe9c6"/></svg>'],
        [$own('cat'), 'PurrQuery', 'Cat Guides and Tools', 'https://purrquery.com', '<span class="paws"><svg><use href="'.$sprite.'#paw"/></svg><svg><use href="'.$sprite.'#paw"/></svg></span>'],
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
<section class="hero ah sh qh" id="top" data-live>
    <div class="scene" aria-hidden="true">
        <span class="arc arc-1"></span>
        <div class="silk ah-swirl" data-p=".1"><img src="{{ $art('swirl') }}" alt="" width="700" height="700"></div>
        <i class="pearl k1"></i><i class="pearl k2"></i><i class="pearl k3"></i><i class="spark qs-1"></i><i class="spark qs-2"></i>
    </div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="pill in" style="--i:0">{!! $star !!}Skills{!! $star !!}</p>
            <h1>
                <span class="ln qh-1"><span style="--i:1">The Stack</span></span>
                <span class="ln qh-2"><span style="--i:2">Behind the</span></span>
                <span class="hand qh-3"><span class="sr">Systems.</span>{!! $script('systems', 'is-burg', 'now') !!}<i class="stop-dot" aria-hidden="true"></i><svg class="loop" viewBox="0 0 170 50" aria-hidden="true"><path pathLength="1" d="M4 40C50 26 110 42 146 24 170 10 150-2 130 4 108 12 100 32 118 38"/></svg></span>{!! $swoosh !!}
            </h1>
            <p class="lead in" style="--i:6">Laravel, payments, email servers and the tools <br class="wide-only">I use to build CRM and SaaS products <br class="wide-only">that run in production.</p>
            <div class="cta in" style="--i:7">
                <a href="{{ route('contact') }}" class="btn btn-burg big" data-magnet>Start a Project <span class="coin">{!! $arrow !!}</span></a>
                <a href="{{ route('services') }}" class="btn btn-line" data-magnet>View Services</a>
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
                <div class="room"><span class="drapes"></span></div>
                <div class="me" data-m="7"><img src="{{ $art('me') }}" srcset="{{ $art('me-480') }} 480w, {{ $art('me') }} 601w" sizes="(max-width: 860px) 56vw, 430px" width="601" height="1088" alt="Ahsan Nawaz, Laravel CRM and SaaS developer, in a black suit with his arms crossed" fetchpriority="high"></div>
            </div><span class="shine" aria-hidden="true"></span></div>
            <div class="o b4" data-m="30" data-p=".1"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o b5" data-m="36" data-p=".08"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o b3" data-m="42" data-p=".1"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="o chip qc-lar" data-m="24" style="--i:0"><div class="float f4"><div class="face"><img src="{{ $tech('laravel') }}" alt="" width="320" height="320"><b>Laravel</b><span>Core Framework</span></div></div></div>
            <div class="o chip qc-pay" data-m="30" style="--i:1"><div class="float f5"><div class="face"><div class="two-l"><i class="s-tile"><svg viewBox="0 0 24 24"><use href="{{ $sprite }}#stripe"/></svg></i><img src="{{ $tech('paypal') }}" alt="" width="320" height="320"></div><b>PayPal and<br>Stripe Payments</b><span>Secure Checkout &amp; Billing</span></div></div></div>
            <div class="o chip qc-smtp" data-m="20" style="--i:2"><div class="float f4"><div class="face"><img src="{{ $tech('tenv') }}" alt="" width="320" height="320"><b>Postal SMTP</b><span>Email Systems</span></div></div></div>
        </div>
    </div>
    <div class="silk ah-waves" data-p=".03" aria-hidden="true"><img src="{{ $pic('flow') }}" alt="" width="1600" height="380"></div>
</section>

{{-- ═════════ THE TOOLS ═════════ --}}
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
            <ul class="keysr kr-{{ $n }}">
                @foreach ($row as $i => [$img, $name])<li data-r="flip" style="--i:{{ $i * .8 + $n * 3 }}" data-tilt><img src="{{ $img }}" alt="" width="320" height="320" loading="lazy" decoding="async"><b>{{ $name }}</b></li>@endforeach
            </ul>
        @endforeach
        <span class="orn low" data-r="rule" aria-hidden="true"><i></i></span>
    </div>
    <svg class="edge belt-bot" viewBox="0 0 1024 30" preserveAspectRatio="none" aria-hidden="true"><path d="M0 14C200 0 380 2 512 2S840 0 1024 14V31H0Z" fill="#fdf2e9"/><path d="M0 14C200 0 380 2 512 2S840 0 1024 14" fill="none" stroke="url(#g-gold)" stroke-width="1.800"/></svg>
</section>

{{-- ═════════ CORE EXPERTISE ═════════ --}}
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
            @foreach ($groups as $i => [$img, $title, $points, $key])
                <a class="sv sg" href="{{ route('contact') }}?service={{ $key }}" data-r="rise" style="--i:{{ $i % 4 }}" data-tilt>
                    <span class="gem"><img src="{{ $img }}" alt="" width="320" height="320" loading="lazy" decoding="async"></span>
                    <h3 @class(['one' => count($title) === 1])>{!! implode('<br> ', $title) !!}</h3><span class="hr" aria-hidden="true"></span>
                    <ul>@foreach ($points as $n => [$ico, $name])<li style="--n:{{ $n }}"><svg viewBox="0 0 24 24" aria-hidden="true" @isset($colours[$ico]) class="own" style="color:{{ $colours[$ico] }}" @endisset><use href="{{ $sprite }}#{{ $ico }}"/></svg>{{ $name }}</li>@endforeach</ul>
                    <span class="to">{!! $arrow !!}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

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
                <li><div class="node-c" data-r="rise" style="--i:{{ $i * 2 }}" data-tilt><img src="{{ $tech($img) }}" alt="" width="320" height="320" loading="lazy" decoding="async"><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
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
            @foreach ($wins as $i => [$img, $title, $text])<div class="gain-c" data-r="flip" style="--i:{{ $i * 2 }}" data-tilt><img src="{{ $tech($img) }}" alt="" width="320" height="320" loading="lazy" decoding="async"><h3>{{ $title }}</h3><p>{{ $text }}</p></div>@endforeach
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
        <div class="goods">
                @php $cases = App\Models\Project::links(); @endphp
            @foreach ($products as $i => [$img, $name, $text, $url, $extra])
                <a class="good" href="{{ $cases[$name] ?? route('projects') }}" data-r="flip" style="--i:{{ $i * 1.5 }}" data-tilt><img src="{{ $img }}" alt="" width="320" height="320" loading="lazy" decoding="async"><b>{{ $name }}</b><span>{{ $text }}</span><i class="extra" aria-hidden="true">{!! $extra !!}</i></a>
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
