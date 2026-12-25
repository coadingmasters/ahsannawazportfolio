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
    @include('layouts.partials.premium-head')
    @styles('welcome')
</head>
@php
    $art = fn (string $name) => asset("images/home/{$name}.webp");
    $arrow = '<svg class="arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h17m-6-6 6 6-6 6"/></svg>';
    $swoosh = '<svg class="swoosh" viewBox="0 0 440 18" preserveAspectRatio="none" aria-hidden="true"><path d="M0 13C90 3 250-3 440 14 280 5 130 8 3 17Z" fill="url(#g-gold)"/></svg>';
    // Projects and skills come from the admin area, the ones with a star first.
    $products = App\Models\Project::front();
    $stack = App\Models\SkillItem::top();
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
    $why = [
        ['target', 'Business First', 'I build around your workflow and revenue goals — not just features.'],
        ['shield', 'Clean, Secure Code', 'Structured Laravel code that is maintainable, secure and ready to scale.'],
        ['chat', 'Clear Communication', 'Direct updates, clear timelines and no confusion — just progress.'],
    ];
    // Bar heights for the drawn dashboards. Decoration only, so no figures are shown.
    $bars = [[46, 28], [54, 30], [84, 36], [50, 36], [74, 40], [98, 60]];
@endphp
<body class="home">
@include('layouts.partials.header')

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
@php
    $cols = [
        ['New Leads', '#a30f2d', [['people', 'Agency CRM', 'CRM and SaaS'], ['mail', 'Email Setup', 'Postal SMTP']]],
        ['In Progress', '#d9a24c', [['layers', 'Data Platform', 'Imports and search'], ['house', 'Property Site', 'Listings']]],
        ['Won', '#33101a', [['card', 'Billing', 'Stripe and PayPal'], ['code', 'REST API', 'Integrations']]],
    ];
    $facts = [['gear', 'CRM and SaaS', 'Pipelines and Dashboards'], ['mail', 'Email Systems', 'Outreach and Automation'], ['card', 'Payments', 'Stripe and PayPal'], ['code', 'APIs', 'REST and Integrations'], ['shield', 'Security', 'Hardening and Care']];
@endphp
<section class="hero hx hx-home tall" id="home" data-live>
    @include('layouts.partials.hero-back')
    <div class="hx-in">
        <div class="hx-copy">
            <p class="hx-pill in" style="--i:0"><i class="hx-dot"></i>Available for <b>New Projects</b></p>
            <h1>
                <span class="ln"><span style="--i:1">I Build</span></span>
                <span class="ln"><span style="--i:2"><em>CRM and SaaS</em></span></span>
                <span class="ln"><span style="--i:3">Systems That</span></span>
                <span class="ln"><span style="--i:4">Close <em class="au">Deals.</em></span></span>
                {!! str_replace('class="swoosh"', 'class="swoosh" style="--x:.55em;--y:1.800em;--w:2.900em"', $swoosh) !!}{!! str_replace('class="swoosh"', 'class="swoosh" style="--x:2.300em;--y:3.620em;--w:2.600em"', $swoosh) !!}
            </h1>
            <p class="hx-lead in" style="--i:5">Laravel systems for agencies: lead pipeline, email outreach, payments and dashboards in one place.</p>
            <div class="hx-cta in" style="--i:6">
                <a href="{{ route('contact') }}" class="btn btn-burg" data-magnet>Start a Project <x-hi n="arrow"/></a>
                <a href="{{ route('projects') }}" class="btn btn-line" data-magnet>View Projects <x-hi n="arrow"/></a>
                @if ($hasCv)<a href="{{ route('cv.download') }}" class="btn btn-line get-cv" data-magnet>Download CV <x-hi n="down"/></a>@endif
            </div>
            @if ($products->isNotEmpty())
                <div class="hx-own in" style="--i:7"><small>See the case studies</small><ul>@foreach ($products->take(4) as $project)<li><a href="{{ $project->url }}">@include('layouts.partials.project-logo')<div><b>{{ $project->title }}</b><span>{{ $project->line }}</span></div></a></li>@endforeach</ul></div>
            @endif
        </div>

        <div class="hx-stage">
            {{-- A drawn example of the kind of system on offer, not a real client's screen. --}}
            <div class="hx-mid" data-m="10" aria-hidden="true"><div class="hx-board">
                <div class="hx-top"><i></i><i></i><i></i><span class="hx-find"><x-hi n="search"/>Search leads, deals…</span><span class="who"><x-hi n="bell"/><img src="{{ $art('ahsan-face') }}" alt="" width="96" height="96"><b>Ahsan</b></span></div>
                <div class="bb">
                    <div class="bb-h"><b>CRM Pipeline</b><small>Example view <i class="hx-dot"></i></small><span>This Month</span></div>
                    <div class="bb-cols">@foreach ($cols as $c => [$name, $tone, $deals])<div style="--c:{{ $tone }}"><h4><i></i>{{ $name }}<span>{{ count($deals) }}</span></h4>@foreach ($deals as [$icon, $deal, $kind])<p><x-hi :n="$icon"/><span><b>{{ $deal }}</b><small>{{ $kind }}</small></span>@if ($c === 2)<x-hi n="tick" class="ok"/>@endif</p>@endforeach</div>@endforeach</div>
                    <div class="bb-low">
                        <div class="bb-chart"><b>Revenue Growth<small>Example</small></b><div class="hx-chartbox">@include('layouts.partials.hero-wave')<i class="hx-point"></i></div><div class="bb-months">@foreach (['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'] as $m)<span>{{ $m }}</span>@endforeach</div></div>
                        <ul class="bb-side">@foreach ([['mail', 'Emails Sent', 82], ['card', 'Payments', 64], ['bars', 'Conversion', 48]] as [$icon, $l, $w])<li><x-hi :n="$icon"/><span>{{ $l }}<u style="--w:{{ $w }}%"></u></span></li>@endforeach</ul>
                    </div>
                </div>
            </div></div>
            <div class="hx-me" data-m="-6">
                @include('layouts.partials.hero-me')
            </div>
            <div class="hx-chip upr hk1" style="--i:0" data-m="16" aria-hidden="true"><div><em>stripe</em><span><b>Payments</b><small>Stripe and PayPal</small></span></div></div>
            <div class="hx-chip upr hk2" style="--i:1" data-m="22" aria-hidden="true"><div><x-hi n="mail"/><span><b>Postal SMTP</b><small>Email Delivery</small></span></div></div>
            <div class="hx-chip upr hk3" style="--i:2" data-m="18" aria-hidden="true"><div><x-hi n="code"/><span><b>REST APIs</b><small>Fast and Secure</small></span></div></div>
        </div>
        <ul class="hx-strip">@foreach ($facts as [$icon, $t, $s])<li class="in" style="--i:{{ $loop->index + 8 }}"><span class="disc-i"><x-hi :n="$icon"/></span><span><b>{{ $t }}</b><small>{{ $s }}</small></span></li>@endforeach</ul>
    </div>
</section>

{{-- ═════════ PRODUCTS ═════════ --}}
@if ($products->isNotEmpty())
<section class="products" data-live>
    <span class="dais d1" aria-hidden="true"></span><span class="dais d2" aria-hidden="true"></span>
    <div class="wrap">
        <h2 class="ruled" data-r="up"><span>Real products I have built</span></h2>
        <ul class="plates" style="--many:{{ $products->count() }}">
            @foreach ($products as $i => $project)
                <li @class(["plate p{$i}", 'long' => mb_strlen($project->title) > 11, 'far' => mb_strlen($project->line) > 28]) data-r="flip" style="--i:{{ $i }}" data-tilt>
                    <x-pro-art :project="$project" :known="['harboify' => 'home/harboify', 'pargoads' => 'home/pargoads', 'lootism' => 'home/lootism', 'purrquery' => 'home/purrquery']" class="bob"/><b>{{ $project->title }}</b><span>{{ $project->line }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif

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
@if ($products->isNotEmpty())
<section class="work" id="work" data-live>
    <div class="scene" aria-hidden="true"><div class="hoops" data-p=".14"><i></i><i></i><i></i></div></div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>Featured Work</span></p><h2>Featured Work</h2>{!! $swoosh !!}</div>
        <p class="aside" data-r="left">Selected platforms built with Laravel — clean UI, solid logic.</p>

        {{-- The screens below are drawn illustrations with neutral labels. --}}
        <div class="work-grid">
            @foreach ($products as $i => $project)
                <a @class(['job', 'far' => mb_strlen($project->title.$project->line) > 36]) href="{{ $project->url }}" data-r="{{ $i % 2 ? 'right3' : 'left3' }}" data-tilt>
                    <span class="shot" aria-hidden="true">@include('layouts.partials.home-screen')</span>
                    <h3>{{ $project->title }} — {{ $project->line }}</h3><span class="tags">@foreach (array_slice($project->tech_stack ?: [$project->type['name']], 0, 3) as $t)@if ($loop->first)<b>{{ $t }}</b>@else<i>{{ $t }}</i>@endif @endforeach</span>{!! $arrow !!}
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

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
@if ($stack->isNotEmpty())
<section class="tech" id="stack" data-live>
    <div class="scene" aria-hidden="true">
        <div class="o te-ball" data-p=".2"><img class="float f2" src="{{ $art('ball-pearl') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div>
        <span class="tube tube-l"></span><span class="tube tube-r"></span>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>Tech Stack</span></p><h2>My Tech Stack</h2>{!! $swoosh !!}</div>
        <ul class="tiles">
            @foreach ($stack as $i => $skill)
                @php $big = in_array($skill->icon, ['laravel', 'php', 'mysql', 'api', 'react', 'js', 'tailwind', 'stripe'], true) && ! $skill->logo; @endphp
                <li @class(['tile', 'long' => mb_strlen($skill->name) > 11]) data-r="flip" style="--i:{{ $i % 4 }}" data-tilt>@if ($big)<img class="bob b-{{ $skill->icon }}" src="{{ $art($skill->icon) }}" alt="" width="320" height="320" loading="lazy" decoding="async">@elseif ($skill->art_url)<img @class(['bob', 'pa-own' => $skill->logo]) src="{{ $skill->art_url }}" alt="" width="320" height="320" loading="lazy" decoding="async">@else<x-skill-icon :skill="$skill" class="bob pa-own"/>@endif<b>{{ $skill->name }}</b></li>
            @endforeach
        </ul>
    </div>
</section>
@endif

{{-- ═════════ WHAT CLIENTS SAY ═════════ --}}
@include('layouts.partials.clients-say')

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

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
</body>
</html>
