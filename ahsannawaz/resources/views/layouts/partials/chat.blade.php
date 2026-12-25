{{-- The floating WhatsApp button of every page. On a phone one click opens WhatsApp with a
     ready message, on a computer it opens the own chat page (data-talk, js/header.js).
     It stands right above the footer and floats at the bottom of the screen until the footer comes. --}}
@if ($social['whatsapp'] && $social['whatsapp_on'] && ! request()->routeIs('chat'))
@php $about = App\Support\Social::subject(); @endphp
<div class="wa-float">
    <a href="{{ App\Support\Social::chat($social, App\Support\Social::message($social, $about)) }}" data-talk="{{ App\Support\Social::talk($about) }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp, {{ App\Support\Social::pretty($social['whatsapp']) }}">
        <span class="wa-disc"><x-soc n="whatsapp"/></span>
        <span class="wa-text"><small>{{ $social['whatsapp_label'] }}</small><b>{{ App\Support\Social::pretty($social['whatsapp']) }}</b></span>
    </a>
</div>
@endif
