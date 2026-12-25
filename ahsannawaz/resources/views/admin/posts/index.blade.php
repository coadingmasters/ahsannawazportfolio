@extends('admin.layout')

@section('title', $post->exists ? 'Edit '.$post->title : 'Blog Articles')
@section('kick', 'Admin Panel / Blog')
@section('heading', 'Blog Articles')
@section('crumb')
<span class="wk-sub">Write once, <em class="ash-hand">publish to website and share.</em></span>Create, edit and publish long articles for your audience.
@endsection

@php
    $month = now()->startOfMonth();
    $by = $all->countBy('state');
    $on = $all->where('state', 'published');
    $drafts = $all->where('state', 'draft');
    $sum = (int) $views->sum();
    $local = fn ($date) => $date?->copy()->setTimezone(config('stats.timezone'));
    $keep = fn (array $set) => route('admin.posts.index', array_filter(array_merge(request()->only('q', 'category', 'sort', 'state'), $set)));
    $names = ['published' => 'Published', 'draft' => 'Draft', 'scheduled' => 'Scheduled'];
    $url = url('/blog').'/';
@endphp

@section('actions')
    <a href="{{ route('admin.posts.create') }}#form" class="btn btn-primary"><x-ai n="plus"/> Add Article</a>
    <button class="btn btn-gold" form="article" name="go" value="publish"><x-ai n="send"/> Publish to Website</button>
@endsection

@section('content')
<form class="wk-bar" method="GET" action="{{ route('admin.posts.index') }}" data-auto role="search">
    <div class="q"><x-ai n="search"/><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search title, tag or slug..." aria-label="Search title, tag or slug"></div>
    <select name="category" class="input" aria-label="Category">
        <option value="">All Categories</option>
        @foreach (config('blog.topics') as $key => $topic)<option value="{{ $key }}" @selected(request('category') === $key)>{{ $topic['name'] }}</option>@endforeach
    </select>
    <select name="sort" class="input" aria-label="Order">
        @foreach (['' => 'Newest First', 'oldest' => 'Oldest First', 'views' => 'Most Views', 'title' => 'By Title'] as $key => $name)<option value="{{ $key }}" @selected((string) request('sort') === $key)>{{ $name }}</option>@endforeach
    </select>
    @if (request('state'))<input type="hidden" name="state" value="{{ request('state') }}">@endif
    <nav class="ash-range" aria-label="Status">
        @foreach (['' => 'All', 'published' => 'Published', 'draft' => 'Drafts', 'scheduled' => 'Scheduled'] as $key => $name)
            <a href="{{ $keep(['state' => $key]) }}" class="{{ (string) request('state') === $key ? 'on' : '' }}" @if ((string) request('state') === $key) aria-current="true" @endif>{{ $name }}</a>
        @endforeach
    </nav>
</form>

<div class="ash-board">
    <section class="ash-kpis low" aria-label="Numbers">
        @php $new = $all->where('created_at', '>=', $month)->count(); $out = $on->filter(fn ($p) => ($p->published_at ?? $p->created_at) >= $month)->count(); $busy = $drafts->where('updated_at', '>=', now()->subWeek())->count(); @endphp
        <x-kpi icon="doc" name="Total Articles" :value="$all->count()" :line="App\Support\Stats::growth($all->pluck('created_at'))"><span class="soft"><strong>{{ $new ? '+'.$new : 'None new' }}</strong> this month</span></x-kpi>
        <x-kpi icon="check" name="Published" tone="gold" :value="$on->count()" :line="App\Support\Stats::growth($on->map(fn ($p) => $p->published_at ?? $p->created_at))"><span class="soft"><strong>{{ $out ? '+'.$out : 'None new' }}</strong> this month</span></x-kpi>
        <x-kpi icon="pen" name="Drafts" tone="rust" :value="$drafts->count()" :line="App\Support\Stats::growth($drafts->pluck('created_at'))"><span class="soft">{{ $busy }} updated this week{{ ($by['scheduled'] ?? 0) ? ', '.$by['scheduled'].' scheduled' : '' }}</span></x-kpi>
        <x-kpi icon="eyes" name="Article Views" :value="$sum" :line="$week['line']"><x-trend :value="$week['change']" against="last 7 days"/></x-kpi>
    </section>

    <div class="po-grid">
        {{-- ── List ── --}}
        <section class="ash-card po-list" aria-labelledby="pl-t">
            <header><h2 id="pl-t">Articles</h2><span class="wk-tag">{{ $posts->total() }}</span></header>
            @forelse ($posts as $row)
                <a href="{{ route('admin.posts.edit', [$row] + request()->only('q', 'category', 'sort', 'state')) }}#form" class="{{ $post->is($row) ? 'on' : '' }}" @if ($post->is($row)) aria-current="true" @endif>
                    <img src="{{ $row->picture }}" alt="" loading="lazy" class="{{ $row->image ? '' : 'art' }}">
                    <span><b>{{ $row->title }}</b><small>{{ config("blog.topics.{$row->category}.name", $row->category) }} • {{ $local($row->published_at ?? $row->created_at)->format('M j, Y') }}</small>
                        <i class="po-state {{ $row->state }}">{{ $names[$row->state] }}</i>
                        <span class="foot"><small><x-ai n="eyes"/> {{ $row->state === 'published' ? number_format($views[$row->slug] ?? 0) : '–' }} views</small><em>Edit <x-ai n="arrow"/></em></span></span>
                </a>
            @empty
                <p class="none">{{ $all->isEmpty() ? 'No article yet. Write the first one here.' : 'No article fits.' }}</p>
            @endforelse
            {{ $posts->links('admin.partials.pages') }}
            @if ($posts->total() !== $all->count())<a class="go all" href="{{ route('admin.posts.index') }}">View All Articles <x-ai n="arrow"/></a>@endif
        </section>

        {{-- ── Editor ── --}}
        <form id="article" class="po-form wk-form" method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" data-guard data-site="{{ url('/') }}">
            @csrf
            @if ($post->exists) @method('PUT') @endif
            <input type="hidden" name="is_published" value="{{ $post->is_published ? 1 : 0 }}">

            <section class="ash-card po-edit" id="form" aria-labelledby="pe-t">
                <header><h2 id="pe-t"><x-ai n="pen"/> {{ $post->exists ? 'Edit Article' : 'New Article' }}</h2><p><x-ai n="cloud"/> {{ $post->exists ? 'Last saved '.$post->updated_at->diffForHumans() : 'Not saved yet' }}</p></header>
                @if ($errors->any())<p class="wk-alert" role="alert">Not saved yet. Please check the marked {{ Str::plural('field', $errors->count()) }}.</p>@endif
                <div class="wk-fields">
                    <x-field name="title" label="Article Title" :value="$post->title" best="70" max="180" wide required placeholder="Why Agencies Outgrow Spreadsheets"/>
                    <div class="wf wide po-slug">
                        <label for="f-slug">Slug</label><span class="at"><x-ai n="chain"/><i>/blog/</i><input id="f-slug" name="slug" value="{{ old('slug', $post->slug) }}" maxlength="200" data-slug="title"></span>
                        <button type="button" data-copy="{{ $post->exists ? route('post', $post) : $url }}" aria-label="Copy the address"><x-ai n="copy"/></button>
                        @error('slug')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <div class="wf">
                        <label for="f-category">Category <i>*</i></label>
                        <select id="f-category" class="input" name="category" required>
                            @foreach (config('blog.topics') as $key => $topic)<option value="{{ $key }}" @selected(old('category', $post->category ?? 'laravel') === $key)>{{ $topic['name'] }}</option>@endforeach
                        </select>
                        @error('category')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <x-field name="tags" label="Tags" :value="implode(', ', $post->tags ?? [])" max="300" placeholder="Add tag..." data-tags/>
                    <div class="wf">
                        <label for="f-image">Cover Image</label>
                        <div class="po-cover" data-drop>
                            <img data-pic src="{{ $post->picture }}" alt="" class="{{ $post->image ? '' : 'art' }}" data-has="{{ $post->image ? 1 : 0 }}">
                            <p><span class="btn"><x-ai n="upload"/> {{ $post->image ? 'Replace' : 'Upload' }}</span><small>JPG, PNG up to 4 MB • 1600 × 900 is best</small></p>
                            <input id="f-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" data-max="4">
                        </div>
                        @error('image')<small class="field-error">{{ $message }}</small>@enderror
                    </div>
                    <x-field name="excerpt" label="Excerpt" :value="$post->excerpt" rows="5" best="160" max="500" placeholder="One or two sentences for the blog card."/>
                </div>
                <div class="po-body">
                    <textarea id="body" name="body" rows="16" required aria-label="Article content" data-upload="{{ route('admin.posts.picture') }}">{{ old('body', $post->body) }}</textarea>
                    @error('body')<small class="field-error">{{ $message }}</small>@enderror
                </div>
            </section>

            <div class="po-under">
                <section class="ash-card po-toc" aria-labelledby="pt-t"><header><h2 id="pt-t"><x-ai n="list"/> Table of Contents</h2><small>Made from the headings</small></header><ol id="toc"></ol></section>
                <section class="ash-card po-seo">
                    <x-field name="seo_title" label="SEO Title" :value="$post->seo_title" best="60" max="90" placeholder="made from the title"/>
                    <x-field name="seo_description" label="SEO Description" :value="$post->seo_description" rows="3" best="160" max="300" placeholder="made from the excerpt"/>
                    <x-field name="keyword" label="Focus Keyword" :value="$post->keyword" max="80" placeholder="agency CRM"/>
                    <small id="density" class="hint"></small>
                </section>
                <section class="ash-card po-links" aria-labelledby="pk-t">
                    <header><h2 id="pk-t"><x-ai n="chain"/> Internal Links</h2><span class="wk-tag">Picker</span></header>
                    <input class="input" type="search" id="link-find" placeholder="Find a page to link..." aria-label="Find a page to link">
                    <ul>
                        @foreach ($links as $to)
                            @continue($post->exists && $to['url'] === "/blog/{$post->slug}")
                            <li><button type="button" data-link="{{ $to['url'] }}" data-title="{{ $to['title'] }}">@if ($to['pic'])<img src="{{ $to['pic'] }}" alt="" loading="lazy">@else<span class="no"><x-ai n="page"/></span>@endif<span><b>{{ $to['title'] }}</b><small>{{ $to['kind'] }}</small></span><x-ai n="plus"/></button></li>
                        @endforeach
                    </ul>
                </section>
            </div>

            <div class="ash-card po-save">
                <x-switch name="is_featured" label="Featured Article" text="The big one on top of the blog" :on="$post->is_featured ?? false"/>
                <div class="wf"><label for="f-published_at">Publish Date</label>
                    <input id="f-published_at" class="input" type="datetime-local" name="published_at" value="{{ old('published_at', $local($post->published_at)?->format('Y-m-d\TH:i')) }}">
                    @error('published_at')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="buttons">
                    <button class="btn btn-ghost" name="go" value="draft"><x-ai n="save"/> Save Draft</button>
                    @if ($post->exists)<a class="btn btn-ghost" href="{{ route('post', $post) }}" target="_blank" rel="noopener"><x-ai n="eyes"/> Preview</a>@endif
                    <button class="btn btn-primary" name="go" value="publish" id="publish"><x-ai n="send"/> <span>{{ $post->exists && $post->state === 'published' ? 'Update Article' : 'Publish Article' }}</span> <x-ai n="arrow"/></button>
                </div>
            </div>
        </form>

        {{-- ── Checks ── --}}
        <aside class="po-side" aria-label="Checks">
            <section class="ash-card po-score"><h2>SEO Score</h2>
                <div class="dial"><svg viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="90" pathLength="100"/><circle id="score-arc" cx="100" cy="100" r="90" pathLength="100" stroke-dasharray="0 100" transform="rotate(-90 100 100)"/></svg><div aria-live="polite"><b id="score">0</b><span id="score-word"></span></div><x-ai n="star"/></div>
                <ul id="checks"></ul>
            </section>
            <section class="ash-card po-read"><h2>Readability</h2>
                <div class="top"><b id="read-word">–</b><i class="ash-bar" id="read-bar" style="--w:0%"></i></div>
                <dl><dt>Avg. sentence length</dt><dd id="r-sentence">0 words</dd><dt>Paragraphs</dt><dd id="r-paragraphs">0</dd><dt>Headings</dt><dd id="r-headings">0</dd></dl>
            </section>
            <section class="ash-card po-stats"><h2>Article Stats</h2>
                <dl><dt><x-ai n="words"/> Word Count</dt><dd id="s-words">0</dd><dt><x-ai n="clock"/> Reading Time</dt><dd id="s-time">0 min</dd><dt><x-ai n="pic"/> Images</dt><dd id="s-images">0</dd><dt><x-ai n="chain"/> Links</dt><dd id="s-links">0</dd><dt><x-ai n="eyes"/> Views</dt><dd>{{ number_format($views[$post->slug] ?? 0) }}</dd></dl>
            </section>
            <section class="ash-card po-view"><header><h2>Live Preview</h2><span class="ash-chip"><i></i> Live</span></header>
                <article><img data-show="image" src="{{ $post->picture }}" alt="" class="{{ $post->image ? '' : 'art' }}"><div><span class="wk-tag" id="v-topic">{{ config('blog.topics.'.($post->category ?? 'laravel').'.name') }}</span><b data-show="title" data-else="Article title">{{ $post->title ?: 'Article title' }}</b><p data-show="excerpt" data-else="The excerpt stands here.">{{ $post->excerpt ?: 'The excerpt stands here.' }}</p>
                    <p class="by"><img src="{{ asset('images/brand/avatar.webp') }}" alt=""><span>Ahsan Nawaz<small>{{ $local($post->published_at ?? now())->format('M j, Y') }} • <span id="v-time">1</span> min read</small></span></p>
                    @if ($post->exists && $post->state === 'published')<a class="go" href="{{ route('post', $post) }}" target="_blank" rel="noopener">Read Article <x-ai n="arrow"/></a>@endif</div></article>
            </section>
        </aside>
    </div>

    @if ($post->exists)
        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="po-del" data-confirm="Delete <b>{{ $post->title }}</b>? This cannot be undone.">
            @csrf @method('DELETE')
            <button class="btn btn-danger"><x-ai n="trash"/> Delete this article</button>
        </form>
    @endif
    <p class="wk-note"><x-ai n="info"/> <span>A published article is at once on your Blog page and in the sitemap for Google. A date in the future publishes it by itself.</span> <a class="go" href="{{ route('blog') }}" target="_blank" rel="noopener">Open the blog <x-ai n="arrow"/></a></p>
</div>
@endsection

@push('scripts')
    <template id="editor-icons">@foreach (['chain', 'quote', 'list', 'nums', 'code', 'pic', 'big'] as $n)<span data-n="{{ $n }}"><x-ai :n="$n"/></span>@endforeach</template>
    @js('js/admin-work.js')
    @js('js/editor.js')
    @js('js/admin-post.js')
@endpush
