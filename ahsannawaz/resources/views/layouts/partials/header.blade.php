{{-- The one header of the whole site. Its styles are in public/css/header.css and
     depend on no other stylesheet, so it looks the same on every page. --}}
@php
    $nav = [
        ['Home', url('/'), request()->is('/')],
        ['Projects', route('projects'), request()->is('projects*')],
        ['Services', route('services'), request()->is('services*')],
        ['Packages', route('packages'), request()->is('packages*')],
        ['Skills', route('skills'), request()->is('skills')],
        ['Process', route('process'), request()->is('process')],
        ['Blog', route('blog'), request()->is('blog*')],
        ['About', route('about'), request()->is('about')],
        ['Contact', route('contact'), request()->is('contact')],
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
            @foreach ($nav as [$label, $href, $on])<a href="{{ $href }}" @if ($on) class="on" @if ($href === url()->current()) aria-current="page" @endif @endif>{{ $label }}</a>@endforeach
        </nav>
        <a href="{{ route('contact') }}" class="hd-hire">Hire Me <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h17m-6-6 6 6-6 6"/></svg></a>
        <button type="button" class="hd-burger" data-drawer-open aria-label="Menu" aria-expanded="false" aria-controls="drawer"><i></i><i></i></button>
    </div>
    <span class="hd-line" id="readLine" aria-hidden="true"></span>
</header>
@include('layouts.partials.drawer')
@js('js/header.js')
