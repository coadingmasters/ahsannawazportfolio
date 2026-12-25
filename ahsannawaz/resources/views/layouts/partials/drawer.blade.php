{{-- Side menu for phones and tablets, the same on every page. Slides in from the
     left. It stays `hidden` until the first tap, so it never affects loading. --}}
@php
    $home = request()->is('/');
    $rows = [
        ['Home', url('/'), $home, 'M12 3.2 2.8 11h2.4v9h5v-5.5h3.6V20h5v-9h2.4z'],
        ['Projects', route('projects'), request()->is('projects*'), 'M3 5.5A1.5 1.5 0 0 1 4.5 4H9l2 2.2h8.5A1.5 1.5 0 0 1 21 7.7V9H3zM3 10.5h18v8a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18.5z'],
        ['Services', route('services'), request()->is('services'), 'M12 3 2.5 7.7 12 12.4l9.5-4.7zM4.6 10.9l-2.1 1 9.5 4.7 9.5-4.7-2.1-1L12 14.6zM4.6 15.1l-2.1 1L12 20.8l9.5-4.7-2.1-1L12 18.8z'],
        ['Skills', route('skills'), request()->is('skills'), 'M8.2 6.3 6.7 4.9 0 12l6.7 7.1 1.5-1.4L2.8 12zM15.8 6.3l1.5-1.4L24 12l-6.7 7.1-1.5-1.4 5.4-5.7zM13.2 3.4l2 .5-4.4 16.7-2-.5z'],
        ['Process', route('process'), request()->is('process'), 'M4 1.500a3.500 3.500 0 0 1 3.350 2.500H17a5 5 0 0 1 0 10H7a3 3 0 0 0 0 6h9.650a3.500 3.500 0 1 1 0 2H7A5 5 0 0 1 7 12h10a3 3 0 0 0 0-6H7.350A3.500 3.500 0 1 1 4 1.500z'],
        ['Blog', route('blog'), request()->is('blog*'), 'M4.5 3h10L20 8.500V20a1 1 0 0 1-1 1H4.500a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM7 10.500h9.500V12H7zM7 13.500h9.500V15H7zM7 16.500h6V18H7z'],
        ['About', route('about'), request()->is('about'), 'M12 3.5a4.3 4.3 0 1 1 0 8.6 4.3 4.3 0 0 1 0-8.6zM3.8 20.5c0-4.2 3.4-6.9 8.2-6.9s8.2 2.7 8.2 6.9z'],
        ['Contact', route('contact'), request()->is('contact'), 'M3 5h18a1 1 0 0 1 1 1v.6l-10 6-10-6V6a1 1 0 0 1 1-1zm-1 4 10 6 10-6v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z'],
    ];
    $go = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-5.5-5.5L19 12l-5.5 5.5"/></svg>';
    $mail = config('legal.email');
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
                @endforeach
            </nav>
            <span class="dw-rule" style="--n:9" aria-hidden="true"></span>
            <a class="dw-btn dw-hire" style="--n:10" href="{{ route('contact') }}">Hire Me<span>{!! $go !!}</span></a>
            <a class="dw-btn dw-start" style="--n:11" href="{{ route('contact') }}">Start a Project<span>{!! $go !!}</span></a>
            <a class="dw-mail" style="--n:12" href="mailto:{{ $mail }}">
                <span class="dw-round"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="{{ $rows[6][3] }}"/></svg></span>
                <span><b>{{ Str::before($mail, '@') }}<wbr>{{ '@'.Str::after($mail, '@') }}</b><small><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5.3l3.3 2"/></svg>Replies within 24 hours</small></span>
            </a>
            <div class="dw-social" style="--n:13">
                @if (config('social.linkedin'))<a class="dw-round" href="{{ config('social.linkedin') }}" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M4.5 9H8v11H4.5zM6.250 3.8a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM10 9h3.3v1.5c.6-1 1.8-1.8 3.5-1.8 3 0 4.2 1.8 4.2 5V20h-3.5v-5.7c0-1.6-.5-2.6-1.9-2.6-1.5 0-2.1 1.1-2.1 2.6V20H10z"/></svg></a>@endif
                @if (config('social.github'))<a class="dw-round" href="{{ config('social.github') }}" target="_blank" rel="noopener" aria-label="GitHub"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.5a10.5 10.5 0 0 0-3.3 20.5c.5.1.7-.2.7-.5v-2c-2.9.6-3.5-1.2-3.5-1.2-.5-1.2-1.2-1.5-1.2-1.5-1-.7.1-.7.1-.7 1 .1 1.6 1.1 1.6 1.1 1 1.6 2.5 1.2 3.1.9.1-.7.4-1.2.7-1.4-2.4-.3-4.8-1.2-4.8-5.2 0-1.2.4-2.1 1.1-2.8-.1-.3-.5-1.4.1-2.9 0 0 .9-.3 2.9 1.1a10 10 0 0 1 5.3 0c2-1.4 2.9-1.1 2.9-1.1.6 1.5.2 2.6.1 2.9.7.7 1.1 1.7 1.1 2.8 0 4-2.5 4.9-4.8 5.2.4.3.7 1 .7 1.9v2.9c0 .3.2.6.7.5A10.5 10.5 0 0 0 12 1.5z"/></svg></a>@endif
                {{-- Shows by itself once the number is filled in in config/social.php. --}}
                @if (config('social.whatsapp'))<a class="dw-round" href="https://wa.me/{{ config('social.whatsapp') }}?text={{ rawurlencode(config('social.whatsapp_message')) }}" target="_blank" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 1.8a8.2 8.2 0 1 1-4.2 15.2l-.3-.2-2.9.8.8-2.9-.2-.3A8.2 8.2 0 0 1 12 3.8zM8.5 7.3c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.2 5 4.4 2.5 1 3 .8 3.5.7.6 0 1.7-.7 2-1.4.2-.7.2-1.2.2-1.4-.1-.1-.3-.2-.6-.3l-2-1c-.3-.1-.5-.1-.7.2l-.9 1.1c-.2.2-.3.2-.6.1-.3-.2-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.5-.5.3-.5c.1-.2 0-.4 0-.5l-.9-2.2c-.3-.6-.5-.6-.7-.6z"/></svg></a>@endif
                <a class="dw-round" href="mailto:{{ $mail }}" aria-label="Email"><svg viewBox="0 0 24 24" fill="currentColor"><path d="{{ $rows[6][3] }}"/></svg></a>
            </div>
            <p class="dw-copy" style="--n:14">&copy; {{ date('Y') }} Ahsan Nawaz</p>
        </div>
    </div>
</div>
@js('js/drawer.js')
