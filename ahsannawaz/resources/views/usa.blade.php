@php
    use App\Support\Packages;

    extract(App\Support\Draw::kit());
    $prices = Packages::prices();
    $hours = App\Support\Booking::abroad(['Eastern' => 'America/New_York', 'Central' => 'America/Chicago', 'Mountain' => 'America/Denver', 'Pacific' => 'America/Los_Angeles']);
    $towns = ['Eastern' => 'New York', 'Central' => 'Chicago', 'Mountain' => 'Denver', 'Pacific' => 'Los Angeles'];
    // What US clients ask first. Every answer is the same as in the terms and on the pages of the packages.
    $straight = [
        ['What will it cost me?', 'You get the scope, the timeline and the price in writing before any work starts, in US dollars. A new wish later is agreed first, with its own price.'],
        ['How do I pay?', 'In steps. Usually half up front and half on delivery, and longer projects in milestones. You pay by bank transfer, or through Upwork or Fiverr if we work there.'],
        ['Who owns the code?', 'You do, once the project is paid. You get the code, the database and the notes to run it.'],
        ['Is my idea safe with you?', 'I sign a normal NDA before you share the details. What you tell me is used for your project only.'],
        ['Will I know what is going on?', 'You get a short written update every week and a private link that always shows the current state.'],
        ['And after the launch?', 'Every package includes one to three months of support, and bugs in the delivered work are fixed free for 30 days.'],
    ];
    // Examples, not clients: which package fits, the situation, what gets built, a real screen, the page to read on.
    $cases = [
        ['business-system', 'Leads live in spreadsheets', 'An agency tracks its leads in three spreadsheets and forgets to follow up.', 'One system with a sales pipeline, reminders, reports and payments, with a login for everyone on the team.', 'h-pipeline', Packages::url('business-system')],
        ['saas-and-crm-platform', 'A product to sell by subscription', 'A founder has an idea for software and needs a first version that customers can pay for.', 'Accounts for every customer, plans with Stripe Billing, an admin panel and the features that make it special.', 'p-dash', Packages::url('saas-and-crm-platform')],
        ['fix-my-laravel', 'The old developer is gone', 'A Laravel system still runs, but it is slow and nobody dares to touch it.', 'I read the code, tell you in plain words what shape it is in, fix what is urgent and bring it to a supported version.', 'h-stats', route('service', 'fix-and-rescue-laravel')],
    ];
    $time = fn (string $key) => config("packages.packages.{$key}.time") ?? config('packages.fix.time');
    $steps = [
        ['Free Call', 'chat', '30 minutes in your own time zone.'],
        ['Written Quote', 'doc', 'Scope, timeline and price in US dollars.'],
        ['First Step Paid', 'card', 'Only now the work begins.'],
        ['Weekly Update', 'mail', 'Written news and a link to look at.'],
        ['Handover', 'rocket', 'Live, explained, and the code is yours.'],
    ];
    $review = App\Models\Testimonial::front()->first(fn ($say) => filled($say->link));
    $faqs = [
        ['Are you based in the United States?', 'No. I live in Pakistan and work remotely. You deal directly with me, the developer who writes your code, and not with a sales team in between.'],
        ['Do our working hours overlap?', 'Yes. The times for the free call are shown in your own time zone, and between calls we work in writing. If none of the times fits you, write to me and we find another hour.'],
        ['Can I hire you through Upwork or Fiverr?', 'Yes. If you prefer their contract and payment, we run the project there. Both profiles are linked at the bottom of this page. Working directly with a written proposal is possible too.'],
        ['Do you work with US agencies?', 'Yes. I can join as the developer for one project or for several. You stay the contact for your client, and an NDA is no problem.'],
        ['Can another developer take over later?', 'Yes. You get the repository, the database structure and the deployment notes, so another developer can continue at any time.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en-US" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'For US Clients',
        'titleFull' => 'Laravel Developer for US Businesses | Ahsan Nawaz',
        'description' => 'Remote Laravel developer for US businesses: custom CRM, SaaS and web apps, quotes in US dollars, calls in your time zone, and the code is yours.',
        'keywords' => 'Laravel developer USA, hire remote Laravel developer, custom CRM developer USA, SaaS developer for US startups',
        'themeColor' => '#fdf4ea',
        'faqs' => $faqs,
        'schema' => [[
            '@type' => 'Service',
            '@id' => route('usa').'#service',
            'name' => 'Laravel CRM and SaaS Development for US Businesses',
            'serviceType' => 'Laravel development',
            'url' => route('usa'),
            'provider' => ['@id' => url('/').'#person'],
            'areaServed' => ['@type' => 'Country', 'name' => 'United States'],
        ]],
    ])
    @include('layouts.partials.premium-head')
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin-italic.woff2') }}">
    @styles('usa')
</head>
<body class="home pk">
@include('layouts.partials.header')

<main id="main-content">

{{-- ═════════ HERO: THE DAY OF THE CLIENT ═════════ --}}
<section class="hero hx hx-pac hx-usa" id="top" data-live>
    @include('layouts.partials.hero-back')
    <div class="hx-in">
        <div class="hx-copy">
            <p class="pk-eye in" style="--i:0">For Clients in the USA</p>
            <h1>
                <span class="ln"><span style="--i:1">A Laravel Developer</span></span>
                <span class="ln"><span style="--i:2">for US Businesses,</span></span>
                <span class="ln"><span style="--i:3"><em>on Your Clock.</em></span></span>
            </h1>
            <p class="hx-lead in" style="--i:5">I build custom CRM, SaaS and web apps, remotely from Pakistan. We talk in your hours, you get quotes in US dollars, and the finished code is yours.</p>
            <div class="hx-cta in" style="--i:6">
                <a href="{{ route('book') }}" class="btn btn-burg" data-magnet>Book a Free Call <x-hi n="arrow"/></a>
                <a href="#examples" class="btn btn-line" data-magnet>See Example Projects <x-hi n="arrow"/></a>
            </div>
            <ul class="pk-trust in" style="--i:7">
                @foreach ([['doc', 'Price in Writing', 'Before work starts'], ['shield', 'NDA', 'Signed if you need it'], ['code', 'Your Code', 'After full payment']] as [$icon, $t, $s])
                    <li><span><x-hi :n="$icon"/></span><p><b>{{ $t }}</b><small>{{ $s }}</small></p></li>
                @endforeach
            </ul>
        </div>

        @if ($hours)
        <div class="us-stage in" style="--i:4">
            <figure class="us-board" data-board aria-labelledby="us-t">
                <figcaption><b id="us-t">My call hours on your clock</b><span>{{ $hours['day'] }}</span></figcaption>
                <ul>
                    @foreach ($hours['places'] as $name => $at)
                        <li style="--n:{{ $loop->index }}">
                            <p><b>{{ $name }}</b><small>{{ $towns[$name] }} <time data-zone="{{ $at['zone'] }}"></time></small></p>
                            <span class="day" aria-hidden="true"><i class="desk"></i>@foreach ($at['parts'] as [$from, $to])<i class="open" style="left:{{ $from }}%;width:{{ round($to - $from, 2) }}%"></i>@endforeach<i class="now" data-now="{{ $at['zone'] }}"></i></span>
                            <em>{{ $at['text'] }}</em>
                        </li>
                    @endforeach
                </ul>
                <p class="axis" aria-hidden="true">@foreach (['12 AM', '6 AM', 'Noon', '6 PM', '12 AM'] as $h)<span>{{ $h }}</span>@endforeach</p>
                <p class="key" aria-hidden="true"><span class="k-open">Free calls with me</span><span class="k-desk">9 to 5 at your place</span><span class="k-now">Now</span></p>
            </figure>
            <p class="us-me"><img src="{{ asset('images/brand/ai-mark-96.webp') }}" alt="" width="96" height="96" decoding="async"><span><b>Ahsan, Pakistan</b><small>My time <time data-zone="Asia/Karachi"></time></small></span></p>
        </div>
        @endif
    </div>
    <svg class="pk-edge" viewBox="0 0 1024 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0C190 44 420 36 1024 36V40H0Z" fill="#2b0510"/><path d="M0 0C190 44 420 36 1024 36" fill="none" stroke="url(#g-gold)" stroke-width="1.500"/></svg>
</section>

{{-- ═════════ THE LETTER ═════════ --}}
<section class="po po-dark us-say" id="how-we-work" data-live>
    <svg class="po-lines" viewBox="0 0 1400 700" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M-20 520C260 240 520 640 800 380S1240 60 1420 200"/><path class="run" pathLength="100" d="M-20 520C260 240 520 640 800 380S1240 60 1420 200"/></svg>
    <div class="pk-wrap">
        <header data-r="up"><p class="pk-eye">Working With Me</p><h2>Fair Questions. <em>Straight Answers.</em></h2>
            <p>Hiring somebody on the other side of the world takes trust. These are the things you should know before you write to anyone, me included.</p>
            <a class="us-more" href="{{ route('terms') }}">Read the full terms <x-hi n="arrow"/></a>
        </header>
        <div class="us-paper" data-r="up" style="--i:2">
            <dl>
                @foreach ($straight as [$q, $a])<div style="--n:{{ $loop->index }}"><dt>{{ $q }}</dt><dd>{{ $a }}</dd></div>@endforeach
            </dl>
            <div class="us-sign" data-r="sign"><svg viewBox="-40 60 5400 1240" role="img" aria-label="Ahsan Nawaz, signature">@foreach (config('signature.strokes') as $i => $d)<path pathLength="100" style="--s:{{ $i }}" d="{{ $d }}"/>@endforeach</svg><small>The developer who does the work</small></div>
        </div>
    </div>
</section>

{{-- ═════════ EXAMPLE PROJECTS ═════════ --}}
<section class="po us-cases" id="examples" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Examples</p><h2>Which One <em>Sounds Like You?{!! $swoosh !!}</em></h2><p>Typical projects to compare with. Your quote follows your own scope.</p></header>
        @foreach ($cases as [$key, $title, $now, $then, $shot, $to])
            <article class="us-case" id="example-{{ $key }}">
                <div class="pic" data-r="{{ $loop->even ? 'right' : 'left' }}"><x-real :n="$shot" bar sizes="(max-width: 860px) 92vw, 560px"/></div>
                <div class="txt" data-r="up" style="--i:2">
                    <h3>{{ $title }}</h3>
                    <p class="was">{{ $now }}</p>
                    <p><b>What I build:</b> {{ $then }}</p>
                    <dl><div><dt>Timeline</dt><dd>{{ $time($key) }}</dd></div><div><dt>Price</dt><dd>@isset($prices[$key])From ${{ number_format($prices[$key]) }}@else In writing after a free call @endisset</dd></div></dl>
                    <p class="go"><a class="pk-btn us-go" href="{{ route('contact', ['package' => $key]) }}#contact">Start Like This<span class="sr">: {{ $title }}</span> <x-hi n="arrow"/></a><a class="us-more" href="{{ $to }}">What is included<span class="sr"> in {{ Packages::name($key) }}</span></a></p>
                </div>
            </article>
        @endforeach
        <p class="po-all" data-r="up"><a class="pk-btn line" href="{{ route('packages') }}">Compare All Packages <x-hi n="arrow"/></a></p>
    </div>
</section>

{{-- ═════════ FROM CALL TO HANDOVER ═════════ --}}
<section class="po po-how" id="steps" data-live>
    <div class="pk-wrap" data-track>
        <header class="po-head" data-r="up"><p class="pk-eye">Step by Step</p><h2>From First Call to <em>Handover{!! $swoosh !!}</em></h2></header>
        <ol><span class="rail" data-bar aria-hidden="true"><i></i></span>
            @foreach ($steps as [$name, $icon, $text])
                <li data-at="{{ $loop->index * .23 }}"><span class="dsc"><x-hi :n="$icon"/><i>{{ $loop->iteration }}</i></span><h3>{{ $name }}</h3><p>{{ $text }}</p></li>
            @endforeach
        </ol>
        @if ($review)<div class="po-say us-review">@include('layouts.partials.pack-say')</div>@endif
    </div>
</section>

@include('layouts.partials.free-call')

@include('layouts.partials.faqs', ['askA' => 'Asked by', 'askB' => 'US Clients'])

{{-- ═════════ NEXT STEP ═════════ --}}
<section class="po po-end" data-live>
    <div class="pk-wrap"><div class="pk-end" data-r="up">
        <svg class="rays" viewBox="0 0 950 82" preserveAspectRatio="none" fill="none" aria-hidden="true"><path d="M0 30C90 66 150 78 260 82M0 0C150 60 240 80 420 82M620 82C760 76 860 40 950 0M560 82C740 80 860 60 950 24"/><path class="run two" pathLength="100" d="M600 82C750 78 860 50 950 12"/></svg>
        <div><h2>Tell me what costs you time. <em>I tell you what helps.</em></h2><p>30 minutes, free, on your clock.</p></div>
        <p class="go"><a class="pk-btn gold" href="{{ route('book') }}">Book a Free Call <x-hi n="arrow"/></a><a class="pk-btn line" href="{{ route('contact') }}#contact"><x-hi n="mail"/>Write to Me</a></p>
    </div></div>
</section>
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/usa.js')
</body>
</html>
