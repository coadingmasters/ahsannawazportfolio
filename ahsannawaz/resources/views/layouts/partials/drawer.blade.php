{{-- Side menu for phones and tablets, the same on every page. Slides in from the
     left. It stays `hidden` until the first tap, so it never affects loading. --}}
@php
    $home = request()->is('/');
    $rows = [
        ['Home', url('/'), $home, 'M12 3.2 2.8 11h2.4v9h5v-5.5h3.6V20h5v-9h2.4z'],
        ['Projects', route('projects'), request()->is('projects*'), 'M3 5.5A1.5 1.5 0 0 1 4.5 4H9l2 2.2h8.5A1.5 1.5 0 0 1 21 7.7V9H3zM3 10.5h18v8a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18.5z'],
        ['Services', route('services'), request()->is('services*'), 'M12 3 2.5 7.7 12 12.4l9.5-4.7zM4.6 10.9l-2.1 1 9.5 4.7 9.5-4.7-2.1-1L12 14.6zM4.6 15.1l-2.1 1L12 20.8l9.5-4.7-2.1-1L12 18.8z'],
        ['Packages', route('packages'), request()->is('packages*'), 'M12 2.500 3 7v10l9 4.500L21 17V7zm0 2.200L17.800 7.600 15.500 8.800 9.700 5.900zM8 6.700l5.800 2.900L12 10.500 6.200 7.600zM4.800 9 11.200 12.200v6.700L4.800 15.900zm14.400 0v6.900l-6.400 3v-6.700z'],
        ['Tools', route('cost'), request()->is('crm-demo', 'email-domain-check', 'software-cost-calculator', 'hubspot-vs-custom-crm', 'laravel-developer-usa', 'book-a-call*'), 'M4 2h16a1.500 1.500 0 0 1 1.500 1.500v17A1.500 1.500 0 0 1 20 22H4a1.500 1.500 0 0 1-1.500-1.500v-17A1.500 1.500 0 0 1 4 2zm2 3v4h12V5zm0 6.500v2.500h3v-2.500zm4.500 0v2.500h3v-2.500zm4.500 0v2.500h3v-2.500zM6 16v2.500h3V16zm4.500 0v2.500h3V16zm4.500 0v2.500h3V16z'],
        ['Blog', route('blog'), request()->is('blog*'), 'M4.5 3h10L20 8.500V20a1 1 0 0 1-1 1H4.500a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM7 10.500h9.500V12H7zM7 13.500h9.500V15H7zM7 16.500h6V18H7z'],
        ['About', route('about'), request()->is('about'), 'M12 3.5a4.3 4.3 0 1 1 0 8.6 4.3 4.3 0 0 1 0-8.6zM3.8 20.5c0-4.2 3.4-6.9 8.2-6.9s8.2 2.7 8.2 6.9z'],
        ['Contact', route('contact'), request()->is('contact'), 'M3 5h18a1 1 0 0 1 1 1v.6l-10 6-10-6V6a1 1 0 0 1 1-1zm-1 4 10 6 10-6v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z'],
    ];
    $go = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-5.5-5.5L19 12l-5.5 5.5"/></svg>';
    $mail = config('legal.email');
    $envelope = $rows[array_key_last($rows)][3];
@endphp
<div class="dw" id="drawer" role="dialog" aria-modal="true" aria-label="Menu" hidden>
    <div class="dw-veil" data-drawer-close></div>
    <div class="dw-panel" id="drawerPanel">
        <span class="dw-edge" aria-hidden="true"></span>
        <div class="dw-scroll">
            <div class="dw-top" style="--n:0">
                <a href="{{ url('/') }}" aria-label="Ahsan Nawaz, home"><img src="{{ asset('images/brand/ai-footer-580.webp') }}" width="580" height="102" alt="Ahsan Nawaz" loading="lazy" decoding="async"></a>
                <button type="button" class="dw-x" data-drawer-close aria-label="Close menu"><i></i><i></i></button>
            </div>
            <div class="dw-me" style="--n:1">
                <span class="dw-face"><img src="{{ asset('images/brand/avatar.webp') }}" width="216" height="216" alt="" loading="lazy" decoding="async"></span>
                <span><b>Ahsan Nawaz</b><small>Laravel CRM &amp; SaaS Developer</small><em><i></i>Available for New Projects</em></span>
                <svg class="dw-wisp" viewBox="0 0 300 46" fill="none" aria-hidden="true"><path d="M0 14C46 44 96 44 150 26S250 6 300 20"/><path d="M0 24C50 50 110 42 160 26S260 14 300 30"/><path d="M0 32C60 48 120 38 190 24"/></svg>
            </div>
            <nav class="dw-nav" aria-label="Mobile">
                @foreach ($rows as $i => [$label, $href, $on, $icon])
                    <a href="{{ $href }}" style="--n:{{ $i + 2 }}" @class(['on' => $on]) @if ($on) aria-current="page" @endif><span class="dw-ico"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $icon }}"/></svg></span>{{ $label }}<svg class="dw-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 5.5 6.5 6.5L9 18.5"/></svg></a>
                    @if ($label === 'Tools')
                        <div class="dw-sub" style="--n:{{ $i + 2 }}">@foreach (['Live CRM Demo' => route('demo'), ...(config('mailcheck.live') ? ['Free Email Check' => route('mailcheck')] : []), 'Cost Calculator' => route('cost'), 'HubSpot vs Custom CRM' => route('hubspot'), 'Book a Free Call' => route('book'), 'For US Clients' => route('usa')] as $name => $to)<a href="{{ $to }}" @if ($to === url()->current()) aria-current="page" @endif>{{ $name }}</a>@endforeach</div>
                    @endif
                @endforeach
            </nav>
            <span class="dw-rule" style="--n:10" aria-hidden="true"></span>
            <a class="dw-btn dw-hire" style="--n:11" href="{{ route('contact') }}">Hire Me<span>{!! $go !!}</span></a>
            <a class="dw-btn dw-start" style="--n:12" href="{{ route('contact') }}">Start a Project<span>{!! $go !!}</span></a>
            @if ($hasCv)<a class="dw-btn dw-cv" style="--n:13" href="{{ route('cv.download') }}">Download CV<span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3.500v12m-5-5 5 5 5-5M4.500 20.500h15"/></svg></span></a>@endif
            <a class="dw-mail" style="--n:13" href="mailto:{{ $mail }}">
                <span class="dw-round"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="{{ $envelope }}"/></svg></span>
                <span><b>{{ Str::before($mail, '@') }}<wbr>{{ '@'.Str::after($mail, '@') }}</b><small><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5.3l3.3 2"/></svg>Replies within 24 hours</small></span>
            </a>
            <div class="dw-social" style="--n:14">
                @foreach (App\Support\Social::LINKS as $key => $name)
                    @if ($social[$key])<a class="dw-round" href="{{ $social[$key] }}" target="_blank" rel="noopener" aria-label="{{ $name }}"><x-soc :n="$key"/></a>@endif
                @endforeach
                @if ($social['whatsapp'])<a class="dw-round" href="{{ App\Support\Social::chat($social) }}" data-talk="{{ route('chat') }}" target="_blank" rel="noopener" aria-label="WhatsApp"><x-soc n="whatsapp"/></a>@endif
                <a class="dw-round" href="mailto:{{ $mail }}" aria-label="Email"><svg viewBox="0 0 24 24" fill="currentColor"><path d="{{ $envelope }}"/></svg></a>
            </div>
            <p class="dw-copy" style="--n:15">&copy; {{ date('Y') }} Ahsan Nawaz</p>
        </div>
    </div>
</div>
@js('js/drawer.js')
