@php
    extract(App\Support\Draw::kit());
    // The answers on the page and in the FAQPage data come from the same config.
    $faqs = array_map(fn ($f) => [$f['q'], $f['a']], config('faq'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'faqs' => $faqs,
        'title' => 'FAQ',
        'titleFull' => 'Laravel, CRM and SaaS Development FAQ | Ahsan Nawaz',
        'description' => 'Costs, timelines, technologies and what happens after launch. Straight answers to the questions clients ask before they hire a Laravel developer.',
        'themeColor' => '#fdf4ea',
        'keywords' => 'laravel developer faq, web development cost, hire php developer questions, freelance developer process',
    ])
    @include('layouts.partials.premium-head')
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin-italic.woff2') }}">
    @styles('faq')
</head>
<body class="home">
@include('layouts.partials.header')

<main id="main-content">
@include('layouts.partials.faqs', ['askTag' => 'h1', 'askEye' => 'FAQ', 'askA' => 'Frequently Asked', 'askB' => 'Questions'])
@include('layouts.partials.free-call')
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
</body>
</html>
