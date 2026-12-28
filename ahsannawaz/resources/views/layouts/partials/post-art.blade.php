{{-- The picture of an article: its cover, or a small 3D scene that fits its topic. --}}
@if ($post->image_url)
    <img class="jl-cover" src="{{ $post->image_url }}" alt="{{ $post->title }}" {!! App\Support\Pic::size($post->image_url) !!} @if ($eager ?? false) fetchpriority="high" @else loading="lazy" decoding="async" @endif>
@else
    @php
        [$big, $small] = $post->id % 2 ? $post->topic['art'] : array_reverse($post->topic['art']);
        $img = fn (string $src, string $class, int $w, int $h) => '<img class="'.$class.'" src="'.asset("images/{$src}.webp").'" alt="" width="'.$w.'" height="'.$h.'" '.(($eager ?? false) ? '' : 'loading="lazy" ').'decoding="async">';
    @endphp
    <div class="jl-scene" aria-hidden="true">
        {!! $img('about/swirl', 'jl-silk', 700, 700) !!}
        <i class="jl-ring"></i>
        {!! $img('blog/podium', 'jl-pod', 640, 364) !!}
        {!! $img($big, 'jl-big', 320, 320) !!}
        {!! $img($small, 'jl-small', 320, 320) !!}
        {!! $img('contact/ball', 'jl-ball', 260, 260) !!}
        {!! $img('about/ball-gold', 'jl-gold', 260, 260) !!}
    </div>
@endif
