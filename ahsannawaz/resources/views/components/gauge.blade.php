{{-- An open ring of 270 degrees that fills up to a share of 0 to 100. --}}
@props(['share', 'colour' => '#7c0523'])
<svg {{ $attributes->merge(['class' => 'ash-gauge', 'viewBox' => '0 0 120 120', 'aria-hidden' => 'true']) }}>
    <g fill="none" stroke-width="11" transform="rotate(135 60 60)">
        <circle cx="60" cy="60" r="52" pathLength="100" stroke="#dfd3ca" stroke-dasharray="75 100"/>
        @if ($share > 0)
            <circle class="seg" cx="60" cy="60" r="52" pathLength="100" stroke="{{ $colour }}" stroke-dasharray="{{ round($share * .75, 1) }} 100"/>
        @endif
    </g>
</svg>
