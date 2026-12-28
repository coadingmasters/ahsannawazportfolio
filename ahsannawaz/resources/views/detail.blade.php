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
    $shot = collect($detail['screens'])->first(fn ($s) => $s !== 'site');
    $review = App\Models\Testimonial::front()->first(fn ($say) => filled($say->link));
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
                @if ($talk)<a href="{{ $talk }}" data-talk="{{ route('chat', ['package' => $key]) }}" target="_blank" rel="noopener" class="btn btn-burg" data-magnet>Discuss This {{ $package ? 'Package' : 'Service' }} <x-hi n="arrow"/></a>
                @else<a href="{{ $start($key) }}" class="btn btn-burg" data-magnet>Discuss This {{ $package ? 'Package' : 'Service' }} <x-hi n="arrow"/></a>@endif
                <a href="{{ $start($key) }}" class="btn btn-line" data-magnet>{{ $package ? 'Buy / Start' : 'Get a Quote' }} <x-hi n="arrow"/></a>
            </div>
            <ul class="pd-trust in" style="--i:7">
                @foreach ([['shield', 'Secure Payment', 'Safe and clear process'], ['doc', 'Clear Scope', 'No hidden work'], ['cal', 'Weekly Updates', 'Progress you can see'], ['chat', 'Direct Support', 'Talk to the developer']] as [$icon, $t, $s])
                    <li><span><x-hi :n="$icon"/></span><p><b>{{ $t }}</b><small>{{ $s }}</small></p></li>
                @endforeach
            </ul>
        </div>
        @include('layouts.partials.pack-stage', ['shot' => $shot === 'dash' ? null : $shot, 'chips' => [...$detail['chips'], ['bars', 'One System', $detail['sum']]]])
    </div>
    <svg class="pk-edge" viewBox="0 0 1024 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0C190 44 420 36 1024 36V40H0Z" fill="#fdf5ec"/><path d="M0 0C190 44 420 36 1024 36" fill="none" stroke="url(#g-gold)" stroke-width="1.500"/></svg>
</section>

{{-- ═════════ INCLUDED, FIT, DELIVERABLES ═════════ --}}
<section class="pd-sec" id="included" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk pk-s1" data-p=".05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk pk-s2" data-p="-.05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
    </div>
    <div class="pk-wrap">
        <header class="pk-head" data-r="up">
            <p class="pk-eye">What’s Included</p>
            <h2>Everything In This <em>{{ $package ? 'Package' : 'Service' }}{!! $swoosh !!}</em></h2>
            <p>{{ $package ? 'A complete foundation for your business, designed, built and connected as one system.' : $name.' from one developer, planned, built and tested as one piece of work.' }}</p>
        </header>
        <div class="pd-in">
            @foreach ($detail['in'] as [$icon, $t, $text])
                <article data-r="flip" style="--i:{{ $loop->index % 4 * 1.2 }}"><span class="pk-ico"><x-hi :n="$icon"/></span><div><h3>{{ $t }}</h3><p>{{ $text }}</p></div><x-hi n="tick" class="yes"/></article>
            @endforeach
        </div>

        <div class="pd-fit">
            <div data-r="up"><p class="pk-eye">Is It Right for You?</p><h2>When <em>{{ $package ? 'the '.$what : $what }}</em> Makes Sense</h2><p>{{ $detail['fit'][0] }}</p></div>
            <ol>@foreach ($detail['fit'][1] as [$t, $text])<li data-r="up" style="--i:{{ $loop->index * 1.5 }}"><i>{{ $loop->iteration }}</i><div><h3>{{ $t }}</h3><p>{{ $text }}</p></div></li>@endforeach</ol>
        </div>

        <div class="pd-get" data-r="up">
            <div class="text"><p class="pk-eye">What You Get</p><h2>Deliverables <em>You Can Use From Day One</em></h2>
                <ul>@foreach ($detail['get'] as $line)<li style="--n:{{ $loop->index }}"><x-hi n="tick"/>{{ $line }}</li>@endforeach</ul></div>
            <div class="show" aria-hidden="true">
                <svg class="ribs" viewBox="0 0 560 230" preserveAspectRatio="none" fill="none"><path d="M0 170C120 60 300 10 560 60" stroke="url(#g-gold)" stroke-width="1.500"/><path d="M40 230C180 120 380 90 560 20" stroke="#ecc48a" stroke-opacity=".6"/><path d="M330 230C430 200 510 150 560 80V230Z" fill="url(#pk-r)" opacity=".6"/><path class="run" pathLength="100" d="M0 170C120 60 300 10 560 60" stroke="#fff4d6" stroke-width="3"/></svg>
                <div class="pd-lap" data-p=".03"><div class="lid"><x-shot :n="$shot"/></div><div class="base"></div></div>
                <div class="pd-tel" data-p="-.05"><x-shot :n="collect($detail['screens'])->last(fn ($s) => in_array(config('details.screens.'.$s)[1], ['rows', 'form', 'table', 'cards'])) ?? 'leads'"/></div>
                <p class="pd-tag t1"><x-hi n="doc"/><span><b>Handover</b><small>Docs + Training</small></span></p>
                <p class="pd-tag t2"><x-hi n="code"/><span><b>Clean Code</b><small>Laravel + Modern Stack</small></span></p>
                <img class="pd-b1 float f3" src="{{ $art('ball-burg') }}" alt="" width="260" height="260" loading="lazy" decoding="async"><img class="pd-b2 float f2" src="{{ $art('ball-burg') }}" alt="" width="260" height="260" loading="lazy" decoding="async">
            </div>
        </div>
    </div>
</section>

{{-- ═════════ SCREENS AND STEPS ═════════ --}}
<section class="pd-sec two" data-live>
    <div class="pk-wrap">
        <header class="pk-head small" data-r="up"><p class="pk-eye">Screens and Previews</p><h2>Inside Your <em>System</em></h2><p>Example screens that show how the finished work can look and feel.</p></header>
        <div class="pd-reel" data-reel data-r="up">
            <button type="button" class="go prev" aria-label="Previous screen"><x-hi n="left"/></button>
            <ol>@foreach ($detail['screens'] as $s)<li @class(['on' => $loop->first])><x-shot :n="$s"/><b>{{ config("details.screens.{$s}")[0] }}</b></li>@endforeach</ol>
            <button type="button" class="go next" aria-label="Next screen"><x-hi n="right"/></button>
            <p class="dots">@foreach ($detail['screens'] as $s)<button type="button" aria-label="Screen {{ $loop->iteration }}: {{ config("details.screens.{$s}")[0] }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>@endforeach</p>
        </div>

        <div class="pd-how" id="how-it-works" data-track>
            <header class="pk-head small" data-r="up"><p class="pk-eye">How It Works</p><h2>From Idea To Live <em>System.</em></h2><p>A clear, milestone-based process, so you always know what happens next.</p></header>
            <ol><span class="rail" data-bar aria-hidden="true"></span>
                @foreach ($steps as [$t, $icon, $text])
                    <li data-at="{{ $loop->index * .19 }}"><i class="no">{{ $loop->iteration }}</i><span class="dsc"><x-hi :n="$icon"/></span><div><h3>{{ $t }}</h3><p>{{ $text }}</p></div></li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- ═════════ EXTRAS, QUESTIONS, PACKAGES ═════════ --}}
<section class="pd-sec three" data-live>
    <div class="pk-wrap">
        <div class="pd-more">
            <div>
                <header class="pk-head small" data-r="up"><p class="pk-eye">{{ $package ? 'Add-Ons' : 'Goes Well With' }}</p><h2>{{ $package ? 'Enhance Your' : 'Complete Your' }} <em>System</em></h2><p>{{ $package ? 'Optional extras you can add, without rebuilding anything.' : 'Services that fit together and are built to work as one.' }}</p></header>
                <div class="pd-four">
                    @if ($package)
                        @foreach (Illuminate\Support\Arr::only(Packages::offers(), ['postal-smtp-setup', 'stripe-billing', 'extra-pages', 'api-integration']) as $id => $addon)
                            @php $page = ['postal-smtp-setup' => 'postal-smtp', 'stripe-billing' => 'stripe-billing', 'api-integration' => 'rest-apis'][$id] ?? null; @endphp
                            <article data-r="flip" style="--i:{{ $loop->index }}"><x-hi :n="$addon['icon']"/><h3>@if ($page)<a href="{{ route('service', $page) }}">{{ $addon['name'] }}</a>@else{{ $addon['name'] }}@endif</h3><p>{{ $addon['text'] }}</p><p class="low"><small>@isset($prices[$id])From ${{ number_format($prices[$id]) }}@else On quote @endisset</small><a class="add" href="{{ $start($id) }}">Add<span class="sr"> {{ $addon['name'] }}</span> <x-hi n="arrow"/></a></p></article>
                        @endforeach
                    @else
                        @foreach ($detail['more'] as $id)
                            @php $other = config("details.services.{$id}"); @endphp
                            <article data-r="flip" style="--i:{{ $loop->index }}"><x-hi :n="$other['icon']"/><h3><a href="{{ route('service', $id) }}">{{ $other['name'] }}</a></h3><p>{{ $other['sum'] }}</p><p class="low"><a class="add" href="{{ route('service', $id) }}">Explore<span class="sr"> {{ $other['name'] }}</span> <x-hi n="arrow"/></a></p></article>
                        @endforeach
                    @endif
                </div>
            </div>
            @include('layouts.partials.pack-say')
        </div>

        <div class="pd-ask">
            <div class="pk-faq" id="faq" data-r="up">
                <h2>Questions About <em>{{ $package ? 'the '.$what : $what }}</em></h2>
                <div class="list">
                    @foreach ($detail['faq'] as $n => [$q, $a])
                        <div class="pk-qa"><h3><button type="button" aria-expanded="false" aria-controls="pq-{{ $n }}">{{ $q }}<i aria-hidden="true"></i></button></h3><div class="ans" id="pq-{{ $n }}"><div><p>{{ $a }}</p></div></div></div>
                    @endforeach
                </div>
            </div>
            <aside class="pd-read" data-r="up" style="--i:2">
                <h2>Seen in <em>Real Work</em></h2>
                @if ($work)<a href="{{ $work->url }}"><span class="pk-ico"><x-hi n="case"/></span><span><small>Case study</small><b>{{ $work->title }}</b><em>{{ $work->line }}</em></span><x-hi n="arrow"/></a>@endif
                @foreach ($reading as $post)
                    <a href="{{ route('post', $post) }}"><span class="pk-ico"><x-hi n="doc"/></span><span><small>Article</small><b>{{ $post->title }}</b></span><x-hi n="arrow"/></a>
                @endforeach
                <a href="{{ route('process') }}"><span class="pk-ico"><x-hi n="plan"/></span><span><small>How I work</small><b>The six steps of a project</b></span><x-hi n="arrow"/></a>
            </aside>
        </div>

        <div class="pd-packs">
            @foreach (config('packages.packages') as $id => $pack)
                <article @class(['top' => $pack['popular'] ?? false]) data-r="up" style="--i:{{ $loop->index * 1.5 }}">
                    @if ($pack['popular'] ?? false)<p class="pk-pop">Most Popular</p>@endif
                    <x-hi :n="$pack['icon']"/><div><h3>{{ $pack['name'] }}</h3><p>{{ $pack['for'] }}</p><p class="low"><span><b>@isset($prices[$id])From ${{ number_format($prices[$id]) }} / project @else Custom quote @endisset</b><small>{{ $pack['time'] }}</small></span>@if ($package && $id === $key)<span class="here"><x-hi n="tick"/>You are here</span>@else<a class="add" href="{{ route('package', $id) }}">View Package<span class="sr">: {{ $pack['name'] }}</span> <x-hi n="arrow"/></a>@endif</p></div>
                </article>
            @endforeach
        </div>

        <div class="pk-end" data-r="up">
            <svg class="rays" viewBox="0 0 950 82" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M0 30C90 66 150 78 260 82M0 0C150 60 240 80 420 82M620 82C760 76 860 40 950 0M560 82C740 80 860 60 950 24"/><path class="run two" pathLength="100" d="M600 82C750 78 860 50 950 12"/></svg>
            <div><h2>Ready to Start? <em>{{ $name }}</em></h2><p>Tell me about your project and I’ll recommend the right scope and price. No pressure, just clarity.</p></div>
            <p class="go"><a class="pk-btn gold" href="{{ $start($key) }}">{{ $package ? 'Discuss This Package' : 'Get a Quote' }} <x-hi n="arrow"/></a>@if ($talk)<a class="pk-btn line" href="{{ $talk }}" data-talk="{{ route('chat', ['package' => $key]) }}" target="_blank" rel="noopener"><x-soc n="whatsapp"/>Message on WhatsApp</a>@endif</p>
        </div>
    </div>
</section>
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/packages.js')
</body>
</html>
