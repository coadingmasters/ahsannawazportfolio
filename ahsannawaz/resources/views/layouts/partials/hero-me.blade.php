{{-- The portrait in its arch, with gold lines that draw themselves and beads that run along them.
     $alt says who is on the picture, $plate (default true) shows the name under it. --}}
@php $track = 'M220 4A216 216 0 0 1 436 220V544A216 216 0 0 1 4 544V220A216 216 0 0 1 220 4Z'; @endphp
<svg class="hx-ring" viewBox="0 0 440 764" fill="none" aria-hidden="true">
    <defs><linearGradient id="hx-g" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#f3d9a4"/><stop offset=".3" stop-color="#c38a3c"/><stop offset=".55" stop-color="#f8e3b8"/><stop offset=".8" stop-color="#b9792f"/><stop offset="1" stop-color="#eccb8d"/></linearGradient></defs>
    <path pathLength="100" stroke="url(#hx-g)" stroke-width="1.6" d="{{ $track }}"/>
    <rect pathLength="100" x="13" y="13" width="414" height="738" rx="207" stroke="url(#hx-g)" stroke-width="3"/>
    <rect pathLength="100" x="22" y="22" width="396" height="720" rx="198" stroke="url(#hx-g)" stroke-width="1.6"/>
    <path class="spark" pathLength="100" stroke="#fff3cf" stroke-width="3" d="{{ $track }}"/>
</svg>
<div class="hx-arch">
    <span class="hx-halo" aria-hidden="true"></span>
    <img class="hx-photo" src="{{ asset('images/about/me.webp') }}" srcset="{{ asset('images/about/me-480.webp') }} 480w, {{ asset('images/about/me.webp') }} 601w" sizes="(max-width: 860px) 46vw, 210px" width="601" height="1088" alt="{{ $alt ?? 'Ahsan Nawaz, Laravel CRM and SaaS developer, in a black suit with his arms crossed' }}" fetchpriority="high">
    <span class="hx-shine" aria-hidden="true"></span>
</div>
<svg class="hx-ring beads" viewBox="0 0 440 764" aria-hidden="true"><defs><radialGradient id="hx-b" cx=".36" cy=".3" r=".8"><stop stop-color="#fff0c4"/><stop offset=".5" stop-color="#d29a45"/><stop offset="1" stop-color="#8d5a1e"/></radialGradient></defs><circle r="8" fill="url(#hx-b)"/><circle r="6" fill="url(#hx-b)"/></svg>
@if ($plate ?? true)<p class="hx-plate"><b>Ahsan Nawaz</b><span>Laravel CRM and SaaS Developer</span></p>@endif
