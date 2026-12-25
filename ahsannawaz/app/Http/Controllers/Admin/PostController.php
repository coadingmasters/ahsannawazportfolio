<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Project;
use App\Support\PostHtml;
use App\Support\Stats;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    /** The list opens with its first article in the editor. */
    public function index(Request $request)
    {
        return $this->board($request);
    }

    public function create(Request $request)
    {
        return $this->board($request, new Post(['is_published' => true]));
    }

    public function edit(Request $request, Post $post)
    {
        return $this->board($request, $post);
    }

    /** List, editor and checks are one page. */
    private function board(Request $request, ?Post $post = null)
    {
        $all = Post::latestFirst()->get();
        $views = Stats::viewsOf('post');
        $word = Str::lower(trim((string) $request->query('q')));

        $list = $all
            ->when(in_array($request->query('state'), ['published', 'draft', 'scheduled'], true), fn ($rows) => $rows->where('state', $request->query('state')))
            ->when($request->query('category'), fn ($rows, $key) => $rows->where('category', $key))
            ->when($word !== '', fn ($rows) => $rows->filter(fn ($row) => str_contains(Str::lower(implode(' ', [$row->title, $row->slug, ...($row->tags ?? [])])), $word)));
        $list = match ($request->query('sort')) {
            'oldest' => $list->reverse(),
            'views' => $list->sortByDesc(fn ($row) => $views[$row->slug] ?? 0),
            'title' => $list->sortBy('title', SORT_NATURAL | SORT_FLAG_CASE),
            default => $list,
        };
        $last = max(1, (int) ceil($list->count() / 5));
        // The page that shows the opened article, unless another one was asked for.
        $at = $post?->exists ? $list->values()->search(fn ($row) => $row->is($post)) : false;
        $page = max(1, min((int) $request->query('page', $at === false ? 1 : intdiv($at, 5) + 1), $last));
        $rows = $list->forPage($page, 5)->values();

        return view('admin.posts.index', [
            'all' => $all,
            'posts' => (new LengthAwarePaginator($rows, $list->count(), 5, $page, ['path' => route('admin.posts.index')]))->appends($request->only('state', 'category', 'q', 'sort')),
            'post' => $post ?? $rows->first() ?? new Post(['is_published' => true]),
            'views' => $views,
            'week' => Stats::views('post'),
            'links' => $this->links(),
        ]);
    }

    /** The pages of this site that an article can link to. */
    private function links(): Collection
    {
        return collect(['services' => 'Services', 'process' => 'Process', 'skills' => 'Skills', 'about' => 'About', 'contact' => 'Contact'])
            ->map(fn ($name, $page) => ['title' => $name === 'Contact' ? 'Start a project' : "{$name} page", 'kind' => 'Page', 'url' => "/{$page}", 'pic' => null])->values()
            ->concat(Project::showcase()->map(fn ($p) => ['title' => $p->title.($p->tagline ? ": {$p->tagline}" : ''), 'kind' => 'Project', 'url' => "/projects/{$p->slug}", 'pic' => $p->image_url ?? $p->logo_url]))
            ->concat(Post::published()->latestFirst()->get()->map(fn ($p) => ['title' => $p->title, 'kind' => 'Article', 'url' => "/blog/{$p->slug}", 'pic' => $p->picture]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $this->storeImage($request);
        $post = Post::create($data);

        return redirect()->route('admin.posts.edit', $post)->with('success', $this->done($post));
    }

    public function update(Request $request, Post $post)
    {
        $data = $this->validated($request, $post);

        if ($image = $this->storeImage($request)) {
            $this->deleteImage($post->image);
            $data['image'] = $image;
        }

        $post->update($data);

        return redirect()->route('admin.posts.edit', $post)->with('success', $this->done($post));
    }

    private function done(Post $post): string
    {
        return match ($post->state) {
            'draft' => 'Saved as a draft. Visitors cannot see it.',
            'scheduled' => 'Scheduled for '.$post->published_at->copy()->setTimezone(config('stats.timezone'))->format('j M Y, g:i A').'.',
            default => 'The article is live on your blog.',
        };
    }

    /** A picture inside the text. */
    public function picture(Request $request)
    {
        $request->validate(['picture' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']]);

        return response()->json(['url' => asset('storage/'.$request->file('picture')->store('posts/text', 'public'))]);
    }

    public function destroy(Post $post)
    {
        $this->deleteImage($post->image);
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Article deleted.');
    }

    public function toggleActive(Post $post)
    {
        $post->update(['is_published' => ! $post->is_published]);

        return response()->json(['is_active' => $post->is_published]);
    }

    private function validated(Request $request, ?Post $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/', Rule::notIn(['create', 'picture']), 'unique:posts,slug'.($post ? ",{$post->id}" : '')],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'category' => ['required', Rule::in(array_keys(config('blog.topics')))],
            'seo_title' => ['nullable', 'string', 'max:90'],
            'seo_description' => ['nullable', 'string', 'max:300'],
            'keyword' => ['nullable', 'string', 'max:80'],
            'tags' => ['nullable', 'string', 'max:300'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'max:4096'],
        ], ['slug.regex' => 'Use small letters, numbers and single dashes, for example my-article.']);

        $data['slug'] = ($data['slug'] ?? null) ?: ($post->slug ?? $this->freeSlug($data['title']));
        $data['tags'] = array_values(array_unique(array_filter(array_map('trim', explode(',', $data['tags'] ?? ''))))) ?: null;

        // The body arrives as HTML from the editor, so it is sanitised here.
        // Storing it already clean means the article template can print it
        // without escaping, and nothing unsafe is ever written to the table.
        $data['body'] = PostHtml::clean($data['body']);
        $data['excerpt'] = ($data['excerpt'] ?? null) ?: PostHtml::toText($data['body'], 180);
        $data['read_minutes'] = max(1, min(60, (int) round(str_word_count(strip_tags($data['body'])) / 200)));
        $data['is_published'] = $request->input('go') === 'draft' ? false : ($request->input('go') === 'publish' || $request->boolean('is_published'));
        $data['is_featured'] = $request->boolean('is_featured');
        // The date is written in the time of the owner and kept in UTC.
        $data['published_at'] = ($data['published_at'] ?? null) ? Carbon::parse($data['published_at'], config('stats.timezone'))->utc() : now();
        unset($data['image']);

        return $data;
    }

    private function freeSlug(string $title): string
    {
        $base = Str::limit(Str::slug($title), 180, '') ?: 'article';
        $base = in_array($base, ['create', 'picture'], true) ? "{$base}-article" : $base;

        for ($slug = $base, $n = 2; Post::where('slug', $slug)->exists(); $n++) {
            $slug = "{$base}-{$n}";
        }

        return $slug;
    }

    private function storeImage(Request $request): ?string
    {
        return $request->hasFile('image')
            ? $request->file('image')->store('posts', 'public')
            : null;
    }

    private function deleteImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
