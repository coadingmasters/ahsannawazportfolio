{{-- One article in a grid. Expects $post and $i (its place). --}}
<article class="jl-card" data-card @if ($post->is($lead ?? null)) data-lead @endif data-topics="{{ implode(' ', $post->topics) }}" data-find="{{ Str::lower("{$post->title} {$post->summary} ".collect($post->topics)->map(fn ($t) => config("blog.topics.{$t}.name"))->implode(' ')) }}" data-r="rise" style="--i:{{ $i % 3 * 2 }}" data-tilt>
    <div class="jl-art">@include('layouts.partials.post-art')</div>
    <p class="jl-pill">{{ $post->topic['name'] }}</p>
    <h3>{{ $post->title }}</h3>
    <p class="jl-text">{{ Str::limit($post->summary, 105, '…', true) }}</p>
    <div class="jl-foot"><img src="{{ asset('images/blog/author.webp') }}" alt="Ahsan Nawaz, author" width="160" height="160" loading="lazy" decoding="async"><p><b>Ahsan Nawaz</b><span>{{ $post->read_minutes }} min read</span></p>
        <a href="{{ route('post', $post) }}" class="jl-go cover-a">Read More<span class="sr">: {{ $post->title }}</span> <i>{!! $arrow !!}</i></a></div>
</article>
