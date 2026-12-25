@extends('admin.layout')

@section('title', $testimonial ? 'Review of '.$testimonial->name : 'Testimonials')
@section('kick', 'Client Words')
@section('heading', 'Testimonials')
@section('crumb', 'Add a real review once, it appears on your homepage automatically.')

@php
    $on = $all->where('is_active', true);
    $links = $on->filter(fn ($t) => $t->link)->count();
    $sources = config('testimonials.sources');
    $show = $testimonial ?? new App\Models\Testimonial(['rating' => 5, 'source' => 'facebook']);
    $rating = (int) old('rating', $show->rating ?: 5);
    $from = old('source', Str::lower((string) $show->source) ?: 'direct');
    $from = isset($sources[$from]) ? $from : 'direct';
@endphp

@section('tools')
    <form class="wk-filter" method="GET" action="{{ route('admin.testimonials.index') }}" data-auto>
        <select name="source" class="input" aria-label="Source">
            <option value="">All Sources</option>
            @foreach ($sources as $key => $source)<option value="{{ $key }}" @selected(request('source') === $key)>{{ $source[0] }}</option>@endforeach
        </select>
        <select name="state" class="input" aria-label="Status">
            <option value="">All Status</option>
            <option value="shown" @selected(request('state') === 'shown')>On the website</option>
            <option value="hidden" @selected(request('state') === 'hidden')>Hidden</option>
        </select>
        <noscript><button class="btn btn-ghost">Show</button></noscript>
    </form>
@endsection

@section('actions')
    <a href="{{ route('admin.testimonials.create') }}#form" class="btn btn-primary"><x-ai n="plus"/> Add Review</a>
@endsection

@section('content')
<div class="ash-board">
    <section class="ash-kpis low" aria-label="Numbers">
        <x-kpi icon="quote" name="All Reviews" :value="$all->count()" :line="App\Support\Stats::growth($all->pluck('created_at'))"><span class="soft">Added in this area</span></x-kpi>
        <x-kpi icon="check" name="On the Website" tone="gold" :value="$on->count()" :line="App\Support\Stats::growth($on->pluck('created_at'))"><span class="soft">{{ $on->isEmpty() ? 'The section is hidden for visitors' : 'In the homepage carousel' }}</span></x-kpi>
        <x-kpi icon="fav" name="Average Rating" tone="gold" :value="$on->isEmpty() ? '–' : number_format($on->avg('rating'), 1)" :line="$on->pluck('rating')->values()->all()"><span class="soft">Of the shown reviews</span></x-kpi>
        <x-kpi icon="chain" name="With a Link" :value="$links" :line="App\Support\Stats::growth($on->filter(fn ($t) => $t->link)->pluck('created_at'))"><span class="soft">Marked as verified</span></x-kpi>
    </section>

    <div class="wk-two">
        <section class="ash-card wk-list" aria-labelledby="list-t">
            <header>
                <div><h2 id="list-t">All Reviews</h2><p>The first one is the first card on your homepage.</p></div>
                <div class="wk-links">
                    @if ($all->count() > 1)<span><x-ai n="grip"/> Drag to reorder</span>@endif
                    <a class="go" href="{{ route('home') }}#testimonials" target="_blank" rel="noopener">View Website <x-ai n="arrow"/></a>
                </div>
            </header>

            @if ($all->isEmpty())
                <div class="wk-empty"><x-ai n="quote"/><p>No review yet. Visitors do not see the section until you add the first one. Only you see a sample of it on the homepage.</p><a class="btn btn-primary" href="{{ route('admin.testimonials.create') }}#form">Add the first review</a></div>
            @elseif ($rows->isEmpty())
                <div class="wk-empty"><p>No review fits these filters.</p><a class="btn btn-ghost" href="{{ route('admin.testimonials.index') }}">Show all</a></div>
            @else
                <ul class="sy-list" data-sort="{{ route('admin.testimonials.order') }}">
                    @foreach ($rows as $row)
                        <li data-id="{{ $row->id }}" class="{{ $testimonial?->is($row) ? 'on' : '' }}">
                            <button type="button" class="grip" aria-label="Move the review of {{ $row->name }}. Use the arrow keys."><x-ai n="grip"/></button>
                            <span class="sy-ring">@if ($row->avatar_url)<img src="{{ $row->avatar_url }}" alt="" loading="lazy">@else{{ $row->initials }}@endif</span>
                            <a class="name" href="{{ route('admin.testimonials.edit', $row) }}#form"><b>{{ $row->name }}</b>@if ($row->by)<small>{{ $row->by }}</small>@endif<span>“{{ Str::limit($row->quote, 110) }}”</span></a>
                            <span class="sy-from"><em aria-label="{{ $row->rating }} out of 5 stars">@for ($i = 1; $i <= 5; $i++)<x-ai n="fav" class="{{ $i <= $row->rating ? '' : 'off' }}"/>@endfor</em><i><x-soc :n="$row->from[1]"/> {{ $row->from[0] }}</i></span>
                            <button type="button" class="wk-pill {{ $row->is_active ? 'on' : '' }}" data-toggle-url="{{ route('admin.testimonials.toggle', $row) }}" role="switch" aria-checked="{{ $row->is_active ? 'true' : 'false' }}" aria-label="Review of {{ $row->name }} on the website" title="Click to change"><span>Shown</span><span>Hidden</span></button>
                            <span class="tools">
                                <a href="{{ route('admin.testimonials.edit', $row) }}#form" aria-label="Edit the review of {{ $row->name }}" title="Edit"><x-ai n="pen"/></a>
                                <form method="POST" action="{{ route('admin.testimonials.destroy', $row) }}" data-confirm="Delete the review of <b>{{ $row->name }}</b>? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button aria-label="Delete the review of {{ $row->name }}" title="Delete"><x-ai n="trash"/></button>
                                </form>
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="ash-card wk-form" id="form" aria-labelledby="form-t">
            <header>
                <div class="with-ico"><x-ai n="quote"/><div><h2 id="form-t">{{ $testimonial ? 'Edit Review' : 'Add Review' }}</h2><p>Only real words, exactly as the client wrote them.</p></div></div>
                @if ($testimonial)<a class="wk-tag big" href="{{ route('admin.testimonials.create') }}#form" title="Close and start a new one">{{ Str::limit($testimonial->name, 18) }} <x-ai n="close"/></a>@endif
            </header>
            <form method="POST" action="{{ $testimonial ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" enctype="multipart/form-data" data-guard>
                @csrf
                @if ($testimonial) @method('PUT') @endif
                @if ($errors->any())<p class="wk-alert" role="alert">Not saved yet. Please check the marked {{ Str::plural('field', $errors->count()) }}.</p>@endif

                <div class="sy-card" aria-label="Live preview">
                    <p class="stars" data-stars>@for ($i = 1; $i <= 5; $i++)<x-ai n="fav" class="{{ $i <= $rating ? '' : 'off' }}"/>@endfor</p>
                    <blockquote data-show="quote" data-else="The words of your client show here.">{{ old('quote', $show->quote) ?: 'The words of your client show here.' }}</blockquote>
                    <div><span class="sy-ring"><img data-show="image" src="{{ $show->avatar_url }}" alt="" @if (! $show->avatar_url) hidden @endif><b data-first="name">{{ $show->name ? $show->initials : 'CN' }}</b></span>
                        <p><b data-show="name" data-else="Client Name">{{ old('name', $show->name) ?: 'Client Name' }}</b><small data-show="role" data-else="Role">{{ old('role', $show->role) ?: 'Role' }}</small></p></div>
                </div>

                <div class="wk-fields">
                    <x-field name="quote" label="What the client said" :value="$show->quote" rows="4" max="1000" wide required placeholder="Paste the review exactly as it was written."/>
                    <x-field name="name" label="Client Name" :value="$show->name" max="120" required placeholder="Name of the client"/>
                    <x-field name="role" label="Role" :value="$show->role" max="120" placeholder="Owner"/>
                    <x-field name="company" label="Company" :value="$show->company" max="120" placeholder="Optional"/>
                    <x-field name="project" label="Project" :value="$show->project" max="80" placeholder="CRM and SaaS" list="works"/>
                    <datalist id="works">@foreach (App\Models\Project::showcase() as $p)<option>{{ $p->title }}</option>@endforeach</datalist>

                    <fieldset class="wf sy-rate"><legend>Rating <i>*</i></legend>
                        <div>@for ($i = 5; $i >= 1; $i--)<input type="radio" id="r-{{ $i }}" name="rating" value="{{ $i }}" @checked($rating === $i)><label for="r-{{ $i }}" title="{{ $i }} of 5"><span class="sr-only">{{ $i }} of 5</span><x-ai n="fav"/></label>@endfor</div>
                        @error('rating')<small class="field-error">{{ $message }}</small>@enderror
                    </fieldset>
                    <div class="wf">
                        <label for="f-source">Where was it written? <i>*</i></label>
                        <select id="f-source" class="input" name="source" required>
                            @foreach ($sources as $key => $source)<option value="{{ $key }}" @selected($from === $key)>{{ $source[0] }}</option>@endforeach
                        </select>
                        @error('source')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <x-field name="link" label="Link to the review" type="url" :value="$show->link" max="500" wide placeholder="https://" hint="With a link the card says “Verified” and gets a button to read the original."/>

                    <div class="wf wide">
                        <label for="f-avatar">Photo</label>
                        <div class="wk-drop sy-drop" data-drop>
                            <div class="view"><img data-pic src="{{ $show->avatar_url }}" alt="" @if (! $show->avatar_url) hidden @endif><span>Without a photo the first letters of the name show.</span></div>
                            <div class="ask"><x-ai n="upload"/><p><b>Upload a photo</b><small>PNG, JPG or WebP up to 2 MB</small><span class="btn btn-primary">Browse</span></p></div>
                            <input id="f-avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" data-max="2">
                        </div>
                        @if ($show->avatar)<label class="sy-off"><input type="checkbox" name="no_photo" value="1"> Remove the photo</label>@endif
                        @error('avatar')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="wk-switches wide"><x-switch name="is_active" label="Show on the website" text="In the homepage carousel" :on="$testimonial->is_active ?? true"/></div>
                </div>
                <div class="wk-save one"><button class="btn btn-primary"><x-ai n="tick"/> {{ $testimonial ? 'Save Review' : 'Add Review' }} <x-ai n="arrow"/></button></div>
            </form>
        </section>
    </div>
</div>
@endsection

@push('scripts')
    @js('js/admin-work.js')
@endpush
