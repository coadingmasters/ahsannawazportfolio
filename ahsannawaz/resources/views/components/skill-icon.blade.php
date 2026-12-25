{{-- The icon of a skill: the uploaded logo, or one of the set in its own colour. --}}
@props(['skill'])
@if ($skill->logo_url)
    <img {{ $attributes->merge(['class' => 'sk-ico']) }} src="{{ $skill->logo_url }}" alt="{{ $skill->name }} logo" width="24" height="24" loading="lazy">
@else
    <svg {{ $attributes->merge(['class' => 'sk-ico']) }} viewBox="0 0 24 24" aria-hidden="true" @if ($skill->colour) style="color:{{ $skill->colour }}" @endif><use href="{{ asset('images/skills/icons.svg') }}#{{ $skill->icon ?? 'badge' }}"/></svg>
@endif
