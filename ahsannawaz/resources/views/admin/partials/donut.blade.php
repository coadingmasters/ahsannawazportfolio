{{--
    Donut — part-to-whole at a glance, never for comparing close values.
    Capped at six segments by the caller; past that the tail belongs in "Other".

    Segments are trimmed at both ends so neighbours are separated by a ~2px gap
    of the card surface rather than by a drawn border.

    Expects: $rows (list of ['name', 'count', 'color']), $cx, $cy, $rO, $rI,
             $centerNum, $centerCap, $aria
--}}
@php
    $G = '\App\Support\Chart';

    $total = collect($rows)->sum('count') ?: 1;

    // A 2px gap in arc length, expressed as the angle it subtends at the outer
    // radius, then halved because each side of the join gives up the same.
    $gap = $rO > 0 ? rad2deg(2 / $rO) / 2 : 0;

    $from = 0;
    $segments = [];

    foreach ($rows as $row) {
        $sweep = $row['count'] / $total * 360;

        // Only inset when the segment can spare it; a sliver would vanish.
        $inset = $sweep > $gap * 3 ? $gap : 0;
        $mid = $from + $sweep / 2;

        [$tx, $ty] = $G::polar($cx, $cy, ($rO + $rI) / 2, $mid);

        $segments[] = [
            'name' => $row['name'],
            'count' => $row['count'],
            'color' => $row['color'],
            'pct' => round($row['count'] / $total * 100),
            'd' => $G::donut($cx, $cy, $rO, $rI, $from + $inset, $from + $sweep - $inset),
            'tx' => $tx,
            'ty' => $ty,
        ];

        $from += $sweep;
    }
@endphp

<div class="figure figure-donut">
    <svg viewBox="0 0 {{ $cx * 2 }} {{ $cy * 2 }}" role="img" aria-label="{{ $aria }}">
        {{-- The track shows the ring's full extent even while the segments
             animate in, so the figure never looks broken mid-flight. --}}
        <circle class="donut-track" cx="{{ $cx }}" cy="{{ $cy }}"
                r="{{ ($rO + $rI) / 2 }}" fill="none" stroke-width="{{ $rO - $rI }}"/>

        @foreach ($segments as $i => $seg)
            {{-- The tooltip is assembled from these fields with textContent,
                 never from a markup blob: every one of them is text an admin
                 typed. --}}
            <path class="donut-seg" style="--i:{{ $i }}; fill:{{ $seg['color'] }}"
                  d="{{ $seg['d'] }}"
                  data-tip-key="{{ $seg['name'] }}"
                  data-tip-val="{{ $seg['count'] }}"
                  data-tip-note="{{ $seg['pct'] }}% of {{ $total }}"
                  data-tx="{{ round($seg['tx'], 1) }}" data-ty="{{ round($seg['ty'], 1) }}"
                  tabindex="0" role="img"
                  aria-label="{{ $seg['name'] }}: {{ $seg['count'] }}, {{ $seg['pct'] }} percent"/>
        @endforeach

        {{-- Centre figure: proportional digits, the same sans as the rest. --}}
        <text class="donut-num" x="{{ $cx }}" y="{{ $cy + 2 }}" text-anchor="middle">{{ $centerNum }}</text>
        <text class="donut-cap" x="{{ $cx }}" y="{{ $cy + 20 }}" text-anchor="middle">{{ $centerCap }}</text>
    </svg>
    <div class="chart-tip"></div>
</div>

{{-- Identity is never colour alone: the legend names and counts every segment. --}}
<div class="legend">
    @foreach ($segments as $seg)
        <div class="legend-item">
            <span class="legend-dot" style="background:{{ $seg['color'] }}"></span>
            <span class="legend-name">{{ $seg['name'] }}</span>
            <span class="legend-val">{{ $seg['count'] }} · {{ $seg['pct'] }}%</span>
        </div>
    @endforeach
</div>
