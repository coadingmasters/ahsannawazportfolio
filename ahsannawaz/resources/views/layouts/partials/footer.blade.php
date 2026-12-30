{{-- The one footer of the whole site. Styles: public/css/footer.css. --}}
@php
    $links = [
        'Home' => url('/'), 'Projects' => route('projects'), 'Services' => route('services'), 'Packages' => route('packages'), 'Skills' => route('skills'), 'Process' => route('process'),
        'Blog' => route('blog'), 'About' => route('about'), 'Contact' => route('contact'),
    ];
    $small = ['CRM Demo' => route('demo'), ...(config('mailcheck.live') ? ['Email Check' => route('mailcheck')] : []), 'Cost Tool' => route('cost'), 'HubSpot vs CRM' => route('hubspot'), 'US Clients' => route('usa'), 'Book a Call' => route('book'), 'FAQ' => route('faq'), 'Privacy' => route('privacy'), 'Terms' => route('terms'), 'Sitemap' => route('sitemap.page')];
@endphp
@include('layouts.partials.chat')
@include('layouts.partials.scroll')
<footer class="ft">
    <div class="ft-in">
        <a href="{{ url('/') }}" class="ft-logo" aria-label="Ahsan Nawaz, home"><img src="{{ asset('images/brand/ai-footer-580.webp') }}" width="580" height="102" loading="lazy" decoding="async" alt="Ahsan Nawaz"></a>
        <nav class="ft-nav" aria-label="Footer">@foreach ($links as $label => $href)<a href="{{ $href }}" @if ($href === url()->current()) aria-current="page" @endif>{{ $label }}</a>@endforeach</nav>
        <div class="ft-social">
            @foreach (App\Support\Social::LINKS as $key => $name)
                @if ($social[$key])<a href="{{ $social[$key] }}" target="_blank" rel="noopener" aria-label="{{ $name }}" title="{{ $name }}"><x-soc :n="$key"/></a>@endif
            @endforeach
            @if ($social['whatsapp'])<a href="{{ App\Support\Social::chat($social) }}" data-talk="{{ route('chat') }}" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp"><x-soc n="whatsapp"/></a>@endif
            <a href="{{ route('contact') }}" aria-label="Send a message" title="Send a message"><x-soc n="mail"/></a>
        </div>
        <div class="ft-low">
            <p>&copy; {{ date('Y') }} Ahsan Systems by Ahsan Nawaz</p>
            <nav aria-label="More pages">@if ($hasCv)<a class="ft-cv" href="{{ route('cv.download') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3.500v12m-5-5 5 5 5-5M4.500 20.500h15"/></svg>Download CV</a>@endif @foreach ($small as $label => $href)<a href="{{ $href }}">{{ $label }}</a>@endforeach</nav>
        </div>
    </div>
</footer>
@js('js/visit.js')
