@php
    use App\Support\Packages;
    use App\Support\Social;

    extract(App\Support\Draw::kit());
    $package = $kind === 'packages';
    $prices = Packages::prices();
    $price = $prices[$detail['price'] ?? ''] ?? null;
    $what = $package ? $name.' Package' : $name;
    [$one, $em, $rest] = $detail['h1'];
    $start = fn (string $to) => route('contact', ['package' => $to]).'#contact';
    $talk = $social['whatsapp'] ? Social::chat($social, Social::message($social, ['package', $key, $name])) : null;
    // The letters of the heading get smaller when a line is long.
    $size = round(min(12, 164 / max(mb_strlen($one), mb_strlen(trim("{$em} {$rest}")))), 2);
    $screens = $detail['screens'];
    $review = App\Models\Testimonial::front()->first(fn ($say) => filled($say->link));
    $workShot = $work ? collect(config('screens'))->search(fn ($s) => $s[2] === $work->key_name) : false;
    $go = $package ? 'Start This Package' : 'Start This Service';
    $steps = [
        ['Discuss', 'chat', 'Share your idea and goals on a short call.'],
        ['Scope', 'doc', $detail['scope']],
        ['Design', 'brush', 'Layout and structure approved by you.'],
        ['Build', 'code', $detail['build']],
        ['Test and Launch', 'rocket', 'Testing, deployment and handover.'],
        ['Support', 'people', $detail['support']],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => $what,
        'titleFull' => $detail['title'],
        'description' => $detail['desc'],
        'keywords' => $detail['keys'],
        'crumbs' => [[$package ? 'Packages' : 'Services', route($kind)]],
        'faqs' => $detail['faq'],
        'schema' => [array_filter([
            '@type' => 'Service',
            '@id' => url()->current().'#service',
            'name' => $what,
            'serviceType' => $name,
            'description' => $detail['desc'],
            'url' => url()->current(),
            'mainEntityOfPage' => ['@id' => url()->current().'#page'],
            'provider' => ['@id' => url('/').'#person'],
            'areaServed' => [['@type' => 'Country', 'name' => 'United States'], 'Worldwide'],
            'audience' => ['@type' => 'BusinessAudience', 'audienceType' => 'Startups, agencies and small businesses'],
            'hasOfferCatalog' => ['@type' => 'OfferCatalog', 'name' => 'Included in '.$what, 'itemListElement' => array_map(fn ($i) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $i[1], 'description' => $i[2]]], $detail['in'])],
            'offers' => $price ? ['@type' => 'AggregateOffer', 'priceCurrency' => 'USD', 'lowPrice' => $price] : null,
        ])],
    ])
    @include('layouts.partials.premium-head')
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin-italic.woff2') }}">
    @styles('detail')
</head>
<body class="home pk pd">
@include('layouts.partials.header')

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
<section class="hero hx hx-pac hx-det" id="top" data-live>
    @include('layouts.partials.hero-back')
    @include('layouts.partials.pack-ribbon')
    <div class="hx-in">
        <div class="hx-copy">
            <nav class="pd-crumbs in" style="--i:0" aria-label="You are here"><a href="{{ route('home') }}"><x-hi n="house"/>Home</a><i></i><a href="{{ route($kind) }}">{{ $package ? 'Packages' : 'Services' }}</a><i></i><b aria-current="page">{{ $name }}</b></nav>
            <p class="pk-eye in" style="--i:1">{{ $package ? 'Package Details' : 'Service Details' }}</p>
            <h1 style="--fs:{{ $size }}">
                <span class="ln"><span style="--i:1">{{ $one }}</span></span>
                <span class="ln"><span style="--i:2"><em>{{ $em }}</em>{{ $rest ? ' '.$rest : '' }}</span></span>{!! $swoosh !!}
            </h1>
            <p class="hx-lead in" style="--i:4">{{ $detail['lead'] }}</p>
            <div class="pd-facts in" style="--i:5">
                <p><x-hi n="bill"/><span>@if ($price)<small>From</small><b>${{ number_format($price) }}</b><small>starting price / project</small>@else<small>Your price</small><b>Custom Quote</b><small>fixed before we start</small>@endif</span></p>
                <p><x-hi n="clock"/><span><small>Timeline</small><b>{{ $detail['time'] ?? 'Milestones' }}</b><small>{{ $package ? 'milestone-based delivery' : 'dates agreed in the quote' }}</small></span></p>
            </div>
            <div class="hx-cta in" style="--i:6">
                <a href="{{ $start($key) }}" class="btn btn-burg" data-magnet>{{ $go }} <x-hi n="arrow"/></a>
                @if ($talk)<a href="{{ $talk }}" data-talk="{{ route('chat', ['package' => $key]) }}" target="_blank" rel="noopener" class="btn btn-line" data-magnet><x-soc n="whatsapp"/>Ask on WhatsApp</a>
                @else<a href="#included" class="btn btn-line" data-magnet>See What You Get <x-hi n="arrow"/></a>@endif
            </div>
            <ol class="dx-path in" style="--i:7" aria-label="How to start">
                @foreach (['Send your idea', 'Get a fixed quote', 'I build it, you follow along'] as $line)<li><i>{{ $loop->iteration }}</i>{{ $line }}</li>@endforeach
            </ol>
        </div>
        @include('layouts.partials.pack-stage', ['screens' => $screens, 'chips' => [...$detail['chips'], ['bars', 'One System', $detail['sum']]]])
    </div>
    <svg class="pk-edge" viewBox="0 0 1024 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0C190 44 420 36 1024 36V40H0Z" fill="#fdf5ec"/><path d="M0 0C190 44 420 36 1024 36" fill="none" stroke="url(#g-gold)" stroke-width="1.500"/></svg>
</section>

{{-- ═════════ WHAT IS INCLUDED ═════════ --}}
<section class="po dx-inc" id="included" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk pk-s1" data-p=".05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">What You Get</p><h2>Everything In This <em>{{ $package ? 'Package' : 'Service' }}{!! $swoosh !!}</em></h2></header>
        <div class="dx-in">
            @foreach ($detail['in'] as [$icon, $t, $text])
                <div data-r="rise" data-tilt style="--i:{{ $loop->index % 4 * 1.6 }}"><article class="dx-3d"><span class="solid" style="--n:{{ $loop->index }}"><img src="{{ $solid($icon) }}" alt="" width="200" height="200" loading="lazy" decoding="async"></span><h3>{{ $t }}</h3><p>{{ $text }}</p></article></div>
            @endforeach
        </div>
        @if (in_array($key, ['custom-crm', 'business-system'], true))<p class="po-all" data-r="up"><a class="pk-btn line" href="{{ route('demo') }}">Try a Live CRM Demo <x-hi n="arrow"/></a></p>@endif
        @if (config('mailcheck.live') && in_array($key, ['postal-smtp', 'email-outreach'], true))<p class="po-all" data-r="up"><a class="pk-btn line" href="{{ route('mailcheck') }}">Check Your Email Domain, Free <x-hi n="arrow"/></a></p>@endif
    </div>
</section>

{{-- ═════════ REAL SCREENS ═════════ --}}
<section class="po po-dark dx-show" id="screens" data-live>
    <svg class="po-lines" viewBox="0 0 1400 700" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M-20 520C260 240 520 640 800 380S1240 60 1420 200"/><path d="M-20 580C280 300 540 700 820 440S1260 120 1420 260"/><path class="run" pathLength="100" d="M-20 520C260 240 520 640 800 380S1240 60 1420 200"/><path class="run two" pathLength="100" d="M-20 580C280 300 540 700 820 440S1260 120 1420 260"/></svg>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Real Screens</p><h2>See What I Have <em>Already Built{!! $swoosh !!}</em></h2><p>Real screens from projects I have built.</p></header>
        <div class="dx-flow" data-flow data-r="up" style="--i:2" role="group" aria-roledescription="carousel" aria-label="Real screens">
            <ol>@foreach ($screens as $s)<li @class(['on' => $loop->first]) style="--d:{{ $loop->index }};--a:{{ $loop->index }}"><x-real :n="$s" bar sizes="(max-width: 860px) 80vw, 720px"/></li>@endforeach</ol>
            <div class="floor" aria-hidden="true"></div>
            <div class="nav"><button type="button" class="prev" aria-label="Previous screen"><x-hi n="left"/></button>
                <p class="dots">@foreach ($screens as $s)<button type="button" aria-label="Screen {{ $loop->iteration }}: {{ config("screens.{$s}")[0] }}, {{ config("screens.{$s}")[1] }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>@endforeach</p>
                <button type="button" class="next" aria-label="Next screen"><x-hi n="right"/></button></div>
        </div>
    </div>
</section>

{{-- ═════════ IS IT RIGHT FOR YOU ═════════ --}}
<section class="po dx-fit" id="right-for-you" data-live>
    <div class="pk-wrap">
        <div class="say" data-r="up"><p class="pk-eye">Is It Right for You?</p><h2>When <em>{{ $package ? 'the '.$what : $what }}</em> Makes Sense</h2><p>{{ $detail['fit'][0] }}</p></div>
        <ol>@foreach ($detail['fit'][1] as [$t, $text])<li class="dx-3d" data-r="flip" style="--i:{{ $loop->index * 2 }}"><i>{{ $loop->iteration }}</i><div><h3>{{ $t }}</h3><p>{{ $text }}</p></div></li>@endforeach</ol>
    </div>
</section>

{{-- ═════════ IN YOUR HANDS AT THE END ═════════ --}}
<section class="po dx-get" id="deliverables" data-live>
    <div class="pk-wrap">
        <div class="lap" data-r="up" data-p=".03" aria-hidden="true">
            <svg class="ring" viewBox="0 0 600 260" fill="none"><ellipse cx="300" cy="130" rx="290" ry="96" stroke="url(#g-gold)" stroke-width="2"/><ellipse class="run" pathLength="100" cx="300" cy="130" rx="290" ry="96" stroke="#fff4d6" stroke-width="4"/></svg>
            <div class="turn"><div class="lid"><x-real :n="$screens[1]" sizes="(max-width: 860px) 80vw, 560px"/></div><div class="base"></div></div>
            <p class="pd-tag t1"><x-hi n="doc"/><span><b>Handover</b><small>Docs + Training</small></span></p>
            <p class="pd-tag t2"><x-hi n="code"/><span><b>Clean Code</b><small>Laravel + Modern Stack</small></span></p>
            <img class="b1 float f3" src="{{ $art('ball-burg') }}" alt="" width="260" height="260" loading="lazy" decoding="async"><img class="b2 float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async">
        </div>
        <div class="text" data-r="up" style="--i:2"><p class="pk-eye">Deliverables</p><h2>Yours at the <em>End</em></h2>
            <ul>@foreach ($detail['get'] as $line)<li style="--n:{{ $loop->index }}"><x-hi n="tick"/>{{ $line }}</li>@endforeach</ul></div>
    </div>
</section>

{{-- ═════════ HOW TO BUY ═════════ --}}
<section class="po dx-how" id="how-it-works" data-live>
    <div class="pk-wrap" data-track>
        <header class="po-head" data-r="up"><p class="pk-eye">How to Buy</p><h2>Six Steps From Idea <em>to Launch{!! $swoosh !!}</em></h2></header>
        <ol><span class="rail" data-bar aria-hidden="true"></span>
            @foreach ($steps as [$t, $icon, $text])
                <li data-at="{{ $loop->index * .19 }}"><span class="orb"><x-hi :n="$icon"/><i>{{ $loop->iteration }}</i></span><div class="dx-3d"><h3>{{ $t }}</h3><p>{{ $text }}</p></div></li>
            @endforeach
        </ol>
        <div class="now" data-r="up"><p>Nothing is charged on this website. You send your idea, I send a fixed quote, then you decide.</p><a class="pk-btn burg" href="{{ $start($key) }}">{{ $go }} <x-hi n="arrow"/></a></div>
    </div>
</section>

{{-- ═════════ ADD-ONS ═════════ --}}
<section class="po dx-add" id="{{ $package ? 'add-ons' : 'goes-with' }}" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">{{ $package ? 'Add-Ons' : 'Goes Well With' }}</p><h2>{{ $package ? 'Add Only What' : 'Complete Your' }} <em>{{ $package ? 'You Need' : 'System' }}{!! $swoosh !!}</em></h2></header>
        <div class="dx-in">
            @if ($package)
                @foreach (Illuminate\Support\Arr::only(Packages::offers(), ['postal-smtp-setup', 'stripe-billing', 'extra-pages', 'api-integration']) as $id => $addon)
                    @php $page = ['postal-smtp-setup' => 'postal-smtp', 'stripe-billing' => 'stripe-billing', 'api-integration' => 'rest-apis'][$id] ?? null; @endphp
                    <div data-r="rise" data-tilt style="--i:{{ $loop->index * 1.6 }}"><article class="dx-3d"><span class="solid" style="--n:{{ $loop->index }}"><img src="{{ $solid($addon['icon']) }}" alt="" width="200" height="200" loading="lazy" decoding="async"></span><h3>@if ($page)<a href="{{ route('service', $page) }}">{{ $addon['name'] }}</a>@else{{ $addon['name'] }}@endif</h3><p>{{ $addon['text'] }}</p><p class="low"><small>@isset($prices[$id])From ${{ number_format($prices[$id]) }}@else On quote @endisset</small><a class="add" href="{{ $start($id) }}">Add<span class="sr"> {{ $addon['name'] }}</span> <x-hi n="arrow"/></a></p></article></div>
                @endforeach
            @else
                @foreach ($detail['more'] as $id)
                    @php $other = config("details.services.{$id}"); @endphp
                    <div data-r="rise" data-tilt style="--i:{{ $loop->index * 1.6 }}"><article class="dx-3d"><span class="solid" style="--n:{{ $loop->index }}"><img src="{{ $solid($other['icon']) }}" alt="" width="200" height="200" loading="lazy" decoding="async"></span><h3><a href="{{ route('service', $id) }}">{{ $other['name'] }}</a></h3><p>{{ $other['sum'] }}</p><p class="low"><a class="add" href="{{ route('service', $id) }}">Explore<span class="sr"> {{ $other['name'] }}</span> <x-hi n="arrow"/></a></p></article></div>
                @endforeach
            @endif
        </div>
        @if ($package)<p class="po-all" data-r="up"><a class="pk-btn line" href="{{ route('cost', ['kind' => collect(config('cost.kinds'))->search(fn ($kind) => $kind['package'] === $key) ?: 'crm']) }}">Calculate Your Own System <x-hi n="arrow"/></a></p>@endif
    </div>
</section>

{{-- ═════════ REAL WORK ═════════ --}}
<section class="po dx-work" id="work" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Proof</p><h2>Seen in <em>Real Work{!! $swoosh !!}</em></h2></header>
        <div @class(['works', 'one' => ! $work])>
            @if ($work)<a class="study dx-3d" href="{{ $work->url }}" data-r="left3">@if ($workShot)<x-real :n="$workShot" sizes="(max-width: 860px) 92vw, 620px"/>@elseif ($work->image_url)<img src="{{ $work->image_url }}" alt="{{ $work->picture_text }}" width="1200" height="675" loading="lazy" decoding="async">@endif<span class="cap"><small>Case study</small><b>{{ $work->title }}</b><em>{{ $work->line }}</em></span><i><x-hi n="arrow"/></i></a>@endif
            <div class="side">
                @foreach ($reading as $post)
                    <a class="dx-3d" href="{{ route('post', $post) }}" data-r="right3" style="--i:{{ $loop->iteration * 1.5 }}"><img src="{{ $solid('doc') }}" alt="" width="200" height="200" loading="lazy" decoding="async"><span><small>Article</small><b>{{ $post->title }}</b></span><x-hi n="arrow"/></a>
                @endforeach
                <a class="dx-3d" href="{{ route('process') }}" data-r="right3" style="--i:{{ $reading->count() * 1.5 + 1.5 }}"><img src="{{ $solid('plan') }}" alt="" width="200" height="200" loading="lazy" decoding="async"><span><small>How I work</small><b>The six steps of a project</b></span><x-hi n="arrow"/></a>
            </div>
        </div>
        @if ($review)<div class="po-say">@include('layouts.partials.pack-say')</div>@endif
    </div>
</section>

{{-- ═════════ QUESTIONS ═════════ --}}
@include('layouts.partials.free-call')

@include('layouts.partials.faqs', ['faqs' => $detail['faq'], 'askA' => 'Questions About', 'askB' => $package ? 'the '.$what : $what])

{{-- ═════════ ALL PACKAGES ═════════ --}}
<section class="po po-packs dx-all" id="packages" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Packages</p><h2>{{ $package ? 'Compare All' : 'Or Start With' }} <em>{{ $package ? 'Packages' : 'a Package' }}{!! $swoosh !!}</em></h2></header>
        <div class="po-cards">
            @foreach (config('packages.packages') as $id => $pack)
                @include('layouts.partials.pack-card', ['key' => $id, 'here' => $package && $id === $key])
            @endforeach
        </div>
        <div class="pk-end" data-r="up">
            <svg class="rays" viewBox="0 0 950 82" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M0 30C90 66 150 78 260 82M0 0C150 60 240 80 420 82M620 82C760 76 860 40 950 0M560 82C740 80 860 60 950 24"/><path class="run two" pathLength="100" d="M600 82C750 78 860 50 950 12"/></svg>
            <div><h2>Ready to Start? <em>{{ $name }}</em></h2><p>Tell me about your project and I’ll recommend the right scope and price. No pressure, just clarity.</p></div>
            <p class="go"><a class="pk-btn gold" href="{{ $start($key) }}">{{ $go }} <x-hi n="arrow"/></a>@if ($talk)<a class="pk-btn line" href="{{ $talk }}" data-talk="{{ route('chat', ['package' => $key]) }}" target="_blank" rel="noopener"><x-soc n="whatsapp"/>Message on WhatsApp</a>@endif</p>
        </div>
    </div>
</section>

{{-- The next step stays in sight while reading. --}}
<div class="dx-bar" data-buy hidden><p><b>{{ $name }}</b><small>@if ($price)From ${{ number_format($price) }}@else Custom quote @endif{{ isset($detail['time']) ? ' · '.$detail['time'] : '' }}</small></p><a class="pk-btn gold" href="{{ $start($key) }}">{{ $go }} <x-hi n="arrow"/></a></div>
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/packages.js')
</body>
</html>
