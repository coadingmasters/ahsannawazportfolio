{{-- The questions of a page. Every page uses this one design (public/css/faqs.css, public/js/faqs.js).
     $faqs: [question, answer], $askA and $askB: the heading, plain and coloured, $askTag: h1 on the FAQ page. --}}
@php $askTag = $askTag ?? 'h2'; @endphp
<section @class(['fx', 'fx-page' => $askTag === 'h1']) id="faq" data-live>
    <div class="fx-in">
        <header class="fx-head" data-r="up">
            <p class="fx-eye">{{ $askEye ?? 'Good to Know' }}</p>
            <{{ $askTag }} class="fx-t">{{ $askA ?? 'Before You' }} <em>{{ $askB ?? 'Ask' }}</em></{{ $askTag }}>
            <p class="fx-sub">Quick answers. Something else on your mind?</p>
            <a class="fx-btn" href="{{ route('contact') }}#{{ request()->routeIs('contact') ? 'ask' : 'contact' }}">Ask Me <x-hi n="arrow"/></a>
            <div class="fx-orb" aria-hidden="true">
                <svg class="fx-back" viewBox="0 0 300 220" fill="none"><ellipse cx="150" cy="110" rx="140" ry="42" transform="rotate(-14 150 110)" stroke="#dca465" stroke-width="2"/></svg>
                <span class="fx-ball"><b>?</b></span>
                <svg class="fx-front" viewBox="0 0 300 220" fill="none"><path d="M14.200 143.900A140 42 -14 0 0 285.800 76.100" stroke="#dca465" stroke-width="2.500"/><path class="fx-run" pathLength="100" d="M14.200 143.900A140 42 -14 0 0 285.800 76.100" stroke="#fff3cf" stroke-width="4" stroke-linecap="round"/></svg>
                <i class="fx-s1"></i><i class="fx-s2"></i><i class="fx-s3"></i><u></u>
            </div>
        </header>
        <div class="fx-list">
            @foreach ($faqs as $n => [$q, $a])
                <div class="fx-qa" data-r="flip" style="--i:{{ min($loop->index, 5) * 1.3 }}">
                    <h3><button type="button" aria-expanded="false" aria-controls="fq-{{ $n }}"><span class="fx-coin" aria-hidden="true"><b>?</b></span><span class="fx-q">{{ $q }}</span><span class="fx-more" aria-hidden="true"></span></button></h3>
                    <div class="fx-ans" id="fq-{{ $n }}"><div><p>{{ $a }}</p></div></div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@js('js/faqs.js')
