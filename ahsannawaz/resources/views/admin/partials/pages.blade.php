{{-- The page numbers under a list. --}}
@if ($paginator->total())
<nav class="ash-pages" aria-label="Pages">
    <span>Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ number_format($paginator->total()) }}</span>
    @if ($paginator->hasPages())
        <div>
            @if (! $paginator->onFirstPage())<a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page">‹</a>@endif
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span>…</span>
                @else
                    @foreach ($element as $number => $url)
                        <a href="{{ $url }}" class="{{ $number === $paginator->currentPage() ? 'on' : '' }}" @if ($number === $paginator->currentPage()) aria-current="page" @endif>{{ $number }}</a>
                    @endforeach
                @endif
            @endforeach
            @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page">›</a>@endif
        </div>
    @endif
</nav>
@endif
