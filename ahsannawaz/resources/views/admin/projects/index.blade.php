@extends('admin.layout')

@section('title', $project ? 'Edit '.$project->title : 'Projects')
@section('kick', 'Portfolio Manager')
@section('heading', 'Projects')
@section('crumb', 'Add a project once, it appears on the website automatically.')

@php
    $count = $all->count();
    $on = $all->where('is_active', true)->count();
    $star = $all->where('is_featured', true)->count();
    $high = max(1, $views->max() ?? 1);
    $cover = fn ($p) => $p->image_url ?? $p->logo_url;
    $sample = $project ?? $all->first();
@endphp

@section('tools')
    <form class="wk-filter" method="GET" action="{{ route('admin.projects.index') }}" data-auto>
        <select name="category" class="input" aria-label="Category">
            <option value="">All Categories</option>
            @foreach (config('projects.types') as $key => $type)
                <option value="{{ $key }}" @selected(request('category') === $key)>{{ $type['name'] }}</option>
            @endforeach
        </select>
        <select name="state" class="input" aria-label="Status">
            <option value="">All Status</option>
            @foreach (['published' => 'Published', 'draft' => 'Draft', 'featured' => 'Featured'] as $key => $name)
                <option value="{{ $key }}" @selected(request('state') === $key)>{{ $name }}</option>
            @endforeach
        </select>
        <noscript><button class="btn btn-ghost">Show</button></noscript>
    </form>
@endsection

@section('actions')
    <a href="{{ route('admin.projects.create') }}#form" class="btn btn-primary"><x-ai n="plus"/> Add Project</a>
@endsection

@section('content')
<div class="ash-board">
    <section class="ash-kpis low" aria-label="Numbers">
        <x-kpi icon="folder" name="Total Projects" :value="$count" :line="App\Support\Stats::growth($all->pluck('created_at'))"><span class="soft"><strong>{{ $fresh[0] ? '+'.$fresh[0] : 'None new' }}</strong> this month</span></x-kpi>
        <x-kpi icon="check" name="Published" tone="gold" :value="$on" :line="App\Support\Stats::growth($all->where('is_active', true)->pluck('created_at'))"><span class="soft"><strong>{{ $fresh[1] ? '+'.$fresh[1] : 'None new' }}</strong> this month</span></x-kpi>
        <x-kpi icon="fav" name="Featured" tone="gold" :value="$star" :line="App\Support\Stats::growth($all->where('is_featured', true)->pluck('created_at'))"><span class="soft"><strong><x-ai n="fav"/> {{ $count ? round($star / $count * 100, 1) : 0 }}%</strong> of all projects</span></x-kpi>
        <x-kpi icon="eyes" name="Project Views" :value="(int) $views->sum()" :line="$week['line']"><x-trend :value="$week['change']" against="last 7 days"/></x-kpi>
    </section>

    <div class="wk-two">
        {{-- ── List ── --}}
        <section class="ash-card wk-list" aria-labelledby="list-t">
            <header>
                <div><h2 id="list-t">All Projects</h2><p>Manage, reorder &amp; publish your live portfolio projects.</p></div>
                <div class="wk-links">
                    @if ($count > 1)<span><x-ai n="grip"/> Drag to reorder</span>@endif
                    <a class="go" href="{{ route('projects') }}" target="_blank" rel="noopener">View Website <x-ai n="arrow"/></a>
                </div>
            </header>

            @if ($all->isEmpty())
                <div class="wk-empty">
                    <x-ai n="folder"/>
                    <p>Your website shows {{ count(config('projects.starters')) }} starter projects ({{ implode(', ', array_column(config('projects.starters'), 'title')) }}). Copy them here once, then you can edit, sort and feature them. The website stays the same.</p>
                    <form method="POST" action="{{ route('admin.projects.starters') }}">
                        @csrf
                        <button class="btn btn-primary">Copy the starter projects</button>
                    </form>
                </div>
            @elseif ($projects->isEmpty())
                <div class="wk-empty"><p>No project fits these filters.</p><a class="btn btn-ghost" href="{{ route('admin.projects.index') }}">Show all</a></div>
            @else
                <div class="wk-pros">
                    <div class="head" aria-hidden="true"><span></span><span>Project</span><span></span><span>Category</span><span>Views</span><span>Status</span><span>Featured</span><span>Actions</span></div>
                    <ul data-sort="{{ route('admin.projects.order') }}">
                    @foreach ($projects as $row)
                        @php $seen = $views[$row->slug] ?? 0; @endphp
                        <li data-id="{{ $row->id }}" class="{{ $project?->is($row) ? 'on' : '' }}">
                            <button type="button" class="grip" aria-label="Move {{ $row->title }}. Use the arrow keys."><x-ai n="grip"/></button>
                            <a class="pic" href="{{ route('admin.projects.edit', $row) }}#form" tabindex="-1" aria-hidden="true">
                                @if ($row->image_url)
                                    <img src="{{ $row->image_url }}" alt="" loading="lazy">
                                @else
                                    <span class="logo">@if ($row->logo_url)<img src="{{ $row->logo_url }}" alt="" loading="lazy">@endif<b>{{ $row->title }}</b></span>
                                @endif
                            </a>
                            <a class="name" href="{{ route('admin.projects.edit', $row) }}#form"><b>{{ $row->title }}</b><small>{{ $row->tagline ?: $row->type['name'] }}</small>@if ($row->is_featured)<em><x-ai n="fav"/> Featured</em>@endif</a>
                            <span class="wk-tag">{{ $row->type['name'] }}</span>
                            <span class="views">{{ number_format($seen) }}<i class="ash-bar" style="--w:{{ round($seen / $high * 100) }}%"></i></span>
                            <button type="button" class="wk-pill {{ $row->is_active ? 'on' : '' }}" data-toggle-url="{{ route('admin.projects.toggle', $row) }}" role="switch" aria-checked="{{ $row->is_active ? 'true' : 'false' }}" aria-label="{{ $row->title }} on the website" title="Click to change"><span>Published</span><span>Draft</span></button>
                            <button type="button" class="toggle {{ $row->is_featured ? 'on' : '' }}" data-toggle-url="{{ route('admin.projects.featured', $row) }}" role="switch" aria-checked="{{ $row->is_featured ? 'true' : 'false' }}" aria-label="Feature {{ $row->title }}"></button>
                            <span class="tools">
                                <a href="{{ route('admin.projects.edit', $row) }}#form" aria-label="Edit {{ $row->title }}" title="Edit"><x-ai n="pen"/></a>
                                <form method="POST" action="{{ route('admin.projects.copy', $row) }}">
                                    @csrf
                                    <button aria-label="Copy {{ $row->title }}" title="Make a copy"><x-ai n="copy"/></button>
                                </form>
                                <form method="POST" action="{{ route('admin.projects.destroy', $row) }}" data-confirm="Delete <b>{{ $row->title }}</b> with its pictures? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button aria-label="Delete {{ $row->title }}" title="Delete"><x-ai n="trash"/></button>
                                </form>
                            </span>
                        </li>
                    @endforeach
                    </ul>
                </div>
                {{ $projects->links('admin.partials.pages') }}
            @endif
        </section>

        {{-- ── Form ── --}}
        <section class="ash-card wk-form" id="form" aria-labelledby="form-t">
            <header>
                <div class="with-ico"><x-ai n="star"/><div><h2 id="form-t">{{ $project ? 'Edit Project' : 'Add Project' }}</h2><p>{{ $project ? 'Change this case study and save it.' : 'Create a new case study.' }}</p></div></div>
                @if ($project)<a class="wk-tag big" href="{{ route('admin.projects.create') }}#form" title="Close and start a new one">{{ $project->title }} <x-ai n="close"/></a>@endif
            </header>
            <form method="POST" action="{{ $project ? route('admin.projects.update', $project) : route('admin.projects.store') }}" enctype="multipart/form-data" data-guard>
                @include('admin.projects._form')
            </form>
        </section>
    </div>

    {{-- ── Preview ── --}}
    <section class="ash-card wk-preview" aria-labelledby="pre-t">
        <header>
            <div class="with-ico"><span class="tile"><x-ai n="eyes"/></span><div><h2 id="pre-t">Live Preview</h2><p>This is how it appears on your portfolio.</p></div></div>
            <span class="ash-chip big">New projects appear in the grid and the slider automatically</span>
        </header>
        <div class="row">
            <div class="big" data-from="image">
                <img data-show="image" src="{{ $sample ? $cover($sample) : '' }}" alt="" @if (! $sample || ! $cover($sample)) hidden @endif class="{{ $sample?->image_url ? '' : 'logo' }}">
                <div><b data-show="title" data-else="Project name">{{ $project?->title ?? 'Project name' }}</b><span data-show="tagline" data-else="Short line under the name">{{ $project?->tagline ?: 'Short line under the name' }}</span><small data-show="tech_stack" data-dots data-else="Laravel • MySQL">{{ implode(' • ', array_slice($project?->tech_stack ?? ['Laravel', 'MySQL'], 0, 4)) }}</small></div>
            </div>
            <div class="mini"><h3>Grid View</h3><div class="two">
                @foreach (App\Models\Project::showcase()->take(2) as $p)<span>@if ($cover($p))<img src="{{ $cover($p) }}" alt="" class="{{ $p->image_url ? '' : 'logo' }}" loading="lazy">@endif<b>{{ $p->title }}</b></span>@endforeach
            </div></div>
            <div class="mini" data-reel><h3>Slider View</h3><div class="reel">
                <button type="button" aria-label="Previous project"><x-ai n="left"/></button>
                <div>@foreach (App\Models\Project::showcase()->take(6) as $p)<span @class(['on' => $loop->first])>@if ($cover($p))<img src="{{ $cover($p) }}" alt="" class="{{ $p->image_url ? '' : 'logo' }}" loading="lazy">@endif<b>{{ $p->title }}</b></span>@endforeach</div>
                <button type="button" aria-label="Next project"><x-ai n="right"/></button>
            </div></div>
            <div class="say"><p>When you publish, the project is at once in your Projects grid, the slider and on its own case study page. No code needed.</p>
                <a class="btn btn-ghost" target="_blank" rel="noopener" href="{{ $project?->is_active ? route('project', $project->slug) : route('projects') }}">View Live Page <x-ai n="out"/></a></div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
    @js('js/admin-work.js')
@endpush
