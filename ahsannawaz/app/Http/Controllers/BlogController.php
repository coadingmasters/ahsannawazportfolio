<?php

namespace App\Http\Controllers;

use App\Models\Post;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::published()->latestFirst()->get();
        $lead = $posts->firstWhere('is_featured', true) ?? $posts->first();
        $count = $posts->flatMap(fn ($post) => $post->topics)->countBy();
        $topics = collect(config('blog.topics'))->map(fn ($topic, $key) => $topic + ['key' => $key, 'count' => $count->get($key, 0)]);

        return view('blog', [
            'posts' => $posts,
            'lead' => $lead,
            'topics' => $topics->filter(fn ($topic) => $topic['count'] > 0),
            'cards' => $topics->sortByDesc(fn ($topic) => $topic['count'] > 0)->take(4)->values(),
            // The longest reads are the step-by-step ones.
            'guides' => $posts->sortByDesc('read_minutes')->take(3)->values(),
        ]);
    }

    public function show(Post $post)
    {
        abort_unless($post->is_published && ($post->published_at === null || $post->published_at->isPast()), 404);

        $others = Post::published()->latestFirst()->get();
        $at = $others->search(fn ($other) => $other->is($post));

        return view('post', [
            'post' => $post,
            'newer' => $at > 0 ? $others[$at - 1] : null,
            'older' => $others[$at + 1] ?? null,
            // Articles that share the most topics come first.
            'related' => $others->reject(fn ($other) => $other->is($post))
                ->sortByDesc(fn ($other) => count(array_intersect($other->topics, $post->topics)))->take(3)->values(),
        ]);
    }
}
