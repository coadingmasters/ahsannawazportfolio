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
                'url' => route('packages').'#'.$key,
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
    <svg class="pk-ribbon" viewBox="0 0 700 260" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="pk-r" x1="0" y1="1" x2="1" y2="0"><stop stop-color="#fbe6cf" stop-opacity="0"/><stop offset=".45" stop-color="#d98a86" stop-opacity=".55"/><stop offset="1" stop-color="#6b0f2b" stop-opacity=".85"/></linearGradient></defs><path d="M0 250C230 250 420 190 700 10V120C520 210 260 262 0 260Z" fill="url(#pk-r)"/>@foreach ([20, 42, 64, 86, 108] as $y)<path d="M60 254C290 {{ 246 - $y / 8 }} 470 {{ 175 + $y / 3 }} 700 {{ $y }}" fill="none" stroke="#ecc48a" stroke-opacity=".7"/>@endforeach</svg>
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

        <div class="hx-stage">
            <svg class="pk-orbit" viewBox="0 0 1100 420" fill="none" aria-hidden="true"><ellipse cx="550" cy="210" rx="540" ry="150" transform="rotate(-9 550 210)" stroke="url(#g-gold)" stroke-width="2"/><ellipse class="run" pathLength="100" cx="550" cy="210" rx="540" ry="150" transform="rotate(-9 550 210)" stroke="#fff4d6" stroke-width="4"/></svg>
            <div class="hx-me" data-m="-6">@include('layouts.partials.hero-me', ['plate' => false])</div>

            <div class="pk-site" data-m="12" aria-hidden="true"><div class="pk-pane" style="--i:2">
                <p class="bar"><i></i><i></i><i></i></p>
                <div class="top"><b>Business Website</b><u></u><u></u><span></span></div>
                <div class="cols">@foreach ([1, 2, 3] as $n)<p><i></i><u></u><u></u></p>@endforeach</div>
            </div></div>

            <div class="pk-dash" data-m="8" aria-hidden="true"><div class="pk-pane" style="--i:0">
                <p class="bar"><i></i><i></i><i></i></p>
                <aside>@foreach (['house', 'people', 'grid', 'chat', 'card', 'gear'] as $n => $icon)<x-hi :n="$icon" :class="$n ? '' : 'on'"/>@endforeach</aside>
                <div class="room">
                    <p class="name"><b>Laravel CRM Dashboard</b><i class="sw"></i></p>
                    <div class="three">
                        @foreach ([['Leads', 'M0 16C10 14 14 5 24 9S40 14 60 3'], ['Meetings', 'M0 12C12 3 20 16 32 10S48 3 60 7'], ['Won Deals', 'M0 17C14 16 20 9 32 11S50 5 60 2']] as [$t, $d])
                            <p><small>{{ $t }}</small><svg viewBox="0 0 60 20" preserveAspectRatio="none"><path pathLength="100" d="{{ $d }}"/></svg></p>
                        @endforeach
                    </div>
                    <div class="wide"><small>Pipeline</small><svg viewBox="0 0 240 80" preserveAspectRatio="none"><path class="a" d="M0 60 24 44 44 54 70 30 92 46 118 24 140 42 166 30 190 40 214 14 240 26V80H0z"/><path class="l" pathLength="100" d="M0 60 24 44 44 54 70 30 92 46 118 24 140 42 166 30 190 40 214 14 240 26"/><path class="l two" pathLength="100" d="M0 68 30 58 60 64 92 50 120 56 150 44 184 54 210 38 240 44"/></svg></div>
                    <div class="side"><small>Subscriptions</small><svg viewBox="0 0 100 80" preserveAspectRatio="none"><path class="l" pathLength="100" d="M0 62 18 48 34 56 52 34 70 42 100 12"/><path class="l two" pathLength="100" d="M0 70 24 62 48 66 72 50 100 46"/></svg></div>
                    <div class="wide cols"><small>Reports</small><p>@foreach ([34, 52, 44, 66, 58, 84, 74, 96, 70, 82] as $h)<i style="--h:{{ $h }}%;--n:{{ $loop->index }}"></i>@endforeach</p></div>
                    <div class="side rows"><small>Follow-Ups</small>@foreach ([80, 62, 74, 48] as $w)<u style="--w:{{ $w }}%"></u>@endforeach</div>
                </div>
            </div></div>

            <div class="pk-saas" data-m="18" aria-hidden="true"><div class="pk-pane" style="--i:3">
                <p class="name"><b>SaaS Platform</b><i></i></p>
                <div class="two"><p><x-hi n="people"/><small>Workspaces</small></p><p><x-hi n="card"/><small>Plans</small></p></div>
                <div class="low"><p>@foreach (['Launches', 'Revenue', 'Usage'] as $t)<small><i></i>{{ $t }}</small>@endforeach</p><svg viewBox="0 0 100 60" preserveAspectRatio="none"><path pathLength="100" d="M0 50 16 36 30 44 48 22 64 32 80 14 100 20"/></svg></div>
            </div></div>

            @foreach ([['k1', 'cube', 'Custom Systems', 'Web, SaaS, CRM', 16], ['k2', 'stripe', 'Stripe Payment', 'Payment successful', 24], ['k3', 'mail', 'Email System', 'Delivered', 14], ['k4', 'bars', 'Automated Systems', 'Built to grow', 20]] as $n => [$at, $icon, $t, $s, $m])
                <div class="hx-chip pk-{{ $at }}" style="--i:{{ $n * 2 }}" data-m="{{ $m }}" aria-hidden="true"><div>@if ($icon === 'stripe')<em>S</em>@else<x-hi :n="$icon"/>@endif<span><b>{{ $t }}</b><small>{{ $s }}</small></span>@if ($icon === 'stripe')<x-hi n="tick" class="ok"/>@endif</div></div>
            @endforeach
            <div class="pk-ball b1" data-m="26" aria-hidden="true"><img class="float f3" src="{{ $art('ball-burg') }}" alt="" width="260" height="260"></div>
            <div class="pk-ball b2" data-m="18" aria-hidden="true"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="pk-ball b3" data-m="30" aria-hidden="true"><img class="float f3" src="{{ $art('ball-pearl') }}" alt="" width="260" height="260"></div>
        </div>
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
                        <h3>{{ $pack['name'] }}</h3>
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
                    <a class="pk-ser" href="{{ Str::startsWith($to, '#') ? $to : route('services').'#'.$to }}" data-r="flip" style="--i:{{ $loop->index % 4 * 1.2 }}"><span class="pk-ico"><x-hi :n="$icon"/></span><span><b>{{ $name }}</b><small>{{ $text }}</small><em>Explore <x-hi n="arrow"/></em></span></a>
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

        <aside class="pk-say" data-r="up" style="--i:2">
            <svg class="arcs" viewBox="0 0 120 170" fill="none" aria-hidden="true"><path d="M10 170V60a50 50 0 0 1 100 0v110M26 170V64a36 36 0 0 1 72 0v106M42 170V70a22 22 0 0 1 44 0v100" stroke="url(#g-gold)" stroke-width="1.200"/></svg>
            <span class="quo" aria-hidden="true">“</span>
            @if ($review)
                <p class="stars" role="img" aria-label="{{ $review->rating }} out of 5 stars">@foreach (range(1, 5) as $n)<svg @class(['off' => $n > $review->rating]) viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 3 6.500 7 .8-5.200 4.800 1.400 7L12 17.600 5.800 21.100l1.400-7L2 9.300l7-.8z"/></svg>@endforeach</p>
                <blockquote>{{ Str::limit($review->quote, 190, '…', true) }}</blockquote>
                <div class="who">@if ($review->avatar_url)<img src="{{ $review->avatar_url }}" alt="{{ $review->name }}" width="96" height="96" loading="lazy" decoding="async">@else<span>{{ $review->initials }}</span>@endif<p><b>{{ $review->name }}</b>@if ($review->by)<small>{{ $review->by }}</small>@endif</p></div>
                <a href="{{ $review->link }}" target="_blank" rel="noopener nofollow">Read it on {{ $review->from[0] }} <x-hi n="arrow"/></a>
            @else
                <blockquote>Your project can be the next one here. Until then, let the finished work speak.</blockquote>
                <div class="who"><img src="{{ asset('images/brand/ai-mark-96.webp') }}" alt="" width="96" height="96" loading="lazy" decoding="async" class="logo"><p><b>Real Projects</b><small>With the problem and the solution of each one</small></p></div>
                <a href="{{ route('projects') }}">See the Case Studies <x-hi n="arrow"/></a>
            @endif
            <img class="ball float f3" src="{{ $art('ball-burg') }}" alt="" width="260" height="260" loading="lazy" decoding="async">
        </aside>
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
