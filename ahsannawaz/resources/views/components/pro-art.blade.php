{{-- The picture of a project on the small cards: the uploaded logo, the picture this page has for it, or its first letter. --}}
@props(['project', 'known' => []])
@php
    $own = $project->logo && str_contains((string) $project->logo_url, '/storage/');
    $src = $own ? $project->logo_url : (isset($known[$project->key_name]) ? asset("images/{$known[$project->key_name]}.webp") : $project->logo_url);
@endphp
@if ($src)<img {{ $attributes->class(['pa-own' => $own]) }} src="{{ $src }}" alt="{{ $project->title }} logo" width="320" height="320" loading="lazy" decoding="async">@else<i {{ $attributes->class(['pa-letter']) }} aria-hidden="true">{{ mb_strtoupper(mb_substr($project->title, 0, 1)) }}</i>@endif
