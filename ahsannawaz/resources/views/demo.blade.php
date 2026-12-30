@php
    use App\Support\Cost;

    extract(App\Support\Draw::kit());
    $social = App\Support\Social::all();
    $d = config('demo');
    $kind = $d['kinds']['agency'];
    $usd = fn (int $n) => '$'.number_format($n);
    $plan = Cost::read($d['plan']);
    $parts = Cost::parts();
    $range = $usd($plan['range'][0]).' to '.$usd($plan['range'][1]);
    $tabs = ['today' => ['Today', 'bell'], 'board' => ['Pipeline', 'layers'], 'people' => ['Contacts', 'people'], 'numbers' => ['Reports', 'bars'], 'rules' => ['Rules', 'bolt']];
    $read = App\Models\Post::published()->whereIn('slug', $d['read'])->get()->sortBy(fn ($post) => array_search($post->slug, $d['read'], true));
    $faqs = [
        ['Is this a real CRM?', 'It is a small demo I made for this page, so you can feel how a custom CRM works. The people, deals and sums in it are invented. Systems I built for real businesses are on my projects page.'],
        ['Do I have to sign up for the CRM demo?', 'No. It works at once and nobody asks for your email. The demo runs in your browser: what you type there is not sent and not saved. When you load the page again, it starts fresh.'],
        ['How much does a CRM like this cost?', "Built as a real system with a login, a database, your own steps, roles, reminders, reports and emails, it costs {$range} with me and takes ".Cost::weeks($plan['weeks']).'. There is no monthly price per user.'],
        ['Can the CRM have my own steps and words?', 'Yes, that is the reason to build your own. Choose another business above the demo and you see it: the steps and the words change. In a real project we write down your way of working first and build exactly that.'],
        ['What does a real CRM have that this demo does not?', 'A safe login, a database on your own server, daily backups, the import of your old data, emails that are really sent, and tests that check who may see what. The demo shows only the screens.'],
        ['Does it work on a phone?', 'Yes. Open this page on your phone and try it. A real system is built for phone and computer from the first day.'],
        ['What do you build custom CRM systems with?', 'With Laravel, PHP and MySQL. Many developers know these tools, so you are never tied to me. The code and the data belong to you.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'Live CRM Demo',
        'titleFull' => 'Live CRM Demo: Try a Custom CRM, No Signup | Ahsan Nawaz',
        'description' => 'Try a custom CRM in your browser. Move deals, add a lead, switch roles and watch the rules work, with the steps of your business. No signup and no email.',
        'keywords' => 'CRM demo, live CRM demo, custom CRM demo, CRM demo no signup, sales pipeline demo, Laravel CRM demo',
        'themeColor' => '#fdf4ea',
        'crumbs' => [['Custom CRM', route('service', 'custom-crm')]],
        'faqs' => $faqs,
        'schema' => [[
            '@type' => 'WebApplication',
            '@id' => route('demo').'#tool',
            'name' => 'Live CRM Demo',
            'url' => route('demo'),
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Any',
            'browserRequirements' => 'Requires JavaScript',
            'description' => 'A small custom CRM with invented data to try in the browser: sales pipeline, contacts, roles, reminders, rules and reports.',
            'offers' => ['@type' => 'Offer', 'price' => 0, 'priceCurrency' => 'USD'],
            'provider' => ['@id' => url('/').'#person'],
        ]],
    ])
    @include('layouts.partials.premium-head')
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin-italic.woff2') }}">
    @styles('demo')
</head>
<body class="home pk cc">
@include('layouts.partials.header')

<main id="main-content">

{{-- ═════════ THE DEMO ═════════ --}}
<section class="cc-top dm-top" id="top" data-live>
    @include('layouts.partials.hero-back')
    <div class="cc-in">
        <header class="cc-head">
            <p class="pk-eye in" style="--i:0">Live CRM Demo</p>
            <h1><span class="ln"><span style="--i:1">Try a Custom CRM.</span></span> <span class="ln"><span style="--i:2"><em>Click Everything.{!! $swoosh !!}</em></span></span></h1>
            <p class="cc-lead in" style="--i:3">Move a deal, add a lead, change the role. No signup, and nothing you type is sent.</p>
        </header>

        <form class="dm-set in" style="--i:4" data-set onsubmit="return false">
            <div class="dm-name"><label for="dm-name">Your company name</label><input id="dm-name" type="text" maxlength="28" autocomplete="off" placeholder="{{ $kind['company'] }}"></div>
            <fieldset><legend>Your business</legend>
                @foreach ($d['kinds'] as $key => $k)<label><input type="radio" name="kind" value="{{ $key }}" @checked($loop->first)><span>{{ $k['name'] }}</span></label>@endforeach
            </fieldset>
            <div class="dm-try"><b>Try these three</b><ul data-try>@foreach ($d['try'] as $key => $line)<li data-t="{{ $key }}"><i aria-hidden="true"><x-hi n="tick"/></i>{{ $line }}</li>@endforeach</ul></div>
        </form>

        <div class="dm-app" data-demo id="demo">
            <div class="dm-bar">
                <p class="dm-who"><i aria-hidden="true" data-letter>Y</i><b data-company>{{ $kind['company'] }}</b><small>Demo, invented data</small></p>
                <div class="dm-roles" role="group" aria-label="See it as">@foreach ($d['roles'] as $key => $role)<button type="button" data-role="{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $role[0] }}</button>@endforeach</div>
            </div>
            <nav class="dm-nav" aria-label="Demo CRM">
                @foreach ($tabs as $key => [$name, $icon])<button type="button" data-tab="{{ $key }}" @if ($key === 'board') aria-current="true" @endif><x-hi :n="$icon"/><span>{{ $name }}</span><em hidden></em></button>@endforeach
                <button type="button" class="dm-reset" data-reset>Start again</button>
            </nav>
            {{-- The first picture without JavaScript. js/demo.js draws it again. --}}
            <div class="dm-view" data-view>
                <div class="dm-h"><h2>Pipeline</h2></div>
                <div class="dm-board">
                    @foreach ($kind['steps'] as $s => $step)
                        <section class="dm-col"><h3>{{ $step }}</h3>
                            @foreach ($d['deals'] as $i => $deal)@if ($deal[2] === $s)<article class="dm-card"><b>{{ $kind['what'][$i] }}</b><span>{{ $deal[0] }}</span><p><strong>{{ $usd($deal[1]) }}</strong></p></article>@endif @endforeach
                        </section>
                    @endforeach
                </div>
                <noscript><p>Please turn on JavaScript to use the demo, or <a href="{{ route('projects') }}">look at my real projects</a>.</p></noscript>
            </div>
            <div class="dm-toast" data-toast role="status" aria-live="polite"></div>
        </div>
        <div class="dm-done" data-done hidden><p><b>That was all three.</b> Now imagine it with your steps, your team and your real customers.</p><a class="pk-btn burg" href="{{ route('book', ['plan' => $plan['code']]) }}">Talk About My CRM <x-hi n="arrow"/></a></div>
    </div>
    <dialog class="dm-dlg" data-dlg data-lenis-prevent aria-label="Details"></dialog>
    <template id="dm-icons">@foreach (['tick', 'lock', 'right', 'down', 'mail', 'clock', 'bolt', 'user', 'search', 'bill', 'bell'] as $n)<span data-n="{{ $n }}"><x-hi :n="$n"/></span>@endforeach</template>
</section>

{{-- ═════════ WHAT IT COSTS FOR REAL ═════════ --}}
<section class="po cc-own" id="price" data-live>
    <div class="pk-wrap dm-price">
        <header data-r="up"><p class="pk-eye">For Real</p><h2>What This CRM <em>Costs to Build{!! $swoosh !!}</em></h2>
            <p>These are the parts you just tried, with my own prices. A real one has your steps, a safe login and a database that belongs to you.</p>
            <p class="dm-sum"><b>{{ $range }}</b><span>{{ Cost::weeks($plan['weeks']) }}, no price per user</span></p>
            <p class="dm-ways"><a class="pk-btn burg" href="{{ route('cost', ['plan' => $plan['code']]) }}">Change the Parts <x-hi n="arrow"/></a><a class="cc-more" href="{{ route('hubspot') }}">Compare it with HubSpot <x-hi n="arrow"/></a></p>
        </header>
        <dl data-r="up" style="--i:2">
            <div><dt>{{ config('cost.kinds.crm.base.0') }}</dt><dd>{{ config('cost.kinds.crm.base.1') }}</dd><dd class="n">{{ $usd(Cost::kinds()['crm']['start']) }}</dd></div>
            @foreach (array_keys($plan['now']) as $key)<div><dt>{{ $parts[$key]['name'] }}</dt><dd>{{ $parts[$key]['text'] }}</dd><dd class="n">{{ $usd($parts[$key]['price']) }}</dd></div>@endforeach
        </dl>
    </div>
</section>

{{-- ═════════ WHAT A DEMO CANNOT SHOW ═════════ --}}
<section class="po po-dark hv-say" id="behind" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Behind the Screens</p><h2>What You Do <em>Not See Here{!! $swoosh !!}</em></h2><p>A nice screen is the smaller part of a CRM. This is the work that keeps your business safe.</p></header>
        <div class="hv-sides">
            <div data-r="left"><h3>Safe</h3><ul>
                @foreach (['Every role is checked on the server, not only hidden on the screen.', 'Login with a second step for the people who need it.', 'A copy of all data every day, and one test that it can be restored.', 'Tests that try to open records of somebody else.'] as $line)<li><x-hi n="tick"/>{{ $line }}</li>@endforeach
            </ul></div>
            <div class="own" data-r="right"><h3>Ready for your day</h3><ul>
                @foreach (['Your old contacts come along from Excel, Google Sheets or another CRM.', 'Emails go out from your own domain and arrive.', 'Two people can work on the same deal without losing a change.', 'The code and the server are in your name.'] as $line)<li><x-hi n="tick"/>{{ $line }}</li>@endforeach
            </ul></div>
        </div>
    </div>
</section>

{{-- ═════════ A REAL ONE ═════════ --}}
<section class="po hv-real" id="example" data-live>
    <div class="pk-wrap">
        <div class="hv-shot" data-r="left"><x-real n="h-pipeline" bar sizes="(max-width: 860px) 92vw, 540px"/></div>
        <div data-r="up" style="--i:2"><p class="pk-eye">Not a Demo</p><h2>A Pipeline <em>in Real Work{!! $swoosh !!}</em></h2>
            <p>This screen is from Harboify, a CRM and email platform I built. Leads, emails, answers and deals live in one place there.</p>
            <p class="hv-ways"><a class="cc-more" href="{{ route('projects') }}">See my projects <x-hi n="arrow"/></a><a class="cc-more" href="{{ route('service', 'custom-crm') }}">How I build a custom CRM <x-hi n="arrow"/></a><a class="cc-more" href="{{ route('package', 'business-system') }}">What a business system includes <x-hi n="arrow"/></a></p>
        </div>
    </div>
</section>

@if ($read->isNotEmpty())
{{-- ═════════ GOOD TO READ ═════════ --}}
<section class="po dm-read" id="read" data-live>
    <div class="pk-wrap">
        <header data-r="up"><p class="pk-eye">Good to Read</p><h2>Before You <em>Build One{!! $swoosh !!}</em></h2></header>
        <ul data-r="up" style="--i:2">@foreach ($read as $post)<li><a href="{{ route('post', $post) }}"><b>{{ $post->title }}</b><span>{{ $post->summary }}</span><small>{{ $post->read_minutes }} min read <x-hi n="arrow"/></small></a></li>@endforeach</ul>
    </div>
</section>
@endif

@include('layouts.partials.free-call')

@include('layouts.partials.faqs', ['askA' => 'About This', 'askB' => 'CRM Demo'])
</main>

<script type="application/json" id="dm-data">{!! json_encode(Illuminate\Support\Arr::only($d, ['kinds', 'deals', 'team', 'roles', 'before', 'rules']), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES) !!}</script>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/demo.js')
</body>
</html>
