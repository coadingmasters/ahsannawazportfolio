{{-- A real screen from config/screens.php: <x-real n="h-dash" sizes="600px"/>. With "bar" it sits in a window. --}}
@props(['n', 'sizes' => '(max-width: 860px) 92vw, 600px', 'bar' => false, 'now' => false])
@php [$project, $shows] = config("screens.{$n}"); $file = fn (int $w) => asset("images/screens/{$n}-{$w}.webp"); @endphp
@if ($bar)<div {{ $attributes->class(['win']) }}><p class="win-bar"><i></i><i></i><i></i><span>{{ $project }}<em> · {{ $shows }}</em></span></p>@endif
<img src="{{ $file(600) }}" srcset="{{ $file(600) }} 600w, {{ $file(1200) }} 1200w" sizes="{{ $sizes }}" width="1200" height="675" alt="{{ $project }}, {{ strtolower($shows) }}, built by Ahsan Nawaz" @if ($now) fetchpriority="high" @else loading="lazy" @endif decoding="async">
@if ($bar)</div>@endif
