{{-- The band with the email form. --}}
<section class="jl-mail" id="newsletter" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk jl-ml" data-p=".05"><img src="{{ $art('drape') }}" alt="" width="620" height="820" loading="lazy" decoding="async"></div>
        <div class="silk jl-mr" data-p=".05"><img src="{{ $art('swirl') }}" alt="" width="700" height="700" loading="lazy" decoding="async"></div>
    </div>
    <div class="wrap">
        <div class="jl-env" data-r="pop" aria-hidden="true"><img class="bob" src="{{ $pic('env') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></div>
        <div class="jl-say flat" data-r="up"><h2>Get One Practical <span class="hand"><span class="sr">Email a Week.</span>{!! $script('email', 'is-burg') !!}<i class="stop-dot" aria-hidden="true"></i></span></h2>
            <p>One short, useful lesson on Laravel, CRM, SaaS <br class="wide-only">or email systems — straight to your inbox. <br class="wide-only">No theory, just what works in production.</p></div>
        <div class="jl-join" data-r="left">
            @if (session('joined'))
                <p class="jl-ok" role="status">{!! $ico('tickring') !!}{{ session('joined') }}</p>
            @else
                <form method="POST" action="{{ route('newsletter.join') }}">
                    @csrf
                    <label class="sr" for="nl-email">Your email address</label>
                    {!! $ico('mail') !!}<input id="nl-email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email address" autocomplete="email" maxlength="150" required @error('email', 'newsletter') aria-invalid="true" aria-describedby="nl-oops" @enderror>
                    <input class="jl-trap" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
                    <button type="submit" class="btn btn-burg big">Subscribe {!! $arrow !!}</button>
                </form>
                @error('email', 'newsletter')<p class="jl-oops" id="nl-oops" role="alert">{{ $message }}</p>@enderror
            @endif
            <p class="jl-note">{!! $ico('tickring') !!}No spam. One useful lesson a week at most. Unsubscribe anytime.</p>
        </div>
        <div class="o jl-mb1" data-p=".1" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
        <div class="o jl-mb2" data-p=".1" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"></div>
    </div>
</section>
