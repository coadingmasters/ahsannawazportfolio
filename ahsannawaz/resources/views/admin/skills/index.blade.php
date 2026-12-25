@extends('admin.layout')

@section('title', $skill ? 'Edit '.$skill->name : ($group ? 'Edit '.$group->name : 'Skills'))
@section('heading', 'Skills')
@section('crumb', 'Manage your skills, they appear on website automatically.')
@section('find', 'Search skills, projects, messages...')

@php
    use App\Support\Stats;

    $month = now()->startOfMonth();
    $fresh = fn ($rows) => ($n = $rows->where('created_at', '>=', $month)->count()) ? "+{$n} this month" : 'None new this month';
    $total = $skills->count();
    $star = $skills->where('is_featured', true);
    $share = $total ? round($shown->count() / $total * 100, 1) : 0;
    $first = (int) old('skill_group_id', $skill->skill_group_id ?? request('group', $groups->first()?->id));
    $icon = old('icon', $skill->icon ?? '');
    $sprite = asset('images/skills/icons.svg');
    $isGroup = $form === 'group';
    $chips = $strip->where('is_active', true)->values();
@endphp

@section('actions')
    <a href="{{ route('admin.skills.groups.create') }}#form" class="btn btn-ghost" data-stay><x-ai n="plus"/> Add Skill Category</a>
    <a href="{{ route('admin.skills.create') }}#form" class="btn btn-primary" data-stay><x-ai n="plus"/> Add Skill</a>
@endsection

@section('content')
<div class="ash-board">
    <section class="ash-kpis low sk-kpis" aria-label="Numbers">
        <x-kpi icon="layers" name="Total Skills" :value="$total" :line="Stats::growth($skills->pluck('created_at'))"><em class="sk-new">{{ $fresh($skills) }}</em></x-kpi>
        <x-kpi icon="grid" name="Categories" tone="gold" :value="$groups->count()" :line="Stats::growth($groups->pluck('created_at'))"><em class="sk-new">{{ $fresh($groups) }}</em></x-kpi>
        <x-kpi icon="fav" name="Featured Skills" :value="$star->count()" :line="Stats::growth($star->pluck('created_at'))"><em class="sk-new">{{ $total ? round($star->count() / $total * 100, 1) : 0 }}% have a star</em></x-kpi>
        <x-kpi icon="eyes" name="Visible on Site" tone="gold" :value="$shown->count()" :line="Stats::growth($shown->pluck('created_at'))"><x-slot:big><small>/ {{ $total }}</small></x-slot:big><em class="sk-new">{{ $share }}% visible</em></x-kpi>
    </section>

    <div class="sk-two">
        {{-- ── Categories ── --}}
        <ul class="sk-groups" data-sort="{{ route('admin.skills.order', 'groups') }}" data-dir="x" aria-label="Categories">
            @foreach ($groups as $row)
                <li class="ash-card sk-group {{ $group?->is($row) ? 'on' : '' }}" data-id="{{ $row->id }}">
                    <header>
                        <button type="button" class="grip" aria-label="Move {{ $row->name }}. Use the arrow keys." title="Drag to change the order"><x-ai n="grip"/></button>
                        <span class="disc"><svg viewBox="0 0 24 24" aria-hidden="true"><use href="{{ $sprite }}#{{ $row->sign }}"/></svg></span>
                        <div><h2>{{ $row->name }}</h2><p>{{ $row->items->count() }} {{ Str::plural('skill', $row->items->count()) }}</p></div>
                        <button type="button" class="toggle {{ $row->is_active ? 'on' : '' }}" data-toggle-url="{{ route('admin.skills.groups.toggle', $row) }}" role="switch" aria-checked="{{ $row->is_active ? 'true' : 'false' }}" aria-label="{{ $row->name }} on the website" title="Show or hide this card on the website"></button>
                        <a class="pen" href="{{ route('admin.skills.groups.edit', $row) }}#form" data-stay aria-label="Edit {{ $row->name }}" title="Edit"><x-ai n="pen"/></a>
                    </header>
                    <ul class="sk-chips" data-sort="{{ route('admin.skills.order', 'items') }}" data-dir="x">
                        @foreach ($row->items as $item)
                            <li data-id="{{ $item->id }}" @class(['off' => ! $item->is_active, 'on' => $skill?->is($item)])>
                                <button type="button" class="grip" aria-label="Move {{ $item->name }}. Use the arrow keys."><x-ai n="grip"/></button>
                                <a href="{{ route('admin.skills.edit', $item) }}#form" data-stay title="{{ $item->is_active ? 'Edit' : 'Hidden. Click to edit' }}"><x-skill-icon :skill="$item"/> {{ $item->name }}@if ($item->is_featured)<x-ai n="fav"/>@endif</a>
                            </li>
                        @endforeach
                    </ul>
                    <a class="sk-add" href="{{ route('admin.skills.create', ['group' => $row->id]) }}#form" data-stay><x-ai n="plus"/> Add Skill</a>
                </li>
            @endforeach
            @if ($groups->isEmpty())<li class="ash-card wk-empty"><x-ai n="layers"/><p>No categories yet. Each category is one card on your Skills page.</p><a class="btn btn-primary" href="{{ route('admin.skills.groups.create') }}#form">Add the first category</a></li>@endif
        </ul>

        {{-- ── Form ── --}}
        <div class="sk-side">
        <section class="ash-card wk-form sk-form" id="form" aria-labelledby="form-t">
            <header>
                <div class="with-ico"><span class="tile"><x-ai :n="$skill || $group ? 'pen' : 'plus'"/></span><div>
                    <h2 id="form-t">{{ $isGroup ? ($group ? 'Edit Category' : 'Add Category') : ($skill ? 'Edit Skill' : 'Add Skill') }}</h2>
                    <p>{{ $isGroup ? 'One card on your Skills page.' : ($skill ? 'Change this skill and save it.' : 'Add a new skill to a category.') }}</p></div></div>
                @if ($skill || $group || $isGroup)<a class="sk-x" href="{{ route('admin.skills.index') }}" data-stay aria-label="Close" title="Close"><x-ai n="close"/></a>@endif
            </header>
            @if ($errors->any())<p class="wk-alert" role="alert">Not saved yet. Please check the marked {{ Str::plural('field', $errors->count()) }}.</p>@endif

            @if ($isGroup)
                <form id="sk-save" method="POST" action="{{ $group ? route('admin.skills.groups.update', $group) : route('admin.skills.groups.store') }}" data-guard>
                    @csrf
                    @if ($group) @method('PUT') @endif
                    <x-field name="name" label="Category Name" :value="$group?->name" max="60" required placeholder="Backend Development"/>
                    <fieldset class="wf sk-pics">
                        <legend>Picture on the card</legend>
                        @foreach (config('skills.pictures') as $key => [$file, $name])
                            <label title="{{ $name }}"><input type="radio" name="picture" value="{{ $key }}" @checked(old('picture', $group->picture ?? 'code') === $key)><img src="{{ asset("images/{$file}.webp") }}" alt="{{ $name }}" width="90" height="90" loading="lazy"></label>
                        @endforeach
                    </fieldset>
                    <div class="wf">
                        <label for="f-contact">A click on the card opens the contact form with</label>
                        <select id="f-contact" class="input" name="contact">
                            @foreach (config('skills.contacts') as $key => $name)<option value="{{ $key }}" @selected(old('contact', $group->contact ?? 'crm') === $key)>{{ $name }}</option>@endforeach
                        </select>
                    </div>
                    <x-switch name="is_active" label="Show on Website" text="Visible to visitors" :on="$group->is_active ?? true"/>
                    <button class="btn btn-primary"><x-ai n="tick"/> Save Category</button>
                </form>
                @if ($group)
                    <form class="sk-del" method="POST" action="{{ route('admin.skills.groups.destroy', $group) }}" data-confirm="Delete <b>{{ $group->name }}</b>{{ $group->items->count() ? ' and its '.$group->items->count().' '.Str::plural('skill', $group->items->count()) : '' }}? This cannot be undone.">
                        @csrf @method('DELETE')
                        <button><x-ai n="trash"/> Delete this category</button>
                    </form>
                @endif
            @elseif ($groups->isEmpty())
                <p class="wk-empty">Add a category first, then its skills.</p>
            @else
                <form id="sk-save" method="POST" action="{{ $skill ? route('admin.skills.update', $skill) : route('admin.skills.store') }}" enctype="multipart/form-data" data-guard>
                    @csrf
                    @if ($skill) @method('PUT') @endif
                    <x-field name="name" label="Skill Name" :value="$skill?->name" max="60" required placeholder="Laravel"/>
                    <div class="wf">
                        <label for="f-group">Category</label>
                        <select id="f-group" class="input" name="skill_group_id">
                            @foreach ($groups as $row)<option value="{{ $row->id }}" @selected($first === $row->id)>{{ $row->name }}</option>@endforeach
                        </select>
                        @error('skill_group_id')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="wf">
                        <span class="lab">Icon Upload</span>
                        <div class="sk-drop" data-drop>
                            <span class="now"><img data-pic src="{{ $skill?->logo_url }}" alt="" @if (! $skill?->logo_url) hidden @endif><svg id="sk-now" viewBox="0 0 24 24" aria-hidden="true" data-sprite="{{ $sprite }}" style="color:{{ config("skills.icons.{$icon}.1") ?? '#8c0b2d' }}"><use href="{{ $sprite }}#{{ $icon ?: 'badge' }}"/></svg></span>
                            <span>Drop icon or</span><u>Browse</u>
                            <input id="f-logo" type="file" name="logo" accept="image/png,image/svg+xml,image/webp,image/jpeg" data-max="1" aria-label="Upload an icon">
                        </div>
                        <small class="hint">PNG, SVG up to 1MB</small>
                        @error('logo')<small class="field-error">{{ $message }}</small>@enderror
                        <input type="hidden" name="no_logo" value="0" id="sk-nologo">
                        <details class="sk-pick">
                            <summary>Or pick a ready icon <x-ai n="down"/></summary>
                            <div>
                                @foreach (config('skills.icons') as $key => [$name, $colour])
                                    <label title="{{ $name }}"><input type="radio" name="icon" value="{{ $key }}" data-colour="{{ $colour ?? '#8c0b2d' }}" data-name="{{ $name }}" @checked($icon === $key) aria-label="{{ $name }}"><svg viewBox="0 0 24 24" aria-hidden="true" style="color:{{ $colour ?? '#8c0b2d' }}"><use href="{{ $sprite }}#{{ $key }}"/></svg></label>
                                @endforeach
                            </div>
                        </details>
                    </div>
                    <fieldset class="wf sk-level">
                        <legend>Level <small>optional</small></legend>
                        <div>
                            @foreach (config('skills.levels') as $key => $name)<label><input type="radio" name="level" value="{{ $key }}" @checked(old('level', $skill?->level) === $key)><span>{{ $name }}</span></label>@endforeach
                        </div>
                    </fieldset>
                    <div class="wf sk-years">
                        <label for="f-years">Years of Experience</label>
                        <span><input class="input" id="f-years" type="number" name="years" min="0" max="60" inputmode="numeric" value="{{ old('years', $skill?->years) }}" placeholder="–"><button type="button" aria-label="One year more"><x-ai n="plus"/></button></span>
                        @error('years')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <x-switch name="is_featured" label="Featured Skill" text="Show with star on website" :on="$skill->is_featured ?? false"/>
                    <x-switch name="is_active" label="Show on Website" text="Visible to visitors" :on="$skill->is_active ?? true"/>
                    <x-switch name="on_strip" label="Show in Logo Strip" text="The big logos on the Skills page" :on="$skill?->strip_order !== null"/>
                    <x-field name="description" label="Description" :value="$skill?->description" rows="2" best="160" max="160" placeholder="What you do with it, in one sentence."/>
                    <button class="btn btn-primary"><x-ai n="tick"/> Save Skill</button>
                </form>
                @if ($skill)
                    <form class="sk-del" method="POST" action="{{ route('admin.skills.destroy', $skill) }}" data-confirm="Delete <b>{{ $skill->name }}</b>? This cannot be undone. To take it off the website only, switch off &quot;Show on Website&quot;.">
                        @csrf @method('DELETE')
                        <button><x-ai n="trash"/> Delete this skill</button>
                    </form>
                @endif
            @endif
        </section>
        </div>

        {{-- ── Logo strip ── --}}
        <section class="ash-card sk-strip" aria-labelledby="strip-t">
            <header>
                <div><h2 id="strip-t">Skill Logo Strip</h2><p>Preview order — drag to reorder</p></div>
                <label class="wf-switch"><input type="checkbox" role="switch" id="sk-move" checked><b>Reorder Mode</b></label>
            </header>
            <ul data-sort="{{ route('admin.skills.order', 'strip') }}" data-dir="x" class="move">
                @foreach ($strip as $item)
                    <li data-id="{{ $item->id }}" @class(['off' => ! $shown->contains($item)])>
                        <button type="button" class="grip" aria-label="Move {{ $item->name }}. Use the arrow keys."></button>
                        <a href="{{ route('admin.skills.edit', $item) }}#form" data-stay>@if ($item->art_url)<img src="{{ $item->art_url }}" alt="" width="320" height="320" loading="lazy" @class(['up' => $item->logo])>@else<x-skill-icon :skill="$item" class="up"/>@endif<b>{{ $item->name }}</b></a>
                    </li>
                @endforeach
            </ul>
            <p class="end">@if ($strip->count() > config('skills.strip_max'))<span class="low">The website shows the first {{ config('skills.strip_max') }}.</span>@endif<x-ai n="eyes"/> {{ $shown->count() }} skills shown on website</p>
        </section>

        {{-- ── Preview ── --}}
        <section class="ash-card sk-live" aria-labelledby="live-t">
            <header><div><h2 id="live-t">Live Preview</h2><p>Mini website skills card</p></div><span class="sk-tag"><i></i> LIVE</span></header>
            <div class="sk-mini">
                <div class="by"><img src="{{ asset('images/brand/avatar.webp') }}" alt="" width="216" height="216" loading="lazy"><p><b>Ahsan Nawaz</b><small>Laravel CRM &amp; SaaS Developer</small></p></div>
                <h3><span>My Skills</span></h3>
                <p>Technologies I use to build powerful products.</p>
                <ul>
                    @if (! $isGroup)<li class="new" @if ($skill) hidden @endif data-new><x-ai n="star"/> <span data-show="name" data-else="Your new skill">{{ old('name') ?: 'Your new skill' }}</span></li>@endif
                    @foreach ($chips->take(7) as $item)
                        <li><x-skill-icon :skill="$item"/> <span @if ($skill?->is($item)) data-show="name" @endif>{{ $item->name }}</span></li>
                    @endforeach
                    @if ($shown->count() > 7)<li class="more">+{{ $shown->count() - $chips->take(7)->count() }} More</li>@endif
                </ul>
            </div>
        </section>
    </div>

    <div class="ash-card sk-foot">
        <p><x-ai n="info"/> Changes are on your website as soon as you save them. A new order is saved by itself.</p>
        <a class="btn btn-ghost" href="{{ route('skills') }}" target="_blank" rel="noopener"><x-ai n="eyes"/> Preview Website</a>
        <button class="btn btn-primary" form="sk-save"><x-ai n="tick"/> Save Changes</button>
    </div>
</div>
@endsection

@push('scripts')
    @js('js/admin-work.js')
    @js('js/admin-skill.js')
@endpush
