{{-- One client review with a source ($review), or the way to the case studies. --}}
<aside class="pk-say" data-r="up" style="--i:2">
    <svg class="arcs" viewBox="0 0 120 170" fill="none" aria-hidden="true"><path d="M10 170V60a50 50 0 0 1 100 0v110M26 170V64a36 36 0 0 1 72 0v106M42 170V70a22 22 0 0 1 44 0v100" stroke="url(#g-gold)" stroke-width="1.200"/></svg>
    <span class="quo" aria-hidden="true">“</span>
    @if ($review)
        <p class="stars" role="img" aria-label="{{ $review->rating }} out of 5 stars">@foreach (range(1, 5) as $n)<svg @class(['off' => $n > $review->rating]) viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2 3 6.500 7 .8-5.200 4.800 1.400 7L12 17.600 5.800 21.100l1.400-7L2 9.300l7-.8z"/></svg>@endforeach</p>
        <blockquote>{{ Str::limit($review->quote, 190, '…', true) }}</blockquote>
        <div class="who">@if ($review->avatar_url)<img src="{{ $review->avatar_url }}" alt="{{ $review->name }}" width="96" height="96" loading="lazy" decoding="async">@else<span>{{ $review->initials }}</span>@endif<p><b>{{ $review->name }}</b>@if ($review->by)<small>{{ $review->by }}</small>@endif</p></div>
        <a href="{{ $review->link }}" target="_blank" rel="noopener nofollow">Read it on {{ $review->from[0] }} <x-hi n="arrow"/></a>
    @else
        <blockquote>Your project can be the next one here. Until then, let the finished work speak.</blockquote>
        <div class="who"><img src="{{ asset('images/brand/ai-mark-96.webp') }}" alt="" width="96" height="96" loading="lazy" decoding="async" class="logo"><p><b>Real Projects</b><small>With the problem and the solution of each one</small></p></div>
        <a href="{{ route('projects') }}">See the Case Studies <x-hi n="arrow"/></a>
    @endif
    <img class="ball float f3" src="{{ $art('ball-burg') }}" alt="" width="260" height="260" loading="lazy" decoding="async">
</aside>
