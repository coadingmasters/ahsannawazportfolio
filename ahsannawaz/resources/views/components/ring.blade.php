{{-- A donut: parts [[share, colour], ...] in percent. --}}
@props(['parts', 'width' => 41])
<svg {{ $attributes->merge(['class' => 'ash-ring', 'viewBox' => '0 0 200 200', 'aria-hidden' => 'true']) }}>
    <circle cx="100" cy="100" r="{{ 100 - $width / 2 }}" fill="none" stroke="#efe2d6" stroke-width="{{ $width }}"/>
    @php($at = 0)
    @foreach ($parts as [$share, $colour])
        @if ($share > 0)
            <circle class="seg" cx="100" cy="100" r="{{ 100 - $width / 2 }}" fill="none" stroke="{{ $colour }}" stroke-width="{{ $width }}" pathLength="100" stroke-dasharray="{{ max(.1, $share - (count($parts) > 1 ? .5 : 0)) }} 100" stroke-dashoffset="{{ -$at }}" transform="rotate(-90 100 100)"/>
        @endif
        @php($at += $share)
    @endforeach
</svg>
