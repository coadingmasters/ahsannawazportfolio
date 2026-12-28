{{-- The wide picture at the top of a project card. --}}
@php $kind = $project->type['screen']; @endphp
<div @class(['cov', "c-{$kind}" => ! $project->has_real_image])>
    @if (! $project->has_real_image)
        @if ($kind === 'homes')
            <img class="cov-p" src="{{ asset('images/projects/home-1.webp') }}" alt="{{ $project->title }} preview" width="600" height="460" loading="lazy" decoding="async">
        @elseif ($kind === 'content')
            <img class="cov-p" src="{{ asset('images/home/cat.webp') }}" {!! App\Support\Pic::size(asset('images/home/cat.webp')) !!} alt="{{ $project->title }} preview" loading="lazy" decoding="async">
            <div class="cov-g" aria-hidden="true"><b>Cat Name Generator</b><span>Generate Name</span><q>Generate Name</q></div>
        @elseif ($kind !== 'data')
            <div class="cov-t" aria-hidden="true"><p>@include('layouts.partials.project-logo')<span><b>{{ $project->title }}</b><em>{{ $project->tagline ?: $project->type['name'] }}</em></span></p>
                <ul>@foreach (array_slice($project->features ?? [], 0, 4) as $l)<li><svg viewBox="0 0 24 24"><use href="{{ asset('images/projects/icons.svg') }}#tickring"/></svg>{{ $l }}</li>@endforeach</ul></div>
        @endif
    @endif
    @if ($project->has_real_image || $kind !== 'content')
        @include('layouts.partials.project-screen')
    @endif
</div>
