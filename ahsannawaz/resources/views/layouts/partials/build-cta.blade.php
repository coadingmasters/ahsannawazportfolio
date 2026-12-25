{{-- "Have a System to Build?" — the burgundy end of the blog and article pages. --}}
<section class="last sl qe pe de jl-last" data-live>
    <div class="last-bg" aria-hidden="true">
        <div class="silk qe-l" data-r="wipe"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <div class="silk qe-r" data-r="wipe"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
        <i class="spark sp-5"></i><i class="spark sp-6"></i><i class="spark sp-7"></i>
    </div>
    <svg class="edge last-line" viewBox="0 0 1024 50" preserveAspectRatio="none" aria-hidden="true"><path d="M0 2C150 38 330 48 512 48S880 38 1024 2" fill="none" stroke="url(#g-gold)" stroke-width="2.200"/></svg>
    <div class="wrap">
        @foreach ([[$pic('ball'), 1], [$art('ball-gold'), 2], [$art('ball-gold'), 3], [$pic('ball'), 4]] as [$img, $n])<div class="o qe-b{{ $n }}" data-p=".1" aria-hidden="true"><img class="float f3" src="{{ $img }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>@endforeach
        <div class="last-t head flat" data-r="up">
            <p class="eyebrow"><span>{!! $star !!}Have a System in Mind?{!! $star !!}</span></p>
            <h2>Have a System <span class="hand jl-w-build"><span class="sr">to Build?</span>{!! $script('tobuild', 'is-gold') !!}</span></h2>
            <p class="say-it">Let’s turn your idea into a clean, secure system <br class="wide-only">that works for your business.</p>
            <a href="{{ route('contact') }}" class="btn btn-gold big-g" data-magnet>Start a Project {!! $arrow !!}</a>
        </div>
    </div>
</section>
