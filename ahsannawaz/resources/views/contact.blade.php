@php
    // Shown in the questions section and, word for word, in the data for search engines.
    $faqs = [
        ['Can you build a custom CRM for my agency?', 'Yes. Custom Laravel CRMs are the main thing I build: leads, pipelines, follow-up and email outreach, shaped around the way your team already works. Tell me how you handle leads today and I will tell you honestly what is worth building first.', '<path d="M8.200 8.500a4 4 0 1 1 6.200 3.400c-1.500 1-2.400 1.800-2.400 3.600"/><path d="M12 19.500v.010"/>'],
        ['Can you fix or extend my existing Laravel system?', 'Yes, and often. I am comfortable taking over a project someone else started, whether that means adding features, fixing bugs or untangling something that grew faster than its structure.', '<path d="M10.300 2.500h3.400l.5 2.700 1.900.8 2.300-1.600 2.400 2.400-1.600 2.300.8 1.900 2.700.5v3.400l-2.700.5-.8 1.900 1.600 2.300-2.400 2.400-2.300-1.600-1.900.8-.5 2.700h-3.400l-.5-2.700-1.900-.8-2.300 1.600-2.400-2.400 1.600-2.300-.8-1.900-2.700-.5v-3.400l2.700-.5.8-1.900-1.600-2.300 2.400-2.400 2.300 1.600 1.900-.8z" transform="translate(0 -1.200)"/><circle cx="12" cy="12" r="3.700"/>'],
        ['Do you work with clients remotely?', 'Yes. I am based in Pakistan (PKT, UTC+5) and work remotely with clients in US and European time zones. My hours for calls are flexible and I answer every message within 24 hours.', '<circle cx="12" cy="12" r="9.500"/><path d="M2.500 12h19M4.300 6.800h15.400M4.300 17.200h15.400M12 2.500c-3 2.600-4.200 5.800-4.200 9.500s1.200 6.900 4.200 9.500c3-2.600 4.200-5.800 4.200-9.500S15 5.100 12 2.500z"/>'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'Contact',
        'titleFull' => 'Hire a Laravel CRM and SaaS Developer | Contact Ahsan Nawaz',
        'description' => 'Tell me about your CRM, SaaS, API or email system project. Replies within 24 hours.',
        'keywords' => 'hire Laravel developer, hire CRM developer, Laravel developer for hire',
        'type' => 'website',
        'themeColor' => '#fdf4ea',
        'faqs' => $faqs,
        'page' => 'ContactPage',
    ])
    @include('layouts.partials.premium-head')
    @styles('contact')
</head>
@php
    $art = fn (string $name) => asset("images/about/{$name}.webp");
    $pic = fn (string $name) => asset("images/contact/{$name}.webp");
    $arrow = '<svg class="arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h17m-6-6 6 6-6 6"/></svg>';
    $swoosh = '<svg class="swoosh" viewBox="0 0 440 34" preserveAspectRatio="none" aria-hidden="true"><path d="M3 32C-3 29 1 24 8 22 120-6 300-10 440 22 300 0 140 2 14 31 9 33 6 33 3 32Z" fill="url(#g-gold)"/></svg>';
    $star = '<svg class="star" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1.5c.9 6.3 3.2 9.3 10 10.5-6.8 1.2-9.1 4.2-10 10.5-.9-6.3-3.2-9.3-10-10.5 6.8-1.2 9.1-4.2 10-10.500z"/></svg>';
    // Hand-written words: shapes that draw themselves, with the real word next to them for readers and search engines.
    $script = function (string $key, string $tone, string $class = '') {
        $word = config("lettering.{$key}");
        $paths = collect($word['letters'])->map(fn ($d, $i) => "<path pathLength=\"100\" style=\"--s:{$i}\" d=\"{$d}\"/>")->implode('');

        return "<svg class=\"script {$tone} {$class}\" preserveAspectRatio=\"none\" viewBox=\"{$word['box']}\" aria-hidden=\"true\">{$paths}</svg>";
    };

    $builds = App\Http\Controllers\ContactController::PROJECTS;
    $icons = [
        'crm' => '<svg class="ico-crm" viewBox="0 0 48 44" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="24" cy="6" r="4"/><path d="M17.500 16a6.500 5.500 0 0 1 13 0M19 9.500C12 11 8.500 15 8 21M29 9.500c7 1.500 10.500 5.500 11 11.500"/><circle cx="8" cy="27" r="3.700"/><circle cx="40" cy="27" r="3.700"/><path d="M1.500 41a6.500 7 0 0 1 13 0zM33.500 41a6.500 7 0 0 1 13 0zM15 41h3m12 0h3"/><path d="M28 25a5 5 0 1 0 .5 4H25M20 35h8"/></svg>',
        'saas' => '<img src="'.$art('layers').'" alt="" width="320" height="320">',
        'api' => '<img src="'.$art('chain').'" alt="" width="320" height="320">',
        'fix' => '<img src="'.$pic('gear').'" alt="" width="320" height="320">',
    ];
    // Links such as /contact?service=api arrive with the matching choice ticked.
    $from = ['crm' => 'crm', 'saas' => 'saas', 'fix' => 'fix', 'laravel' => 'crm', 'admin' => 'crm', 'api' => 'api', 'performance' => 'fix', 'wordpress' => 'fix'];
    // /contact?package=business-system also writes the first lines of the message.
    $package = App\Support\Packages::chosen(request()->query('package'));
    $chosen = old('project', $package['project'] ?? $from[request()->string('service')->toString()] ?? 'crm');
    $github = Str::afterLast(rtrim($social['github'], '/'), '/');
    $ways = [
        ['env', 'Email Me', 'ahsannawaz.ahsanai@gmail.com', 'For project inquiries<br>&amp; collaborations', 'mailto:ahsannawaz.ahsanai@gmail.com'],
        ['in', 'Connect on LinkedIn', 'Ahsan Nawaz', 'Let’s connect and discuss<br>your project', $social['linkedin']],
        ['gh', 'See My Code', 'GitHub '.$github, 'Explore my work, projects<br>&amp; repositories', $social['github']],
    ];
    $ways = array_filter($ways, fn ($way) => $way[4] !== '');
    $next = [
        ['genv', 'You Send the Details', 'Share your project idea through the form — it takes less than a minute.'],
        ['screen', 'I Reply Within 24 Hours', 'I’ll review your message and reply with honest feedback and next steps.'],
        ['deal', 'We Plan the Build Together', 'We’ll discuss scope, timeline and the best approach for your system.'],
    ];
@endphp
<body class="home about contact">
@include('layouts.partials.header')
<svg width="0" height="0" class="defs" aria-hidden="true"><defs>
    <linearGradient id="g-burg" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#b30f32"/><stop offset=".5" stop-color="#8c0b2c"/><stop offset="1" stop-color="#5a0721"/></linearGradient>
    <linearGradient id="g-pen" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#ffe3a6"/><stop offset=".55" stop-color="#e2a552"/><stop offset="1" stop-color="#b97a30"/></linearGradient>
</defs></svg>

<main id="main-content">

{{-- ═════════ HERO ═════════ --}}
@php $short = ['crm' => ['gear', 'Custom CRM'], 'saas' => ['layers', 'SaaS MVP'], 'api' => ['code', 'REST API'], 'fix' => ['tool', 'Fix My System']]; @endphp
<section class="hero hx hx-con" id="top" data-live>
    @include('layouts.partials.hero-back')
    <div class="hx-in">
        <div class="hx-copy">
            <p class="hx-pill lab in" style="--i:0"><x-hi n="mail"/>Contact</p>
            <h1>
                <span class="ln"><span style="--i:1">Let’s Build</span></span>
                <span class="ln"><span style="--i:2"><em>Your Next</em></span></span>
                <span class="ln"><span style="--i:3">System<em class="au" aria-hidden="true" data-dot="."></em></span></span>{!! str_replace('class="swoosh"', 'class="swoosh" style="--x:.600em;--y:1.800em;--w:3.500em"', $swoosh) !!}
            </h1>
            <p class="hx-lead in" style="--i:4">Tell me about your project, timeline and goals. I reply with a clear plan and next steps. <b>Replies within 24 hours.</b></p>
            <div class="hx-type in" style="--i:5"><small id="hx-type">Project type</small><div class="hx-kinds" role="group" aria-labelledby="hx-type">@foreach ($builds as $key => $label)<button type="button" data-kind="{{ $key }}" aria-pressed="{{ $chosen === $key ? 'true' : 'false' }}"><x-hi :n="$short[$key][0] ?? 'dots'"/>{{ $short[$key][1] ?? $label }}</button>@endforeach</div></div>
            <div class="hx-cta in" style="--i:6">
                <a href="#contact" class="btn btn-burg" data-magnet>Start a Project <x-hi n="arrow"/></a>
                <div class="hx-mailme"><span class="disc-i"><x-hi n="mail"/></span><a href="mailto:{{ config('legal.email') }}"><small>Email me directly</small><b>{{ config('legal.email') }}</b></a><button type="button" data-mail="{{ config('legal.email') }}" aria-label="Copy the email address"><x-hi n="copy"/><x-hi n="tick"/></button></div>
            </div>
            <div class="hx-social in" style="--i:7"><small>Connect with me</small>@foreach (App\Support\Social::LINKS as $key => $name)@if ($social[$key]) <a class="s-{{ $key }}" href="{{ $social[$key] }}" target="_blank" rel="noopener" aria-label="{{ $name }}"><x-soc :n="$key"/></a>@endif @endforeach<p>Pakistan time<br>(PKT, UTC+5)</p></div>
        </div>

        <div class="hx-stage">
            <div class="hx-mid" data-m="8"><form class="hx-board co" id="hx-ask" novalidate>
                <div class="hx-top" aria-hidden="true"><i></i><i></i><i></i><span class="co-in"><i class="hx-dot"></i>Response within 24 hours</span></div>
                <ol class="co-steps">@foreach ([['case', 'Project', 'What are you building?'], ['cal', 'Details', 'Timeline and goals'], ['plane', 'Send', 'I reply within 24 hours']] as $i => [$icon, $t, $s])<li><span class="disc-i"><x-hi :n="$icon"/><em>{{ $i + 1 }}</em></span><b>{{ $t }}</b><small>{{ $s }}</small></li>@endforeach</ol>
                <div class="co-two"><label><b>Your Name</b><span><x-hi n="user"/><input name="name" maxlength="100" autocomplete="name" placeholder="John Smith"></span></label><label><b>Email Address</b><span><x-hi n="mail"/><input type="email" name="email" maxlength="150" autocomplete="email" placeholder="john@company.com"></span></label></div>
                <label class="co-msg"><b>Tell me about your project</b><textarea name="message" maxlength="5000" placeholder="I need a CRM for my agency with lead pipeline, email automation and Stripe payments…"></textarea></label>
                <div class="co-low"><ul aria-hidden="true">@foreach ([['mail', 'Fast Reply', 'Within 24 hours'], ['chat', 'Honest Advice', 'No pressure'], ['plan', 'Clear Next Steps', 'Plan and scope']] as [$icon, $t, $s])<li><x-hi :n="$icon"/><span><b>{{ $t }}</b><small>{{ $s }}</small></span></li>@endforeach</ul><button type="submit" class="btn btn-burg">Continue <x-hi n="plane"/></button></div>
            </form></div>
            <div class="hx-me" data-m="-6">
                @include('layouts.partials.hero-me')
                <div class="hx-chip upr hk1" style="--i:0" data-m="16" aria-hidden="true"><div><span class="disc-i"><x-hi n="clock"/></span><span><small>Replies in</small><b>24 Hours</b></span></div></div>
            </div>
            <div class="hx-chip hk2" style="--i:1" data-m="22" aria-hidden="true"><div><i class="hx-dot"></i><span><small>Available for</small><b>New Projects</b></span></div></div>
        </div>
    </div>
</section>

{{-- ═════════ GET IN TOUCH ═════════ --}}
<section class="touch" data-live>
    <span class="crest" aria-hidden="true"></span>
    <div class="scene" aria-hidden="true">
        <div class="silk to-r" data-p="-.07"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk to-r2" data-p="-.05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk to-l" data-p=".04"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="post" aria-hidden="true">
            <div class="o po-env" data-r="pop" data-p="-.05"><img class="float f4" src="{{ $pic('env') }}" alt="" width="320" height="320"></div>
            <div class="o po-chat" data-p="-.09"><div data-r="pop" style="--i:2"><img class="float f3" src="{{ $pic('chat') }}" alt="" width="320" height="320"></div></div>
            <div class="o po-cal" data-p="-.03"><div data-r="swing" style="--i:3"><img class="float f5" src="{{ $pic('cal') }}" alt="" width="460" height="466"></div></div>
            <div class="trail tr-1" data-r="trail" aria-hidden="true"><svg viewBox="0 0 80 110"><path pathLength="1" d="M62 0C60 10 54 13 46 13 30 13 22 22 22 32 22 44 34 48 44 46 56 44 62 36 58 27 53 16 38 14 30 22"/><path pathLength="1" d="M46 47C58 62 52 88 4 104"/></svg></div>
            <div class="o po-plane" data-p="-.12"><div data-r="glide"><img class="float f5" src="{{ $pic('plane') }}" alt="" width="320" height="320"></div></div>
        </div>

        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}Get in Touch{!! $star !!}</span></p>
            <h2>Start the <span class="hand"><span class="sr">Conversation.</span>{!! $script('conversation', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>{!! $swoosh !!}
            <p class="sub">Share a few details and<br> I’ll get back to you with clear next steps.</p>
        </div>

        <div class="desk" id="contact">
            {{-- ── The form ── --}}
            <div class="slab-w" data-r="left3">
                <form method="POST" action="{{ route('contact.store') }}" class="slab-in" id="ask">
                    @csrf
                    {{-- Honeypot: people never see it, bots fill it in. --}}
                    <div class="pot" aria-hidden="true"><label for="website">Website</label><input id="website" type="text" name="website" tabindex="-1" autocomplete="off"></div>

                    <ol class="steps" aria-hidden="true">
                        <li class="s-line"><i></i></li>
                        @foreach (['Project', 'Details', 'Send'] as $i => $label)<li class="st" data-step="{{ $i + 1 }}"><span class="coin3">{{ $i + 1 }}</span><b>{{ $label }}</b></li>@endforeach
                        <li class="s-dots"><i></i><i></i><i></i><i></i><i></i></li>
                    </ol>
                    <div class="trail tr-2" data-r="trail" aria-hidden="true"><svg viewBox="0 0 160 30"><path pathLength="1" d="M156 2C140 14 116 20 88 16 60 14 40 28 4 26"/></svg></div>
                    <div class="o fo-plane" aria-hidden="true"><div data-r="glide" style="--i:4"><img class="float f5" src="{{ $pic('plane') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div></div>

                    <fieldset class="pick">
                        <legend>What are you building?</legend>
                        <div class="picks">
                            @foreach ($builds as $key => $label)
                                <label data-r="key" style="--i:{{ $loop->index * 1.4 + 3 }}"><input type="radio" name="project" value="{{ $key }}" @checked($chosen === $key) required><span class="opt">{!! $icons[$key] !!}<b>{{ $label }}</b></span></label>
                            @endforeach
                        </div>
                        @error('project')<p class="oops">{{ $message }}</p>@enderror
                    </fieldset>

                    <div class="pair">
                        <div class="fld" data-r="up" style="--i:2"><label for="ct-name">Your Name</label>
                            <span class="box"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="7.500" r="4.700"/><path d="M3.500 21c.6-5.500 4-7.200 8.500-7.200s7.900 1.700 8.500 7.200z"/></svg><input id="ct-name" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. John Smith" maxlength="100" autocomplete="name" required @error('name') aria-invalid="true" aria-describedby="e-name" @enderror></span>
                            @error('name')<p class="oops" id="e-name">{{ $message }}</p>@enderror</div>
                        <div class="fld" data-r="up" style="--i:4"><label for="ct-email">Your Email</label>
                            <span class="box"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 4.500h20v15H2zM2.500 5l9.500 8 9.500-8"/></svg><input id="ct-email" type="email" name="email" value="{{ old('email') }}" placeholder="you@company.com" maxlength="150" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="e-email" @enderror></span>
                            @error('email')<p class="oops" id="e-email">{{ $message }}</p>@enderror</div>
                    </div>

                    <div class="fld lined-t" data-r="up" style="--i:2"><label for="ct-time">Project Timeline</label>
                        <span class="box"><svg viewBox="0 0 26 24" aria-hidden="true"><path d="M11 20.500H2V4h19v6M2 9h19M7 1.500V6m9-4.500V6M6 13h2m3 0h1M6 16.500h2"/><circle cx="18.500" cy="16.500" r="5.500"/><path d="M18.500 13.500v3.200l2 1"/></svg>
                            <select id="ct-time" name="timeline" class="{{ old('timeline') ? 'has' : '' }}">
                                <option value="">Select a timeline</option>
                                @foreach (App\Http\Controllers\ContactController::TIMELINES as $time)<option value="{{ $time }}" @selected(old('timeline') === $time)>{{ $time }}</option>@endforeach
                            </select><svg class="chev" viewBox="0 0 24 24" aria-hidden="true"><path d="m4 8 8 8 8-8"/></svg></span>
                        @error('timeline')<p class="oops">{{ $message }}</p>@enderror</div>

                    <div class="fld lined-t" data-r="up" style="--i:2"><label for="ct-message">Tell Me About Your Project</label>
                        <span class="box tall"><textarea id="ct-message" name="message" minlength="10" maxlength="5000" placeholder="Tell me about your goals, features, timeline — anything that helps me understand your project..." required @error('message') aria-invalid="true" aria-describedby="e-message" @enderror>{{ old('message', $package['message'] ?? '') }}</textarea></span>
                        @error('message')<p class="oops" id="e-message">{{ $message }}</p>@enderror</div>

                    <button type="submit" class="btn btn-burg send" data-r="up"><span class="send-t">Send Message</span><img src="{{ $pic('plane') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></button>
                    <p class="safe"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 10h16v12H4z"/><path d="M7.500 10V7a4.500 4.500 0 0 1 9 0v3" fill="none"/></svg>Your details stay private.<br>I only use them to reply to your project inquiry.</p>
                </form>
                <div class="trail tr-3" data-r="trail" aria-hidden="true"><svg viewBox="0 0 160 100"><path pathLength="1" d="M66 6C50 20 36 32 20 32 6 32 4 16 14 14 26 12 30 26 18 38"/><path pathLength="1" d="M8 48C30 92 110 104 148 62"/></svg></div>
                <div class="o fo-plane2" data-p="-.05" aria-hidden="true"><div data-r="glide"><img class="float f4" src="{{ $pic('plane') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div></div>
            </div>

            {{-- ── Other ways ── --}}
            <div class="ways">
                @foreach ($ways as $i => [$ico, $title, $who, $text, $url])
                    <a class="way" href="{{ $url }}" @if ($i) target="_blank" rel="noopener" @endif data-r="right3" style="--i:{{ $i }}" data-tilt>
                        <span class="oval" aria-hidden="true"></span><img class="bob" src="{{ $pic($ico) }}" alt="{{ $title }} icon" width="320" height="320" loading="lazy" decoding="async">
                        <span class="go">{!! $arrow !!}</span>
                        <h3>{{ $title }}</h3><b>{{ $who }}</b><p>{!! $text !!}</p>
                        <span class="go g2">{!! $arrow !!}</span>
                    </a>
                @endforeach
            </div>

            {{-- ── WhatsApp and the freelance platforms ── --}}
            <div @class(['also', 'two' => $hasCv && $social['whatsapp'] && $social['upwork'] && $social['fiverr']])>
                @if ($social['whatsapp'])<a class="also-c wa" href="{{ App\Support\Social::chat($social) }}" data-talk="{{ route('chat') }}" target="_blank" rel="noopener" data-r="rise" style="--i:0"><span class="also-s"><x-soc n="whatsapp"/></span><span><b>Chat on WhatsApp</b><small>{{ App\Support\Social::pretty($social['whatsapp']) }}</small></span>{!! $arrow !!}</a>@endif
                @if ($social['upwork'])<a class="also-c" href="{{ $social['upwork'] }}" target="_blank" rel="noopener" data-r="rise" style="--i:1"><span class="also-s"><x-soc n="upwork"/></span><span><b>Hire Me on Upwork</b><small>My freelancer profile</small></span>{!! $arrow !!}</a>@endif
                @if ($social['fiverr'])<a class="also-c" href="{{ $social['fiverr'] }}" target="_blank" rel="noopener" data-r="rise" style="--i:2"><span class="also-s"><x-soc n="fiverr"/></span><span><b>Order on Fiverr</b><small>{{ '@'.Str::afterLast(rtrim($social['fiverr'], '/'), '/') }}</small></span>{!! $arrow !!}</a>@endif
                @if ($hasCv)<a class="also-c cv-c" href="{{ route('cv.download') }}" data-r="rise" style="--i:3"><span class="also-s"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3.500v12m-5-5 5 5 5-5M4.500 20.500h15"/></svg></span><span><b>Download My CV</b><small>PDF with my skills and work</small></span>{!! $arrow !!}</a>@endif
            </div>

            <div class="silk de-wrap" aria-hidden="true"><img src="{{ $pic('wrap') }}" alt="" width="1000" height="1160" loading="lazy" decoding="async"></div>
            <div class="o de-b1" data-p=".05" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
            <div class="o de-b2" data-p=".07" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
            <div class="o de-b3" data-p=".1" aria-hidden="true"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
            <div class="o de-b4" data-p=".08" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
            <div class="o de-b5" data-p=".06" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        </div>
    </div>
</section>

{{-- ═════════ WHAT HAPPENS NEXT ═════════ --}}
<section class="road then" id="next" data-live>
    <div class="scene" aria-hidden="true">
        <canvas id="dust" data-dust="flow"></canvas>
        <div class="silk th-l" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <div class="silk th-r" data-p=".03"><img src="{{ $pic('side') }}" alt="" width="520" height="760" loading="lazy" decoding="async"></div>
        <div class="o th-ring" data-p=".18"><img class="float f1" src="{{ $art('ring-c') }}" alt="" width="620" height="620" loading="lazy" decoding="async"></div>
        <div class="o th-b1" data-p=".2"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o th-b2" data-p=".3"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o th-b3" data-p=".14"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <i class="spark sp-1"></i><i class="spark sp-2"></i><i class="spark sp-3"></i><i class="spark sp-4"></i>
    </div>
    <svg class="edge road-top" viewBox="0 0 1024 36" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0Q512 72 1024 0" fill="none" stroke="url(#g-gold)" stroke-width="1.6"/></svg>
    <div class="wrap">
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}Simple Process{!! $star !!}</span></p><h2>What Happens <span class="hand"><span class="sr">Next</span>{!! $script('next', 'is-gold') !!}</span></h2>{!! $swoosh !!}
            <p class="sub">A clear, pressure-free process from<br> first message to final build.</p></div>
        <ol class="trip" data-track>
            <li class="beam" data-bar aria-hidden="true"><i></i></li>
            <li class="chevs v1" data-at=".38" aria-hidden="true"><i></i><i></i></li><li class="chevs v2" data-at=".72" aria-hidden="true"><i></i><i></i></li>
            @foreach ($next as $i => [$ico, $title, $text])
                <li class="leg" data-at="{{ [.1, .5, .84][$i] }}"><span class="coin4"><b>{{ $i + 1 }}</b><img src="{{ $pic($ico) }}" alt="{{ $title }} icon" width="320" height="320" loading="lazy" decoding="async"></span><div class="pane"><h3>{{ $title }}</h3><p>{{ $text }}</p></div></li>
            @endforeach
        </ol>
    </div>
    <svg class="edge road-bot" viewBox="0 0 1024 14" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0Q420 16 1024 5V15H0Z" fill="#fdf4ec"/></svg>
</section>

{{-- ═════════ BEFORE YOU ASK ═════════ --}}
<section class="know" id="faq" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk kn-l" data-p=".08"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
        <div class="silk kn-l2" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk kn-r" data-p="-.08"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="o kn-ball" data-p=".12" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="head" data-r="up"><p class="eyebrow"><span>{!! $star !!}Good to Know{!! $star !!}</span></p><h2>Before You <span class="hand"><span class="sr">Ask</span>{!! $script('ask', 'is-burg') !!}</span></h2>
            <p class="sub">Quick answers to common questions before we start.</p></div>
        <div class="qas">
            @foreach ($faqs as $i => [$q, $a, $d])
                <div class="qa" data-r="flip" style="--i:{{ $i * 1.5 }}">
                    <h3><button type="button" aria-expanded="false" aria-controls="qa-{{ $i }}"><span class="q-ico i{{ $i }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $i ? 1.5 : 3 }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $d !!}</svg></span>{{ $q }}<span class="plus" aria-hidden="true"></span></button></h3>
                    <div class="ans" id="qa-{{ $i }}"><div><p>{{ $a }}</p></div></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═════════ CALL TO ACTION ═════════ --}}
<section class="last" data-live>
    <div class="last-bg" aria-hidden="true">
        <span class="halo2"></span>
        <div class="silk la-fall" data-r="wipe"><img src="{{ $pic('fall') }}" alt="" width="900" height="420" loading="lazy" decoding="async"></div>
        <div class="silk la-river" data-r="wipe"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <i class="spark sp-5"></i><i class="spark sp-6"></i><i class="spark sp-7"></i>
    </div>
    <svg class="edge last-line" viewBox="0 0 1024 80" preserveAspectRatio="none" aria-hidden="true"><path d="M0 16C60 52 150 68 250 56 330 46 400 38 470 46 580 60 700 84 800 76 900 68 970 40 1024 2" fill="none" stroke="url(#g-gold)" stroke-width="2.400"/></svg>
    <div class="wrap">
        <div class="o la-b1" data-p=".1" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o la-b2" data-p=".16" aria-hidden="true"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="last-t" data-r="up">
            <h2>Your Idea. <span class="hand"><span class="sr">One Message Away.</span>{!! $script('away', 'is-gold') !!}<svg class="curl" viewBox="0 0 60 24" aria-hidden="true"><path d="M2 20C20 24 52 22 56 12 58 5 50 2 47 5" fill="none" stroke="url(#g-pen)" stroke-width="1.600" stroke-linecap="round"/></svg></span></h2>
            <p>Have a CRM, SaaS or API idea?<br>Let’s turn it into a system that works<br>for your business.</p>
            <a href="#contact" class="btn btn-burg big" data-magnet>Start a Project <span class="coin">{!! $arrow !!}</span></a>
        </div>
        <div class="trail tr-4" data-r="trail" aria-hidden="true"><svg viewBox="0 0 100 50"><path pathLength="1" d="M96 6C80 28 58 38 40 34 20 30 26 6 14 6 0 6-2 30 14 36 30 40 40 24 32 14"/></svg></div>
        <div class="o la-plane" data-p="-.06" aria-hidden="true"><div data-r="glide"><img class="float f5" src="{{ $pic('plane') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div></div>
        <div class="o la-coin" aria-hidden="true"><div class="coin5" data-r="spin"><img src="{{ $pic('shake') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div></div>
    </div>
</section>
</main>

@include('layouts.partials.popup')
@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/hero.js')
@js('js/popup.js')
@js('js/select.js')
@js('js/contact-page.js')
</body>
</html>
