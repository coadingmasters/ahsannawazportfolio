{{-- An on/off switch in a form. --}}
@props(['name', 'label', 'text' => null, 'on' => false])
<label class="wf-switch">
    <span><b>{{ $label }}</b>@if ($text)<small>{{ $text }}</small>@endif</span>
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" role="switch" name="{{ $name }}" value="1" @checked(old($name, $on)) {{ $attributes }}>
</label>
