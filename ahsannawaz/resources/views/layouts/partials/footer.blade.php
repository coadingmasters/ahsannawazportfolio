{{-- The one footer of the whole site. Styles: public/css/footer.css. --}}
@php
    $links = [
        'Home' => url('/'), 'Projects' => route('projects'), 'Services' => route('services'), 'Skills' => route('skills'), 'Process' => route('process'),
        'Blog' => route('blog'), 'About' => route('about'), 'Contact' => route('contact'),
    ];
    $small = ['FAQ' => route('faq'), 'Privacy' => route('privacy'), 'Terms' => route('terms'), 'Sitemap' => route('sitemap.page')];
@endphp
<footer class="ft">
    <div class="ft-in">
        <a href="{{ url('/') }}" class="ft-logo" aria-label="Ahsan Nawaz, home"><img src="{{ asset('images/brand/ai-footer-580.webp') }}" width="580" height="102" loading="lazy" decoding="async" alt="Ahsan Nawaz"></a>
        <nav class="ft-nav" aria-label="Footer">@foreach ($links as $label => $href)<a href="{{ $href }}" @if ($href === url()->current()) aria-current="page" @endif>{{ $label }}</a>@endforeach</nav>
        <div class="ft-social">
            <a href="{{ config('social.linkedin') }}" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M4.5 9H8v11H4.500zM6.250 3.800a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM10 9h3.300v1.500c.6-1 1.8-1.8 3.5-1.8 3 0 4.2 1.8 4.2 5V20h-3.500v-5.700c0-1.6-.5-2.6-1.9-2.6-1.5 0-2.1 1.1-2.1 2.600V20H10z"/></svg></a>
            <a href="{{ config('social.github') }}" target="_blank" rel="noopener" aria-label="GitHub"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.500a10.5 10.5 0 0 0-3.3 20.500c.5.1.7-.2.7-.5v-2c-2.9.6-3.5-1.2-3.5-1.2-.5-1.2-1.2-1.5-1.2-1.5-1-.7.1-.7.1-.7 1 .1 1.6 1.1 1.6 1.1 1 1.6 2.5 1.2 3.1.9.1-.7.4-1.2.7-1.4-2.4-.3-4.8-1.2-4.8-5.2 0-1.2.4-2.1 1.1-2.8-.1-.3-.5-1.4.1-2.9 0 0 .9-.3 2.9 1.100a10 10 0 0 1 5.3 0c2-1.4 2.9-1.1 2.9-1.1.6 1.5.2 2.6.1 2.9.7.7 1.1 1.7 1.1 2.8 0 4-2.5 4.9-4.8 5.2.4.3.7 1 .7 1.900v2.900c0 .3.2.6.7.5A10.5 10.5 0 0 0 12 1.500z"/></svg></a>
            <a href="{{ route('contact') }}" aria-label="Send a message"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M3 5h18a1 1 0 0 1 1 1v.6l-10 6-10-6V6a1 1 0 0 1 1-1zm-1 4 10 6 10-6v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/></svg></a>
        </div>
        <div class="ft-low">
            <p>&copy; {{ date('Y') }} Ahsan Nawaz. All rights reserved.</p>
            <nav aria-label="More pages">@foreach ($small as $label => $href)<a href="{{ $href }}">{{ $label }}</a>@endforeach</nav>
        </div>
    </div>
</footer>
@js('js/visit.js')
