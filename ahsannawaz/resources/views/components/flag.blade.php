{{-- A small flag. Countries that are not drawn here show their two letters. --}}
@props(['c'])
@php
    $h = fn (string ...$x) => collect($x)->map(fn ($f, $i) => '<path fill="'.$f.'" d="M0 '.round($i * 12 / count($x), 2).'h18v'.round(12 / count($x), 2).'H0z"/>')->implode('');
    $v = fn (string ...$x) => collect($x)->map(fn ($f, $i) => '<path fill="'.$f.'" d="M'.round($i * 18 / count($x), 2).' 0h'.round(18 / count($x), 2).'v12h-'.round(18 / count($x), 2).'z"/>')->implode('');
    $flag = match ($c) {
        'PK' => '<path fill="#fff" d="M0 0h18v12H0z"/><path fill="#01411c" d="M4.500 0H18v12H4.500z"/><circle cx="11" cy="6" r="3.300" fill="#fff"/><circle cx="12" cy="5.200" r="2.900" fill="#01411c"/><circle cx="13" cy="4.200" r=".8" fill="#fff"/>',
        'US' => $h('#b22234', '#fff', '#b22234', '#fff', '#b22234', '#fff', '#b22234').'<path fill="#3c3b6e" d="M0 0h8v6.900H0z"/>',
        'GB' => '<path fill="#012169" d="M0 0h18v12H0z"/><path stroke="#fff" stroke-width="2.400" d="m0 0 18 12M18 0 0 12"/><path stroke="#c8102e" d="m0 0 18 12M18 0 0 12"/><path stroke="#fff" stroke-width="4" d="M9 0v12M0 6h18"/><path stroke="#c8102e" stroke-width="2.200" d="M9 0v12M0 6h18"/>',
        'AE' => $h('#00732f', '#fff', '#111').'<path fill="#e4002b" d="M0 0h5v12H0z"/>',
        'DE' => $h('#111', '#dd0000', '#ffce00'), 'IN' => $h('#ff9933', '#fff', '#138808').'<circle cx="9" cy="6" r="1.400" fill="none" stroke="#000080" stroke-width=".5"/>',
        'NL' => $h('#ae1c28', '#fff', '#21468b'), 'FR' => $v('#002395', '#fff', '#ed2939'), 'IT' => $v('#009246', '#fff', '#ce2b37'), 'IE' => $v('#169b62', '#fff', '#ff883e'),
        'BE' => $v('#111', '#fae042', '#ed2939'), 'RO' => $v('#002b7f', '#fcd116', '#ce1126'), 'PL' => $h('#fff', '#dc143c'), 'ID' => $h('#ce1126', '#fff'), 'UA' => $h('#005bbb', '#ffd500'),
        'ES' => $h('#aa151b', '#f1bf00', '#f1bf00', '#aa151b'), 'AT' => $h('#ed2939', '#fff', '#ed2939'), 'NG' => $v('#008751', '#fff', '#008751'),
        'CA' => $v('#d52b1e', '#fff', '#fff', '#d52b1e').'<path fill="#d52b1e" d="m9 2.500 1 2 1.500-.5-.5 2.500-1.500 1.300V9.500h-1V7.800L7 6.500 6.500 4 8 4.500z"/>',
        'SE' => '<path fill="#006aa7" d="M0 0h18v12H0z"/><path stroke="#fecc00" stroke-width="2.400" d="M6 0v12M0 6h18"/>', 'SA' => '<path fill="#006c35" d="M0 0h18v12H0z"/><path stroke="#fff" d="M4 5h10M6 8.500h7"/>',
        'CH' => '<path fill="#d52b1e" d="M0 0h18v12H0z"/><path stroke="#fff" stroke-width="2.200" d="M9 2.500v7M5.500 6h7"/>', 'TR' => '<path fill="#e30a17" d="M0 0h18v12H0z"/><circle cx="7" cy="6" r="3" fill="#fff"/><circle cx="7.800" cy="6" r="2.400" fill="#e30a17"/>',
        'BD' => '<path fill="#006a4e" d="M0 0h18v12H0z"/><circle cx="8" cy="6" r="3.600" fill="#f42a41"/>', 'JP' => '<path fill="#fff" d="M0 0h18v12H0z"/><circle cx="9" cy="6" r="3.400" fill="#bc002d"/>',
        default => null,
    };
@endphp
@if ($flag)
    <svg class="ash-flag" viewBox="0 0 18 12" aria-hidden="true">{!! $flag !!}</svg>
@else
    <span class="ash-flag code" aria-hidden="true">{{ $c }}</span>
@endif
