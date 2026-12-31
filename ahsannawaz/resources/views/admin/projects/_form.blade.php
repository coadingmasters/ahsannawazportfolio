{{-- The form of a project. Expects $project (null for a new one). --}}
@php
    $told = function (string $key) use ($project) {
        $value = $project?->tell($key, '') ?? '';

        // Lists of the case study are written as one "Title | text" per line.
        return is_array($value)
            ? collect($value)->map(fn ($row) => rtrim($row['title'].' | '.($row['text'] ?? ''), ' |'))->implode("\n")
            : $value;
    };
    $parts = [
        ['Top of the page', [
            ['headline', 'Big line under the name', 'CRM and Email Outreach SaaS for Agencies', 1],
            ['intro', 'Short text', 'A platform where agencies import leads, run email sequences and handle replies in one clean system.', 2],
            ['chips', 'Three small cards on the picture', "Lead Import | CSV, Lists & Tags\nReply Handling | One Inbox, Clear Status", 3],
        ]],
        ['About this project', [
            ['client', 'Client', 'Name, role and company. Ask the client first.', 1],
            ['also_url', 'Second Website', 'https://example.com, when the project runs on two websites.', 1],
            ['also_name', 'Name of the Second Website', 'Canadian Website', 1],
            ['overview', 'Text', 'Who it was built for and what it does.', 4],
            ['points', 'Three points next to it', "Built for small sales teams | Designed around how small teams actually sell.\nUsers bring their own leads | Import CSV files or build lists.", 3],
        ]],
        ['Cards with the features', [
            ['parts_title', 'Heading', 'Built for Daily Agency Work.', 1],
            ['parts_text', 'Short text', 'Everything a team needs to run outreach.', 1],
            ['parts', 'Cards. Put a ; between two points', "Sales Pipeline | Drag stages from New to Qualified; Deal cards at a glance\nReply Handling | Unified inbox for all replies; Status tracking", 5],
            ['gallery_text', 'Short text above the screenshots', 'A look inside the product.', 1],
        ]],
    ];
    $more = collect(['sort_order', 'platform', 'focus', 'logo', 'story.headline', 'story.*'])->contains(fn ($key) => $errors->has($key));
@endphp

@csrf
@if ($project) @method('PUT') @endif

@if ($errors->any())
    <p class="wk-alert" role="alert">Not saved yet. Please check the marked {{ Str::plural('field', $errors->count()) }}.</p>
@endif

<div class="wk-fields">
    <x-field name="title" label="Project Name" :value="$project?->title" max="200" required placeholder="Harboify"/>
    <x-field name="slug" label="Slug" :value="$project?->slug" max="190" placeholder="made from the name" data-slug="title"/>

    <div class="wf">
        <label for="f-category">Category <i>*</i></label>
        <select id="f-category" class="input" name="category" required>
            @foreach (config('projects.types') as $key => $type)
                <option value="{{ $key }}" @selected(old('category', $project->category ?? 'crm') === $key)>{{ $type['name'] }}</option>
            @endforeach
        </select>
        @error('category')<small class="field-error">{{ $message }}</small>@enderror
    </div>
    <x-field name="role" label="Role" :value="$project?->role" max="60" placeholder="Full-Stack Developer" list="roles"/>
    <datalist id="roles"><option>Full-Stack Developer</option><option>Lead Developer</option><option>Backend Developer</option><option>Solo Developer</option></datalist>

    <x-field name="tagline" label="Short line under the name" :value="$project?->tagline" max="120" wide placeholder="CRM and SaaS"/>
    <x-field name="description" label="Short Description" :value="$project?->description" rows="2" best="160" wide required placeholder="What the project does and for whom."/>

    <div class="wf wide">
        <label for="f-image">Cover Image</label>
        <div class="wk-drop" data-drop>
            <div class="view"><img data-pic src="{{ $project?->image_url }}" alt="" @if (! $project?->image_url) hidden @endif><span>@if (! $project?->image_url) Without a cover the website draws an example screen. @endif</span></div>
            <div class="ask"><x-ai n="upload"/><p><b>Upload cover image</b><small>PNG, JPG or WebP up to 2 MB</small><span class="btn btn-primary">Browse</span></p></div>
            <input id="f-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" data-max="2">
        </div>
        @error('image')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <div class="wf wide">
        <span class="lab">Screenshot Gallery <i class="wk-tag">Multiple</i></span>
        <div class="wk-shots">
            @foreach ($project?->gallery ?? [] as $i => $shot)
                <div class="shot">
                    <img src="{{ asset('storage/'.$shot['image']) }}" alt="" loading="lazy">
                    <input type="text" name="gallery[{{ $i }}][title]" value="{{ old("gallery.{$i}.title", $shot['title'] ?? '') }}" maxlength="60" aria-label="Title of screenshot {{ $i + 1 }}">
                    <label title="Remove this screenshot"><input type="checkbox" name="gallery[{{ $i }}][remove]" value="1" aria-label="Remove screenshot {{ $i + 1 }}"><x-ai n="close"/></label>
                </div>
            @endforeach
            <label class="add"><x-ai n="upload"/><span>+ Add</span><input type="file" name="shots[]" multiple accept="image/jpeg,image/png,image/webp" data-shots data-max="2"></label>
        </div>
        @error('shots')<small class="field-error">{{ $message }}</small>@enderror
        @error('shots.*')<small class="field-error">{{ $message }}</small>@enderror
    </div>

    <x-field name="tech_stack" label="Tech Stack" :value="implode(', ', $project?->tech_stack ?? [])" wide placeholder="Add tag..." data-tags/>

    <x-field name="live_url" label="Live URL" type="url" :value="$project?->live_url" max="500" placeholder="https://"/>
    <x-field name="github_url" label="GitHub URL" type="url" :value="$project?->github_url" max="500" placeholder="https://github.com/"/>

    <fieldset class="wide wk-part">
        <legend>The Problem <small>its own section on the case study page</small></legend>
        <x-field name="story[problem_title]" label="Heading" :value="$told('problem_title')" max="200" wide placeholder="Leads Everywhere, System Nowhere."/>
        <x-field name="story[problem_text]" label="Text" :value="$told('problem_text')" rows="3" max="5000" wide placeholder="What was not working before."/>
        <x-field name="story[problems]" label="Problem cards" :value="$told('problems')" rows="3" max="5000" wide data-rows="card" data-most="6" data-one="Leads in Spreadsheets" data-two="Contact details scattered across files." placeholder="Title | text"/>
    </fieldset>
    <fieldset class="wide wk-part">
        <legend>The Solution <small>its own section on the case study page</small></legend>
        <x-field name="story[solution_title]" label="Heading" :value="$told('solution_title')" max="200" wide placeholder="One System From Lead to Reply."/>
        <x-field name="story[solution_text]" label="Text" :value="$told('solution_text')" rows="3" max="5000" wide placeholder="What was built and why it helps."/>
        <x-field name="story[steps]" label="Solution steps" :value="$told('steps')" rows="4" max="5000" wide data-rows="step" data-most="5" data-one="Import Leads" data-two="Bring contacts in from CSV or lists." placeholder="Title | text"/>
    </fieldset>
    <x-field name="features" label="Key Features" :value="implode(', ', $project?->features ?? [])" max="300" wide placeholder="Add feature..." data-tags="list" hint="The website shows the first four."/>

    <details class="wide wk-more" @if ($more) open @endif>
        <summary><x-ai n="plus"/> More for the case study page <small>all optional, empty parts are not shown</small></summary>
        <div class="wk-fields">
            <x-field name="platform" label="Platform" :value="$project?->platform" max="60" placeholder="Multi-Tenant SaaS"/>
            <x-field name="focus" label="Focus" :value="$project?->focus" max="60" placeholder="CRM and Email Outreach"/>
            <div class="wf wide">
                <label for="f-logo">Logo</label>
                <x-upload id="f-logo" name="logo" say="Drop the logo here" badge="Image" :max="1" accept="image/jpeg,image/png,image/webp" note="Ready, now save the project"/>
                <small class="hint">Square looks best. Without one the page shows the first letter.</small>
                @error('logo')<small class="field-error">{{ $message }}</small>@enderror
            </div>
            @foreach ($parts as [$heading, $fields])
                <h3 class="wide">{{ $heading }}</h3>
                @foreach ($fields as [$key, $label, $example, $rows])
                    <x-field name="story[{{ $key }}]" :label="$label" :value="$told($key)" :rows="$rows" max="5000" wide :placeholder="$example" :data-two="$key === 'parts' ? 'First point; second point' : null" :data-rows="['chips' => 'card', 'points' => 'point', 'parts' => 'card'][$key] ?? false" :data-most="['chips' => 3, 'points' => 3][$key] ?? 8"/>
                @endforeach
            @endforeach
        </div>
    </details>
    <input type="hidden" name="story[for]" value="{{ old('story.for', $told('for')) }}">

    <div class="wk-switches wide">
        <x-switch name="is_featured" label="Featured Project" text="Show in Featured section" :on="$project->is_featured ?? false"/>
        <x-switch name="is_active" label="Published" text="Visible on live website" :on="$project->is_active ?? true" data-publish/>
    </div>

    <x-field name="story[seo_title]" label="SEO Title" :value="$told('seo_title')" best="60" max="70" placeholder="made from the name"/>
    <x-field name="story[seo_text]" label="SEO Description" :value="$told('seo_text')" rows="2" best="160" max="300" placeholder="made from the short description"/>
</div>

<div class="wk-save">
    <button class="btn btn-ghost" name="go" value="draft"><x-ai n="save"/> Save Draft</button>
    <button class="btn btn-primary" name="go" value="save"><x-ai n="tick"/> <span data-on="Publish Project" data-off="Save hidden">Publish Project</span> <x-ai n="arrow"/></button>
</div>
