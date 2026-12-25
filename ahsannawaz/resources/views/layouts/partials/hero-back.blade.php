{{-- The moving background of a page hero: silk, thin gold lines and a few pearls. $corner adds the burgundy corner. --}}
<div class="hx-back" aria-hidden="true">
    <span class="hx-glow"></span>
    <div class="hx-silk" data-p=".05"><img src="{{ asset('images/home/silk-cream.webp') }}" alt="" width="1100" height="460"></div>
    <div class="hx-silk two" data-p=".08"><img src="{{ asset('images/home/silk-cream.webp') }}" alt="" width="1100" height="460"></div>
    <svg class="hx-lines" viewBox="0 0 1366 620" preserveAspectRatio="xMidYMax slice" fill="none"><path pathLength="100" d="M-20 470C160 640 420 600 640 470S1060 330 1400 470"/><path pathLength="100" d="M-20 500C180 660 460 610 680 480S1100 370 1400 510"/><path pathLength="100" class="run" d="M-20 470C160 640 420 600 640 470S1060 330 1400 470"/></svg>
    @if ($corner ?? false)<svg class="hx-corner {{ $corner }}" viewBox="0 0 400 200" preserveAspectRatio="none"><defs><linearGradient id="hx-c" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#a3183f"/><stop offset="1" stop-color="#4b071b"/></linearGradient></defs><path d="M0 0C50 110 190 180 400 200H0Z" fill="url(#hx-c)"/><path d="M0 0C50 110 190 180 400 200" fill="none" stroke="#e2b374" stroke-width="2"/></svg>@endif
    <i class="hx-pearl p1"></i><i class="hx-pearl p2"></i><i class="hx-pearl p3"></i>
</div>
