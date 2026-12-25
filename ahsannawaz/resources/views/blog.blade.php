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
        'titleFull' => 'Laravel CRM, SaaS, Payments and Email Deliverability Blog | Ahsan Nawaz',
        'description' => 'Practical guides for agencies and SaaS founders on custom CRM, Laravel, Stripe, PayPal, Postal SMTP and email deliverability.',
        'keywords' => 'custom CRM guide, Laravel SaaS blog, email deliverability guide',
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
@php
    // The big article is shown below, so the newest others stand up here.
    $fresh = $posts->reject(fn ($post) => $lead && $post->is($lead))->values();
    $new = $fresh->shift() ?? $lead;
@endphp
<section class="hero hx hx-blo three" id="top" data-live>
    @include('layouts.partials.hero-back')
    <div class="hx-in">
        <div class="hx-copy">
            <p class="hx-pill lab in" style="--i:0"><x-hi n="doc"/>Blog<span>Insights, Guides and Real Lessons</span></p>
            <h1>
                <span class="ln"><span style="--i:1">Notes From</span></span>
                <span class="ln"><span style="--i:2">Building <em>Real</em></span></span>
                <span class="ln"><span style="--i:3"><em>Systems.</em></span></span>{!! str_replace('class="swoosh"', 'class="swoosh" style="--x:.050em;--y:2.830em;--w:3.700em"', $swoosh) !!}
            </h1>
            <p class="hx-lead in" style="--i:5">Laravel CRM, SaaS, email deliverability and servers. Lessons from real products.</p>
            <form class="hx-search in" id="jl-find" role="search" action="{{ route('blog') }}#articles" style="--i:6"><x-hi n="search"/><label class="sr" for="jl-q">Search the articles</label><input type="search" id="jl-q" name="q" placeholder="Search articles, topics, guides…" autocomplete="off" enterkeyhint="search"><button type="submit" class="btn btn-burg">Search <x-hi n="arrow"/></button></form>
            @if ($topics->isNotEmpty())
                <div class="hx-kinds in" id="jl-chips" role="group" aria-label="Show articles about" style="--i:7"><button type="button" data-topic="" aria-pressed="true">{!! $ico('grid') !!}All</button>@foreach ($topics as $topic)<button type="button" data-topic="{{ $topic['key'] }}" aria-pressed="false">{!! $ico($topic['icon']) !!}{{ $topic['name'] }}</button>@endforeach</div>
            @endif
        </div>

        <div class="hx-stage">
            <div class="hx-me" data-m="-6">@include('layouts.partials.hero-me', ['plate' => false, 'alt' => 'Ahsan Nawaz, Laravel CRM and SaaS developer, who writes this blog'])</div>
            @if ($new)
                @php [$before, $word, $after] = $new->title_parts; @endphp
                <div class="hx-mid" data-m="8"><article class="hx-board bl">
                    <div class="bl-pic"><span class="bl-tag">Newest Article</span>@if ($new->image_url)<img src="{{ $new->image_url }}" alt="">@else<div class="hx-pane" aria-hidden="true"><div class="psc"><div class="ui">@include('layouts.partials.example-screen', ['key' => $new->topic['screen']])</div></div></div>@endif</div>
                    <p class="bl-meta"><i></i><b>{{ $new->topic['name'] }}</b><s></s>{{ $new->read_minutes }} min read<s></s>{{ $new->date_label }}</p>
                    <h2>{{ $before }}@if ($word)<em>{{ $word }}</em>@endif{{ $after }}</h2>
                    <p class="bl-x">{{ Str::limit($new->summary, 130, '…', true) }}</p>
                    <a class="cover-a bl-go" href="{{ route('post', $new) }}">Read Article<span class="sr">: {{ $new->title }}</span><i><x-hi n="arrow"/></i></a>
                </article></div>
                @foreach ($fresh->take(2) as $i => $post)
                    <div class="bl-mini bm{{ $i }}" data-m="{{ 16 + $i * 6 }}"><article class="hx-fly" style="--i:{{ $i + 3 }}"><span class="bl-art"><img @class(['own' => ! $post->image_url]) src="{{ $post->image_url ?: asset("images/{$post->topic['art'][0]}.webp") }}" alt="" width="320" height="320"></span><div><p class="bl-meta"><b>{{ $post->topic['name'] }}</b><s></s>{{ $post->read_minutes }} min read</p><h3>{{ $post->title }}</h3></div><a class="cover-a bl-go" href="{{ route('post', $post) }}"><span class="sr">Read {{ $post->title }}</span><i><x-hi n="arrow"/></i></a></article></div>
                @endforeach
            @endif
            <div class="hx-chip upr hk1" style="--i:0" data-m="16" aria-hidden="true"><div><x-hi n="cal"/><span><b>New Articles</b><small>When there is a lesson</small></span></div></div>
            <div class="hx-chip upr hk2" style="--i:1" data-m="22" aria-hidden="true"><div><x-hi n="doc"/><span><b>Buyer Guides</b><small>Practical, no fluff</small></span></div></div>
        </div>
    </div>
</section>

@if ($lead)
{{-- ═════════ TOPICS AND THE BIG ARTICLE ═════════ --}}
<section class="jl-top" data-live>
    <div class="wrap">

        @php [$before, $word, $after] = $lead->title_parts; @endphp
        <article @class(['jl-lead', 'long' => mb_strlen($lead->title) > 52]) id="jl-lead" data-topics="{{ implode(' ', $lead->topics) }}" data-r="rise">
            <div class="jl-lead-bg" aria-hidden="true"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"><img src="{{ $pic('flow') }}" alt="" width="1600" height="380" loading="lazy" decoding="async"></div>
            <div class="jl-lt">
                <p class="jl-feat">{!! $star !!}{{ $lead->is_featured ? 'Featured Article' : 'Newest Article' }}{!! $star !!}</p>
                <p class="jl-kind">{{ $lead->topic['name'] }}</p>
                <h2>{{ $before }}@if ($word)<em class="jl-pen">{{ $word }}</em>@endif{{ $after }}</h2>
                <p class="jl-lead-x">{{ Str::limit($lead->summary, 150, '…', true) }}</p>
                <div class="jl-by"><img src="{{ asset('images/blog/author.webp') }}" alt="Ahsan Nawaz, author" width="160" height="160" loading="lazy" decoding="async"><p><b>Ahsan Nawaz</b><span>Laravel CRM &amp; SaaS Developer</span><small>{{ $lead->read_minutes }} min read <i></i> Updated {{ $lead->updated_at->format('F Y') }}</small></p></div>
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
        <div class="head flat" data-r="up"><p class="eyebrow"><span>{!! $star !!}{{ $posts->count() }} {{ Str::plural('Article', $posts->count()) }}, Newest First{!! $star !!}</span></p>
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
