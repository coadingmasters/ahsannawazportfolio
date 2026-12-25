{{-- The logo of $project; a gold letter on burgundy when it has none. --}}
@if ($project->logo_url)<img class="pl" src="{{ $project->logo_url }}" alt="{{ $project->title }} logo" width="320" height="320" loading="lazy" decoding="async">@else<b class="pl pl-l" aria-hidden="true">{{ mb_strtoupper(mb_substr($project->title, 0, 1)) }}</b>@endif
