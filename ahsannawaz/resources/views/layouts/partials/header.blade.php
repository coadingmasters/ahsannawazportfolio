{{-- The one header of the whole site. Its styles are in public/css/header.css and
     depend on no other stylesheet, so it looks the same on every page. --}}
@php
    $nav = [
        ['Home', url('/'), request()->is('/')],
        ['Projects', route('projects'), request()->is('projects*')],
        ['Services', route('services'), request()->is('services*')],
        ['Packages', route('packages'), request()->is('packages*')],
        ['Tools', route('cost'), request()->is('crm-demo', 'email-domain-check', 'software-cost-calculator', 'hubspot-vs-custom-crm', 'laravel-developer-usa', 'book-a-call*')],
        ['Blog', route('blog'), request()->is('blog*')],
        ['About', route('about'), request()->is('about')],
        ['Contact', route('contact'), request()->is('contact')],
    ];
    // Opens under "Tools". Skills and Process are in the footer.
    $sub = [
        ['Live CRM Demo', 'Try a custom CRM, no signup', route('demo'), 'M4 5h16v11H4zM9 20h6M12 16v4M8 8.500v4M12 8.500v2.500M16 8.500v4'],
        ...(config('mailcheck.live') ? [['Free Email Check', 'Can somebody fake your emails?', route('mailcheck'), 'M12 3c3 2 5.500 2.500 8 2.500 0 7.500-2 12.500-8 15.500-6-3-8-8-8-15.500 2.500 0 5-.5 8-2.500zM8.500 12l2.500 2.500 4.500-5']] : []),
        ['Cost Calculator', 'Your rough price in one minute', route('cost'), 'M6 3h12a1 1 0 0 1 1 1v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM8.500 7h7M8.500 12h.01M12 12h.01M15.500 12h.01M8.500 16.500h.01M12 16.500h.01M15.500 16.500h.01'],
        ['HubSpot vs Custom CRM', 'What is cheaper for your team', route('hubspot'), 'M4 20h16M7 16.500V11M12 16.500V5M17 16.500V8.500'],
        ['Book a Free Call', 'Pick a day and a time', route('book'), 'M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zM4 10h16M8.500 3v4M15.500 3v4'],
        ['For US Clients', 'Prices in dollars, calls in your time', route('usa'), 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM3 12h18M12 3c5 5.500 5 12.500 0 18M12 3c-5 5.500-5 12.500 0 18'],
    ];
@endphp
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
    <linearGradient id="g-gold" x1="0" x2="1"><stop stop-color="#f3d59b"/><stop offset=".3" stop-color="#b9782f"/><stop offset=".6" stop-color="#e9bb72"/><stop offset="1" stop-color="#d9a55c" stop-opacity=".25"/></linearGradient>
    <linearGradient id="g-ico" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#e3ab63"/><stop offset="1" stop-color="#9f6426"/></linearGradient>
    <linearGradient id="g-orbit" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#ffe6b0"/><stop offset=".35" stop-color="#c98433"/><stop offset=".65" stop-color="#ffdf9f"/><stop offset="1" stop-color="#a6651f"/></linearGradient>
</defs></svg>

<a class="hd-skip" href="#main-content">Skip to content</a>
<header class="hd" id="siteHeader">
    <div class="hd-in">
        <a href="{{ url('/') }}" class="hd-logo" aria-label="Ahsan Nawaz, Laravel CRM and SaaS developer, home">
            <img src="{{ asset('images/brand/ai-header-580.webp') }}" srcset="{{ asset('images/brand/ai-header-290.webp') }} 290w, {{ asset('images/brand/ai-header-580.webp') }} 580w, {{ asset('images/brand/ai-header-870.webp') }} 870w" sizes="290px" width="290" height="51" alt="Ahsan Nawaz" fetchpriority="high">
        </a>
        <nav class="hd-nav" aria-label="Primary">
            @foreach ($nav as [$label, $href, $on])
                @if ($label === 'Tools')
                    <div class="hd-has" id="hdMore"><a href="{{ $href }}" @if ($on) class="on" @if ($href === url()->current()) aria-current="page" @endif @endif>{{ $label }}<i class="hd-more" style="display:inline-block;width:.44em;height:.44em;margin-left:.42em" aria-hidden="true"></i></a>
                        {{-- Hidden until it is needed, so it never shows before the styles are there. --}}
                        <div class="hd-sub" hidden>@foreach ($sub as [$name, $line, $to, $icon])<a href="{{ $to }}" @if ($to === url()->current()) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg><span><b>{{ $name }}</b><small>{{ $line }}</small></span></a>@endforeach</div>
                    </div>
                @else
                    <a href="{{ $href }}" @if ($on) class="on" @if ($href === url()->current()) aria-current="page" @endif @endif>{{ $label }}</a>
                @endif
            @endforeach
        </nav>
        <a href="{{ route('contact') }}" class="hd-hire">Hire Me <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h17m-6-6 6 6-6 6"/></svg></a>
        <button type="button" class="hd-burger" data-drawer-open aria-label="Menu" aria-expanded="false" aria-controls="drawer"><i></i><i></i></button>
    </div>
    <span class="hd-line" id="readLine" aria-hidden="true"></span>
</header>
@include('layouts.partials.drawer')
@js('js/header.js')
