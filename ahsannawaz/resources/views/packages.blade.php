@php
    use App\Support\Packages;

    extract(App\Support\Draw::kit());
    $packages = config('packages.packages');
    $addons = config('packages.addons');
    $needs = config('packages.needs');
    $prices = Packages::prices();
    $start = fn (string $key) => route('contact', ['package' => $key]).'#contact';
    // Only a review that can be opened at its source is shown here.
    $review = App\Models\Testimonial::front()->first(fn ($say) => filled($say->link));
    $faqs = [
        ['What do I need to get started?', 'A short discussion about your idea, features and goals. I will suggest the right package and confirm the final scope before any payment.'],
        ['Can you customize a package?', 'Yes. A package is only a starting point. We add, remove or swap parts until the scope fits your business, and then you get one clear quote.'],
        ['What if I already have a Laravel project?', 'Then we do not start again. I read the code first and tell you honestly what shape it is in. After that I fix, speed up or extend it.'],
        ['How do payments work?', 'Nothing is charged on this website. Projects usually run on 50% up front and 50% on delivery, and longer ones can be split into milestones. You pay by bank transfer, or through Fiverr or Upwork if we work there.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'Packages',
        'titleFull' => 'Laravel Website, SaaS and CRM Packages | Ahsan Nawaz',
        'description' => 'Three Laravel packages: a business website, a custom business system, or a full SaaS and CRM platform. Clear scope, timeline and quote before we start.',
        'keywords' => 'Laravel development packages, custom CRM package, SaaS development package, Laravel website package',
        'themeColor' => '#fdf4ea',
        'page' => 'CollectionPage',
        'faqs' => $faqs,
        'schema' => [[
            '@type' => 'OfferCatalog',
            '@id' => route('packages').'#packages',
            'name' => 'Packages by Ahsan Nawaz',
            'url' => route('packages'),
            'itemListElement' => collect($packages)->map(fn ($pack, $key) => array_filter([
                '@type' => 'Service',
                'name' => $pack['name'],
                'description' => $pack['for'].' '.implode(', ', $pack['points']).'.',
                'url' => route('package', $key),
                'provider' => ['@id' => url('/').'#person'],
                'offers' => isset($prices[$key]) ? ['@type' => 'AggregateOffer', 'priceCurrency' => 'USD', 'lowPrice' => $prices[$key]] : null,
            ]))->values()->all(),
        ]],
    ])
    @include('layouts.partials.premium-head')
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin-italic.woff2') }}">
    @styles('packages')
</head>
<body class="home pk">
@include('layouts.partials.header')

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
<section class="hero hx hx-pac" id="top" data-live>
    @include('layouts.partials.hero-back')
    @include('layouts.partials.pack-ribbon')
    <div class="hx-in">
        <div class="hx-copy">
            <p class="pk-eye in" style="--i:0">Packages and Services</p>
            <h1>
                <span class="ln"><span style="--i:1">One Developer.</span></span>
                <span class="ln"><span style="--i:2">Every System</span></span>
                <span class="ln"><span style="--i:3"><em>Your Business Needs.</em></span></span>{!! str_replace('class="swoosh"', 'class="swoosh" style="--x:-.02em;--y:3.030em;--w:7.400em"', $swoosh) !!}
            </h1>
            <p class="hx-lead in" style="--i:5">Laravel websites, SaaS, CRM, dashboards, APIs, email and payments built as one complete system, not just code.</p>
            <div class="hx-cta in" style="--i:6">
                <a href="{{ route('contact') }}" class="btn btn-burg" data-magnet>Discuss Your Project <x-hi n="arrow"/></a>
                <a href="#packages" class="btn btn-line" data-magnet>Explore Packages <x-hi n="arrow"/></a>
            </div>
            <ul class="pk-trust in" style="--i:7">
                @foreach ([['shield', 'Clear Scope', 'No hidden work'], ['cal', 'Defined Timeline', 'Milestone-based delivery'], ['code', 'Laravel and Modern Stack', 'Clean, scalable code']] as [$icon, $t, $s])
                    <li><span><x-hi :n="$icon"/></span><p><b>{{ $t }}</b><small>{{ $s }}</small></p></li>
                @endforeach
            </ul>
        </div>

        @include('layouts.partials.pack-stage')
    </div>
    <svg class="pk-edge" viewBox="0 0 1024 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0C190 44 420 36 1024 36V40H0Z" fill="#fdf5ec"/><path d="M0 0C190 44 420 36 1024 36" fill="none" stroke="url(#g-gold)" stroke-width="1.500"/></svg>
</section>

{{-- ═════════ THREE PACKAGES ═════════ --}}
<section class="po po-packs" id="packages" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk pk-s1" data-p=".05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk pk-s2" data-p="-.05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
    </div>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Packages</p><h2>Choose Your <em>Starting Point{!! $swoosh !!}</em></h2></header>

        <div class="pk-needs" data-r="up" style="--i:2">
            <div class="pk-tabs" role="group" aria-label="What do you need?"><i class="slide" aria-hidden="true"></i>
                @foreach ($needs as $n => [$name, $icon, $to, $why])<button type="button" data-to="{{ $to }}" data-why="{{ $why }}" aria-pressed="{{ $n ? 'false' : 'true' }}"><x-hi :n="$icon"/>{{ $name }}</button>@endforeach
            </div>
            <p class="pk-why" role="status"><span>{{ $needs[0][3] }}</span></p>
        </div>

        <div class="po-cards">
            @foreach ($packages as $key => $pack)
                @php $top = $pack['popular'] ?? false; @endphp
                <div @class(['po-card-w', 'top' => $top]) data-r="rise" style="--i:{{ $loop->index * 2.5 }}" data-tilt>
                    <article @class(['po-card', 'pick' => $loop->first]) id="{{ $key }}" data-offer="{{ $key }}">
                        @if ($top)<p class="pk-pop">{!! $star !!}Most Popular</p>@endif
                        <div class="view"><x-shot :n="$pack['shot']"/><span class="beam" aria-hidden="true"></span></div>
                        <h3>{{ $pack['name'] }}</h3>
                        <p class="for">{{ $pack['short'] }}</p>
                        <dl><div><dt>@isset($prices[$key])From @else Price @endisset</dt><dd>@isset($prices[$key])${{ number_format($prices[$key]) }}@else Custom Quote @endisset</dd></div><div><dt>Timeline</dt><dd>{{ $pack['time'] }}</dd></div></dl>
                        <ul>@foreach ($pack['best'] as $point)<li style="--n:{{ $loop->index }}"><x-hi n="tick"/>{{ $point }}</li>@endforeach</ul>
                        <a class="pk-btn {{ $top ? 'gold' : 'burg' }}" href="{{ route('package', $key) }}">View Package<span class="sr">: {{ $pack['name'] }}</span> <x-hi n="arrow"/></a>
                        @if ($social['whatsapp'])
                            <a class="ask" href="{{ App\Support\Social::chat($social, App\Support\Social::message($social, ['package', $key, $pack['name']])) }}" data-talk="{{ route('chat', ['package' => $key]) }}" target="_blank" rel="noopener">Discuss This Package<span class="sr">: {{ $pack['name'] }}</span></a>
                        @else
                            <a class="ask" href="{{ $start($key) }}">Discuss This Package<span class="sr">: {{ $pack['name'] }}</span></a>
                        @endif
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ COMPARE ═════════ --}}
<section class="po po-cmp" id="compare" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Compare</p><h2 id="cmp-t">Find the <em>Right Fit{!! $swoosh !!}</em></h2></header>
        <div class="po-table" data-r="up" style="--i:2"><table aria-labelledby="cmp-t">
            <thead><tr><td></td>@foreach ($packages as $key => $pack)<th scope="col" @class(['mid' => $pack['popular'] ?? false])><x-hi :n="$pack['icon']"/>{{ $pack['name'] }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach (config('packages.compare') as $row => $cells)
                    <tr style="--n:{{ $loop->index }}"><th scope="row">{{ $row }}</th>@foreach ($cells as $cell)<td @class(['mid' => $loop->index === 1])>@if ($cell === true)<span class="yes"><x-hi n="tick"/></span><span class="sr">Yes</span>@elseif ($cell === false)<span class="no" aria-hidden="true"></span><span class="sr">No</span>@else{{ $cell }}@endif</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table></div>
    </div>
</section>

{{-- ═════════ ALL SERVICES ═════════ --}}
<section class="po po-dark" id="all-services" data-live>
    <svg class="po-lines" viewBox="0 0 1400 700" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M-20 520C260 240 520 640 800 380S1240 60 1420 200"/><path d="M-20 580C280 300 540 700 820 440S1260 120 1420 260"/><path class="run" pathLength="100" d="M-20 520C260 240 520 640 800 380S1240 60 1420 200"/><path class="run two" pathLength="100" d="M-20 580C280 300 540 700 820 440S1260 120 1420 260"/></svg>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Services</p><h2>Everything I Build, <em>One System{!! $swoosh !!}</em></h2></header>
        <div class="po-eight">
            @foreach (config('packages.services') as [$name, $icon, $text, $to])
                <a href="{{ Packages::url($to) }}" data-r="flip" style="--i:{{ $loop->index % 4 * 1.4 }}"><span class="ring"><x-hi :n="$icon"/></span><b>{{ $name }}</b><small>{{ $text }}</small><em>Explore<span class="sr"> {{ $name }}</span> <x-hi n="arrow"/></em></a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ HOW IT WORKS ═════════ --}}
<section class="po po-how" id="how-it-works" data-live>
    <div class="pk-wrap" data-track>
        <header class="po-head" data-r="up"><p class="pk-eye">How It Works</p><h2>From Idea to <em>Live System{!! $swoosh !!}</em></h2></header>
        <ol><span class="rail" data-bar aria-hidden="true"><i></i></span>
            @foreach (config('packages.steps') as [$name, $icon, $text])
                <li data-at="{{ $loop->index * .23 }}"><span class="dsc"><x-hi :n="$icon"/><i>{{ $loop->iteration }}</i></span><h3>{{ $name }}</h3><p>{{ $text }}</p></li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ═════════ ADD-ONS ═════════ --}}
<section class="po po-add" id="add-ons" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Add-Ons</p><h2>Add Only What <em>You Need{!! $swoosh !!}</em></h2></header>
        <div class="po-four">
            @foreach ($addons as $key => $addon)
                <a href="{{ $start($key) }}" id="{{ $key }}" data-offer="{{ $key }}" data-r="rise" style="--i:{{ $loop->index * 1.6 }}"><span class="dsc"><x-hi :n="$addon['icon']"/></span><b>{{ $addon['name'] }}</b><small>{{ $addon['text'] }}</small><em>@isset($prices[$key])From ${{ number_format($prices[$key]) }}@else On quote @endisset<i><x-hi n="arrow"/></i></em></a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ REAL PROJECTS AND A REVIEW ═════════ --}}
<section class="po po-work" id="work" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Proof</p><h2>Real Projects, <em>Real Systems{!! $swoosh !!}</em></h2></header>
        <div class="po-three">
            @foreach (App\Models\Project::front(3) as $project)
                <a href="{{ $project->url }}" data-r="rise" style="--i:{{ $loop->index * 2 }}"><span class="pic">@if ($project->image_url)<img src="{{ $project->image_url }}" alt="{{ $project->title }}, {{ $project->line }}" width="800" height="500" loading="lazy" decoding="async">@else<x-shot :n="['crm', 'sending', 'dash'][$loop->index]"/>@endif</span><span class="cap"><b>{{ $project->title }}</b><small>{{ $project->type['name'] }}</small></span><i><x-hi n="arrow"/></i></a>
            @endforeach
        </div>
        @if ($review)<div class="po-say">@include('layouts.partials.pack-say')</div>@endif
        <p class="po-all" data-r="up"><a class="pk-btn line" href="{{ route('projects') }}">See the Case Studies <x-hi n="arrow"/></a></p>
    </div>
</section>

{{-- ═════════ QUESTIONS ═════════ --}}
<section class="po po-faq" id="faq" data-live>
    <div class="pk-wrap">
        <header data-r="up"><p class="pk-eye">FAQ</p><h2>Questions? <em>Answered.</em></h2><p>Something else on your mind?</p><a class="pk-btn burg" href="{{ route('contact') }}#contact">Ask Me <x-hi n="arrow"/></a><img class="ball float f3" src="{{ $art('ball-burg') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></header>
        <div class="list">
            @foreach ($faqs as $n => [$q, $a])
                <div class="pk-qa" data-r="up" style="--i:{{ $loop->index * 1.2 }}"><h3><button type="button" aria-expanded="false" aria-controls="pq-{{ $n }}">{{ $q }}<i aria-hidden="true"></i></button></h3><div class="ans" id="pq-{{ $n }}"><div><p>{{ $a }}</p></div></div></div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ NOT SURE? ═════════ --}}
<section class="po po-end" data-live>
    <div class="pk-wrap"><div class="pk-end" data-r="up">
        <svg class="rays" viewBox="0 0 950 82" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M0 30C90 66 150 78 260 82M0 0C150 60 240 80 420 82M620 82C760 76 860 40 950 0M560 82C740 80 860 60 950 24"/><path class="run two" pathLength="100" d="M600 82C750 78 860 50 950 12"/></svg>
        <div><h2>Not sure which one fits? <em>Let’s Discuss.</em></h2><p>Tell me your idea. I will tell you the right package.</p></div>
        <p class="go"><a class="pk-btn gold" href="{{ route('contact') }}#contact">Discuss Your Package <x-hi n="arrow"/></a>@if ($social['whatsapp'])<a class="pk-btn line" href="{{ App\Support\Social::chat($social) }}" data-talk="{{ route('chat') }}" target="_blank" rel="noopener"><x-soc n="whatsapp"/>Message on WhatsApp</a>@endif</p>
    </div></div>
</section>
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/packages.js')
</body>
</html>
