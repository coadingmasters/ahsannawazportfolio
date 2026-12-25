{{-- A number card with a wave: icon, name, value, a small line under it and the last days as a curve. --}}
@props(['icon', 'name', 'value', 'line' => [], 'tone' => 'wine', 'href' => null, 'link' => 'View', 'big' => null])
@php
    $line = array_values($line);
    if (count($line) < 2) {
        $line = array_pad($line, -2, $line[0] ?? 0);
    }
    $top = max(1, ...$line);
    $low = min($line);
    $step = 400 / (count($line) - 1);
    // Always a soft rise from the lower edge, so an empty week still looks calm.
    $pts = array_map(fn ($v, $i) => [round($i * $step, 1), round(84 - ($top > $low ? ($v - $low) / ($top - $low) : 0) * 64, 1)], $line, array_keys($line));
    $path = \App\Support\Chart::smooth($pts);
    $id = 'k'.substr(md5($name), 0, 6);
    $hot = $tone === 'wine' ? '#a30f34' : ($tone === 'rust' ? '#b5541a' : '#cf9a3c');
    $peak = array_search($top, $line, true) ?: count($line) - 1;
    $every = max(1, (int) ceil(count($line) / 8));
@endphp
<article {{ $attributes->merge(['class' => 'ash-kpi '.$tone]) }}>
    <svg class="wave" viewBox="0 0 400 130" preserveAspectRatio="none" aria-hidden="true">
        <defs><linearGradient id="{{ $id }}" gradientUnits="userSpaceOnUse" x1="0" y1="12" x2="0" y2="130"><stop offset="0" stop-color="{{ $hot }}" stop-opacity=".62"/><stop offset="1" stop-color="{{ $hot }}" stop-opacity="0"/></linearGradient></defs>
        <path class="fill" d="{{ $path }} L400 130 L0 130Z" fill="url(#{{ $id }})"/>
        <path class="edge" d="{{ $path }}" pathLength="1" stroke="{{ $hot }}"/>
    </svg>
    <span class="dots" aria-hidden="true">
        @foreach ($pts as $i => $p)
            @if ($i && $i < count($pts) - 1 && ($i % $every === 0 || $i === $peak))
                <i class="{{ $i === $peak && $top > $low ? 'peak' : '' }}" style="left:{{ $p[0] / 4 }}%;top:{{ round($p[1] / 1.3, 1) }}%"></i>
            @endif
        @endforeach
    </span>
    <span class="tile"><x-ai :n="$icon"/></span>
    <h2>{{ $name }}</h2>
    <p class="num"><b @if (is_int($value)) data-count="{{ $value }}" @endif>{{ is_int($value) ? number_format($value) : $value }}</b>{{ $big }}</p>
    <div class="note">{{ $slot }}</div>
    @if ($href)
        <a class="go" href="{{ $href }}" aria-label="{{ $link }}: {{ $name }}">{{ $link }} <x-ai n="arrow"/></a>
    @endif
</article>
