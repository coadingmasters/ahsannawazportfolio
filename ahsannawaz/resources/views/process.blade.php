@php
    extract(App\Support\Draw::kit());
    $steps = [
        ['Understand', 'people', 'We talk about your goals, users and workflow. I listen first, ask the right questions and understand what success looks like for your business.', ['Clear scope', 'Honest advice', 'Right approach'], 'inbox'],
        ['Plan', 'list', 'Features, database and screens mapped before code. We define exactly what will be built, so there are no surprises later.', ['Feature list', 'Structure plan', 'Clear milestones'], 'api'],
        ['Design', 'pencil', 'Dashboard and screens designed around your team. Clean, intuitive interfaces that your users will understand from day one.', ['Screen designs', 'Feedback rounds', 'Final approval'], 'saas'],
        ['Build', 'code', 'Clean Laravel development in stages you can see. I build in manageable stages with regular progress you can review on a staging link.', ['Progress updates', 'Staging link', 'Working features'], 'backend'],
        ['Test and Launch', 'rocket', 'Security, payments, email and speed checked. Every critical part is tested, secured and optimized before going live.', ['Tested system', 'Deployment', 'Launch support'], 'security'],
        ['Support and Grow', 'grow', 'Fixes, improvements and new features. After launch, I stay with you to maintain, improve and grow your system over time.', ['Ongoing support', 'Maintenance', 'Growth ideas'], 'reports'],
    ];
    $short = ['Understand', 'Plan', 'Design', 'Build', 'Launch', 'Support'];
    $faqs = [
        ['How do we start?', 'We start with a short call to understand your goals, users and workflow. From there, I create a clear scope and plan for your project.'],
        ['Can you work on my existing system?', 'Yes. I first read the code and tell you honestly what shape it is in. Then I fix or add what you need while the rest keeps running.'],
        ['What do you need from me?', 'Your goals, a few examples of how your team works today, and one person who can answer questions. You give feedback after each stage, and I take care of the rest.'],
    ];
    $notes = [
        ['bell', 'Regular Updates', 'Weekly progress updates with what was done and what is next.'],
        ['shieldcode', 'Secure Clean Code', 'Safe logins, checked input and readable code that is easy to change later.'],
        ['chat', 'Feedback in One Place', 'Share feedback in one clear place so nothing gets lost.'],
        ['ticksquare', 'Launch Checklist', 'A final checklist before launch to ensure everything is ready.'],
    ];
    $lazy = 'loading="lazy" decoding="async"';
    $img = fn (string $src, string $class, int $w = 320, int $h = 320) => '<img class="'.$class.'" src="'.asset("images/{$src}.webp").'" alt="" width="'.$w.'" height="'.$h.'" loading="lazy" decoding="async">';
    // The silk ribbon that runs through the pictures of the steps.
    $ribbon = '<svg class="wy-rib" viewBox="0 0 400 210"><defs><linearGradient id="wy-r1" x1="0" y1="0" x2="1" y2=".5"><stop offset="0" stop-color="#5a0319"/><stop offset=".2" stop-color="#b5163f"/><stop offset=".42" stop-color="#6d0420"/><stop offset=".62" stop-color="#c22149"/><stop offset=".82" stop-color="#7c0523"/><stop offset="1" stop-color="#a30f34"/></linearGradient><linearGradient id="wy-r2" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#8a0a2c"/><stop offset="1" stop-color="#3c0110"/></linearGradient></defs><path fill="url(#wy-r2)" d="M96 6C58 18 20 52 14 92c-3 22 4 40 18 52 6-40 26-82 74-112z"/><path fill="url(#wy-r1)" d="M14 92c-6 44 34 74 104 86 74 12 160 14 262 34H250C150 200 80 196 40 168 14 150 6 122 14 92z"/><path fill="none" stroke="#f0b07a" stroke-opacity=".75" stroke-width="1.4" d="M96 6C58 18 20 52 14 92c-6 44 34 74 104 86 74 12 160 14 262 34"/><path fill="none" stroke="#ff9aae" stroke-opacity=".28" stroke-width="5" d="M24 126c16 36 62 52 122 62 40 7 90 10 140 18"/></svg>';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'Process',
        'titleFull' => 'Laravel Development Process in 6 Steps | Ahsan Nawaz',
        'description' => 'How Ahsan Nawaz builds CRM, SaaS and API projects: understand, plan, design, build, launch and support. A clear, honest process with no surprises.',
        'keywords' => 'Laravel development process, how a CRM is built, SaaS development steps, software project plan, hire Laravel developer',
        'themeColor' => '#fdf4ea',
        'faqs' => $faqs,
        'schema' => [[
            '@type' => 'HowTo',
            '@id' => route('process').'#steps',
            'name' => 'How a CRM, SaaS or API project goes from first call to launch',
            'description' => 'The six steps of every project by Ahsan Nawaz.',
            'step' => collect($steps)->map(fn ($step, $i) => ['@type' => 'HowToStep', 'position' => $i + 1, 'name' => $step[0], 'text' => $step[2], 'url' => route('process').'#step-'.($i + 1)])->all(),
        ]],
    ])
    @include('layouts.partials.premium-head')
    @styles('process')
</head>
<body class="home about contact svp prj cs jl wyp">
@include('layouts.partials.header')
@include('layouts.partials.design-kit')

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
<section class="hero ah sh ph wy-hero" id="top" data-live>
    <div class="scene" aria-hidden="true">
        <span class="arc arc-1"></span>
        <div class="silk ah-swirl" data-p=".1"><img src="{{ $art('swirl') }}" alt="" width="700" height="700"></div>
        <i class="pearl k1"></i><i class="pearl k2"></i><i class="pearl k3"></i>
    </div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="tick-l in" style="--i:0">{!! $star !!}Process{!! $star !!}</p>
            <h1>
                <span class="ln ph-1"><span style="--i:1">From First Call</span></span>
                <span class="hand ph-2"><span class="sr">to Launch,</span>{!! $script('tolaunch', 'is-burg', 'now') !!}</span>{!! $swoosh !!}
                <span class="ln ph-3"><span style="--i:5">Without the Chaos<b>.</b></span></span>
            </h1>
            <p class="lead in" style="--i:6">A clear, honest process for CRM, SaaS and API <br class="wide-only">projects, you always know what is happening and <br class="wide-only">what comes next.</p>
            <div class="cta in" style="--i:7"><a href="{{ route('contact') }}" class="btn btn-burg big" data-magnet>Start a Project {!! $arrow !!}</a><a href="{{ route('projects') }}" class="btn btn-line" data-magnet>View Projects</a></div>
            <ul class="ticks in" style="--i:8">@foreach ([['code', 'Clean Code'], ['shieldcheck', 'Secure Build'], ['grow', 'Built to Scale'], ['target', 'Built for Growth']] as [$i, $l])<li>{!! $ico($i) !!}{{ $l }}</li>@endforeach</ul>
        </div>

        <div class="stage" id="stage">
            <div class="o r2" data-m="26" data-p=".18"><img class="float f2" src="{{ $art('ring-b') }}" alt="" width="320" height="320"></div>
            <div class="o b1" data-m="20" data-p=".14"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="o gate" data-m="6"><div class="gate-in">
                <div class="room"><span class="rays"></span></div>
                <div class="me" data-m="7"><img src="{{ $art('me') }}" srcset="{{ $art('me-480') }} 480w, {{ $art('me') }} 601w" sizes="(max-width: 860px) 56vw, 430px" width="601" height="1088" alt="Ahsan Nawaz, who leads your project from first call to launch" fetchpriority="high"></div>
            </div><span class="shine" aria-hidden="true"></span></div>
            <div class="o b2" data-m="34" data-p=".12"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="o b4" data-m="30" data-p=".1"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o b5" data-m="36" data-p=".08"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o b3" data-m="42" data-p=".1"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            @foreach ([['crm', 'list', 'Clear Plan', 'Scope, features<br>&amp; milestones', 24], ['saas', 'chat', 'Weekly Updates', 'Progress you can see', 30], ['mail', 'shieldcheck', 'Secure Launch', 'Tested. Deployed.<br>Ready.', 20]] as $i => [$key, $icon, $t, $s, $m])
                <div class="o chip pc-{{ $key }}" data-m="{{ $m }}" style="--i:{{ $i }}"><div class="float f{{ $i === 1 ? 5 : 4 }}"><div class="face"><i class="wy-gi">{!! $ico($icon) !!}</i><b>{{ $t }}</b><span>{!! $s !!}</span></div></div></div>
            @endforeach
        </div>
    </div>
    <div class="silk ah-waves" data-p=".03" aria-hidden="true"><img src="{{ $pic('flow') }}" alt="" width="1600" height="380"></div>
    <div class="wrap over" aria-hidden="true"><div class="o ph-plane" data-p="-.03"><img class="float" src="{{ $pic('plane') }}" alt="" width="320" height="320"></div></div>
</section>

{{-- ═════════ THE LINE OF SIX ═════════ --}}
<section class="wy-line" aria-label="The six steps" data-live>
    <div class="wrap">
        <div class="wy-belt" data-r="up">
            <svg class="wy-pipe" viewBox="0 0 960 170" preserveAspectRatio="none" aria-hidden="true"><path class="pp-1" d="M2 134C2 90 30 58 96 58H930"/><path class="pp-2" pathLength="1" d="M2 134C2 90 30 58 96 58H930"/><path class="pp-3" d="M910 38l40 20-40 20 9-20z"/><path class="pp-4" d="M70 144H890"/></svg>
            <i class="wy-run" aria-hidden="true"></i>
            <ol>
                @foreach ($steps as $i => [$name, $icon])<li style="--i:{{ $i * 1.6 }}"><a href="#step-{{ $i + 1 }}"><i @class(['mdl', 'gold' => ! $i])>{!! $ico($icon) !!}</i><b>{{ $name }}</b></a></li>@endforeach
            </ol>
            <div class="o wy-lb1" aria-hidden="true">{!! $img('contact/ball', 'float f3', 260, 260) !!}</div><div class="o wy-lb2" aria-hidden="true">{!! $img('contact/ball', 'float f3', 260, 260) !!}</div>
        </div>
    </div>
</section>

{{-- ═════════ THE STEPS ═════════ --}}
<section class="wy-steps" id="steps" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk wy-s1" data-p=".05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk wy-s2" data-p="-.04"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk wy-s3" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <i class="spark wy-k1"></i><i class="spark wy-k2"></i>
        <div class="o wy-b1" data-p=".12"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o wy-b2" data-p=".1"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o wy-b3" data-p=".1"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}The Process in Detail{!! $star !!}</span></p>
            <h2>Six Steps. <em class="wy-one">One</em> <span class="hand wy-w1"><span class="sr">Clear Journey.</span>{!! $script('journey', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>
            <p class="sub">A proven path from idea to a live, growing product — no confusion, no chaos.</p></div>

        <ol class="wy-list">
        @foreach ($steps as $i => [$name, $icon, $text, $get])
            <li id="step-{{ $i + 1 }}" @class(['wy-step', 'wy-flip' => $i === 1]) data-r="rise">
                <div class="wy-t">
                    <span class="wy-no" aria-hidden="true"><b>{{ $i + 1 }}</b><svg viewBox="0 0 60 70"><path pathLength="1" d="M30 2v58M30 8c-16 0-22 8-16 16 6 5 14 0 12-6M30 8c16 0 22 8 16 16-6 5-14 0-12-6M30 28c-10 1-14 8-9 13 5 3 9-1 7-5M30 28c10 1 14 8 9 13-5 3-9-1-7-5"/><circle cx="30" cy="64" r="2.500"/></svg></span>
                    <h3>{{ $name }}</h3>
                    <p>{{ $text }}</p>
                    <div class="wy-get"><h4>You Get</h4><ul>@foreach ($get as $n => $g)<li style="--n:{{ $n }}">{!! $ico('tickring') !!}{{ $g }}</li>@endforeach</ul></div>
                </div>
                <div class="wy-a a{{ $i + 1 }}" aria-hidden="true">
                    <div class="wy-bg">{!! $img('about/swirl', '', 700, 700) !!}</div>
                    @if ($i < 5 && $i !== 3){!! $ribbon !!}@endif
                    @switch($i)
                        @case(0)
                            <div class="wy-win"><p><i></i><i></i><i></i></p><div class="wy-talk"><aside>@for ($k = 0; $k < 7; $k++)<u @class(['on' => ! $k])></u>@endfor</aside><div class="wy-call"><img src="{{ $art('me-480') }}" alt="" width="480" height="869" {!! $lazy !!}></div></div></div>
                            <ul class="wy-card c1">@foreach (['Goals', 'Users', 'Workflow', 'Success'] as $n => $l)<li style="--n:{{ $n }}">{!! $ico('ticksquare') !!}{{ $l }}</li>@endforeach</ul>
                            {!! $img('contact/chat', 'p1 bob') !!}{!! $img('about/ball-gold', 'p2 float f3', 260, 260) !!}{!! $img('about/bulb', 'p3') !!}
                            @break
                        @case(1)
                            <div class="wy-map"><b>Feature Map</b><ul>@foreach (['CRM Modules', 'User Roles', 'Database Plan', 'API Structure'] as $n => $l)<li style="--n:{{ $n }}"><i></i>{{ $l }}</li>@endforeach</ul>
                                <svg viewBox="0 0 220 190"><path class="g" d="M0 20h220M0 50h220M0 80h220M0 110h220M0 140h220M0 170h220M20 0v190M50 0v190M80 0v190M110 0v190M140 0v190M170 0v190M200 0v190"/><path class="l" pathLength="1" d="M20 20h80v50H20zM130 20h70v40h-70zM40 100h60v60H40zM130 90h70v80h-70zM100 45h30M60 70v30M165 60v30M100 130h30M130 115h70M130 142h70M20 38h80M60 38v32M165 20v40"/><circle class="l" pathLength="1" cx="70" cy="130" r="18"/></svg></div>
                            <div class="wy-map two"><svg viewBox="0 0 100 130"><path class="g" d="M0 20h100M0 45h100M0 70h100M0 95h100M0 120h100M20 0v130M50 0v130M80 0v130"/><path class="l" pathLength="1" d="M15 15h70v35H15zM15 65h30v50H15zM58 65h27v50H58zM50 50v15M45 90h13"/></svg></div>
                            {!! $img('about/target', 'p1') !!}{!! $img('about/ball-gold', 'p2 float f3', 260, 260) !!}{!! $img('about/ball-gold', 'p3 float f2', 260, 260) !!}{!! $img('contact/ball', 'p4 float f3', 260, 260) !!}
                            @break
                        @case(2)
                            <div class="wy-win"><div class="psc"><div class="ui">@include('layouts.partials.example-screen', ['key' => 'saas'])</div></div></div>
                            <div class="wy-card c3"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
                            {!! $img('about/ball-gold', 'p2 float f3', 260, 260) !!}{!! $img('about/layers', 'p1') !!}
                            @break
                        @case(3)
                            <div class="wy-win ink"><p><i></i><i></i><i></i><b>Build Stage</b></p><div class="wy-code"><aside>@foreach (['Routes', 'Models', 'Services', 'Jobs', 'Mail', 'Tests'] as $k => $l)<u @class(['on' => $k === 2])>{{ $l }}</u>@endforeach</aside><pre><span style="--n:0"><i>final class</i> <b>MoveLead</b></span><span style="--n:1">{</span><span style="--n:2">    <i>public function</i> to(Lead $lead, Stage $stage)</span><span style="--n:3">    {</span><span style="--n:4">        $lead->update([<q>'stage_id'</q> => $stage->id]);</span><span style="--n:5">        FollowUp::dispatch($lead);</span><span style="--n:6"> </span><span style="--n:7">        <i>return</i> $lead;</span><span style="--n:8">    }</span><span style="--n:9">}</span></pre></div><p class="wy-prog">Build Progress <u></u></p></div>
                            {!! $img('contact/gear', 'p1 wy-turn') !!}{!! $img('contact/gear', 'p2 wy-turn back') !!}{!! $img('contact/gear', 'p3 wy-turn') !!}{!! $img('contact/ball', 'p4 float f3', 260, 260) !!}
                            @break
                        @case(4)
                            <div class="wy-card c5"><b>Launch Checklist</b><ul>@foreach ([['shieldcheck', 'Security'], ['card', 'Payments'], ['mail', 'Email'], ['gauge', 'Speed'], ['bolt', 'Performance']] as $n => [$ic, $l])<li style="--n:{{ $n }}">{!! $ico('ticksquare') !!}{!! $ico($ic) !!}{{ $l }}</li>@endforeach</ul></div>
                            {!! $img('about/rocket', 'p1') !!}{!! $img('about/shield', 'p2') !!}<span class="wy-seal">Ready to<br>Launch</span>{!! $img('contact/ball', 'p3 float f3', 260, 260) !!}{!! $img('about/ball-gold', 'p4 float f2', 260, 260) !!}
                            @break
                        @case(5)
                            <div class="wy-card c6"><svg viewBox="0 0 320 170"><path class="g" d="M20 20h290M20 50h290M20 80h290M20 110h290M20 140h290M20 10v140M78 10v140M136 10v140M194 10v140M252 10v140"/><path class="f" d="M20 142 66 118 92 126 122 94 148 104 190 68 214 78 252 46 272 56 306 18V148H20z"/><path class="l" pathLength="1" d="M20 142 66 118 92 126 122 94 148 104 190 68 214 78 252 46 272 56 306 18"/><path class="h" d="m292 18 18-6-6 18z"/>@foreach ([[20, 142], [66, 118], [92, 126], [122, 94], [148, 104], [190, 68], [214, 78], [252, 46], [272, 56]] as [$x, $y])<circle cx="{{ $x }}" cy="{{ $y }}" r="3.600"/>@endforeach</svg></div>
                            <span class="wy-leaf"><svg viewBox="0 0 60 60"><path d="M30 54V22M30 30C18 32 10 25 9 13c12-1 20 5 21 17zM30 26C41 27 49 20 50 8 39 8 31 14 30 26zM30 46c-9 1-16-4-17-13 9-1 16 4 17 13zM30 44c9 1 16-4 17-13-9-1-16 4-17 13z"/></svg></span>
                            {!! $img('contact/ball', 'p1 float f3', 260, 260) !!}{!! $img('contact/ball', 'p2 float f2', 260, 260) !!}{!! $img('about/ball-gold', 'p3 float f3', 260, 260) !!}{!! $img('about/ball-gold', 'p4 float f2', 260, 260) !!}
                            @break
                    @endswitch
                </div>
            </li>
        @endforeach
        </ol>
    </div>
    <svg class="edge all-bot" viewBox="0 0 1024 34" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0C160 30 340 33 512 33S864 30 1024 0V35H0Z" fill="#0b0a0e"/><path d="M0 0C160 30 340 33 512 33S864 30 1024 0" fill="none" stroke="url(#g-gold)" stroke-width="1.800"/></svg>
</section>

{{-- ═════════ EVERY STAGE, ON SCREEN ═════════ --}}
<section class="show mo wy-mo" id="stages" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk mv-l" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <div class="silk mv-r" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <i class="spark sp-1"></i><i class="spark sp-2"></i><i class="spark sp-3"></i>
        @foreach ([$pic('ball'), $art('ball-gold'), $pic('ball'), $pic('ball')] as $n => $ball)<div class="o mo-b{{ $n + 1 }}" data-p=".12"><img class="float f3" src="{{ $ball }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>@endforeach
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}See the Journey{!! $star !!}</span></p>
            <h2>Every Stage, <span class="hand wy-w2"><span class="sr">On Screen.</span>{!! $script('onscreen', 'is-gold') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>
            <p class="sub">From first idea to a live product — see how each stage comes together.</p></div>
        <div class="reel" id="reel" role="region" aria-roledescription="carousel" aria-label="The six stages" data-step="76" data-depth="30" data-turn="46" data-dim=".04" data-start="3" data-r="up">
            <div class="orbits" aria-hidden="true"><svg viewBox="0 0 1024 400">
                @foreach (['', 'translate(1024) scale(-1 1)'] as $t)<g transform="{{ $t }}"><path class="ob-g" d="M-40 300C80 300 180 330 300 352"/><path class="ob" pathLength="100" d="M-60 318C80 306 180 334 300 354"/><path class="ob-c" pathLength="100" d="M-60 318C80 306 180 334 300 354"/><path class="ob-t" d="M-60 344C60 322 160 340 270 360"/><path class="ob-t" d="M-60 290C60 286 160 312 270 344"/></g>@endforeach
            </svg></div>
            <button type="button" class="turn t-prev" aria-label="Previous stage"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 4.500 7.500 12l7.500 7.500"/></svg></button>
            <div class="deck" tabindex="0" aria-label="The six stages. Use the left and right arrow keys.">
                @foreach ($steps as $i => $step)
                    <div class="scr" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} of 6: {{ $step[0] }}"><div class="scr-in"><p class="wy-bar"><i></i><i></i><i></i>{{ $short[$i] }} Stage</p><div class="psc"><div class="ui">@include('layouts.partials.example-screen', ['key' => $step[4]])</div></div></div></div>
                @endforeach
            </div>
            <button type="button" class="turn t-next" aria-label="Next stage"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4.500 16.500 12 9 19.500"/></svg></button>
            <div class="dots">
                @foreach ($short as $i => $l)<button type="button" @class(['on' => $i === 3]) aria-label="Show {{ $l }}"><i></i></button>@endforeach
                <button type="button" class="hold" aria-label="Pause the slides"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="h-pause" d="M8 5v14M16 5v14"/><path class="h-play" d="M8 5l11 7-11 7z"/></svg></button>
            </div>
            <div class="tabs" role="group" aria-label="Choose a stage">@foreach ($short as $i => $l)<button type="button" data-go="{{ $i }}" aria-pressed="{{ $i === 3 ? 'true' : 'false' }}">{!! $ico($steps[$i][1]) !!}{{ $l }}</button>@endforeach</div>
        </div>
        <p class="wy-eg">The screens are drawn examples with sample data.</p>
    </div>
</section>

@if ($projects->isNotEmpty())
{{-- ═════════ TRUST ═════════ --}}
<section class="wy-trust" id="work" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk wy-t1" data-p=".05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk wy-t2" data-p=".05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}What You Always Get{!! $star !!}</span></p>
            <h2>Built on Trust. <span class="hand wy-w3"><span class="sr">Delivered with Clarity.</span>{!! $script('clarity', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>
            <p class="sub">No matter the project, you can expect a professional, <br class="wide-only">transparent and secure experience from start to finish.</p></div>
        <div class="wy-ps">
            @foreach ($projects as $i => $project)
                <article class="wy-p" data-r="flip" style="--i:{{ $i * 1.5 }}" data-tilt><div class="wy-pn">@include('layouts.partials.project-logo')<h3>{{ $project->title }}</h3></div><p>{{ $project->tagline ?: $project->type['name'] }}</p><div class="wy-pv">@include('layouts.partials.project-screen')</div><a href="{{ route('project', $project->slug) }}" class="cover-a">View Case Study<span class="sr"> of {{ $project->title }}</span> {!! $arrow !!}</a></article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═════════ QUESTIONS ═════════ --}}
<section class="wy-know" id="faq" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk wy-q1" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk wy-q2" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}FAQ{!! $star !!}</span></p><h2>Before You Ask.</h2><p class="sub">Quick answers to common questions about working together.</p></div>
        <div class="wy-two">
            <div class="wy-qs">
                @foreach ($faqs as $i => [$q, $a])
                    <div @class(['qa', 'open' => ! $i]) data-r="left" style="--i:{{ $i * 1.5 }}"><h3><button type="button" aria-expanded="{{ $i ? 'false' : 'true' }}" aria-controls="qa-{{ $i }}"><b class="wy-qn" aria-hidden="true">0{{ $i + 1 }}</b>{{ $q }}<span class="plus" aria-hidden="true"></span></button></h3><div class="ans" id="qa-{{ $i }}"><div><p>{{ $a }}</p></div></div></div>
                @endforeach
            </div>
            <ul class="wy-ns" data-r="right3">
                @foreach ($notes as [$icon, $title, $text])<li><i>{!! $ico($icon) !!}</i><div><h3>{{ $title }}</h3><p>{{ $text }}</p></div></li>@endforeach
            </ul>
        </div>
    </div>
</section>

{{-- ═════════ START ═════════ --}}
<section class="last sl qe pe de jl-last wy-last" data-live>
    <div class="last-bg" aria-hidden="true">
        <div class="silk qe-l" data-r="wipe"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <div class="silk qe-r" data-r="wipe"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <i class="spark sp-5"></i><i class="spark sp-6"></i><i class="spark sp-7"></i>
    </div>
    <svg class="edge last-line" viewBox="0 0 1024 50" preserveAspectRatio="none" aria-hidden="true"><path d="M0 2C150 38 330 48 512 48S880 38 1024 2" fill="none" stroke="url(#g-gold)" stroke-width="2.200"/></svg>
    <div class="wrap">
        @foreach ([[$pic('ball'), 1], [$art('ball-gold'), 2], [$art('ball-gold'), 3], [$pic('ball'), 4]] as [$ball, $n])<div class="o qe-b{{ $n }}" data-p=".1" aria-hidden="true"><img class="float f3" src="{{ $ball }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>@endforeach
        <div class="last-t head flat" data-r="up">
            <p class="eyebrow"><span>{!! $star !!}Have a Project in Mind?{!! $star !!}</span></p>
            <h2>Ready to Start <span class="hand wy-w4"><span class="sr">Step One?</span>{!! $script('stepone', 'is-gold') !!}</span></h2>
            <p class="say-it">Let’s turn your idea into a clear plan — <br class="wide-only">and your plan into a real, working product.</p>
            <div class="wy-go"><a href="{{ route('contact') }}" class="btn btn-gold big-g" data-magnet>Book a Call {!! $arrow !!}</a><a href="{{ route('contact') }}" class="btn ar-ghost" data-magnet>Start a Project {!! $arrow !!}</a></div>
            <ul class="wy-oks">@foreach (['Clean Code', 'Secure Build', 'Built to Scale', 'Built for Growth'] as $l)<li>{!! $ico('tick') !!}{{ $l }}</li>@endforeach</ul>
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
