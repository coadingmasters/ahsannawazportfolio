@php
    use App\Support\Cost;

    extract(App\Support\Draw::kit());
    $social = App\Support\Social::all();
    $kinds = Cost::kinds();
    $parts = Cost::parts();
    $usd = fn (int $n) => '$'.number_format($n);
    // The page starts with the usual CRM, or with the plan of a shared link.
    $usual = fn (string $kind) => Cost::read($kind.'.'.implode('.', $kinds[$kind]['in']));
    $asked = is_string($want = request()->query('kind')) && isset($kinds[$want]) ? $want : 'crm';
    $plan = Cost::read(request()->query('plan')) ?? $usual($asked);
    $kind = $kinds[$plan['kind']];
    $from = collect($kinds)->map(fn ($k, $key) => $usual($key));
    $art3 = ['website' => 'globe', 'crm' => 'people', 'saas' => 'rocket', 'fix' => 'tool'];
    $faqs = [
        ['How exact is this price?', 'It is a rough price. The tool adds up the parts you tick and shows a range, because small details change the work. After a free call you get the exact price in writing, before any work starts.'],
        ['How much does a custom CRM cost?', "With a sales pipeline, team roles, reports, payments and emails, a custom CRM starts at {$usd($from['crm']['sum'])} with me and takes ".Cost::weeks($from['crm']['weeks']).". The smallest first version starts at {$usd($kinds['crm']['start'])}. There is no monthly price per user."],
        ['How much does it cost to build a SaaS product?', "A first SaaS version with accounts, plans, billing and an admin panel starts at {$usd($from['saas']['sum'])} and takes ".Cost::weeks($from['saas']['weeks']).'. Every part you leave for later makes the start smaller.'],
        ['Do I have to give my email to see the price?', 'No. The price is on the page at once and nothing is sent. Only when you book a call or write to me, your plan comes along, so you do not have to explain everything twice.'],
        ['What is not in the price?', 'Your domain, your hosting, and fees of other services such as Stripe or an email service. You pay those directly, and I tell you before we start which ones you need.'],
        ['What if my budget is smaller?', 'Type it in the budget part of this page. The tool shows what fits into a first version and what can wait. A small system that is used every day is better than a big one that never gets finished.'],
        ['What if a part is missing in the list?', 'Write it into the note of the call or into your message. The list has the parts people need most often, not everything that can be built.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'Cost Calculator',
        'titleFull' => 'Software Cost Calculator: CRM, SaaS, Web | Ahsan Nawaz',
        'description' => 'Tick what your CRM, SaaS or website needs and see the price and weeks at once, with no email. Fit it to your budget and compare it with monthly tools.',
        'keywords' => 'software cost calculator, custom CRM cost, SaaS development cost calculator, web app cost calculator, website cost estimator',
        'themeColor' => '#fdf4ea',
        'faqs' => $faqs,
        'schema' => [[
            '@type' => 'WebApplication',
            '@id' => route('cost').'#tool',
            'name' => 'Software Cost Calculator',
            'url' => route('cost'),
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Any',
            'browserRequirements' => 'Requires JavaScript',
            'description' => 'Shows a rough price and time frame for a website, a custom CRM, a SaaS product or the repair of a Laravel system.',
            'offers' => ['@type' => 'Offer', 'price' => 0, 'priceCurrency' => 'USD'],
            'provider' => ['@id' => url('/').'#person'],
        ]],
    ])
    @include('layouts.partials.premium-head')
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin-italic.woff2') }}">
    @styles('cost')
</head>
<body class="home pk cc">
@include('layouts.partials.header')

<main id="main-content">

{{-- ═════════ THE TOOL ═════════ --}}
<section class="cc-top" id="top" data-live data-cost data-book="{{ route('book') }}" data-write="{{ route('contact') }}" data-chat="{{ $social['whatsapp'] ? route('chat') : '' }}" data-wa="{{ $social['whatsapp'] }}" data-say="{{ $social['whatsapp_message'] }}">
    @include('layouts.partials.hero-back')
    <div class="cc-in">
        <header class="cc-head">
            <p class="pk-eye in" style="--i:0">Software Cost Calculator</p>
            <h1><span class="ln"><span style="--i:1">What Would</span></span> <span class="ln"><span style="--i:2"><em>My System Cost?{!! $swoosh !!}</em></span></span></h1>
            <p class="cc-lead in" style="--i:3">Tick what you need. The price is here at once, and nobody asks for your email.</p>
        </header>

        <div class="cc-kinds in" style="--i:4" role="group" aria-label="What do you need?">
            @foreach ($kinds as $key => $k)
                <button type="button" data-kind="{{ $key }}" aria-pressed="{{ $key === $plan['kind'] ? 'true' : 'false' }}"><img src="{{ $solid($art3[$key]) }}" alt="" width="200" height="200" decoding="async"><span><b>{{ $k['name'] }}</b><small>From {{ $usd($from[$key]['sum']) }}</small></span></button>
            @endforeach
        </div>

        <div class="cc-tool">
            <div class="cc-pick">
                <div class="cc-bar"><h2 data-title>{{ $kind['title'] }}</h2><button type="button" class="cc-link" data-usual>Usual choice</button><button type="button" class="cc-link" data-none>Clear</button></div>
                <div class="cc-base"><i aria-hidden="true"><x-hi n="tick"/></i><p><b data-base>{{ $kind['base'][0] }}</b><small data-base-text>{{ $kind['base'][1] }}</small></p><span data-start>{{ $usd($kind['start']) }}</span></div>
                <ul class="cc-parts" data-parts>
                    @foreach ($kind['parts'] as $key)
                        @php $part = $parts[$key]; $on = isset($plan['now'][$key]); @endphp
                        <li data-part="{{ $key }}" @class(['on' => $on, 'later' => isset($plan['later'][$key])])>
                            <label><input type="checkbox" @checked($on)><i aria-hidden="true"><x-hi n="tick"/></i><span><b>{{ $part['name'] }}</b><small>{{ $part['text'] }}</small></span><em>{{ $usd($part['price']) }}</em></label>
                        </li>
                    @endforeach
                </ul>
                <noscript><p class="cc-off">Please turn on JavaScript to tick the parts, or <a href="{{ route('contact') }}">write to me</a>. All prices are listed below.</p></noscript>
            </div>

            <aside class="cc-side" aria-label="Your plan">
                <div class="cc-slip">
                    <p class="cc-slip-t"><b>Your Plan</b><span data-count></span></p>
                    <ul class="cc-lines" data-lines data-lenis-prevent>
                        <li><span>{{ $kind['base'][0] }}</span><b>{{ $usd($kind['start']) }}</b></li>
                        @foreach ($plan['now'] as $key => $n)<li><span>{{ $parts[$key]['name'] }}{{ $n > 1 ? " x{$n}" : '' }}</span><b>{{ $usd($n * $parts[$key]['price']) }}</b></li>@endforeach
                    </ul>
                    <p class="cc-late" data-late hidden></p>
                    <div class="cc-sum" aria-live="polite" aria-atomic="true"><small>Rough price</small><p><b data-low>{{ $usd($plan['range'][0]) }}</b> <span>to <b data-high>{{ $usd($plan['range'][1]) }}</b></span></p><p class="wk"><x-hi n="clock"/><span data-weeks>{{ Cost::weeks($plan['weeks']) }}</span></p></div>
                    <div class="cc-go">
                        <a class="pk-btn burg" data-to="book" href="{{ route('book', ['plan' => $plan['code']]) }}">Talk About This Plan <x-hi n="arrow"/></a>
                        <p>@if ($social['whatsapp'])<a data-to="chat" href="{{ route('chat', ['plan' => $plan['code']]) }}" target="_blank" rel="noopener nofollow"><x-soc n="whatsapp"/>WhatsApp</a>@endif<a data-to="write" href="{{ route('contact', ['plan' => $plan['code']]) }}#contact"><x-hi n="mail"/>Message</a><button type="button" data-copy><x-hi n="copy"/><span>Copy Link</span></button></p>
                    </div>
                    <small class="cc-note">Your plan comes along, so you do not explain it twice. The exact price comes in writing before any work starts.</small>
                </div>
            </aside>
        </div>
    </div>
    <a class="cc-strip" href="#plan" data-strip hidden><span data-strip-t>{{ $kind['name'] }}</span><b data-strip-p>{{ $usd($plan['range'][0]) }} to {{ $usd($plan['range'][1]) }}</b><i>My plan <x-hi n="right"/></i></a>
</section>

{{-- ═════════ FIT MY BUDGET ═════════ --}}
<section class="po po-dark cc-fit" id="budget" data-live>
    <svg class="po-lines" viewBox="0 0 1400 700" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M-20 520C260 240 520 640 800 380S1240 60 1420 200"/><path class="run" pathLength="100" d="M-20 520C260 240 520 640 800 380S1240 60 1420 200"/></svg>
    <div class="pk-wrap">
        <header data-r="up"><p class="pk-eye">Fit My Budget</p><h2>What Can I Spend? <em>What Comes First?</em></h2>
            <p>Type your budget. The most important parts go into the first version, the rest waits. You can add it when the system earns its money.</p>
            <div class="cc-money"><label for="cc-budget">My budget in US dollars</label><span><i>$</i><input id="cc-budget" type="text" inputmode="numeric" autocomplete="off" value="3,000" maxlength="8"></span><input type="range" min="300" max="15000" step="100" value="3000" aria-label="My budget in US dollars" data-slide></div>
        </header>
        <div class="cc-two" data-r="up" style="--i:2">
            <p class="cc-word" data-word aria-live="polite">Loading your plan</p>
            <div><h3>First version <b data-now-sum></b></h3><ul data-first></ul></div>
            <div class="wait"><h3>Later <b data-later-sum></b></h3><ul data-wait></ul></div>
            <button type="button" class="pk-btn gold" data-use>Use This Plan <x-hi n="arrow"/></button>
        </div>
    </div>
</section>

{{-- ═════════ RENT A TOOL OR OWN A SYSTEM ═════════ --}}
<section class="po cc-own" id="compare" data-live data-own>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Compare</p><h2>Rent a Tool or <em>Own a System?{!! $swoosh !!}</em></h2><p>Tools such as HubSpot or Salesforce cost money every month, for every person. Take the numbers from your last invoice, or see the <a href="{{ route('hubspot') }}">cost of HubSpot next to a custom CRM</a>.</p></header>
        <div class="cc-vs" data-r="up" style="--i:2">
            <div class="cc-ask">
                <div><label for="cc-people">People who use it</label><input id="cc-people" type="number" inputmode="numeric" min="1" max="500" value="5"></div>
                <div><label for="cc-fee">Price per person and month, $</label><input id="cc-fee" type="number" inputmode="decimal" min="0" max="1000" value="50"></div>
                <div><label for="cc-run">Server and emails of your own system, $ per month</label><input id="cc-run" type="number" inputmode="decimal" min="0" max="5000" value="30"></div>
                <div class="yr" role="group" aria-label="How long">@foreach ([1 => '1 year', 3 => '3 years', 5 => '5 years'] as $y => $t)<button type="button" data-years="{{ $y }}" aria-pressed="{{ $y === 3 ? 'true' : 'false' }}">{{ $t }}</button>@endforeach</div>
            </div>
            <div class="cc-bars">
                <div class="rent"><p>Rented tool <b data-rent></b></p><span><i data-rent-bar></i></span></div>
                <div class="own"><p>Your own system <b data-mine></b></p><span><i data-mine-bar></i></span></div>
                <p class="cc-truth" data-truth aria-live="polite"></p>
                <small>Your own system is counted with the lower price of your plan above. New wishes later are not in it.</small>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ ALL PRICES ═════════ --}}
<section class="po cc-list" id="prices" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Price List</p><h2>What Each Part <em>Costs{!! $swoosh !!}</em></h2><p>The same prices the tool uses. Nothing is hidden.</p></header>
        <div class="cc-all" data-r="up" style="--i:2">
            @foreach ($kinds as $key => $k)
                <details @if ($key === 'crm') open @endif>
                    <summary><b>{{ $k['title'] }}</b><span>From {{ $usd($from[$key]['sum']) }}, {{ Cost::weeks($from[$key]['weeks']) }}</span><i aria-hidden="true"><x-hi n="right"/></i></summary>
                    <dl>
                        <div class="base"><dt>{{ $k['base'][0] }}<small>{{ $k['base'][1] }}</small></dt><dd>{{ $usd($k['start']) }}</dd></div>
                        @foreach ($k['parts'] as $p)<div><dt>{{ $parts[$p]['name'] }}<small>{{ $parts[$p]['text'] }}</small></dt><dd>{{ $usd($parts[$p]['price']) }}</dd></div>@endforeach
                    </dl>
                    <p><a class="cc-more" href="{{ App\Support\Packages::url($k['package'] === 'fix-my-laravel' ? 'fix-and-rescue-laravel' : $k['package']) }}">{{ $key === 'fix' ? 'How a repair works' : 'What the package includes' }} <x-hi n="arrow"/></a></p>
                </details>
            @endforeach
        </div>
    </div>
</section>

@include('layouts.partials.free-call')

@include('layouts.partials.faqs', ['askA' => 'About', 'askB' => 'the Price'])
</main>

<dialog class="cc-see" data-see aria-label="Real screen"><form method="dialog"><button aria-label="Close">&times;</button></form><img alt="" width="1200" height="675"><p></p></dialog>
<template id="cc-part"><li><label><input type="checkbox"><i aria-hidden="true"><x-hi n="tick"/></i><span><b></b><small></small></span><em></em></label></li></template>
<script type="application/json" id="cc-data">{!! json_encode(Cost::data() + ['screens' => collect(config('screens'))->map(fn ($s) => [$s[0], $s[1]]), 'images' => asset('images/screens'), 'plan' => $plan['code']], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES) !!}</script>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/cost.js')
</body>
</html>
