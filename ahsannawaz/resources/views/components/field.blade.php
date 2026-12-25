{{-- One field of the forms: label, input or text area, letter counter and error. --}}
@props(['name', 'label', 'value' => '', 'type' => 'text', 'rows' => null, 'best' => null, 'max' => null, 'wide' => false, 'hint' => null, 'key' => null])
@php
    $key ??= str_replace(['[', ']'], ['.', ''], $name);
    $id = 'f-'.str_replace(['[', ']', '.'], ['-', '', '-'], $name);
    $value = old($key, $value);
@endphp
<div @class(['wf', 'wide' => $wide])>
    <label for="{{ $id }}">{{ $label }}@if ($attributes->has('required')) <i>*</i>@endif</label>
    @if ($rows)
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" {{ $attributes->merge(['class' => 'input']) }} @if ($max) maxlength="{{ $max }}" @endif @if ($best) data-best="{{ $best }}" @endif>{{ $value }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}" {{ $attributes->merge(['class' => 'input']) }} @if ($max) maxlength="{{ $max }}" @endif @if ($best) data-best="{{ $best }}" @endif>
    @endif
    @if ($best)<output class="wf-n" for="{{ $id }}">{{ mb_strlen((string) $value) }} / {{ $best }}</output>@endif
    @if ($hint)<small class="hint">{{ $hint }}</small>@endif
    @error($key)<small class="field-error">{{ $message }}</small>@enderror
</div>
