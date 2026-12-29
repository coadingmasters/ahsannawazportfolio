{{-- The free consultation, shown on every main page. Styles: css/consult.css, script: js/consult.js.
     The times are the real next free ones; the browser writes them in the time zone of the visitor. --}}
@php $call = App\Support\Booking::settings(); $next = App\Support\Booking::next(); @endphp
@if ($call['on'] && $next)
<section class="fc" id="free-call" aria-labelledby="fc-h">
    <div class="fc-card" data-r="up">
        <span class="fc-glow" aria-hidden="true"></span><span class="fc-lines" aria-hidden="true"></span>
        <div class="fc-scene" aria-hidden="true">
            <svg class="fc-orbit" viewBox="0 0 260 260" fill="none"><ellipse cx="130" cy="130" rx="122" ry="50" transform="rotate(-16 130 130)" stroke="#d9a25c" stroke-opacity=".55" stroke-width="1.500"/><ellipse class="run" pathLength="100" cx="130" cy="130" rx="122" ry="50" transform="rotate(-16 130 130)" stroke="#fff0c9" stroke-width="2.600" stroke-linecap="round"/></svg>
            <div class="fc-tilt">@include('layouts.partials.clock', ['class' => 'fc-clock'])</div>
            <img class="fc-o fc-o1" src="{{ asset('images/contact/cal.webp') }}" alt="" width="200" height="200" loading="lazy" decoding="async">
            <img class="fc-o fc-o2" src="{{ asset('images/about/ball-gold.webp') }}" alt="" width="120" height="120" loading="lazy" decoding="async">
        </div>
        <div class="fc-text">
            <p class="fc-eye">Free Consultation</p>
            <h2 id="fc-h">Talk to Me First. <em>It Costs Nothing.</em></h2>
            <p class="fc-sub">{{ $call['minutes'] }} minutes about your website, CRM or SaaS, directly with the developer who builds it.</p>
            <ul>@foreach ([['clock', "{$call['minutes']} minutes, always free"], ['screen', 'Google Meet, video or voice'], ['cal', App\Support\Booking::always() ? 'Any day, any hour, any country' : 'Easy to move or cancel']] as [$icon, $line])<li><x-hi :n="$icon"/>{{ $line }}</li>@endforeach</ul>
            @unless (request()->routeIs('usa'))<a class="fc-us" href="{{ route('usa') }}">In the United States? See how we work together <x-hi n="arrow"/></a>@endunless
        </div>
        <div class="fc-pick" data-times="{{ json_encode($next) }}" data-book="{{ route('book') }}">
            <p class="fc-next" hidden><i aria-hidden="true"></i>Next free times <small></small></p>
            <div class="fc-times"></div>
            <a class="fc-go" href="{{ route('book') }}"><span>Book My Free Call</span><x-hi n="arrow"/></a>
        </div>
    </div>
</section>
@js('js/consult.js')
@endif
