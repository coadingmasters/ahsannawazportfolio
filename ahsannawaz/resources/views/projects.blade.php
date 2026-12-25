<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'Projects',
        'titleFull' => 'Laravel CRM, SaaS, Email & Data Projects | Ahsan Nawaz',
        'description' => 'Real products and real systems: CRM, SaaS, email and data platforms built by Ahsan Nawaz and running in production. Search, filter and open the case studies.',
        'keywords' => 'Laravel projects, CRM development, SaaS case studies, email platform, data platform, '.$projects->pluck('title')->implode(', '),
        'type' => 'website',
        'themeColor' => '#fdf4ea',
        'page' => 'CollectionPage',
        'schema' => [[
            '@type' => 'ItemList',
            '@id' => route('projects').'#list',
            'name' => 'Projects by Ahsan Nawaz',
            'numberOfItems' => $projects->count(),
            'itemListElement' => $projects->values()->map(fn ($p, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $p->title, 'url' => route('project', $p->slug)])->all(),
        ]],
    ])
    @include('layouts.partials.premium-head')
    @styles('projects')
</head>
@php
    $art = fn (string $name) => asset("images/about/{$name}.webp");
    $pic = fn (string $name) => asset("images/contact/{$name}.webp");
    $sprite = asset('images/projects/icons.svg');
    $ico = fn (string $name) => '<svg viewBox="0 0 24 24" aria-hidden="true"><use href="'.$sprite.'#'.$name.'"/></svg>';
    $arrow = '<svg class="arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h17m-6-6 6 6-6 6"/></svg>';
    $swoosh = '<svg class="swoosh" viewBox="0 0 440 34" preserveAspectRatio="none" aria-hidden="true"><path d="M3 32C-3 29 1 24 8 22 120-6 300-10 440 22 300 0 140 2 14 31 9 33 6 33 3 32Z" fill="url(#g-gold)"/></svg>';
    $star = '<svg class="star" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1.5c.9 6.3 3.2 9.3 10 10.5-6.8 1.2-9.1 4.2-10 10.5-.9-6.3-3.2-9.3-10-10.5 6.8-1.2 9.1-4.2 10-10.5z"/></svg>';
    $script = function (string $key, string $tone, string $class = '') {
        $word = config("lettering.{$key}");
        $paths = collect($word['letters'])->map(fn ($d, $i) => "<path pathLength=\"100\" style=\"--s:{$i}\" d=\"{$d}\"/>")->implode('');

        return "<svg class=\"script {$tone} {$class}\" preserveAspectRatio=\"none\" viewBox=\"{$word['box']}\" aria-hidden=\"true\">{$paths}</svg>";
    };
    $kinds = [
        ['crm', 'cube', 'CRM and SaaS', 'Systems for teams, pipelines and automation.'],
        ['email', 'mail', 'Email Systems', 'Campaigns, sending and deliverability.'],
        ['data', 'db', 'Data Platforms', 'Clean structures that keep large data organized.'],
        ['content', 'doc', 'Content and Tools', 'Guides, generators and practical utilities.'],
    ];
    $road = [
        ['bulb', 'Idea', 'We define the goal, users and core features.'],
        ['pencil', 'Build', 'Clean Laravel development and integrations.'],
        ['shieldcheck', 'Test', 'Checked for performance, security and reliability.'],
        ['rocket', 'Launch', 'Deployed, monitored and ready for real users.'],
        ['grow', 'Grow', 'Support, improvements and new features over time.'],
    ];
    $proof = [
        ['people', 'Built for Real Users', 'Interfaces that are clear, fast and designed around how people actually work.', 'Every screen starts with the daily work of the people who use it, so there is less to learn and less to click.'],
        ['shieldcode', 'Clean Secure Architecture', 'Structured, secure and maintainable code — from database to deployment.', 'Access is checked on the server, input is validated, and the code stays readable for the next developer.'],
        ['bars', 'Systems That Scale', 'Built to handle growth — more users, more data and more automation.', 'Slow work runs in queues, big tables get the right indexes, and new features have a clear place to go.'],
    ];
    $rest = $projects->reject(fn ($p) => $lead && $p->slug === $lead->slug)->values();
@endphp
<body class="home about contact svp prj">
@include('layouts.partials.header')
@include('layouts.partials.design-kit')

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
<section class="hero ah sh ph" id="top" data-live>
    <div class="scene" aria-hidden="true">
        <span class="arc arc-1"></span>
        <div class="silk ah-swirl" data-p=".1"><img src="{{ $art('swirl') }}" alt="" width="700" height="700"></div>
        <i class="pearl k1"></i><i class="pearl k2"></i><i class="pearl k3"></i>
    </div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="tick-l in" style="--i:0">{!! $star !!}Projects{!! $star !!}<i></i></p>
            <h1>
                <span class="ln ph-1"><span style="--i:1">Real Products<b>.</b></span></span>
                <span class="hand ph-2"><span class="sr">Real Systems.</span>{!! $script('realsys', 'is-burg', 'now') !!}<i class="stop-dot" aria-hidden="true"></i></span>{!! $swoosh !!}
                <span class="ln ph-3"><span style="--i:5">Real Results<b>.</b></span></span>
            </h1>
            <p class="lead in" style="--i:6">CRM, SaaS, email and data platforms built <br class="wide-only">and running in production, new projects <br class="wide-only">added regularly.</p>
            <span class="hrd in" style="--i:7" aria-hidden="true"><i></i></span>
            <div class="cta in" style="--i:7">
                <a href="#work" class="btn btn-burg big" data-magnet>Browse Projects {!! $arrow !!}</a>
                <a href="{{ route('services') }}" class="btn btn-line" data-magnet>View Services {!! $arrow !!}</a>
            </div>
            <ul class="ticks in" style="--i:8">@foreach (['Clean Code', 'Secure Build', 'Built to Scale', 'Built for Growth'] as $l)<li>{!! $ico('ticksquare') !!}{{ $l }}</li>@endforeach</ul>
        </div>

        <div class="stage" id="stage">
            <div class="o r2" data-m="26" data-p=".18"><img class="float f2" src="{{ $art('ring-b') }}" alt="" width="320" height="320"></div>
            <div class="o b1" data-m="20" data-p=".14"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="o gate" data-m="6"><div class="gate-in">
                <div class="room"><span class="rays"></span></div>
                <div class="me" data-m="7"><img src="{{ $art('me') }}" srcset="{{ $art('me-480') }} 480w, {{ $art('me') }} 601w" sizes="(max-width: 860px) 56vw, 430px" width="601" height="1088" alt="Ahsan Nawaz, Laravel CRM and SaaS developer, in a black suit with his arms crossed" fetchpriority="high"></div>
            </div><span class="shine" aria-hidden="true"></span></div>
            <div class="o b2" data-m="34" data-p=".12"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="o b4" data-m="30" data-p=".1"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o b5" data-m="36" data-p=".08"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o b3" data-m="42" data-p=".1"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            @foreach ([['crm', 'bars', 'CRM Systems', 'Pipeline & Reporting', 24], ['saas', 'cubes', 'SaaS Products', 'Multi-Tenant Builds', 30], ['mail', 'mail', 'Email Platforms', 'Sending & Deliverability', 20]] as $i => [$key, $icon, $t, $s, $m])
                <div class="o chip pc-{{ $key }}" data-m="{{ $m }}" style="--i:{{ $i }}"><div class="float f{{ $i === 1 ? 5 : 4 }}"><div class="face"><i class="mdl">{!! $ico($icon) !!}</i><b>{{ $t }}</b><span>{{ $s }}</span></div></div></div>
            @endforeach
        </div>
    </div>
    <div class="silk ah-waves" data-p=".03" aria-hidden="true"><img src="{{ $pic('flow') }}" alt="" width="1600" height="380"></div>
    <div class="wrap over" aria-hidden="true"><div class="o ph-plane" data-p="-.03"><img class="float" src="{{ $pic('plane') }}" alt="" width="320" height="320"></div></div>
</section>

{{-- ═════════ SEARCH AND FILTERS ═════════ --}}
<section class="find" aria-label="Find a project" data-live>
    <div class="wrap">
        <form class="finder" id="finder" role="search" data-r="rise" onsubmit="return false">
            <label class="f-in">{!! $ico('search') !!}<span class="sr">Search projects</span><input type="search" id="f-q" placeholder="Search projects…" autocomplete="off" enterkeyhint="search"></label>
            <div class="f-sort"><label for="f-sort">Sort by</label><select id="f-sort"><option value="new">Newest First</option><option value="old">Oldest First</option><option value="az">Name A–Z</option></select>{!! $ico('calendar') !!}</div>
            <div class="f-kinds" role="group" aria-label="Kind of project">
                <button type="button" data-type="" aria-pressed="true">{!! $ico('grid') !!}All Projects</button>
                @foreach ($types as $key => $type)<button type="button" data-type="{{ $key }}" aria-pressed="false">{!! $ico($type['icon']) !!}{{ $type['name'] }}</button>@endforeach
            </div>
            <div class="f-view" role="group" aria-label="Layout"><button type="button" data-view="grid" aria-pressed="true">{!! $ico('grid') !!}Grid</button><button type="button" data-view="list" aria-pressed="false">{!! $ico('rows') !!}List</button></div>
        </form>
        <p class="f-note" data-r="up"><i></i>Projects load dynamically, new work appears here automatically.</p>
    </div>
</section>

@if ($moving->isNotEmpty())
{{-- ═════════ PROJECTS IN MOTION ═════════ --}}
<section class="show mo" id="featured" data-live>
    <div class="scene" aria-hidden="true">
        <canvas id="dust" data-dust="flow"></canvas>
        <div class="silk mv-l" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <div class="silk mv-r" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <i class="spark sp-1"></i><i class="spark sp-2"></i><i class="spark sp-3"></i>
        <div class="o mo-b1" data-p=".16"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o mo-b2" data-p=".1"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o mo-b3" data-p=".08"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o mo-b4" data-p=".14"><img class="float f2" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}Featured Work{!! $star !!}</span></p>
            <h2>Projects in <span class="hand w-mo"><span class="sr">Motion.</span>{!! $script('motion', 'is-red') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>{!! $swoosh !!}
            <p class="sub">A curated look at featured platforms — built, deployed and evolving.</p></div>

        <div class="reel" id="reel" role="region" aria-roledescription="carousel" aria-label="Featured projects" data-step="76" data-depth="30" data-turn="50" data-dim=".04" data-r="up">
            <div class="orbits" aria-hidden="true"><svg viewBox="0 0 1024 400">
                @foreach (['', 'translate(1024) scale(-1 1)'] as $t)<g transform="{{ $t }}"><path class="ob-g" d="M-40 300C80 300 180 330 300 352"/><path class="ob" pathLength="100" d="M-60 318C80 306 180 334 300 354"/><path class="ob-c" pathLength="100" d="M-60 318C80 306 180 334 300 354"/><path class="ob-t" d="M-60 344C60 322 160 340 270 360"/><path class="ob-t" d="M-60 290C60 286 160 312 270 344"/></g>@endforeach
            </svg></div>
            <button type="button" class="turn t-prev" aria-label="Previous project"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 4.500 7.500 12l7.500 7.500"/></svg></button>
            <div class="deck" tabindex="0" aria-label="Featured projects. Use the left and right arrow keys.">
                @foreach ($moving as $project)
                    <div class="scr" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $moving->count() }}: {{ $project->title }}"><div class="scr-in">@include('layouts.partials.project-screen')</div></div>
                @endforeach
            </div>
            <button type="button" class="turn t-next" aria-label="Next project"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4.500 16.500 12 9 19.500"/></svg></button>
            <div class="tabs" role="group" aria-label="Choose a project">@foreach ($moving as $i => $project)<button type="button" data-go="{{ $i }}" aria-pressed="{{ $i ? 'false' : 'true' }}">{{ $project->title }}</button>@endforeach</div>
            <div class="dots">
                @foreach ($moving as $i => $project)<button type="button" @class(['on' => ! $i]) aria-label="Show {{ $project->title }}"><i></i></button>@endforeach
                <button type="button" class="hold" aria-label="Pause the slides"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="h-pause" d="M8 5v14M16 5v14"/><path class="h-play" d="M8 5l11 7-11 7z"/></svg></button>
            </div>
            <div class="caps">@foreach ($moving as $i => $project)<div @class(['cap', 'on' => ! $i])><h3>{{ $project->title }}</h3><p>{{ $project->tagline ?: $project->type['name'] }}</p><a href="{{ route('project', $project->slug) }}" class="btn btn-gold" data-magnet>View Case Study<span class="sr"> of {{ $project->title }}</span> {!! $arrow !!}</a></div>@endforeach</div>
        </div>
    </div>
</section>
@endif

{{-- ═════════ ALL PROJECTS ═════════ --}}
<section class="offer all" id="work" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk of-l" data-p=".04"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk of-r" data-p="-.04"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk al-l" data-p="-.05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk al-r" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <i class="spark al-s1"></i><i class="spark al-s2"></i><i class="spark al-s3"></i>
    </div>
    <div class="wrap">
        <div class="o al-b1" data-p=".12" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o al-b2" data-p=".08" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o al-b3" data-p=".1" aria-hidden="true"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}Dynamic Grid{!! $star !!}</span></p>
            <h2>All <span class="hand w-all"><span class="sr">Projects.</span>{!! $script('projects', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>
            <p class="sub">Live from the database — search, filter and <br class="wide-only">explore real systems built for real business.</p></div>

        <div class="works" id="works" data-view="grid">
            @if ($project = $lead)
                <article class="work-f" data-card data-type="{{ $project->category }}" data-find="{{ Str::lower(implode(' ', [$project->title, $project->tagline, $project->description, $project->type['name'], ...($project->tech_stack ?? []), ...($project->features ?? [])])) }}" data-name="{{ Str::lower($project->title) }}" data-r="rise">
                    <div class="wf-silk" aria-hidden="true"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
                    <div class="wf-t">
                        <span class="badge">Featured</span>
                        <div class="wf-n">@include('layouts.partials.project-logo')<div><h3>{{ $project->title }}</h3><p>{{ $project->tagline ?: $project->type['name'] }}</p></div></div>
                        <p class="wf-d">{{ Str::limit($project->description, 200) }}</p>
                        @if ($project->features)<ul class="wf-k">@foreach (array_slice($project->features, 0, 4) as $l)<li>{!! $ico('tickring') !!}{{ $l }}</li>@endforeach</ul>@endif
                        @if ($project->tech_stack)<ul class="tech-p">@foreach (array_slice($project->tech_stack, 0, 5) as $l)<li>{{ $l }}</li>@endforeach</ul>@endif
                    </div>
                    <div class="wf-s">@include('layouts.partials.project-screen')</div>
                    <a href="{{ route('project', $project->slug) }}" class="btn btn-burg big wf-go cover-a">View Case Study<span class="sr"> of {{ $project->title }}</span> <span class="coin">{!! $arrow !!}</span></a>
                </article>
            @endif
            @foreach ($rest as $i => $project)
                <article @class(['work-c', 'slim' => ! $project->tech_stack || in_array($project->type['screen'], ['homes', 'content'])]) data-card data-type="{{ $project->category }}" data-find="{{ Str::lower(implode(' ', [$project->title, $project->tagline, $project->description, $project->type['name'], ...($project->tech_stack ?? []), ...($project->features ?? [])])) }}" data-name="{{ Str::lower($project->title) }}" data-r="rise" style="--i:{{ $i % 2 * 2 }}">
                    @include('layouts.partials.project-cover')
                    <div class="wc-t">
                        <div class="wc-n">@include('layouts.partials.project-logo')<div><h3>{{ $project->title }}</h3><span class="kind">{{ $project->type['name'] }}</span></div></div>
                        @if ($project->tagline)<p class="wc-g">{{ $project->tagline }}</p>@endif
                        @if ($project->role)<p class="wc-r">{{ $project->role }}</p>@endif
                        <p class="wc-d">{{ Str::limit($project->description, 150) }}</p>
                        <div class="wc-b">
                            @if ($project->tech_stack)<ul class="tech-p">@foreach (array_slice($project->tech_stack, 0, 4) as $l)<li>{{ $l }}</li>@endforeach</ul>@endif
                            <a href="{{ route('project', $project->slug) }}" class="btn gob cover-a">View Case Study<span class="sr"> of {{ $project->title }}</span> <i>{!! $arrow !!}</i></a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <p class="none" id="none" role="status" @if ($projects->isNotEmpty()) hidden @endif><b>No project here yet.</b> <span>Try another word or kind, or <a href="{{ route('contact') }}">tell me what you need</a>.</span></p>
        <div class="mor" id="more" hidden><button type="button" class="btn btn-burg big" data-magnet>Load More Projects {!! $arrow !!}</button><p>More projects load here automatically.</p></div>
        <p class="honest"><i class="tri-g" aria-hidden="true"></i>Drawn screens show example data.</p>
    </div>
    <svg class="edge all-bot" viewBox="0 0 1024 34" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0C160 30 340 33 512 33S864 30 1024 0V35H0Z" fill="#0d0b0d"/><path d="M0 0C160 30 340 33 512 33S864 30 1024 0" fill="none" stroke="url(#g-gold)" stroke-width="1.800"/></svg>
</section>

{{-- ═════════ BROWSE BY TYPE ═════════ --}}
<section class="by drk" id="types" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk by-l" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <div class="silk by-r" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <i class="spark by-s1"></i><i class="spark by-s2"></i>
        <div class="o by-b1" data-p=".12"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}Browse by Type{!! $star !!}</span></p>
            <h2>Browse by <span class="hand w-type"><span class="sr">Type.</span>{!! $script('type', 'is-red') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>
            <p class="sub">Filter the work by the kind of system you need.</p></div>
        <div class="kinds">
            @foreach ($kinds as $i => [$key, $icon, $title, $text])
                <a class="kd" href="{{ route('projects') }}?type={{ $key }}#work" data-type="{{ $key }}" data-r="flip" style="--i:{{ $i * 1.5 }}" data-tilt><i class="mdl">{!! $ico($icon) !!}</i><h3>{{ $title }}</h3><p>{{ $text }}</p><span class="ex">Explore {!! $arrow !!}</span></a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ HOW A PROJECT GOES LIVE ═════════ --}}
<section class="rdm drk" id="process" data-live>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}From Idea to Live Product{!! $star !!}</span></p><h2>How a Project Goes Live.</h2></div>
        <ol class="steps5">
            @foreach ($road as $i => [$icon, $title, $text])
                <li><div data-r="rise" style="--i:{{ $i * 2.4 }}"><b class="num">{{ $i + 1 }}</b><i class="mdl">{!! $ico($icon) !!}</i><h3>{{ $title }}</h3><p>{{ $text }}</p></div>
                    @unless ($loop->last)<div class="wy" data-r="trail" style="--i:{{ $i * 2.4 + 3 }}" aria-hidden="true"><svg viewBox="0 0 140 34"><path pathLength="100" d="M2 8C40-6 62 32 126 27"/><path class="tip" d="m122 20 13 5-12 7 2-6.500z"/></svg></div>@endunless</li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ═════════ WHAT THESE PROJECTS PROVE ═════════ --}}
<section class="shows" data-live>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}What These Projects Prove{!! $star !!}</span></p><h2>What These Projects Prove.</h2><p class="sub">Built with purpose, engineered to perform.</p></div>
        <div class="pvs">
            @foreach ($proof as $i => [$icon, $title, $text, $more])
                <div class="pv" data-r="flip" style="--i:{{ $i * 2 }}"><i class="mdl">{!! $ico($icon) !!}</i><div><h3>{{ $title }}</h3><p>{{ $text }}</p></div><button type="button" class="pv-b" aria-expanded="false" aria-controls="pv-{{ $i }}" aria-label="More about: {{ $title }}"></button><p class="pv-m" id="pv-{{ $i }}">{{ $more }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ CALL TO ACTION ═════════ --}}
<section class="last sl qe pe" data-live>
    <div class="last-bg" aria-hidden="true">
        <div class="silk qe-l" data-r="wipe"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <div class="silk qe-r" data-r="wipe"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <i class="spark sp-5"></i><i class="spark sp-6"></i><i class="spark sp-7"></i>
    </div>
    <svg class="edge last-line" viewBox="0 0 1024 50" preserveAspectRatio="none" aria-hidden="true"><path d="M0 2C150 38 330 48 512 48S880 38 1024 2" fill="none" stroke="url(#g-gold)" stroke-width="2.200"/></svg>
    <div class="wrap">
        @foreach ([[$pic('ball'), 1], [$art('ball-gold'), 2], [$art('ball-gold'), 3], [$pic('ball'), 4], [$art('ball-gold'), 5]] as [$img, $n])<div class="o qe-b{{ $n }}" data-p=".1" aria-hidden="true"><img class="float f3" src="{{ $img }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>@endforeach
        <div class="last-t head flat" data-r="up">
            <p class="eyebrow"><span>{!! $star !!}Have a Project in Mind?{!! $star !!}</span></p>
            <h2>Your Project Could Be <span class="hand w-next"><span class="sr">Next.</span>{!! $script('nextup', 'is-red') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>
            <p class="say-it">Let’s turn your idea into a clean, secure system that works for your business.</p>
            <a href="{{ route('contact') }}" class="btn btn-gold big-g" data-magnet>Start a Project {!! $arrow !!}</a>
            <ul class="oks">@foreach (['Clean Code', 'Secure Build', 'Built to Scale'] as $l)<li>{!! $ico('tick') !!}{{ $l }}</li>@endforeach</ul>
        </div>
    </div>
</section>
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/screens.js')
@js('js/select.js')
@js('js/projects.js')
</body>
</html>
