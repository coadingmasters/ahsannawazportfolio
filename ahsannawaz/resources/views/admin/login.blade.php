@php
    $img = fn (string $src) => asset("images/{$src}.webp");
    $warn = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 2.500 20h19zM12 10v4.500M12 17.300v.1"/></svg>';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In | {{ config('app.name') }}</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#fdf4ea">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/brand/favicon-32.png') }}">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin.woff2') }}">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/figtree-latin.woff2') }}">
    @css('css/admin-login.css')
    @css('css/scrollbar.css')
</head>
<body>
<div class="back" aria-hidden="true"><img src="{{ $img('about/swirl') }}" alt="" width="700" height="700"></div>
<main class="in">
    <div class="side">
        <img class="silk-a" src="{{ $img('contact/river') }}" alt="" width="1000" height="480">
        <a class="logo" href="{{ url('/') }}" aria-label="Ahsan Nawaz, to the website"><img src="{{ $img('brand/ai-footer-580') }}" alt="" width="580" height="102"></a>
        <div class="stage" id="stage" aria-hidden="true">
            <i class="halo"></i>
            <img class="rg bob" src="{{ $img('about/ring-b') }}" alt="" width="320" height="320">
            <div class="arch"><div class="arch-in"><img src="{{ $img('about/me-480') }}" alt="" width="480" height="869"></div></div>
            <div class="shine"></div>
            <img class="pl1 bob" src="{{ $img('contact/ball') }}" alt="" width="260" height="260">
            <img class="pl2 bob" src="{{ $img('contact/ball') }}" alt="" width="260" height="260">
            <img class="pl3 bob" src="{{ $img('about/ball-gold') }}" alt="" width="260" height="260">
            <div class="safe"><img src="{{ $img('about/shield') }}" alt="" width="320" height="320"><p><b>Secure Area</b><span>Only for the owner</span></p></div>
        </div>
    </div>

    <div class="form">
        <p class="eye" style="--i:0"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1.500c.9 6.300 3.200 9.300 10 10.500-6.800 1.200-9.100 4.200-10 10.500-.9-6.300-3.200-9.300-10-10.500 6.800-1.200 9.100-4.200 10-10.500z"/></svg>Admin Panel</p>
        <h1 style="--i:1">Welcome <em>Back.</em></h1>
        <p class="sub" style="--i:2">Sign in to manage your portfolio.</p>

        @if (session('error'))
            <p class="note bad-n" role="alert">{!! $warn !!}{{ session('error') }}</p>
        @endif
        @if (session('success'))
            <p class="note ok" role="status"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9.500"/><path d="m7.500 12.300 3 3 6-6.300"/></svg>{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" id="login">
            @csrf
            <div @class(['f', 'bad' => $errors->has('email')]) style="--i:3">
                <label class="l" for="email">Email Address</label>
                <div class="box">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2.500" y="5" width="19" height="14" rx="2.500"/><path d="m3.500 7 8.500 6.200L20.500 7"/></svg>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Your email address" required autocomplete="username" @if (! old('email')) autofocus @endif @error('email') aria-invalid="true" aria-describedby="email-e" @enderror>
                </div>
                @error('email')<p class="err" id="email-e" role="alert">{{ $message }}</p>@enderror
            </div>

            <div @class(['f', 'bad' => $errors->has('password')]) style="--i:4">
                <label class="l" for="password">Password</label>
                <div class="box">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10.500" width="16" height="11" rx="2.500"/><path d="M7.500 10.500V7a4.500 4.500 0 0 1 9 0v3.500M12 15v2.500"/></svg>
                    <input id="password" type="password" name="password" placeholder="Your password" required autocomplete="current-password" @if (old('email')) autofocus @endif @error('password') aria-invalid="true" aria-describedby="password-e" @enderror>
                    <button type="button" class="eyeb" id="eye" aria-label="Show password" title="Show password" aria-pressed="false" aria-controls="password" hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M1.800 12S5.500 5 12 5s10.200 7 10.200 7S18.500 19 12 19 1.800 12 1.800 12z"/><circle class="pupil" cx="12" cy="12" r="3.200"/><path class="slash" pathLength="1" d="M4 3.500 20 20.500"/></svg></button>
                </div>
                <p class="caps" id="caps" role="status" hidden>Caps Lock is on.</p>
                @error('password')<p class="err" id="password-e" role="alert">{{ $message }}</p>@enderror
            </div>

            <label class="keep" style="--i:5"><input type="checkbox" name="remember" value="1" @checked(old('remember'))>Keep me signed in</label>
            <button type="submit" class="go" style="--i:6">Sign In <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.500 12h17m-6-6 6 6-6 6"/></svg></button>
        </form>
        <a class="home-l" href="{{ url('/') }}" style="--i:7">Back to the website</a>
    </div>
</main>
@js('js/admin-login.js')
</body>
</html>
