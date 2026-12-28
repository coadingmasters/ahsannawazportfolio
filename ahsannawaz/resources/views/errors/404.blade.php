{{-- An address that does not exist. Answers 404, so search engines never keep it. --}}
@php
    $ways = [
        ['Services', 'CRM, SaaS, APIs, email and payments', route('services'), 'about/layers'],
        ['Projects', 'Real products and case studies', route('projects'), 'services/bag'],
        ['Packages', 'What you get, step by step', route('packages'), 'about/rocket'],
        ['Blog', 'Guides from real work', route('blog'), 'services/doc'],
        ['Free Call', 'Pick a day and time', route('book'), 'contact/cal'],
        ['Contact', 'Write to me', route('contact'), 'contact/env'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found | Ahsan Nawaz</title>
    <meta name="robots" content="noindex, follow">
    <meta name="theme-color" content="#fdf4ea">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @include('layouts.partials.premium-head')
    @styles('lost')
</head>
<body class="home">
@include('layouts.partials.header')

<main id="main-content" class="no">
    <div class="no-in">
        <p class="no-big" aria-hidden="true"><span>4</span><i><img src="{{ asset('images/contact/globe.webp') }}" alt="" {!! App\Support\Pic::size(asset('images/contact/globe.webp')) !!}></i><span>4</span></p>
        <h1>This Page Is <em>Not Here.</em></h1>
        <p class="no-sub">The address may be old or have a small typing mistake. These pages are here:</p>
        <nav class="no-ways" aria-label="Main pages">
            @foreach ($ways as $i => [$name, $line, $href, $pic])
                <a href="{{ $href }}" style="--i:{{ $i }}"><img src="{{ asset("images/{$pic}.webp") }}" alt="" {!! App\Support\Pic::size(asset("images/{$pic}.webp")) !!}><span><b>{{ $name }}</b><small>{{ $line }}</small></span><x-hi n="arrow"/></a>
            @endforeach
        </nav>
        <p class="no-low"><a class="no-home" href="{{ url('/') }}">Back to Home</a><a href="{{ route('sitemap.page') }}">All pages</a></p>
    </div>
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
</body>
</html>
