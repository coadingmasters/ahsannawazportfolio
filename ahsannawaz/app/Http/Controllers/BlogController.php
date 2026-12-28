<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;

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
            // Every topic that has an article, and at least four cards.
            'cards' => $topics->sortByDesc(fn ($topic) => $topic['count'] > 0)->take(max(4, $topics->where('count', '>', 0)->count()))->values(),
            // The longest reads are the step-by-step ones.
            'guides' => $posts->sortByDesc('read_minutes')->take(3)->values(),
        ]);
    }

    public function show(Post $post)
    {
        // Signed in, a draft can be looked at before it is published.
        abort_unless($post->state === 'published' || Auth::check(), 404);

        $others = Post::published()->latestFirst()->get();
        $at = $others->search(fn ($other) => $other->is($post));
        $at = $at === false ? -1 : $at;

        return view('post', [
            'post' => $post,
            'newer' => $at > 0 ? $others[$at - 1] : null,
            'older' => $others[$at + 1] ?? null,
            // Articles that share the most topics come first, then the next older ones: so every article is somebody's neighbour.
            'related' => $others->reject(fn ($other) => $other->is($post))
                ->sortBy(fn ($other, $i) => [-count(array_intersect($other->topics, $post->topics)), ($i - $at + $others->count()) % $others->count()])->take(3)->values(),
        ]);
    }
}
