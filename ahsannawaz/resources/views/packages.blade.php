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
<section class="pk-main" id="packages" data-live data-packs>
    <div class="scene" aria-hidden="true">
        <div class="silk pk-s1" data-p=".05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk pk-s2" data-p="-.05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
    </div>
    <div class="pk-wrap">
        <header class="pk-head" data-r="up">
            <p class="pk-eye">Choose Your Starting Point</p>
            <h2>Three Packages, One Goal: <em>Your System Live.{!! $swoosh !!}</em></h2>
            <p>Every package is tailored after a short discussion. Final scope and quote are confirmed before we start.</p>
        </header>

        <div class="pk-needs" data-r="up" style="--i:2">
            <div class="pk-tabs" role="group" aria-label="What do you need?"><i class="slide" aria-hidden="true"></i>
                @foreach ($needs as $n => [$name, $icon, $to, $why])<button type="button" data-to="{{ $to }}" data-why="{{ $why }}" aria-pressed="{{ $n ? 'false' : 'true' }}"><x-hi :n="$icon"/>{{ $name }}</button>@endforeach
            </div>
            <p class="pk-why" role="status"><span>{{ $needs[0][3] }}</span></p>
        </div>

        <div class="pk-cards">
            @foreach ($packages as $key => $pack)
                @php $top = $pack['popular'] ?? false; @endphp
                <div @class(['pk-card-w', 'top' => $top]) data-r="rise" style="--i:{{ $loop->index * 2 }}">
                    <article @class(['pk-card', 'pick' => $loop->first]) id="{{ $key }}" data-offer="{{ $key }}">
                        @if ($top)<p class="pk-pop">{!! $star !!}Most Popular</p>@endif
                        <span class="pk-disc"><x-hi :n="$pack['icon']"/></span>
                        <h3><a href="{{ route('package', $key) }}">{{ $pack['name'] }}</a></h3>
                        <p class="pk-for">{{ $pack['for'] }}</p>
                        <p class="pk-price">@isset($prices[$key])<small>From</small><b>${{ number_format($prices[$key]) }}</b><small>starting price / project</small>@else<small>Your price</small><b class="ask">Custom Quote</b><small>fixed before we start</small>@endisset</p>
                        <ul>@foreach ($pack['points'] as $point)<li style="--n:{{ $loop->index }}"><x-hi n="tick"/>{{ $point }}</li>@endforeach</ul>
                        <p class="pk-time"><span><x-hi n="clock"/>Timeline: {{ $pack['time'] }}</span></p>
                        @if ($social['whatsapp'])
                            <a class="pk-btn talk" href="{{ App\Support\Social::chat($social, App\Support\Social::message($social, ['package', $key, $pack['name']])) }}" data-talk="{{ route('chat', ['package' => $key]) }}" target="_blank" rel="noopener">Discuss This Package<span class="sr">: {{ $pack['name'] }}</span></a>
                        @else
                            <a class="pk-btn talk" href="{{ $start($key) }}">Discuss This Package<span class="sr">: {{ $pack['name'] }}</span></a>
                        @endif
                        <a class="pk-btn buy" href="{{ $start($key) }}">Buy / Start<span class="sr">: {{ $pack['name'] }}</span> <x-hi n="arrow"/></a>
                        <a class="pk-more" href="{{ route('package', $key) }}">View Details<span class="sr">: {{ $pack['name'] }}</span> <x-hi n="arrow"/></a>
                    </article>
                </div>
            @endforeach
        </div>

        {{-- ── All services ── --}}
        <div class="pk-all" id="all-services" data-r="up">
            <span class="glint g1" aria-hidden="true"></span><span class="glint g2" aria-hidden="true"></span>
            <header class="pk-head small"><p class="pk-eye">All Services</p><h2>Everything I Build, As <em>One System.</em></h2><p>From a single website to a full platform, every service is designed to work together.</p></header>
            <div class="pk-eight">
                @foreach (config('packages.services') as [$name, $icon, $text, $to])
                    <a class="pk-ser" href="{{ Packages::url($to) }}" data-r="flip" style="--i:{{ $loop->index % 4 * 1.2 }}"><span class="pk-ico"><x-hi :n="$icon"/></span><span><b>{{ $name }}</b><small>{{ $text }}</small><em>Explore<span class="sr"> {{ $name }}</span> <x-hi n="arrow"/></em></span></a>
                @endforeach
            </div>
        </div>

        <div class="pk-two">
            {{-- ── Add-ons ── --}}
            <div class="pk-add" id="add-ons">
                <header data-r="up"><h2>Add-Ons <em>As Needed.</em></h2><p class="pk-eye">Add-On Services</p><p>Enhance your system or get focused help, without a full rebuild.</p></header>
                <div class="pk-four">
                    @foreach ($addons as $key => $addon)
                        <a class="pk-ser" href="{{ $start($key) }}" id="{{ $key }}" data-offer="{{ $key }}" data-r="flip" style="--i:{{ $loop->index }}"><span class="pk-ico bare"><x-hi :n="$addon['icon']"/></span><span><b>{{ $addon['name'] }}</b><small>{{ $addon['text'] }}</small><em>@isset($prices[$key])From ${{ number_format($prices[$key]) }}@else On quote @endisset<i>Add <x-hi n="arrow"/></i></em></span></a>
                    @endforeach
                </div>
            </div>

            {{-- ── Compare ── --}}
            <div class="pk-cmp" data-r="up" style="--i:2">
                <h2 id="cmp-t">Compare Packages at a Glance</h2>
                <p>A quick way to choose the right fit.</p>
                <div class="scroll" tabindex="0" role="region" aria-labelledby="cmp-t"><table>
                    <thead><tr><td></td><th scope="col">Launch Website</th><th scope="col" class="mid"><span>Business System</span></th><th scope="col">SaaS and CRM</th></tr></thead>
                    <tbody>
                        @foreach (config('packages.compare') as $row => $cells)
                            <tr><th scope="row"><x-hi n="test"/>{{ $row }}</th>@foreach ($cells as $cell)<td @class(['mid' => $loop->index === 1])>@if ($cell === true)<x-hi n="tick"/><span class="sr">Yes</span>@elseif ($cell === false)<span aria-hidden="true">–</span><span class="sr">No</span>@else{{ $cell }}@endif</td>@endforeach</tr>
                        @endforeach
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ QUESTIONS, STEPS, REVIEW ═════════ --}}
<section class="pk-low" data-live>
    <div class="pk-wrap pk-trio">
        <div class="pk-faq" id="faq" data-r="up">
            <h2>Questions? <em>Answered.</em></h2>
            <div class="list">
                @foreach ($faqs as $n => [$q, $a])
                    <div class="pk-qa"><h3><button type="button" aria-expanded="false" aria-controls="pq-{{ $n }}">{{ $q }}<i aria-hidden="true"></i></button></h3><div class="ans" id="pq-{{ $n }}"><div><p>{{ $a }}</p></div></div></div>
                @endforeach
            </div>
        </div>

        <div class="pk-how" data-track>
            <header data-r="up"><p class="pk-eye">How It Works</p><h2>From Idea to <em>Live System.</em></h2></header>
            <ol><span class="rail" data-bar aria-hidden="true"></span>
                @foreach (config('packages.steps') as [$name, $icon, $text])
                    <li data-at="{{ $loop->index * .24 }}" ><i class="no">{{ $loop->iteration }}</i><span class="dsc"><x-hi :n="$icon"/></span><b>{{ $name }}</b><small>{{ $text }}</small></li>
                @endforeach
            </ol>
        </div>

        @include('layouts.partials.pack-say')
    </div>

    {{-- ── Not sure? ── --}}
    <div class="pk-wrap"><div class="pk-end" data-r="up">
        <svg class="rays" viewBox="0 0 950 82" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M0 30C90 66 150 78 260 82M0 0C150 60 240 80 420 82M620 82C760 76 860 40 950 0M560 82C740 80 860 60 950 24"/><path class="run two" pathLength="100" d="M600 82C750 78 860 50 950 12"/></svg>
        <div><h2>Not sure which package fits? <em>Let’s Discuss.</em></h2><p>Tell me about your project and I’ll recommend the right scope and price. No pressure, just clarity.</p></div>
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
