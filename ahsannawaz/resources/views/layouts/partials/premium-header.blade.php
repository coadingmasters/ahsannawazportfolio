{{-- Header of the pages with the 3D design. $active: the menu item of this page. --}}
@php
    $home = $active === 'home';
    $at = fn (string $id) => ($home ? '' : url('/')).'#'.$id;
    $nav = [
        ['Home', url('/'), 'home'], ['Work', $at('work'), 'work'], ['Services', $home ? '#services' : route('services'), 'services'],
        ['Process', $active === 'services' ? '#process' : $at('process'), 'process'], ['About', route('about'), 'about'], ['Contact', route('contact'), 'contact'],
    ];
    if ($active === 'skills') {
        // The design shows these two here instead of Process and About.
        $nav[3] = ['Skills', route('skills'), 'skills'];
        if (App\Models\Post::published()->exists()) {
            $nav[4] = ['Blog', route('blog'), 'blog'];
        }
    }
    $arrow = '<svg class="arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h17m-6-6 6 6-6 6"/></svg>';
@endphp
<svg width="0" height="0" class="defs" aria-hidden="true"><defs>
    <linearGradient id="g-gold" x1="0" x2="1"><stop stop-color="#f3d59b"/><stop offset=".3" stop-color="#b9782f"/><stop offset=".6" stop-color="#e9bb72"/><stop offset="1" stop-color="#d9a55c" stop-opacity=".25"/></linearGradient>
    <linearGradient id="g-ico" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#e3ab63"/><stop offset="1" stop-color="#9f6426"/></linearGradient>
    <linearGradient id="g-orbit" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#ffe6b0"/><stop offset=".35" stop-color="#c98433"/><stop offset=".65" stop-color="#ffdf9f"/><stop offset="1" stop-color="#a6651f"/></linearGradient>
</defs></svg>

<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header" id="mainHeader">
    <div class="wrap bar">
        <a href="{{ url('/') }}" class="brand" aria-label="Ahsan Nawaz, Laravel CRM and SaaS developer, home">
            <img src="{{ asset('images/brand/ai-header-580.webp') }}" srcset="{{ asset('images/brand/ai-header-290.webp') }} 290w, {{ asset('images/brand/ai-header-580.webp') }} 580w, {{ asset('images/brand/ai-header-870.webp') }} 870w" sizes="290px" width="290" height="51" alt="Ahsan Nawaz" fetchpriority="high">
        </a>
        <nav class="nav" id="nav" aria-label="Primary">
            @foreach ($nav as [$label, $href, $spy])
                <a href="{{ $href }}" @if ($home && ! in_array($spy, ['about', 'contact'])) data-spy="{{ $spy }}" @endif @class(['on' => $spy === $active])>{{ $label }}</a>
            @endforeach
        </nav>
        @if (in_array($active, ['home', 'services', 'skills', 'contact']))<a href="{{ $active === 'contact' ? '#contact' : route('contact') }}" class="btn btn-burg hire" data-magnet>Hire Me <span class="coin">{!! $arrow !!}</span></a>@endif
        <button class="burger" data-drawer-open aria-label="Menu" aria-expanded="false" aria-controls="drawer"><i></i><i></i></button>
    </div>
    <span class="progress" id="progress" aria-hidden="true"></span>
</header>
@include('layouts.partials.drawer')
