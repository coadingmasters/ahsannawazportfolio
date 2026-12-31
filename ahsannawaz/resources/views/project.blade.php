@php
    $line = $project->tell('headline', $project->tagline ?: $project->type['name']);
    // Without a text of its own Google gets what the project is and what was built, not the same sentence for all.
    $about = collect([$project->description, $project->tell('solution_text')])->filter()->unique()->map(fn ($text) => rtrim(trim($text), '.').'.')->implode(' ')
        ?: 'Problem, solution and key features.';
    $about = str_contains($about, $project->title) ? $about : "{$project->title}: {$about}";
    $built = $project->tech_stack ? ' Built with '.Arr::join(array_slice($project->tech_stack, 0, 5), ', ', ' and ').'.' : '';
    $about .= mb_strlen($about.$built) <= 157 ? $built : '';
    $faqs = [
        ["Can you build a system like {$project->title} ".$project->tell('for', 'for my business').'?', 'Yes. We start with how your team works today, agree on the parts you need first, and build your own system around that. You get the parts that help you, not a copy of someone else’s product.'],
        [in_array($project->category, ['crm', 'email']) ? 'Can you add features to my existing CRM?' : 'Can you add features to my existing system?', 'Yes. I first read the code and tell you honestly what shape it is in. Then I add what you need while the rest keeps running.'],
        ['How do we start a project together?', 'Send me a short message with your idea or your problem. I answer with questions, then we agree on the goal, the first version and the steps before any code is written.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', array_filter([
        'title' => $project->title,
        'titleFull' => $project->tell('seo_title') ? Str::limit($project->tell('seo_title'), 70, '') : "{$project->title} Case Study, {$project->type['name']} | Ahsan Nawaz",
        'description' => Str::limit($project->tell('seo_text', $about), 157, '', true),
        'keywords' => implode(', ', array_filter([$project->title, $project->tagline, $project->type['name'], ...($project->tech_stack ?? [])])),
        'image' => $project->image_url,
        'type' => 'article',
        'themeColor' => '#fdf4ea',
        'crumbs' => [['Projects', route('projects')]],
        'page' => 'ItemPage',
        'faqs' => $faqs,
        'schema' => [array_filter([
            '@type' => 'CreativeWork',
            '@id' => route('project', $project->slug).'#work',
            'name' => $project->title,
            'headline' => $line,
            'description' => $project->description,
            'url' => route('project', $project->slug),
            'sameAs' => $project->live_url,
            'image' => $project->image_url,
            'genre' => $project->type['name'],
            'keywords' => implode(', ', $project->tech_stack ?? []),
            'creator' => ['@id' => url('/').'#person'],
            'mainEntityOfPage' => ['@id' => route('project', $project->slug).'#page'],
        ])],
    ]))
    @include('layouts.partials.premium-head')
    @styles('project')
</head>
@php
    $art = fn (string $name) => asset("images/about/{$name}.webp");
    $pic = fn (string $name) => asset("images/contact/{$name}.webp");
    $sprite = asset('images/projects/icons.svg');
    $ico = fn (string $name) => '<svg viewBox="0 0 24 24" aria-hidden="true"><use href="'.$sprite.'#'.$name.'"/></svg>';
    $for = fn (string $title, string $else = 'bolt') => $ico(\App\Support\ProjectIcon::for($title, $else));
    $arrow = '<svg class="arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h17m-6-6 6 6-6 6"/></svg>';
    $swoosh = '<svg class="swoosh" viewBox="0 0 440 34" preserveAspectRatio="none" aria-hidden="true"><path d="M3 32C-3 29 1 24 8 22 120-6 300-10 440 22 300 0 140 2 14 31 9 33 6 33 3 32Z" fill="url(#g-gold)"/></svg>';
    $star = '<svg class="star" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1.5c.9 6.3 3.2 9.3 10 10.5-6.8 1.2-9.1 4.2-10 10.5-.9-6.3-3.2-9.3-10-10.5 6.8-1.2 9.1-4.2 10-10.5z"/></svg>';
    $leaf = fn (string $side) => '<svg class="leaf l-'.$side.'" viewBox="0 0 110 30" aria-hidden="true"><path pathLength="1" d="M2 9C30 9 44 10 60 18M108 26C92 25 70 24 56 14 46 6 34 7 32 11c-1 4 5 5 9 3M60 18c-4-8 2-13 12-10 12 3 20 12 26 15M72 8c4 8 12 14 26 15"/></svg>';
    $flower = '<svg class="flower" viewBox="0 0 560 24" aria-hidden="true"><path d="M0 12H226M334 12H560" /><path d="m280 4 8 8-8 8-8-8zM268 12c-6-10-16-10-18 0 2 10 12 10 18 0M292 12c6-10 16-10 18 0-2 10-12 10-18 0M250 12c-6-7-14-7-20 0 6 7 14 7 20 0M310 12c6-7 14-7 20 0-6 7-14 7-20 0"/></svg>';

    // The name: a hand-written capital and the rest in print, sized so it always fits.
    $first = mb_strtoupper(mb_substr($project->title, 0, 1));
    $cap = config("lettering.cap{$first}");
    $rest = $cap ? mb_substr($project->title, 1) : $project->title;
    [$bx, $by, $bw, $bh] = $cap ? array_map('floatval', explode(' ', $cap['box'])) : [0, 0, 0, 0];
    // A long name goes on two lines, broken at the space that makes them most alike. On one line it would run under the picture.
    $second = '';
    if (mb_strlen($rest) > 17 && preg_match_all('/ /u', $rest, $gaps, PREG_OFFSET_CAPTURE)) {
        $cut = collect($gaps[0])->pluck(1)->sortBy(fn ($at) => abs(strlen($rest) - 2 * $at))->first();
        [$rest, $second] = [substr($rest, 0, $cut), substr($rest, $cut + 1)];
    }
    $size = max(4.6, min($second ? 6.6 : 12.2, 41 / (max(3, mb_strlen($rest), mb_strlen($second)) * .5 + $bw / 1180)));

    $facts = array_filter([
        ['user', 'Role', $project->role],
        ['building', 'Platform', $project->platform ?: $project->type['name']],
        ['code', 'Stack', implode(' and ', array_slice($project->tech_stack ?? [], 0, 2))],
        ['target', 'Focus', $project->focus],
    ], fn ($f) => (string) $f[2] !== '');

    $chips = array_slice($project->tell('chips', collect($project->features ?? [])->map(fn ($f) => ['title' => $f, 'text' => ''])->all()), 0, 3);
    $points = $project->tell('points', collect($project->features ?? [])->map(fn ($f) => ['title' => $f, 'text' => ''])->all());
    $shots = $project->shots;
    // Drawn screens stand in only for the projects this site was built with.
    $drawn = $shots->isEmpty() && $project->tell('problems') && $project->type['screen'] === 'crm'
        ? ['own' => 'Dashboard', 'crm' => 'Pipeline', 'inbox' => 'Replies', 'email' => 'Campaigns'] : [];
    $slides = $shots->count() ?: count($drawn);
    $no = 0;
    $tag = function (string $label) use (&$no, $star) {
        $no++;

        return '<p class="no-l"><b>'.str_pad((string) $no, 2, '0', STR_PAD_LEFT)."</b><span>{$label}</span></p>";
    };
@endphp
<body class="home about contact svp prj cs">
@include('layouts.partials.header')
@include('layouts.partials.design-kit')

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
<section class="hero ah sh dh" id="top" data-live>
    <div class="scene" aria-hidden="true">
        <span class="arc arc-1"></span>
        <div class="silk dh-r" data-p=".08"><img src="{{ $art('drape') }}" alt="" width="620" height="820"></div>
        <div class="silk ah-swirl" data-p=".1"><img src="{{ $art('swirl') }}" alt="" width="700" height="700"></div>
        <i class="spark dh-s1"></i><i class="spark dh-s2"></i>
    </div>
    <div class="wrap hero-grid">
        <nav class="crumbs in" style="--i:0" aria-label="You are here"><a href="{{ route('home') }}">{!! $ico('home') !!}Home</a><i></i><a href="{{ route('projects') }}">Projects</a><i></i><b aria-current="page">{{ $project->title }}</b></nav>
        <div class="hero-copy">
            <p class="case in" style="--i:1">{!! $star !!}Case Study{!! $star !!}</p>
            <h1 style="--fs:{{ round($size, 2) }}rem;--fv:{{ round($size * 2.02, 2) }}vw"><span class="sr">{{ $project->title }}</span>
                <span class="dn" aria-hidden="true">@if ($cap)<svg class="script is-cap now" viewBox="{{ $cap['box'] }}" style="width:{{ round($bw / 1000, 3) }}em;height:{{ round($bh / 1000, 3) }}em;margin-bottom:{{ round(-($bh + $by) / 1000, 3) }}em">@foreach ($cap['letters'] as $s => $d)<path pathLength="100" style="--s:{{ $s }}" d="{{ $d }}"/>@endforeach</svg>@endif<span class="dn-r"><span data-t="{{ $rest }}"></span></span></span>@if ($second)<span class="dn dn-2" aria-hidden="true"><span class="dn-r"><span data-t="{{ $second }}"></span></span></span>@endif{!! $swoosh !!}
            </h1>
            <p class="dl in" style="--i:5">{{ $line }}</p>
            <p class="lead in" style="--i:6">{{ $project->tell('intro', $project->description) }}</p>
            <div class="cta in" style="--i:7">
                @if ($project->live_url)<a href="{{ $project->live_url }}" class="btn btn-burg big" target="_blank" rel="noopener" data-magnet>Visit Website {!! $arrow !!}</a>@endif
                <a href="{{ route('contact') }}" @class(['btn', 'btn-line' => $project->live_url, 'btn-burg big' => ! $project->live_url]) data-magnet>Start a Similar Project <span class="coin">{!! $arrow !!}</span></a>
                @if ($project->tell('also_url'))<a href="{{ $project->tell('also_url') }}" class="gh-l" target="_blank" rel="noopener">{{ $project->tell('also_name', 'Second Website') }}</a>@endif
                @if ($project->github_url)<a href="{{ $project->github_url }}" class="gh-l" target="_blank" rel="noopener">View the code</a>@endif
            </div>
            <ul class="ticks in" style="--i:8">@foreach (['Clean Code', 'Secure Build', 'Built to Scale', 'Built for Growth'] as $i => $l)<li>{!! $ico($i ? 'tick' : 'tickring') !!}{{ $l }}</li>@endforeach</ul>
        </div>

        <div class="stage" id="stage">
            <div class="o d-b1" data-m="20" data-p=".14"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="o d-g1" data-m="28" data-p=".1"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o d-g2" data-m="22" data-p=".1"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o pad" data-m="8"><div class="pad-in"><div class="slab-f"><div class="slab-s">@include('layouts.partials.project-screen')</div><span class="shine" aria-hidden="true"></span></div></div></div>
            <div class="o d-b2" data-m="36" data-p=".12"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="o d-g3" data-m="36" data-p=".12"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            @foreach ($chips as $i => $chip)
                <div @class(['o', 'chip', "dc-{$i}", 'plain' => ! $chip['text']]) data-m="{{ [24, 32, 20][$i] }}" style="--i:{{ $i }}"><div class="float f{{ [4, 5, 4][$i] }}"><div class="face"><i class="mdl">{!! $for($chip['title']) !!}</i><b>{{ $chip['title'] }}</b>@if ($chip['text'])<span>{{ $chip['text'] }}</span>@endif</div></div></div>
            @endforeach
        </div>
    </div>
    <div class="silk ah-waves" data-p=".03" aria-hidden="true"><img src="{{ $pic('flow') }}" alt="" width="1600" height="380"></div>
    <div class="wrap over" aria-hidden="true"><div class="o d-b3" data-p="-.08"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div><div class="o d-g4" data-p="-.12"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div></div>
</section>

{{-- ═════════ FACTS ═════════ --}}
@if ($facts)
<section class="facts" aria-label="Project facts" data-live>
    <div class="wrap"><dl style="--n:{{ count($facts) }}">
        @foreach (array_values($facts) as $i => [$icon, $name, $value])<div data-r="rise" style="--i:{{ $i * 1.6 }}" data-tilt><i class="goldc" aria-hidden="true">{!! $ico($icon) !!}</i><dt>{{ $name }}</dt><dd>{{ $value }}</dd></div>@endforeach
    </dl></div>
</section>
@endif

{{-- ═════════ OVERVIEW ═════════ --}}
<section class="ov" id="overview" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk ov-l" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk ov-r" data-p="-.05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up"><p class="pill-l">Overview</p><h2>{!! $leaf('l') !!}About This Project{!! $leaf('r') !!}</h2><span class="rule-d" aria-hidden="true"></span></div>
        <div @class(['ov-g', 'alone' => ! $points])>
            <div class="ov-t" data-r="left3">@foreach (preg_split('/\R{2,}/', $project->tell('overview', $project->description)) as $p)<p>{{ $p }}</p>@endforeach
                @if ($project->tell('client'))<p class="ov-c"><b>Client</b>{{ $project->tell('client') }}</p>@endif</div>
            @if ($points)<ul class="ov-p">@foreach (array_slice($points, 0, 5) as $i => $point)<li data-r="left" style="--i:{{ $i * 2 + 2 }}">{!! $ico('tickring') !!}<div><h3>{{ $point['title'] }}</h3>@if ($point['text'])<p>{{ $point['text'] }}</p>@endif</div></li>@endforeach</ul>@endif
        </div>
    </div>
</section>

{{-- ═════════ PROBLEM ═════════ --}}
@if ($project->tell('problem_title') || $project->tell('problem_text') || $project->tell('problems'))
<section class="pb" data-live>
    <div class="scene" aria-hidden="true"><div class="silk pb-r" data-p="-.05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div></div>
    <div class="wrap">
        <div class="head" data-r="up">{!! $tag('The Problem') !!}<h2>{{ $project->tell('problem_title', 'What Was Not Working.') }}</h2><p class="sub">{{ $project->tell('problem_text') }}</p></div>
        <div class="pbs">@foreach (array_slice($project->tell('problems', []), 0, 6) as $i => $card)<div class="pbc" data-r="flip" style="--i:{{ $i * 2 }}" data-tilt><i class="mdl m-l">{!! $for($card['title'], 'question') !!}</i><h3>{{ $card['title'] }}</h3><p>{{ $card['text'] }}</p></div>@endforeach</div>
    </div>
</section>
@endif

{{-- ═════════ SOLUTION ═════════ --}}
@if ($project->tell('solution_title') || $project->tell('solution_text') || $project->tell('steps'))
<section class="so" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk so-l" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk so-r" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up">{!! $tag('The Solution') !!}<h2>{{ $project->tell('solution_title', 'One Clear System.') }}</h2><p class="sub">{{ $project->tell('solution_text') }}</p></div>
        @if ($steps = array_slice($project->tell('steps', []), 0, 5))
            <ol class="sos" style="--n:{{ count($steps) }}">@foreach ($steps as $i => $step)<li><div data-r="rise" style="--i:{{ $i * 2.4 }}"><b class="num">{{ $i + 1 }}</b><i class="mdl m-l">{!! $for($step['title']) !!}</i><h3>{{ $step['title'] }}</h3><p>{{ $step['text'] }}</p></div>@unless ($loop->last)<span class="so-w" data-r="grow" style="--i:{{ $i * 2.4 + 3 }}" aria-hidden="true"></span>@endunless</li>@endforeach</ol>
        @endif
        <div class="o so-b1" data-p=".1" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o so-b2" data-p=".14" aria-hidden="true"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o so-b3" data-p=".1" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
</section>
@endif

{{-- ═════════ KEY FEATURES ═════════ --}}
@if ($parts = $project->tell('parts'))
<section class="kf" data-live>
    <div class="wrap">
        <div class="head" data-r="up">{!! $tag('Key Features') !!}<h2>{{ $project->tell('parts_title', 'What It Does.') }}</h2>@if ($project->tell('parts_text'))<p class="sub">{{ $project->tell('parts_text') }}</p>@endif</div>
        <div class="kfs">@foreach (array_slice($parts, 0, 12) as $i => $part)<div class="kfc" data-r="flip" style="--i:{{ $i % 3 * 1.6 }}" data-tilt><i class="mdl">{!! $for($part['title']) !!}</i><h3>{{ $part['title'] }}</h3><ul>@foreach (array_filter(array_map('trim', explode(';', $part['text']))) as $n => $l)<li style="--n:{{ $n }}">{!! $ico('tick') !!}{{ $l }}</li>@endforeach</ul></div>@endforeach</div>
    </div>
</section>
@endif

{{-- ═════════ SCREENSHOTS ═════════ --}}
@if ($slides)
<section class="ss" id="screens" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk ss-l" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk ss-r" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk ss-w" data-p=".03"><img src="{{ $pic('flow') }}" alt="" width="1600" height="380" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head" data-r="up">{!! $tag('Project Screenshots') !!}<h2>Inside the Product.</h2><p class="sub">{{ $project->tell('gallery_text', "A look inside {$project->title}.") }}</p></div>
        <div class="reel" id="reel" role="region" aria-roledescription="carousel" aria-label="Screens of {{ $project->title }}" data-step="76" data-depth="30" data-turn="48" data-dim="0" data-r="up">
            <button type="button" class="turn t-prev" aria-label="Previous screen"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 4.500 7.500 12l7.500 7.500"/></svg></button>
            <div class="deck" tabindex="0" aria-label="Screens. Use the left and right arrow keys.">
                @if ($shots->isNotEmpty())
                    @foreach ($shots as [$src, $name])<div class="scr" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $slides }}: {{ $name }}"><div class="scr-in"><img class="pshot" src="{{ $src }}" alt="{{ $project->title }} screenshot: {{ $name }}" {!! App\Support\Pic::size($src) !!} loading="lazy" decoding="async"></div><p class="cap-p">{{ $name }}</p></div>@endforeach
                @else
                    @foreach ($drawn as $key => $name)<div class="scr" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $slides }}: {{ $name }}" data-key="{{ $key }}"><div class="scr-in">
                        @if ($key === 'own')@include('layouts.partials.project-screen', ['draw' => true])@else<div class="ui" aria-hidden="true">@include('layouts.partials.example-screen')</div>@endif
                    </div><p class="cap-p">{{ $name }}</p></div>@endforeach
                @endif
            </div>
            <button type="button" class="turn t-next" aria-label="Next screen"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4.500 16.500 12 9 19.500"/></svg></button>
            <div class="dots">@for ($i = 0; $i < $slides; $i++)<button type="button" @class(['on' => ! $i]) aria-label="Show screen {{ $i + 1 }}"><i></i></button>@endfor
                <button type="button" class="hold" aria-label="Pause the slides"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="h-pause" d="M8 5v14M16 5v14"/><path class="h-play" d="M8 5l11 7-11 7z"/></svg></button></div>
        </div>
        @if ($drawn)<p class="honest"><i class="tri-g" aria-hidden="true"></i>Example screens with sample data.</p>@endif
        <div class="o ss-b1" data-p=".1" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o ss-b2" data-p=".1" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
</section>
@endif

{{-- ═════════ RELATED PROJECTS ═════════ --}}
@if ($related->isNotEmpty())
<section class="rl" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk rl-l" data-p=".05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk rl-r" data-p="-.05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="crest-q" data-r="pop" aria-hidden="true"><svg viewBox="0 0 1024 60" preserveAspectRatio="none"><path d="M120 40C240 6 330 52 420 34S440 18 512 18 580 24 610 34 790 6 910 40"/></svg><b>?</b></div>
        <div class="head" data-r="up">{!! str_replace('no-l', 'no-l lite', $tag('Related Projects')) !!}<h2>More Projects Like This</h2>{!! $flower !!}</div>
        <div class="rls">
            @foreach ($related as $i => $p)
                <article class="rlc" data-r="rise" style="--i:{{ $i * 2 }}" data-tilt>
                    <div class="poster">
                        <div class="po-s" aria-hidden="true"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
                        <div class="po-t" aria-hidden="true"><b>{{ $p->title }}</b>{!! $swoosh !!}@if (mb_strlen($p->title) < 19)<em>{{ $p->tagline ?: $p->type['name'] }}</em>@endif</div>
                        <div class="po-m">@include('layouts.partials.project-screen', ['project' => $p])</div>
                        @if ($p->features)<ul class="po-f" aria-hidden="true">@foreach (array_slice($p->features, 0, 4) as $n => $l)<li><i class="mdl">{!! $for($l) !!}</i>{{ $l }}</li>@endforeach</ul>@endif
                    </div>
                    <h3>{{ $p->title }}</h3><p>{{ $p->tagline ?: $p->type['name'] }}</p>
                    <a href="{{ route('project', $p->slug) }}" class="btn btn-burg big cover-a">View Case Study<span class="sr"> of {{ $p->title }}</span> {!! $arrow !!}</a>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═════════ FAQ ═════════ --}}
@include('layouts.partials.free-call')

@include('layouts.partials.faqs')

{{-- ═════════ CALL TO ACTION ═════════ --}}
<section class="last sl qe pe de" data-live>
    <div class="last-bg" aria-hidden="true">
        <div class="silk qe-l" data-r="wipe"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <div class="silk qe-r" data-r="wipe"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <i class="spark sp-5"></i><i class="spark sp-6"></i><i class="spark sp-7"></i>
    </div>
    <svg class="edge last-line" viewBox="0 0 1024 50" preserveAspectRatio="none" aria-hidden="true"><path d="M0 2C150 38 330 48 512 48S880 38 1024 2" fill="none" stroke="url(#g-gold)" stroke-width="2.200"/></svg>
    <div class="wrap">
        @foreach ([[$pic('ball'), 1], [$art('ball-gold'), 2], [$art('ball-gold'), 3], [$pic('ball'), 4]] as [$img, $n])<div class="o qe-b{{ $n }}" data-p=".1" aria-hidden="true"><img class="float f3" src="{{ $img }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>@endforeach
        <div class="last-t head" data-r="up">
            <p class="eyebrow"><span>{!! $star !!}Have a System in Mind?{!! $star !!}</span></p>
            <h2>Want a System Like <em>{{ $project->title }}?</em></h2>{!! $swoosh !!}
            <p class="say-it">Let’s turn your idea into a clean, secure <br class="wide-only">system that works for your business.</p>
            <a href="{{ route('contact') }}" class="btn btn-gold big-g" data-magnet>Start a Project {!! $arrow !!}</a>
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
