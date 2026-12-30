@php
    extract(App\Support\Draw::kit());
    $social = App\Support\Social::all();
    $c = config('mailcheck');
    $read = App\Models\Post::published()->whereIn('slug', $c['read'])->get()->sortBy(fn ($post) => array_search($post->slug, $c['read'], true));
    $faqs = [
        ['Can somebody really send an email from my address?', 'Yes. The sender name of an email is only text, and every server can write it. What stops a fake is your DNS: with SPF, DKIM and a DMARC line that says "quarantine" or "reject", mail services can see that it is not from you and put it away.'],
        ['Is this email check free?', 'Yes, and you do not have to sign up. You type a domain and get the whole answer with the exact lines to copy. Nobody asks for your email address.'],
        ['Do you save my domain?', 'No list is kept. The answer stays on my server for two minutes, so a second click is fast, then it is gone. To get the answer my server asks the public DNS service of Google, or of Cloudflare when Google does not answer.'],
        ['Can the check break my email?', 'No. It only reads public DNS lines, like every mail service does. It sends no email and changes nothing. Only you can change your DNS.'],
        ['What is the difference between SPF, DKIM and DMARC?', 'SPF is the list of servers that may send for you. DKIM is a signature on every email. DMARC tells mail services what to do when an email passes neither of the two in your name: nothing, spam folder or refuse.'],
        ['Why does the check say it cannot find my DKIM key?', 'DNS has no list of DKIM keys. You have to know the name of a key to find it, and every service uses its own names. The check asks for '.count($c['selectors']).' usual ones. Paste a real email from you into the second check on this page, there the name is written.'],
        ['Should I use p=reject at once?', 'No, not when you send emails from your domain. Start with p=none and a report address for at least a month, then use quarantine for as long. When people in your company write to mailing lists, the standard advises to stay with quarantine.'],
        ['I did all of this and still land in spam. Why?', 'SPF, DKIM and DMARC show who you are, not if people like your emails. Mail services also look at spam complaints, old address lists, the text and the past of your server. A DNS check cannot see these things.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('layouts.partials.seo', [
        'title' => 'Free Email Domain Check',
        'titleFull' => 'Free SPF, DKIM and DMARC Check in Plain Words | Ahsan Nawaz',
        'description' => 'Can somebody send emails in your name? Type your domain, see the answer in plain words and copy the exact SPF and DMARC line that stops fakes. No signup.',
        'keywords' => 'email domain check, SPF check, DKIM check, DMARC check, SPF DKIM DMARC checker, email spoofing test, DMARC record',
        'themeColor' => '#fdf4ea',
        'crumbs' => [['Email Setup', route('service', 'postal-smtp')]],
        'faqs' => $faqs,
        'schema' => [[
            '@type' => 'WebApplication',
            '@id' => route('mailcheck').'#tool',
            'name' => 'Free Email Domain Check',
            'url' => route('mailcheck'),
            'applicationCategory' => 'SecurityApplication',
            'operatingSystem' => 'Any',
            'browserRequirements' => 'Requires JavaScript',
            'description' => 'Reads the SPF, DKIM and DMARC lines of a domain, says in plain words if strangers can send emails in its name, and gives the exact DNS lines to change.',
            'featureList' => ['SPF check with all includes and the limit of 10 lookups', 'DMARC check by RFC 9989', 'DKIM keys and their length', 'Ready DNS lines to copy', 'Reads the header of a real email in the browser'],
            'offers' => ['@type' => 'Offer', 'price' => 0, 'priceCurrency' => 'USD'],
            'provider' => ['@id' => url('/').'#person'],
            'citation' => array_column($c['sources'], 1),
        ]],
    ])
    @include('layouts.partials.premium-head')
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin-italic.woff2') }}">
    @styles('mail-check')
</head>
<body class="home pk cc">
@include('layouts.partials.header')

<main id="main-content">

{{-- ═════════ THE CHECK ═════════ --}}
<section class="cc-top mk-top" id="top" data-live>
    @include('layouts.partials.hero-back')
    <div class="cc-in">
        <header class="cc-head">
            <p class="pk-eye in" style="--i:0">Free Email Check</p>
            <h1><span class="ln"><span style="--i:1">Can Somebody Send</span></span> <span class="ln"><span style="--i:2"><em>Emails in Your Name?{!! $swoosh !!}</em></span></span></h1>
            <p class="cc-lead in" style="--i:3">Type your domain. You get a clear answer and the exact line that stops fakes.</p>
        </header>

        <form class="mk-form in" style="--i:4" data-check action="{{ route('mailcheck.run') }}" novalidate>
            <label for="mk-domain">Your domain or email address</label>
            <span><x-hi n="globe"/><input id="mk-domain" name="domain" type="text" inputmode="url" maxlength="300" autocomplete="off" autocapitalize="none" spellcheck="false" placeholder="yourcompany.com" aria-describedby="mk-hint"><button type="submit" class="pk-btn burg"><b>Check It</b> <x-hi n="arrow"/></button></span>
            <p id="mk-hint" class="mk-hint" data-hint role="status">Free, no signup. It only reads public DNS and sends no email.</p>
        </form>
        <noscript><p class="mk-hint">Please turn on JavaScript to use the check.</p></noscript>

        <div class="mk-out" data-out aria-live="polite">
            <ol class="mk-three">
                @foreach ([['search', 'You type a domain', 'Also a web address or an email address, both work.'], ['shield', 'I read its public DNS', 'SPF with everything inside, DKIM keys, DMARC and more.'], ['copy', 'You copy the line', 'With the name, the value and the place where it goes.']] as [$icon, $name, $text])<li><x-hi :n="$icon"/><b>{{ $name }}</b><span>{{ $text }}</span></li>@endforeach
            </ol>
        </div>
    </div>
</section>

{{-- ═════════ A REAL EMAIL ═════════ --}}
<section class="po cc-own mk-real" id="real-email" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">Second Check</p><h2>Now Test <em>a Real Email{!! $swoosh !!}</em></h2><p>DNS shows what should happen. A real email shows what did happen. Send one from your company to a Gmail address and paste its header here.</p></header>
        <div class="mk-paste" data-r="up" style="--i:2">
            <form data-head onsubmit="return false">
                <label for="mk-header">Header of the email</label>
                <textarea id="mk-header" rows="9" spellcheck="false" autocomplete="off" placeholder="Delivered-To: …&#10;Authentication-Results: mx.google.com; dkim=pass …&#10;From: …"></textarea>
                <p><button type="submit" class="pk-btn burg">Read It <x-hi n="arrow"/></button><small>It stays in your browser. Nothing of it is sent.</small></p>
            </form>
            <div class="mk-read" data-read aria-live="polite">
                <h3>Where to find it</h3>
                <dl>
                    <div><dt>Gmail</dt><dd>Open the email on a computer, press the three dots at the top right, then "Show original" and "Copy to clipboard".</dd></div>
                    <div><dt>Outlook.com</dt><dd>Open the email, press the three dots, then View and "View message source".</dd></div>
                    <div><dt>Yahoo</dt><dd>Open the email, press the three dots, then "View raw message".</dd></div>
                </dl>
            </div>
        </div>
    </div>
</section>

{{-- ═════════ THREE LINES ═════════ --}}
<section class="po po-dark hv-say mk-jobs" id="spf-dkim-dmarc" data-live>
    <div class="pk-wrap">
        <header class="po-head" data-r="up"><p class="pk-eye">In Plain Words</p><h2>Three Lines, <em>Three Jobs{!! $swoosh !!}</em></h2><p>All three are short texts in the DNS of your domain. Only together they stop a fake.</p></header>
        <ol data-r="up" style="--i:2">
            <li><h3>SPF</h3><b>The guest list</b><p>It names the servers that may send for you. Alone it is not enough: it looks at an address inside the email that your reader never sees.</p></li>
            <li><h3>DKIM</h3><b>The seal</b><p>Your mail service signs every email. When somebody changes the text on the way, the seal is broken. It also survives when an email is forwarded.</p></li>
            <li><h3>DMARC</h3><b>The rule at the door</b><p>It connects the two with the name your reader sees. And it says what happens to a fake: nothing, spam folder or refuse.</p></li>
        </ol>
    </div>
</section>

{{-- ═════════ WHAT IT CANNOT SEE, AND THE SOURCES ═════════ --}}
<section class="po cc-list" id="how-it-works" data-live>
    <div class="pk-wrap hv-nums">
        <header data-r="up"><p class="pk-eye">How It Works</p><h2>What You Can <em>Trust Here{!! $swoosh !!}</em></h2>
            <p>The check follows the official standards and the rules of the big mail services. I read them last on <time datetime="{{ $c['checked'] }}">{{ Illuminate\Support\Carbon::parse($c['checked'])->format('F j, Y') }}</time>.</p>
            <ul class="hv-src">@foreach ($c['sources'] as [$name, $url])<li><a href="{{ $url }}" target="_blank" rel="noopener">{{ $name }} <x-hi n="arrow"/></a></li>@endforeach</ul>
        </header>
        <dl data-r="up" style="--i:2">
            <div><dt>DMARC of 2026</dt><dd>In May 2026 the old DMARC text was replaced by RFC 9989. This check already works by the new one: it walks up the DNS tree, knows the new test mode and the rule for invented names, and tells you when a word in your line is out of date.</dd></div>
            <div><dt>SPF to the end</dt><dd>It opens every include, counts all DNS lookups, and finds an open door even when it is hidden in the line of another company.</dd></div>
            <div><dt>DKIM, honestly</dt><dd>Nobody can list all DKIM keys of a domain. I ask for {{ count($c['selectors']) }} usual names. When I find none, I say "please check" and not "missing", except when DNS proves that there is none.</dd></div>
            <div><dt>What it cannot see</dt><dd>If your emails land in the inbox. That also depends on spam complaints, your address list, the text and the past of your server. And every mail service decides for itself in the end.</dd></div>
            <div><dt>Your privacy</dt><dd>My server asks the public DNS service of Google, or of Cloudflare when Google does not answer. They get the domain name, nothing about you. I keep the answer for two minutes and then it is gone.</dd></div>
            <div><dt>Who made it</dt><dd>I am Ahsan Nawaz, a Laravel developer. I build CRM and email systems and <a href="{{ route('service', 'postal-smtp') }}">set up mail servers</a>. You can write to me when you find a mistake: <a href="{{ route('contact') }}">contact</a>.</dd></div>
        </dl>
    </div>
</section>

@if ($read->isNotEmpty())
{{-- ═════════ GOOD TO READ ═════════ --}}
<section class="po dm-read" id="read" data-live>
    <div class="pk-wrap">
        <header data-r="up"><p class="pk-eye">Good to Read</p><h2>Understand <em>Your Answer{!! $swoosh !!}</em></h2></header>
        <ul data-r="up" style="--i:2">@foreach ($read as $post)<li><a href="{{ route('post', $post) }}"><b>{{ $post->title }}</b><span>{{ $post->summary }}</span><small>{{ $post->read_minutes }} min read <x-hi n="arrow"/></small></a></li>@endforeach</ul>
    </div>
</section>
@endif

@include('layouts.partials.free-call')

@include('layouts.partials.faqs', ['askA' => 'About This', 'askB' => 'Email Check'])
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/mail-check.js')
</body>
</html>
