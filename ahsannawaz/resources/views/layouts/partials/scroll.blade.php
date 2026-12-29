{{-- The page's own scrollbar (computers) and the rocket back to the top (every device).
     Styles: public/css/scrollbar.css, motion: public/js/scroll.js. Without scripts the normal bar stays. --}}
<div class="sc" id="pageBar" aria-hidden="true" hidden>
    <canvas class="sc-dust"></canvas>
    <div class="sc-rail"><i class="sc-fill"></i></div>
    <div class="sc-thumb"><i class="sc-tail"></i><span class="sc-skin"><i class="sc-flow"></i></span><i class="sc-cap"></i><i class="sc-cap"></i></div>
    <div class="sc-orb"><b>0</b></div>
</div>
<div class="up-float">
    <a class="up" id="toTop" href="#top" aria-label="Back to top">
        <svg class="up-ring" viewBox="0 0 80 80" aria-hidden="true"><circle cx="40" cy="40" r="36"/><circle class="up-go" cx="40" cy="40" r="36" pathLength="1"/></svg>
        <span class="up-disc" aria-hidden="true"></span>
        <span class="up-puff" aria-hidden="true">@for ($i = 0; $i < 9; $i++)<i style="--n:{{ $i }}"></i>@endfor</span>
        <span class="up-ship" aria-hidden="true"><span class="up-fire"><i></i><i></i><i></i></span><img src="{{ asset('images/home/rocket.webp') }}" alt="" width="92" height="92" loading="lazy" decoding="async"></span>
        <span class="up-tag" aria-hidden="true">Top</span>
    </a>
</div>
<script>{!! file_get_contents(public_path('js/scroll.js')) !!}</script>
