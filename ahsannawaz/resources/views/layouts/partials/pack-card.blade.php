{{-- One package ($key, $pack), on the Packages page and under every detail page.
     $here: this page is about it. $need: the tab it belongs to. A service has a "link" to its own page. --}}
@php $top = $pack['popular'] ?? false; $here = $here ?? false; $service = $pack['link'] ?? null; @endphp
<div @class(['po-card-w', 'top' => $top]) data-r="rise" style="--i:{{ $loop->index * 2.5 }}" data-tilt>
    <article @class(['po-card', 'pick' => $here]) id="{{ $service ?? $key }}" data-offer="{{ $key }}">
        @if ($top)<p class="pk-pop">{!! $star !!}Most Popular</p>@endif
        <div class="view"><x-real :n="$pack['shot']" sizes="(max-width: 860px) 92vw, 400px"/><span class="beam" aria-hidden="true"></span>@isset($need)<span class="for-you"><x-hi n="tick"/>For {{ $need }}</span>@endisset</div>
        <p class="from">Real screen: {{ config("screens.{$pack['shot']}")[0] }}</p>
        <h3>{{ $pack['name'] }}</h3>
        <p class="for">{{ $pack['short'] }}</p>
        <dl><div><dt>@isset($prices[$key])From @else Price @endisset</dt><dd>@isset($prices[$key])${{ number_format($prices[$key]) }}@else Custom Quote @endisset</dd></div><div><dt>Timeline</dt><dd>{{ $pack['time'] }}</dd></div></dl>
        <ul>@foreach ($pack['best'] as $point)<li style="--n:{{ $loop->index }}"><x-hi n="tick"/>{{ $point }}</li>@endforeach</ul>
        @if ($here)<a class="pk-btn {{ $top ? 'gold' : 'burg' }}" href="{{ $start($key) }}">Start This Package <x-hi n="arrow"/></a><p class="ask">You are looking at this one</p>
        @else<a class="pk-btn {{ $top ? 'gold' : 'burg' }}" href="{{ $service ? route('service', $service) : route('package', $key) }}">View {{ $service ? 'Service' : 'Package' }}<span class="sr">: {{ $pack['name'] }}</span> <x-hi n="arrow"/></a>
        <a class="ask" href="{{ $start($key) }}">Start This {{ $service ? 'Service' : 'Package' }}<span class="sr">: {{ $pack['name'] }}</span></a>@endif
    </article>
</div>
