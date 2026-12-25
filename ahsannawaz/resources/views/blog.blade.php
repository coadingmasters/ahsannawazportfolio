@php
    extract(App\Support\Draw::kit());
    $faqs = [
        ['How often do you publish new articles?', 'When real work teaches me something worth writing down. There is no fixed day, so leave your email above and I will tell you when there is something useful.'],
        ['Can I suggest a topic?', 'Yes, please do. Send it through the contact page. Questions from people who are stuck on something make the best articles.'],
        ['Do you write about client projects?', 'Only about the lessons. I describe the problem and how it was solved, and I keep client names, data and code out of it.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'Blog',
        'titleFull' => 'Laravel, API, Server & CRM Blog | Ahsan Nawaz',
        'description' => 'Practical lessons on Laravel, REST APIs, databases, servers, CRM and SaaS from Ahsan Nawaz. Written from real projects, with code you can use today.',
        'keywords' => 'Laravel blog, Laravel tutorials, REST API guide, Laravel deployment, MySQL performance, CRM development, SaaS development',
        'themeColor' => '#fdf4ea',
        'page' => 'CollectionPage',
        'faqs' => $faqs,
        'schema' => [[
            '@type' => 'Blog',
            '@id' => route('blog').'#blog',
            'name' => 'Notes From Building Real Systems',
            'url' => route('blog'),
            'inLanguage' => 'en',
            'author' => ['@id' => url('/').'#person'],
            'blogPost' => $posts->map(fn ($post) => array_filter([
                '@type' => 'BlogPosting',
                'headline' => $post->title,
                'url' => route('post', $post),
                'description' => $post->summary,
                'image' => $post->image_url,
                'datePublished' => ($post->published_at ?? $post->created_at)->toAtomString(),
                'dateModified' => $post->updated_at->toAtomString(),
                'author' => ['@id' => url('/').'#person'],
            ]))->all(),
        ]],
    ])
    @include('layouts.partials.premium-head')
    @styles('blog')
</head>
<body class="home about contact svp prj cs jl">
@include('layouts.partials.header')
@include('layouts.partials.design-kit')

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
<section class="hero ah sh ph jl-hero" id="top" data-live>
    <div class="scene" aria-hidden="true">
        <span class="arc arc-1"></span>
        <div class="silk ah-swirl" data-p=".1"><img src="{{ $art('swirl') }}" alt="" width="700" height="700"></div>
        <i class="pearl k1"></i><i class="pearl k2"></i><i class="pearl k3"></i>
    </div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="tick-l in" style="--i:0">{!! $star !!}Blog{!! $star !!}</p>
            <h1>
                <span class="ln ph-1"><span style="--i:1">Notes From</span></span>
                <span class="ln ph-1"><span style="--i:2">Building Real</span></span>
                <span class="hand ph-2"><span class="sr">Systems.</span>{!! $script('systems', 'is-burg', 'now') !!}<i class="stop-dot" aria-hidden="true"></i></span>{!! $swoosh !!}
            </h1>
            <p class="lead in" style="--i:6">Practical lessons on Laravel CRM, SaaS, email <br class="wide-only">deliverability and the systems behind growing agencies.</p>
            <span class="hrd in" style="--i:7" aria-hidden="true"><i></i></span>
            <form class="jl-find in" id="jl-find" role="search" action="{{ route('blog') }}#articles" style="--i:7">
                {!! $ico('search') !!}<label class="sr" for="jl-q">Search the articles</label><input type="search" id="jl-q" name="q" placeholder="Search articles, topics and guides…" autocomplete="off" enterkeyhint="search">
                <button type="submit" class="btn btn-burg big">Search <span class="coin">{!! $arrow !!}</span></button>
            </form>
            <ul class="ticks in" style="--i:8">@foreach (['Real Experience', 'No Fluff', 'Built From Production'] as $l)<li>{!! $ico('tickring') !!}{{ $l }}</li>@endforeach</ul>
        </div>

        <div class="stage" id="stage">
            <div class="o r2" data-m="26" data-p=".18"><img class="float f2" src="{{ $art('ring-b') }}" alt="" width="320" height="320"></div>
            <div class="o b1" data-m="20" data-p=".14"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="o gate" data-m="6"><div class="gate-in">
                <div class="room"><span class="rays"></span></div>
                <div class="me" data-m="7"><img src="{{ $art('me') }}" srcset="{{ $art('me-480') }} 480w, {{ $art('me') }} 601w" sizes="(max-width: 860px) 56vw, 430px" width="601" height="1088" alt="Ahsan Nawaz, Laravel CRM and SaaS developer, who writes this blog" fetchpriority="high"></div>
            </div><span class="shine" aria-hidden="true"></span></div>
            <div class="o b2" data-m="34" data-p=".12"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="o b4" data-m="30" data-p=".1"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o b5" data-m="36" data-p=".08"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o b3" data-m="42" data-p=".1"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            @foreach ([['crm', '', 'Laravel Guides', 'Clean Code & Patterns', 24], ['saas', 'mail', 'Email Deliverability', 'SPF • DKIM • DMARC', 30], ['mail', 'cubes', 'SaaS Lessons', 'Architecture & Growth', 20]] as $i => [$key, $icon, $t, $s, $m])
                <div class="o chip pc-{{ $key }}" data-m="{{ $m }}" style="--i:{{ $i }}"><div class="float f{{ $i === 1 ? 5 : 4 }}"><div class="face"><i class="mdl">{!! $icon ? $ico($icon) : '<em>L</em>' !!}</i><b>{{ $t }}</b><span>{{ $s }}</span></div></div></div>
            @endforeach
        </div>
    </div>
    <div class="silk ah-waves" data-p=".03" aria-hidden="true"><img src="{{ $pic('flow') }}" alt="" width="1600" height="380"></div>
    <div class="wrap over" aria-hidden="true"><div class="o ph-plane" data-p="-.03"><img class="float" src="{{ $pic('plane') }}" alt="" width="320" height="320"></div></div>
</section>

@if ($lead)
{{-- ═════════ TOPICS AND THE BIG ARTICLE ═════════ --}}
<section class="jl-top" data-live>
    <div class="wrap">
        <div class="jl-chips" id="jl-chips" role="group" aria-label="Show articles about" data-r="up">
            <button type="button" data-topic="" aria-pressed="true">{!! $star !!}All Articles</button>
            @foreach ($topics as $topic)<button type="button" data-topic="{{ $topic['key'] }}" aria-pressed="false">{!! $ico($topic['icon']) !!}{{ $topic['name'] }}</button>@endforeach
        </div>
        <span class="rule-d" aria-hidden="true"></span>

        @php [$before, $word, $after] = $lead->title_parts; @endphp
        <article @class(['jl-lead', 'long' => mb_strlen($lead->title) > 52]) id="jl-lead" data-topics="{{ implode(' ', $lead->topics) }}" data-r="rise">
            <div class="jl-lead-bg" aria-hidden="true"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"><img src="{{ $pic('flow') }}" alt="" width="1600" height="380" loading="lazy" decoding="async"></div>
            <div class="jl-lt">
                <p class="jl-feat">{!! $star !!}{{ $lead->is_featured ? 'Featured Article' : 'Newest Article' }}{!! $star !!}</p>
                <p class="jl-kind">{{ $lead->topic['name'] }}</p>
                <h2>{{ $before }}@if ($word)<em class="jl-pen">{{ $word }}</em>@endif{{ $after }}</h2>
                <p class="jl-lead-x">{{ Str::limit($lead->summary, 150, '…', true) }}</p>
                <div class="jl-by"><img src="{{ asset('images/blog/author.webp') }}" alt="" width="160" height="160" loading="lazy" decoding="async"><p><b>Ahsan Nawaz</b><span>Laravel CRM &amp; SaaS Developer</span><small>{{ $lead->read_minutes }} min read <i></i> Updated {{ $lead->updated_at->format('F Y') }}</small></p></div>
                <a href="{{ route('post', $lead) }}" class="btn btn-burg big cover-a">Read Article<span class="sr">: {{ $lead->title }}</span> {!! $arrow !!}</a>
            </div>
            <div class="jl-lead-art" aria-hidden="true">
                @if ($lead->image_url)
                    <div class="jl-tab"><div class="jl-tab-in"><img class="pshot" src="{{ $lead->image_url }}" alt="" loading="lazy" decoding="async"></div></div>
                @else
                    <div class="jl-tab"><div class="jl-tab-in"><div class="psc"><div class="ui">@include('layouts.partials.example-screen', ['key' => $lead->topic['screen']])</div></div></div></div>
                @endif
                <img class="jl-l1 bob" src="{{ asset("images/{$lead->topic['art'][0]}.webp") }}" alt="" width="320" height="320" loading="lazy" decoding="async">
                <img class="jl-l2 bob" src="{{ $art('shield') }}" alt="" width="320" height="320" loading="lazy" decoding="async">
                <img class="jl-l3" src="{{ $pic('gear') }}" alt="" width="320" height="320" loading="lazy" decoding="async"><img class="jl-l4" src="{{ $pic('gear') }}" alt="" width="320" height="320" loading="lazy" decoding="async">
                <img class="jl-l5 float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"><img class="jl-l6 float f2" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"><img class="jl-l7 float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async">
            </div>
        </article>
    </div>
</section>

{{-- ═════════ LATEST ARTICLES ═════════ --}}
<section class="offer all jl-all" id="articles" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk of-l" data-p=".04"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk al-l" data-p="-.05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk al-r" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}Fresh From the Blog{!! $star !!}</span></p>
            <h2>Latest <span class="hand jl-w-art"><span class="sr">Articles</span>{!! $script('articles', 'is-burg') !!}</span></h2>{!! $swoosh !!}</div>
        <div class="jl-grid" id="jl-grid">@foreach ($posts as $i => $post)@include('layouts.partials.post-card')@endforeach</div>
        <p class="none" id="none" role="status" hidden><b>No article here yet.</b> <span>Try another word or topic, or <a href="{{ route('contact') }}">suggest one</a>.</span></p>
        <div class="mor" id="more" hidden><button type="button" class="btn btn-burg big" data-magnet>Load More Articles {!! $arrow !!}</button></div>
    </div>
    <svg class="edge all-bot" viewBox="0 0 1024 34" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0C160 30 340 33 512 33S864 30 1024 0V35H0Z" fill="#0d0b0d"/><path d="M0 0C160 30 340 33 512 33S864 30 1024 0" fill="none" stroke="url(#g-gold)" stroke-width="1.800"/></svg>
</section>
@else
<section class="jl-top"><div class="wrap"><p class="none"><b>The first article is on its way.</b></p></div></section>
@endif

{{-- ═════════ TOPICS ═════════ --}}
<section class="by drk jl-topics" id="topics" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk by-l" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <div class="silk by-r" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <i class="spark by-s1"></i><i class="spark by-s2"></i>
        <div class="o by-b1" data-p=".12"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o jl-tb" data-p=".12"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}What I Cover{!! $star !!}</span></p>
            <h2>Topics I <span class="hand jl-w-write"><span class="sr">Write About</span>{!! $script('writeabout', 'is-red') !!}</span></h2><span class="rule-d" aria-hidden="true"></span></div>
        <div class="kinds">
            @foreach ($cards as $i => $topic)
                @php [$title, $text] = $topic['card']; @endphp
                @if ($topic['count'])<a class="kd" href="{{ route('blog') }}?topic={{ $topic['key'] }}#articles" data-topic="{{ $topic['key'] }}" data-r="flip" style="--i:{{ $i * 1.5 }}" data-tilt>@else<div class="kd" data-r="flip" style="--i:{{ $i * 1.5 }}">@endif
                    <i class="mdl">{!! $ico($topic['icon']) !!}</i><h3>{{ $title }}</h3><p>{{ $text }}</p><span class="ex">@if ($topic['count']){{ $topic['count'] }} {{ Str::plural('Article', $topic['count']) }} {!! $arrow !!}@else Coming Soon @endif</span>
                @if ($topic['count'])</a>@else</div>@endif
            @endforeach
        </div>
    </div>
</section>

@include('layouts.partials.newsletter')

@if ($guides->count() > 2)
{{-- ═════════ GUIDES ═════════ --}}
<section class="jl-guides" id="guides" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk jl-gl" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk jl-gr" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}Step by Step{!! $star !!}</span></p><h2>In-Depth <span class="hand jl-w-guides"><span class="sr">Guides</span>{!! $script('guides', 'is-burg') !!}</span></h2></div>
        <ol class="jl-gs">
            @foreach ($guides as $i => $post)
                <li data-r="flip" style="--i:{{ $i * 1.6 }}"><b class="jl-no" aria-hidden="true">0{{ $i + 1 }}</b><div><h3>{{ $post->title }}</h3><p>{{ Str::limit($post->summary, 116, '…', true) }}</p></div>
                    <a href="{{ route('post', $post) }}" class="btn btn-burg big cover-a">Read Guide<span class="sr">: {{ $post->title }}</span> {!! $arrow !!}</a>
                    <svg class="jl-sheet" viewBox="0 0 44 52" aria-hidden="true"><path d="M4 2h27l10 10v38H4zM31 2v10h10"/><path pathLength="1" d="m10 17 2.500 2.500 4-4.500M10 28l2.500 2.500 4-4.500M10 39l2.500 2.500 4-4.500M21 18h12M21 29h12M21 40h12"/></svg></li>
            @endforeach
        </ol>
    </div>
</section>
@endif

{{-- ═════════ QUESTIONS ═════════ --}}
<section class="know sk jl-know" id="faq" data-live>
    <div class="scene" aria-hidden="true"><div class="silk kn-l" data-p=".08"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div><div class="silk kn-r" data-p="-.08"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div></div>
    <div class="wrap">
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}Good to Know{!! $star !!}</span></p><h2>Before <span class="hand jl-w-ask"><span class="sr">You Ask</span>{!! $script('youask', 'is-burg') !!}</span></h2></div>
        <div class="qas">
            @foreach ($faqs as $i => [$q, $a])
                <div class="qa" data-r="flip" style="--i:{{ $i * 1.5 }}"><h3><button type="button" aria-expanded="false" aria-controls="qa-{{ $i }}"><span class="q-ico" aria-hidden="true">?</span>{{ $q }}<span class="plus" aria-hidden="true"></span></button></h3><div class="ans" id="qa-{{ $i }}"><div><p>{{ $a }}</p></div></div></div>
            @endforeach
        </div>
    </div>
</section>

@include('layouts.partials.build-cta')
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/contact-page.js')
@js('js/blog.js')
</body>
</html>
