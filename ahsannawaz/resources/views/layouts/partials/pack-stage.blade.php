{{-- The right side of the Packages hero, also used by the detail pages.
     $shot: a drawn screen for the middle panel, $chips: four labels (icon, name, text). --}}
<div class="hx-stage">
    <svg class="pk-orbit" viewBox="0 0 1100 420" fill="none" aria-hidden="true"><ellipse cx="550" cy="210" rx="540" ry="150" transform="rotate(-9 550 210)" stroke="url(#g-gold)" stroke-width="2"/><ellipse class="run" pathLength="100" cx="550" cy="210" rx="540" ry="150" transform="rotate(-9 550 210)" stroke="#fff4d6" stroke-width="4"/></svg>
    <div class="hx-me" data-m="-6">@include('layouts.partials.hero-me', ['plate' => false])</div>

    <div class="pk-site" data-m="12" aria-hidden="true"><div class="pk-pane" style="--i:2">
        <p class="bar"><i></i><i></i><i></i></p>
        <div class="top"><b>Business Website</b><u></u><u></u><span></span></div>
        <div class="cols">@foreach ([1, 2, 3] as $n)<p><i></i><u></u><u></u></p>@endforeach</div>
    </div></div>

    <div @class(['pk-dash', 'shot' => isset($shot)]) data-m="8" aria-hidden="true"><div class="pk-pane" style="--i:0">
        @isset($shot)<x-shot :n="$shot"/>@else
        <p class="bar"><i></i><i></i><i></i></p>
        <aside>@foreach (['house', 'people', 'grid', 'chat', 'card', 'gear'] as $n => $icon)<x-hi :n="$icon" :class="$n ? '' : 'on'"/>@endforeach</aside>
        <div class="room">
            <p class="name"><b>Laravel CRM Dashboard</b><i class="sw"></i></p>
            <div class="three">
                @foreach ([['Leads', 'M0 16C10 14 14 5 24 9S40 14 60 3'], ['Meetings', 'M0 12C12 3 20 16 32 10S48 3 60 7'], ['Won Deals', 'M0 17C14 16 20 9 32 11S50 5 60 2']] as [$t, $d])
                    <p><small>{{ $t }}</small><svg viewBox="0 0 60 20" preserveAspectRatio="none"><path pathLength="100" d="{{ $d }}"/></svg></p>
                @endforeach
            </div>
            <div class="wide"><small>Pipeline</small><svg viewBox="0 0 240 80" preserveAspectRatio="none"><path class="a" d="M0 60 24 44 44 54 70 30 92 46 118 24 140 42 166 30 190 40 214 14 240 26V80H0z"/><path class="l" pathLength="100" d="M0 60 24 44 44 54 70 30 92 46 118 24 140 42 166 30 190 40 214 14 240 26"/><path class="l two" pathLength="100" d="M0 68 30 58 60 64 92 50 120 56 150 44 184 54 210 38 240 44"/></svg></div>
            <div class="side"><small>Subscriptions</small><svg viewBox="0 0 100 80" preserveAspectRatio="none"><path class="l" pathLength="100" d="M0 62 18 48 34 56 52 34 70 42 100 12"/><path class="l two" pathLength="100" d="M0 70 24 62 48 66 72 50 100 46"/></svg></div>
            <div class="wide cols"><small>Reports</small><p>@foreach ([34, 52, 44, 66, 58, 84, 74, 96, 70, 82] as $h)<i style="--h:{{ $h }}%;--n:{{ $loop->index }}"></i>@endforeach</p></div>
            <div class="side rows"><small>Follow-Ups</small>@foreach ([80, 62, 74, 48] as $w)<u style="--w:{{ $w }}%"></u>@endforeach</div>
        </div>
        @endisset
    </div></div>

    <div class="pk-saas" data-m="18" aria-hidden="true"><div class="pk-pane" style="--i:3">
        <p class="name"><b>SaaS Platform</b><i></i></p>
        <div class="two"><p><x-hi n="people"/><small>Workspaces</small></p><p><x-hi n="card"/><small>Plans</small></p></div>
        <div class="low"><p>@foreach (['Launches', 'Revenue', 'Usage'] as $t)<small><i></i>{{ $t }}</small>@endforeach</p><svg viewBox="0 0 100 60" preserveAspectRatio="none"><path pathLength="100" d="M0 50 16 36 30 44 48 22 64 32 80 14 100 20"/></svg></div>
    </div></div>

    @foreach ($chips ?? [['cube', 'Custom Systems', 'Web, SaaS, CRM'], ['stripe', 'Stripe Payment', 'Payment successful'], ['mail', 'Email System', 'Delivered'], ['bars', 'Automated Systems', 'Built to grow']] as $n => [$icon, $t, $s])
        <div class="hx-chip pk-k{{ $n + 1 }}" style="--i:{{ $n * 2 }}" data-m="{{ [16, 24, 14, 20][$n] }}" aria-hidden="true"><div>@if ($icon === 'stripe')<em>S</em>@else<x-hi :n="$icon"/>@endif<span><b>{{ $t }}</b><small>{{ $s }}</small></span>@if ($icon === 'stripe')<x-hi n="tick" class="ok"/>@endif</div></div>
    @endforeach
    <div class="pk-ball b1" data-m="26" aria-hidden="true"><img class="float f3" src="{{ $art('ball-burg') }}" alt="" width="260" height="260"></div>
    <div class="pk-ball b2" data-m="18" aria-hidden="true"><img class="float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
    <div class="pk-ball b3" data-m="30" aria-hidden="true"><img class="float f3" src="{{ $art('ball-pearl') }}" alt="" width="260" height="260"></div>
</div>
