@php
    use App\Support\Rent;

    extract(App\Support\Draw::kit());
    $social = App\Support\Social::all();
    $c = config('hubspot');
    $start = $c['start'];
    $usd = fn (int $n) => '$'.number_format($n);
    $day = Illuminate\Support\Carbon::parse($c['checked']);
    $sizes = collect($c['own'])->map(fn ($own, $key) => Rent::own($key));
    $usual = $sizes['usual']['sum'];
    $mine3 = Rent::mine($usual, 36);
    $hub3 = fn (string $plan, int $team) => Rent::hubspot('sales', $plan, $team, 36);
    // From how many people on is the usual own CRM cheaper over three years?
    $from = fn (string $plan) => collect(range(1, 200))->first(fn ($team) => $hub3($plan, $team) > $mine3);
    $even = Rent::even('sales', 'pro', $start['team'], $usual);
    $now = ['hub' => $hub3('pro', $start['team']), 'own' => $mine3];
    $faqs = [
        ['Is a custom CRM cheaper than HubSpot?', "It depends on the plan and the team. With HubSpot Sales Hub Professional, my usual custom CRM is cheaper over three years from about {$from('pro')} people on. With Sales Hub Starter it takes about {$from('starter')} people. For a very small team HubSpot is normally cheaper."],
        ['How much does HubSpot cost per user?', "On {$day->format('F j, Y')} the normal prices of Sales Hub are \$20 per seat and month for Starter, from \$90 for Professional and \$150 for Enterprise. Professional also needs a one-time onboarding for \$1,500, Enterprise for \$3,500. New customers can get Starter cheaper for a limited time."],
        ['How much does a custom CRM cost?', "With me, a usual CRM with a sales pipeline, team roles, reports, payments and emails costs up to {$usd($usual)}. This page counts that higher end. There is no price per user, but you pay for a server and for changes later."],
        ['Does HubSpot have a free CRM?', 'Yes. HubSpot says its free tools are for up to 2 users and 1,000 contacts. If that is enough for you, start there. You do not need a custom CRM yet.'],
        ['Can I move my data from HubSpot to my own CRM?', 'Contacts, companies and deals can be exported from HubSpot as files, and I import them into the new system. Automations and reports do not move by themselves, they are built again.'],
        ['What does this calculator leave out?', 'Taxes, discounts, HubSpot credits, extra marketing contacts and the time your team needs to learn a new tool. It also does not count bigger wishes for your own CRM later. Ask HubSpot for a written offer before you decide.'],
        ['Is this page from HubSpot?', 'No. I am Ahsan Nawaz, a Laravel developer who builds custom CRM systems. I am not a partner of HubSpot. HubSpot is a trademark of HubSpot, Inc.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'HubSpot vs Custom CRM',
        'titleFull' => 'HubSpot vs Custom CRM: Cost Calculator | Ahsan Nawaz',
        'description' => 'Enter your team size and see what HubSpot costs over 1, 3 or 5 years next to your own custom CRM, with the month where owning gets cheaper. No email needed.',
        'keywords' => 'HubSpot vs custom CRM, HubSpot cost calculator, custom CRM cost, HubSpot alternative, build or buy a CRM',
        'themeColor' => '#fdf4ea',
        'crumbs' => [['Cost Calculator', route('cost')]],
        'faqs' => $faqs,
        'schema' => [[
            '@type' => 'WebApplication',
            '@id' => route('hubspot').'#tool',
            'name' => 'HubSpot vs Custom CRM Cost Calculator',
            'url' => route('hubspot'),
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Any',
            'browserRequirements' => 'Requires JavaScript',
            'description' => 'Compares the cost of HubSpot over time with the cost of an own custom CRM, for a team of any size.',
            'offers' => ['@type' => 'Offer', 'price' => 0, 'priceCurrency' => 'USD'],
            'provider' => ['@id' => url('/').'#person'],
            'citation' => array_column($c['sources'], 1),
        ]],
    ])
    @include('layouts.partials.premium-head')
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin-italic.woff2') }}">
    @styles('hubspot')
</head>
<body class="home pk cc">
@include('layouts.partials.header')

<main id="main-content">

{{-- ═════════ THE TOOL ═════════ --}}
<section class="cc-top hv-top" id="top" data-live data-rent data-book="{{ route('book') }}" data-write="{{ route('contact') }}">
    @include('layouts.partials.hero-back')
    <div class="cc-in">
        <header class="cc-head">
            <p class="pk-eye in" style="--i:0">CRM Cost Calculator</p>
            <h1><span class="ln"><span style="--i:1">HubSpot vs Custom CRM:</span></span> <span class="ln"><span style="--i:2"><em>What Is Cheaper?{!! $swoosh !!}</em></span></span></h1>
            <p class="cc-lead in" style="--i:3">Enter your team. See what both cost over the years, and when your own system pays off.</p>
        </header>

        <div class="hv-tool in" style="--i:4">
            <form class="hv-ask" data-ask onsubmit="return false">
                <div class="hv-team">
                    <label for="hv-team">People in your team</label>
                    <span><input id="hv-team" type="number" inputmode="numeric" min="1" max="{{ $c['most'] }}" value="{{ $start['team'] }}"><input type="range" min="1" max="50" value="{{ $start['team'] }}" aria-label="People in your team" data-slide></span>
                </div>
                <fieldset class="hv-two"><legend>What do you use HubSpot for?</legend>
                    @foreach ($c['products'] as $key => $p)<label><input type="radio" name="product" value="{{ $key }}" @checked($key === $start['product'])><span>{{ $p['name'] }}</span></label>@endforeach
                </fieldset>
                <fieldset class="hv-pick"><legend>HubSpot plan</legend>
                    @foreach ($c['plans'] as $key => $name)<label><input type="radio" name="plan" value="{{ $key }}" @checked($key === $start['plan'])><span><b>{{ $name }}</b><em data-price="{{ $key }}">${{ $c['products']['sales']['plans'][$key]['seat'] }} per person</em><small data-text="{{ $key }}">{{ $c['products']['sales']['plans'][$key]['text'] }}</small></span></label>@endforeach
                </fieldset>
                <fieldset class="hv-pick own"><legend>Your own CRM</legend>
                    @foreach ($c['own'] as $key => [$name, $text])<label><input type="radio" name="own" value="{{ $key }}" @checked($key === $start['own'])><span><b>{{ $name }}</b><em>Up to {{ $usd($sizes[$key]['sum']) }}</em><small>{{ $text }}</small></span></label>@endforeach
                </fieldset>
                <details class="hv-more"><summary>Server and updates of your own CRM <x-hi n="right"/></summary>
                    <div class="cc-ask">
                        <div><label for="hv-server">Server and emails, $ per month</label><input id="hv-server" type="number" inputmode="decimal" min="0" max="5000" value="{{ $c['server'] }}"></div>
                        <div><label for="hv-care">Updates and small changes, % of the price per year</label><input id="hv-care" type="number" inputmode="decimal" min="0" max="100" value="{{ $c['care'] }}"></div>
                    </div>
                </details>
            </form>

            <div class="hv-out">
                <div class="yr" role="group" aria-label="How long">@foreach ([1 => '1 year', 3 => '3 years', 5 => '5 years'] as $y => $t)<button type="button" data-years="{{ $y }}" aria-pressed="{{ $y === $start['years'] ? 'true' : 'false' }}">{{ $t }}</button>@endforeach</div>
                <p class="hv-word" data-word aria-live="polite">After 3 years your own CRM costs {{ $usd($now['hub'] - $now['own']) }} less.</p>
                <dl class="hv-sums">
                    <div class="hub"><dt><i></i>HubSpot</dt><dd data-hub>{{ $usd($now['hub']) }}</dd></div>
                    <div class="own"><dt><i></i>Your own CRM</dt><dd data-mine>{{ $usd($now['own']) }}</dd></div>
                </dl>
                <figure class="hv-chart" data-chart tabindex="0" role="img" aria-label="Total cost of HubSpot and of your own CRM, month by month">
                    <svg viewBox="0 0 560 270" aria-hidden="true"></svg>
                    <div class="hv-tip" hidden></div>
                </figure>
                <p class="hv-even" data-even>{{ $even ? "Your own CRM is cheaper from month {$even} on." : '' }}</p>
                <div class="hv-go">
                    <a class="pk-btn burg" href="{{ route('book', ['plan' => $sizes['usual']['code']]) }}" data-to="book">Talk About My CRM <x-hi n="arrow"/></a>
                    <button type="button" class="cc-link" data-copy>Copy link to this result</button>
                </div>
                <small class="cc-note">Nothing is sent and nobody asks for your email. My price is counted at its higher end, HubSpot at the lowest price it shows.</small>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ BE HONEST ═════════ --}}
<section class="po po-dark hv-say" id="which" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Before You Decide</p><h2>Cheaper Is Not <em>Always Better{!! $swoosh !!}</em></h2></header>
        <div class="hv-sides">
            <div data-r="left"><h3>Stay with HubSpot when</h3><ul>
                @foreach (['You are one or two people. The free tools may be enough.', 'You need it today. HubSpot is there at once, an own system takes weeks.', 'You use many of its ready connections to other tools.', 'Nobody in your company wants to decide how the system should work.'] as $line)<li><x-hi n="tick"/>{{ $line }}</li>@endforeach
            </ul></div>
            <div class="own" data-r="right"><h3>Build your own CRM when</h3><ul>
                @foreach (['Your team grows and you pay for every new person.', 'You pay for a high plan, but use only a few parts of it.', 'Your way of working does not fit, and people keep a second list in Excel.', 'You want your data on your own server, and the code in your hands.'] as $line)<li><x-hi n="tick"/>{{ $line }}</li>@endforeach
            </ul></div>
        </div>
    </div>
</section>

{{-- ═════════ BY TEAM SIZE ═════════ --}}
<section class="po cc-own" id="team-size" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Three Years</p><h2>HubSpot Cost <em>by Team Size{!! $swoosh !!}</em></h2><p>Sales Hub with the setup fee, next to my usual custom CRM for {{ $usd($usual) }} with server and updates. The lower price of each pair is not always mine.</p></header>
        <div class="hv-table" data-r="up" style="--i:2" tabindex="0" role="region" aria-label="HubSpot cost by team size">
            <table>
                <thead><tr><th scope="col">Team</th>@foreach ($c['plans'] as $name)<th scope="col">HubSpot {{ $name }}</th>@endforeach<th scope="col">Own CRM</th></tr></thead>
                <tbody>
                    @foreach ([2, 5, 10, 15, 25, 50] as $team)
                        <tr><th scope="row">{{ $team }} people</th>@foreach ($c['plans'] as $key => $name)<td @class(['low' => $hub3($key, $team) < $mine3])>{{ $usd($hub3($key, $team)) }}</td>@endforeach<td class="own">{{ $usd($mine3) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="hv-key" data-r="up"><i></i>HubSpot is cheaper here</p>
    </div>
</section>

{{-- ═════════ WHERE THE NUMBERS COME FROM ═════════ --}}
<section class="po cc-list" id="numbers" data-live>
    <div class="pk-wrap hv-nums">
        <header data-r="up"><p class="pk-eye">The Numbers</p><h2>Where They <em>Come From{!! $swoosh !!}</em></h2>
            <p>I read the prices on the pages of HubSpot on <time datetime="{{ $c['checked'] }}">{{ $day->format('F j, Y') }}</time>. They can change, so look there before you decide.</p>
            <ul class="hv-src">@foreach ($c['sources'] as [$name, $url])<li><a href="{{ $url }}" target="_blank" rel="noopener">{{ $name }} <x-hi n="arrow"/></a></li>@endforeach</ul>
        </header>
        <dl data-r="up" style="--i:2">
            <div><dt>Sales Hub</dt><dd>From $20, $90 or $150 for each person and month. The page also shows $100 for Professional, and the catalog lists that price. I count the lower one.</dd></div>
            <div><dt>Setup of Sales Hub</dt><dd>$1,500 once for Professional, $3,500 once for Enterprise. HubSpot calls it required onboarding.</dd></div>
            <div><dt>Customer Platform</dt><dd>Professional from $1,300 a month with 6 people, then $45 for each more. Enterprise from $4,700 with 8 people, then $75. Its page names no setup fee, so I count none. Ask HubSpot about it.</dd></div>
            <div><dt>Own CRM</dt><dd>My own prices, the same as in the <a href="{{ route('cost', ['kind' => 'crm']) }}">software cost calculator</a>, at the higher end. Plus ${{ $c['server'] }} a month for the server and emails, and {{ $c['care'] }}% of the price every year for updates and small changes. Both are my guess, and you can change them.</dd></div>
            <div><dt>Not counted</dt><dd>Taxes, discounts, HubSpot credits, extra marketing contacts, new big features, and the weeks of building in which you still use your old tool.</dd></div>
        </dl>
    </div>
</section>

{{-- ═════════ A REAL ONE ═════════ --}}
<section class="po hv-real" id="example" data-live>
    <div class="pk-wrap">
        <div class="hv-shot" data-r="left"><x-real n="h-pipeline" bar sizes="(max-width: 860px) 92vw, 540px"/></div>
        <div data-r="up" style="--i:2"><p class="pk-eye">A Real System</p><h2>An Own CRM <em>Looks Like You{!! $swoosh !!}</em></h2>
            <p>This is a sales pipeline I built. Yours has your steps, your words and your reports, and as many people as you want can use it.</p>
            <p class="hv-ways"><a class="cc-more" href="{{ route('demo') }}">Try a live CRM demo <x-hi n="arrow"/></a><a class="cc-more" href="{{ route('package', 'business-system') }}">What a business system includes <x-hi n="arrow"/></a><a class="cc-more" href="{{ route('cost', ['kind' => 'crm']) }}">Price of every part <x-hi n="arrow"/></a><a class="cc-more" href="{{ route('projects') }}">See my projects <x-hi n="arrow"/></a></p>
        </div>
    </div>
</section>

@include('layouts.partials.free-call')

@include('layouts.partials.faqs', ['askA' => 'HubSpot or', 'askB' => 'Your Own CRM'])
</main>

<script type="application/json" id="hv-data">{!! json_encode(Rent::data(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES) !!}</script>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/hubspot.js')
</body>
</html>
