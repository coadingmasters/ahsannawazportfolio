{{-- What a computer shows before WhatsApp opens: the ready message, which the visitor can
     change, and the two ways into the chat. Nothing written here is sent to this site. --}}
@php
    extract(App\Support\Draw::kit());
    $about = App\Support\Social::subject();
    $plan = App\Support\Cost::read(request()->query('plan'));
    $ready = App\Support\Social::message($social, $about).($plan ? "\n\n".App\Support\Cost::words($plan) : '');
    $number = App\Support\Social::pretty($social['whatsapp']);
    $link = App\Support\Social::chat($social, $ready);
    // A click adds the sentence to the message.
    $needs = ['CRM' => 'I need a custom CRM.', 'SaaS' => 'I want to build a SaaS product.', 'API' => 'I need an API.', 'Fix My System' => 'I have a Laravel system to fix or extend.'];
    $copy = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true"><rect x="8.500" y="8.500" width="12" height="12" rx="2.500"/><path d="M15.500 5.500v-.500a1.500 1.500 0 0 0-1.500-1.500H5A1.500 1.500 0 0 0 3.500 5v9A1.500 1.500 0 0 0 5 15.500h.500"/></svg>';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'Chat on WhatsApp',
        'titleFull' => 'Chat on WhatsApp | Ahsan Nawaz',
        'description' => 'Your message to Ahsan Nawaz is ready. Change it if you like and open the chat in the WhatsApp app or in WhatsApp Web.',
        'themeColor' => '#fdf4ea',
        'robots' => 'noindex, follow',
    ])
    @include('layouts.partials.premium-head')
    @styles('whatsapp')
</head>
<body class="home about contact">
@include('layouts.partials.header')
@include('layouts.partials.design-kit')
<main id="main-content">
<section class="hero ah wt" data-live data-chat="{{ $social['whatsapp'] }}">
    <div class="scene" aria-hidden="true">
        <span class="arc arc-1"></span>
        <div class="silk ah-swirl" data-p=".1"><img src="{{ $art('swirl') }}" alt="" width="700" height="700"></div>
    </div>
    <div class="silk ah-waves" data-p=".03" aria-hidden="true"><img src="{{ $pic('flow') }}" alt="" width="1600" height="380"></div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <p class="pill in" style="--i:0">{!! $star !!}Your Message Is Ready</p>
            <h1>
                <span class="ln wt-1"><span style="--i:1">Let’s Talk on</span></span>
                <span class="hand wt-2"><span class="sr">WhatsApp</span>{!! $script('whatsapp', 'is-burg', 'now') !!}</span>{!! $swoosh !!}
            </h1>
            <p class="lead in" style="--i:5">Check your message, change it if you like, and open the chat. It comes straight to me.</p>
            <div class="cta in" style="--i:6">
                <a href="{{ $link }}" class="btn btn-burg big" data-open="app" data-magnet><x-soc n="whatsapp"/>Open WhatsApp {!! $arrow !!}</a>
                <a href="https://web.whatsapp.com/send?phone={{ $social['whatsapp'] }}&amp;text={{ rawurlencode($ready) }}" class="btn btn-line" data-open="web" target="_blank" rel="noopener" data-magnet>Use WhatsApp Web</a>
            </div>
            <p class="wt-help in" style="--i:7" role="status" data-help>No WhatsApp on this device? <a href="https://www.whatsapp.com/download" target="_blank" rel="noopener">Get the app</a> or <a href="{{ route('contact') }}">write me here</a>.</p>
        </div>

        <div class="stage" id="stage">
            <div class="o wt-r1" data-m="14" data-p=".1" aria-hidden="true"><img class="float f1" src="{{ $art('ring-a') }}" alt="" width="560" height="560"></div>
            <div class="o wt-r2" data-m="26" data-p=".16" aria-hidden="true"><img class="float f2" src="{{ $art('ring-b') }}" alt="" width="320" height="320"></div>
            <div class="o wt-b1" data-m="22" data-p=".12" aria-hidden="true"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
            <div class="wt-in in" style="--i:3"><div class="wt-ph">
                <div class="wt-top">
                    <span class="wt-face"><img src="{{ asset('images/brand/avatar.webp') }}" width="216" height="216" alt=""></span>
                    <span class="wt-who"><b>Ahsan Nawaz</b><small>{{ $number }}</small></span>
                    <button type="button" class="wt-copy" data-copy="{{ $number }}" aria-label="Copy the number">{!! $copy !!}<span>Copy</span></button>
                </div>
                <div class="wt-body">
                    <p class="wt-day">Today</p>
                    <p class="wt-hi">Hi, I am Ahsan. Tell me what you want to build.</p>
                    <div class="wt-me">
                        <label for="wt-text">Your message <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 20 1-4.500L16.500 4a2.100 2.100 0 0 1 3 0l.500.500a2.100 2.100 0 0 1 0 3L8.500 19zM14.500 6l3.500 3.500"/></svg></label>
                        <textarea id="wt-text" rows="2" maxlength="600" spellcheck="false">{{ $ready }}</textarea>
                    </div>
                </div>
                <div class="wt-foot">
                    <div class="wt-add" role="group" aria-label="Add to your message">@foreach ($needs as $name => $say)<button type="button" data-say="{{ $say }}" aria-pressed="false">{{ $name }}</button>@endforeach</div>
                    <a class="wt-send" href="{{ $link }}" data-open="app"><span>Send it on WhatsApp</span><i><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 20.500 21.500 12 3 3.500 5.500 11l9 1-9 1z" fill="currentColor"/></svg></i></a>
                </div>
            </div></div>
            <div class="o wt-b2" data-m="36" data-p=".08" aria-hidden="true"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
            <div class="o wt-chat" data-m="30" data-p=".1" aria-hidden="true"><img class="float f4" src="{{ $pic('chat') }}" alt="" width="320" height="320"></div>
        </div>
    </div>
</section>
</main>
@include('layouts.partials.footer')
@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/talk.js')
</body>
</html>
