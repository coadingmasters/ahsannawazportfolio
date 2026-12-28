{{-- The right side of the Packages hero, also used by the detail pages: the developer
     between three real screens. $screens: three keys of config/screens.php, $chips: icon, name, text. --}}
<div class="hx-stage">
    <svg class="pk-orbit" viewBox="0 0 1100 420" fill="none" aria-hidden="true"><ellipse cx="550" cy="210" rx="540" ry="150" transform="rotate(-9 550 210)" stroke="url(#g-gold)" stroke-width="2"/><ellipse class="run" pathLength="100" cx="550" cy="210" rx="540" ry="150" transform="rotate(-9 550 210)" stroke="#fff4d6" stroke-width="4"/></svg>
    <div class="hx-me" data-m="-6">@include('layouts.partials.hero-me', ['plate' => false])</div>
    @foreach (['pk-site', 'pk-saas', 'pk-dash'] as $n => $place)
        <div class="{{ $place }}" data-m="{{ [12, 18, 8][$n] }}"><div class="tip" style="--i:{{ [2, 3, 0][$n] }}"><x-real :n="$screens[[1, 2, 0][$n]]" bar now :sizes="$place === 'pk-dash' ? '(max-width: 860px) 82vw, 480px' : '330px'"/></div></div>
    @endforeach
    @foreach ($chips as $n => [$icon, $t, $s])
        <div class="hx-chip pk-k{{ $n + 1 }}" style="--i:{{ $n * 2 }}" data-m="{{ [16, 24, 14, 20][$n] }}" aria-hidden="true"><div>@if ($icon === 'stripe')<em>S</em>@else<x-hi :n="$icon"/>@endif<span><b>{{ $t }}</b><small>{{ $s }}</small></span></div></div>
    @endforeach
    <div class="pk-ball b1" data-m="26" aria-hidden="true"><img class="float f3" src="{{ $art('ball-burg') }}" alt="" width="260" height="260"></div>
    <div class="pk-ball b2" data-m="18" aria-hidden="true"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
    <div class="pk-ball b3" data-m="30" aria-hidden="true"><img class="float f3" src="{{ $art('ball-pearl') }}" alt="" width="260" height="260"></div>
</div>
