{{-- Shared create/edit form. Expects $project (may be null) --}}
@php
    $project = $project ?? null;
    $stackValue = old('tech_stack', $project ? implode(', ', $project->tech_stack ?? []) : '');
    $featureValue = old('features', $project ? implode(', ', $project->features ?? []) : '');
    // Lists of the case study are written as one "Title | text" per line.
    $told = function (string $key) use ($project) {
        $value = $project?->tell($key, '') ?? '';
        if (is_array($value)) {
            $value = collect($value)->map(fn ($row) => rtrim($row['title'].' | '.($row['text'] ?? ''), ' |'))->implode("\n");
        }

        return old("story.{$key}", $value);
    };
    $parts = [
        ['Top of the page', [
            ['headline', 'Big line under the name', 'CRM and Email Outreach SaaS for Agencies', 1],
            ['intro', 'Short text', 'A platform where agencies import leads, run email sequences and handle replies in one clean system.', 2],
            ['chips', 'Three small cards on the picture', "Lead Import | CSV, Lists & Tags\nReply Handling | One Inbox, Clear Status", 3],
        ]],
        ['About this project', [
            ['overview', 'Text', 'Who it was built for and what it does.', 5],
            ['points', 'Three points next to it', "Built for small sales teams | Designed around how small teams actually sell.\nUsers bring their own leads | Import CSV files or build lists.", 3],
        ]],
        ['The problem', [
            ['problem_title', 'Heading', 'Leads Everywhere, System Nowhere.', 1],
            ['problem_text', 'Text', 'What was not working before.', 3],
            ['problems', 'Three cards', "Leads in Spreadsheets | Contact details scattered across files.\nFollow-Up Forgotten | No clear reminders.", 3],
        ]],
        ['The solution', [
            ['solution_title', 'Heading', 'One System From Lead to Reply.', 1],
            ['solution_text', 'Text', 'What was built and why it helps.', 3],
            ['steps', 'Up to five steps', "Import Leads | Bring contacts in from CSV or lists.\nTrack Replies | See who responded.", 5],
        ]],
        ['Key features', [
            ['parts_title', 'Heading', 'Built for Daily Agency Work.', 1],
            ['parts_text', 'Short text', 'Everything a team needs to run outreach.', 1],
            ['parts', 'Cards. Put a ; between two points', "Sales Pipeline | Drag stages from New to Qualified; Deal cards at a glance\nReply Handling | Unified inbox for all replies; Status tracking", 6],
        ]],
        ['Screenshots', [
            ['gallery_text', 'Short text above the screenshots', 'A look inside the product.', 1],
        ]],
    ];
@endphp

@csrf
@if ($project)
    @method('PUT')
@endif

<div class="form-grid">

    <div class="field span-2">
        <label for="title">Title *</label>
        <input id="title" class="input" type="text" name="title"
               value="{{ old('title', $project->title ?? '') }}"
               placeholder="SaaS CRM Platform" maxlength="200" required autofocus>
        @error('title') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field span-2">
        <label for="tagline">Short line under the title</label>
        <input id="tagline" class="input" type="text" name="tagline"
               value="{{ old('tagline', $project->tagline ?? '') }}"
               placeholder="CRM and Email Outreach SaaS" maxlength="120">
        @error('tagline') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field span-2">
        <label for="description">Description *</label>
        <textarea id="description" class="input" name="description"
                  placeholder="What the project does, the stack, and your role." required>{{ old('description', $project->description ?? '') }}</textarea>
        @error('description') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="category">Category *</label>
        <select id="category" class="input" name="category" required>
            @foreach (config('projects.types') as $cat => $type)
                <option value="{{ $cat }}" @selected(old('category', $project->category ?? 'crm') === $cat)>
                    {{ $type['name'] }}
                </option>
            @endforeach
        </select>
        @error('category') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="sort_order">Sort Order</label>
        <input id="sort_order" class="input" type="number" name="sort_order"
               value="{{ old('sort_order', $project->sort_order ?? 0) }}" min="0">
        <div class="hint">Lower numbers appear first.</div>
        @error('sort_order') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field span-2">
        <label for="tech_stack">Tech Stack</label>
        <input id="tech_stack" class="input" type="text" name="tech_stack"
               value="{{ $stackValue }}"
               placeholder="Laravel, React, MySQL">
        <div class="hint">Separate each technology with a comma.</div>
        @error('tech_stack') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field span-2">
        <label for="features">Main features</label>
        <input id="features" class="input" type="text" name="features"
               value="{{ $featureValue }}" maxlength="300"
               placeholder="Lead Import, Email Sequences, Sales Pipeline, Reply Handling">
        <div class="hint">Up to four, separated with a comma.</div>
        @error('features') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    @foreach (['role' => ['Your role', 'Lead Developer'], 'platform' => ['Platform', 'Multi-Tenant SaaS'], 'focus' => ['Focus', 'CRM and Email Outreach']] as $name => [$label, $example])
        <div class="field">
            <label for="{{ $name }}">{{ $label }}</label>
            <input id="{{ $name }}" class="input" type="text" name="{{ $name }}"
                   value="{{ old($name, $project->$name ?? '') }}" placeholder="{{ $example }}" maxlength="60">
            @error($name) <div class="field-error">{{ $message }}</div> @enderror
        </div>
    @endforeach

    <div class="field">
        <label for="logo">Logo</label>
        <input id="logo" class="input" type="file" name="logo" accept="image/jpeg,image/png,image/webp">
        <div class="hint">Square, max 1 MB. Without one the page shows the first letter.</div>
        @error('logo') <div class="field-error">{{ $message }}</div> @enderror
        @if ($project?->logo_url)
            <img src="{{ $project->logo_url }}" alt="Current logo" style="width:56px;height:56px;object-fit:contain;margin-top:0.6rem">
        @endif
    </div>

    <div class="field">
        <label for="live_url">Live URL</label>
        <input id="live_url" class="input" type="url" name="live_url"
               value="{{ old('live_url', $project->live_url ?? '') }}"
               placeholder="https://example.com" maxlength="500">
        @error('live_url') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="github_url">GitHub URL</label>
        <input id="github_url" class="input" type="url" name="github_url"
               value="{{ old('github_url', $project->github_url ?? '') }}"
               placeholder="https://github.com/user/repo" maxlength="500">
        @error('github_url') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="field span-2">
        <label for="image">Cover Image</label>
        <input id="image" class="input" type="file" name="image" accept="image/jpeg,image/png,image/webp">
        <div class="hint">JPG, PNG or WebP · max 2 MB{{ $project && $project->image ? ' · uploading replaces the current image' : '' }}</div>
        @error('image') <div class="field-error">{{ $message }}</div> @enderror

        <img id="image-preview"
             src="{{ $project?->has_real_image ? $project->image_url : '' }}"
             alt="Current cover"
             class="preview-img"
             @style(['display:none' => ! $project?->has_real_image])>
        <div class="hint">Without a cover the page shows a drawn example screen.</div>
    </div>

    <div class="field span-2">
        <label for="shots">Screenshots for the case study</label>
        <input id="shots" class="input" type="file" name="shots[]" multiple accept="image/jpeg,image/png,image/webp">
        <div class="hint">You can pick several at once (up to 8 at a time, max 2 MB each). The file name becomes the title.</div>
        @error('shots') <div class="field-error">{{ $message }}</div> @enderror
        @error('shots.*') <div class="field-error">{{ $message }}</div> @enderror
        @if ($project?->gallery)
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:0.9rem;margin-top:0.9rem">
                @foreach ($project->gallery as $i => $shot)
                    <div>
                        <img src="{{ asset('storage/'.$shot['image']) }}" alt="" style="width:100%;height:100px;object-fit:cover;border-radius:8px">
                        <input class="input" type="text" name="gallery[{{ $i }}][title]" value="{{ old("gallery.{$i}.title", $shot['title'] ?? '') }}" maxlength="60" aria-label="Title of screenshot {{ $i + 1 }}" style="margin:0.4rem 0">
                        <label class="check"><input type="checkbox" name="gallery[{{ $i }}][remove]" value="1"><span>Remove</span></label>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <details class="field span-2" @if ($project?->story || $errors->has('story.*')) open @endif>
        <summary style="cursor:pointer;font-weight:600;padding:0.6rem 0">Case study (all optional)</summary>
        <div class="hint" style="margin-bottom:1rem">Parts you leave empty are not shown on the page. In the lists write one entry per line, like this: Title | text</div>
        @foreach ($parts as [$heading, $fields])
            <h3 style="font-size:0.95rem;margin:1.2rem 0 0.7rem">{{ $heading }}</h3>
            @foreach ($fields as [$key, $label, $example, $rows])
                <div class="field" style="margin-bottom:0.9rem">
                    <label for="story-{{ $key }}">{{ $label }}</label>
                    <textarea id="story-{{ $key }}" class="input" name="story[{{ $key }}]" rows="{{ $rows }}" maxlength="5000"
                              style="min-height:0" placeholder="{{ $example }}">{{ $told($key) }}</textarea>
                    @error("story.{$key}") <div class="field-error">{{ $message }}</div> @enderror
                </div>
            @endforeach
        @endforeach
        {{-- "for my agency" in the questions; kept as it is. --}}
        <input type="hidden" name="story[for]" value="{{ $told('for') }}">
    </details>

    <div class="field">
        <label class="check" style="padding-top:0.5rem">
            <input type="hidden" name="is_featured" value="0">
            <input type="checkbox" name="is_featured" value="1"
                   @checked(old('is_featured', $project->is_featured ?? false))>
            <span>★ Feature this project</span>
        </label>
    </div>

    <div class="field">
        <label class="check" style="padding-top:0.5rem">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1"
                   @checked(old('is_active', $project->is_active ?? true))>
            <span>Show on the portfolio</span>
        </label>
    </div>

</div>

<div class="form-actions">
    <a href="{{ route('admin.projects.index') }}" class="btn btn-ghost">Cancel</a>
    <button type="submit" class="btn btn-primary">
        {{ $project ? 'Save Changes' : 'Create Project' }}
    </button>
</div>

@push('scripts')
<script>
// Preview the chosen cover image before upload.
document.getElementById('image').addEventListener('change', function (e) {
    var file = e.target.files[0];
    var preview = document.getElementById('image-preview');
    if (!file) return;
    preview.src = URL.createObjectURL(file);
    preview.style.display = 'block';
});
</script>
@endpush
