{{-- A small drawn screen that fits any box: <x-shot n="crm"/>.
     The words are in config/details.php; all of them are samples. --}}
@props(['n'])
@php
    [$title, $kind, $words] = $screen = config("details.screens.{$n}");
    $lines = ['M0 16C10 14 14 5 24 9S40 14 60 3', 'M0 12C12 3 20 16 32 10S48 3 60 7', 'M0 17C14 16 20 9 32 11S50 5 60 2'];
@endphp
<div {{ $attributes->class(['sh']) }} aria-hidden="true"><div class="sh-in">
@if ($kind === 'site')
    <div class="sh-nav"><b></b>@foreach (range(1, 4) as $i)<u></u>@endforeach<q></q></div>
    <div class="sh-hero"><b>{{ $words[0] }}</b><u></u><u></u><q>{{ $words[1] }}</q></div>
    <div class="sh-cols">@foreach (range(1, 3) as $i)<p><i></i><u></u><u></u></p>@endforeach</div>
@else
    <p class="sh-top"><img src="{{ asset('images/brand/ai-mark-96.webp') }}" alt="" width="96" height="96" loading="lazy" decoding="async"><b>{{ $title }}</b><i class="sh-sw"></i></p>
    @switch($kind)
        @case('dash')
            <div class="sh-three">@foreach ($words as $i => $w)<p><small>{{ $w }}</small><svg viewBox="0 0 60 20" preserveAspectRatio="none"><path pathLength="100" d="{{ $lines[$i] }}"/></svg></p>@endforeach</div>
            <div class="sh-two"><p><svg viewBox="0 0 240 80" preserveAspectRatio="none"><path class="a" d="M0 60 24 44 44 54 70 30 92 46 118 24 140 42 166 30 190 40 214 14 240 26V80H0z"/><path pathLength="100" d="M0 60 24 44 44 54 70 30 92 46 118 24 140 42 166 30 190 40 214 14 240 26"/></svg></p>
                <p class="sh-bars">@foreach ([40, 62, 50, 78, 66, 92, 80] as $h)<i style="--h:{{ $h }}%;--n:{{ $loop->index }}"></i>@endforeach</p></div>
            @break
        @case('kan')
            <div class="sh-kan">@foreach ($words as $i => $w)<div><b>{{ $w }}</b>@foreach (range(1, [3, 2, 3, 2][$i]) as $c)<p style="--n:{{ $i + $c }}"><u></u><u></u><i></i></p>@endforeach</div>@endforeach</div>
            @break
        @case('rows')
            <div class="sh-rows">@foreach ($words as $i => [$icon, $line, $state])<p style="--n:{{ $i }}"><x-hi :n="$icon"/><span>{{ $line }}</span><u></u><q>{{ $state }}</q></p>@endforeach</div>
            @break
        @case('table')
            <div class="sh-rows tab"><p class="hd">@foreach ($words as $w)<small>{{ $w }}</small>@endforeach</p>@foreach ($screen[3] as $i => $line)<p style="--n:{{ $i }}"><span>{{ $line }}</span><u></u><q>{{ $screen[4] }}</q></p>@endforeach</div>
            @break
        @case('cards')
            <div class="sh-cards">@foreach ($words as $i => $w)<div @class(['on' => $i === 1]) style="--n:{{ $i }}"><i></i><b>{{ $w }}</b><u></u><u></u><u></u><q></q></div>@endforeach</div>
            @break
        @case('form')
            <div class="sh-form">@foreach ($words as $i => $w)<label style="--n:{{ $i }}"><small>{{ $w }}</small><span></span></label>@endforeach<q>{{ $screen[3] }}</q></div>
            @break
        @case('cal')
            <div class="sh-cal">@foreach ($words as $w)<small>{{ $w }}</small>@endforeach @foreach (range(0, 19) as $i)<i @class(['on' => in_array($i, [2, 6, 13]), 'half' => in_array($i, [4, 8, 11, 17])]) style="--n:{{ $i }}"></i>@endforeach</div>
            @break
        @case('code')
            <pre class="sh-code">@foreach ($words as $i => $w)<span style="--n:{{ $i }}">{{ $w ?: ' ' }}</span>@endforeach</pre>
            @break
    @endswitch
@endif
</div></div>
