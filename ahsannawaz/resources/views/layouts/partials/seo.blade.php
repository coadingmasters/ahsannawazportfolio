{{-- ============================================
     SEO HEAD
     Every public page includes this once, inside <head>.

     @include('layouts.partials.seo', [
         'title'       => 'Projects',              // page name; the brand is appended
         'description' => '…',                     // 120–160 characters
         'keywords'    => 'optional, extra, terms',
         'image'       => asset('images/og.jpg'),  // optional social preview
         'type'        => 'website',               // or 'profile' / 'article'
         'crumbs'      => [['Projects', $url]],    // optional levels between Home and this page
         'page'        => 'CollectionPage',        // optional schema.org type of the page itself
         'faqs'        => [[$question, $answer]],  // the questions a visitor can read on this page
         'schema'      => [[...]],                 // optional extra schema.org items
     ])
============================================ --}}

@php
    $titleFull = $titleFull ?? null;
    $brand    = 'Ahsan Nawaz';
    $tagline  = 'Laravel CRM & SaaS Developer';
    $siteName = $brand . ' — ' . $tagline;

    // A page can pass `titleFull` to lead with the words people search for:
    // "Skills | Ahsan Nawaz" buries the keyword behind a name nobody is
    // looking for yet, while "Laravel, PHP & React Skills" does not. Keep
    // these under ~60 characters or Google truncates them.
    $pageTitle = $titleFull
        ?: (isset($title) && $title !== ''
            ? $title . ' | ' . $brand . ' — '.$tagline
            : $brand . ' — ' . $tagline);

    // Search engines truncate around 160 characters, so keep the useful part first.
    $desc = trim($description ?? 'Ahsan Nawaz builds custom Laravel CRM and SaaS systems for agencies and founders: clean code, secure data and a clear process from first call to launch.');

    // The home page always with the slash, every other page without, the same as in the sitemap.
    $home = url('/').'/';
    $canonical = request()->path() === '/' ? $home : url()->current();
    // The picture of a shared link: 1200 x 630, the size LinkedIn, Facebook, WhatsApp and X ask for.
    $ogImage   = $image ?? asset('images/og-ahsan-nawaz.jpg');
    $ogType    = $type ?? 'website';
    $social    = App\Support\Social::all();

    // Laravel ships a real @context Blade directive, so writing '@context'
    // literally in this file compiles it into PHP and corrupts the JSON-LD.
    // Building the key here keeps that literal out of Blade's scanner.
    $ctx = '@'.'context';
@endphp

<title>{{ $pageTitle }}</title>
<meta name="description" content="{{ $desc }}">
@isset($keywords)<meta name="keywords" content="{{ $keywords }}">@endisset
<meta name="author" content="{{ $brand }}">
<meta name="robots" content="{{ $robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
<link rel="canonical" href="{{ $canonical }}">
<meta name="theme-color" content="{{ $themeColor ?? '#fdf4ea' }}">

{{-- Icons. The .ico carries 16/32/48 for browsers that still ask for it. --}}
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/brand/favicon-32.png') }}">
<link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/brand/favicon-96.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/brand/apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">

{{-- Open Graph — how the link renders on LinkedIn, Facebook, WhatsApp --}}
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:site_name" content="{{ $brand }}">
<meta property="og:title" content="{{ $pageTitle }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
@empty($image)
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
@endempty
<meta property="og:image:alt" content="{{ $brand }}, {{ $tagline }}">
<meta property="og:locale" content="en_US">

{{-- Twitter / X --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle }}">
<meta name="twitter:description" content="{{ $desc }}">
<meta name="twitter:image" content="{{ $ogImage }}">
<meta name="twitter:image:alt" content="{{ $brand }}, {{ $tagline }}">

{{-- Structured data: one connected graph, so search engines see who made the
     site, which page this is, where it sits and what it answers. --}}
@php
    $me = url('/').'#person';
    $site = url('/').'#website';
    $here = $canonical.'#page';
    $trail = isset($title) && $title !== '' ? [['Home', $home], ...($crumbs ?? []), [$title, $canonical]] : [];
    $graph = array_values(array_filter([
        array_filter([
            '@type' => 'Person',
            '@id' => $me,
            'name' => $brand,
            'alternateName' => 'Ahsan Systems',
            'disambiguatingDescription' => 'Laravel CRM and SaaS developer from Pakistan, the person behind ahsansystems.com.',
            'url' => $home,
            'image' => asset('images/ahsannawaz.webp'),
            'knowsLanguage' => ['English', 'Urdu', 'Punjabi'],
            'alumniOf' => ['@type' => 'CollegeOrUniversity', 'name' => 'Arid Agriculture University Rawalpindi'],
            'jobTitle' => $tagline,
            'description' => 'Laravel developer from Pakistan who builds custom CRM and SaaS systems, REST APIs and email platforms for agencies and founders.',
            'nationality' => 'Pakistani',
            'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'PK'],
            'knowsAbout' => ['Laravel', 'PHP', 'CRM development', 'SaaS architecture', 'REST API development', 'Email deliverability', 'MySQL', 'PostgreSQL', 'Redis', 'React', 'Vue.js', 'Stripe', 'Linux servers'],
            'sameAs' => array_values(array_filter([
                $social['github'] ?? null, $social['linkedin'] ?? null, $social['facebook'] ?? null, $social['fiverr'] ?? null, $social['upwork'] ?? null,
            ])),
        ]),
        ['@type' => 'WebSite', '@id' => $site, 'name' => $brand, 'alternateName' => ['Ahsan Systems', 'ahsansystems.com'], 'url' => $home, 'inLanguage' => 'en', 'publisher' => ['@id' => $me]],
        array_filter([
            '@type' => $page ?? ($ogType === 'profile' ? 'ProfilePage' : 'WebPage'),
            '@id' => $here,
            'url' => $canonical,
            'name' => $pageTitle,
            'description' => $desc,
            'inLanguage' => 'en',
            'isPartOf' => ['@id' => $site],
            'mainEntity' => $ogType === 'profile' ? ['@id' => $me] : null,
            'about' => $trail ? null : ['@id' => $me],
            'breadcrumb' => $trail ? ['@id' => $canonical.'#crumbs'] : null,
        ]),
        // The trail under a result: Home › Projects › Harboify
        $trail ? ['@type' => 'BreadcrumbList', '@id' => $canonical.'#crumbs', 'itemListElement' => array_map(
            fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]], $trail, array_keys($trail)
        )] : null,
        empty($faqs) ? null : ['@type' => 'FAQPage', '@id' => $canonical.'#faq', 'mainEntity' => array_map(
            fn ($f) => ['@type' => 'Question', 'name' => strip_tags($f[0]), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($f[1])]], array_values($faqs)
        )],
        ...($schema ?? []),
    ]));
@endphp
<script type="application/ld+json">
{!! json_encode([$ctx => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>

{{-- A computer gets the page's own scrollbar (partials/scroll). The normal one goes before the
     first paint, so nothing jumps, and comes back if the script never arrives. --}}
<style>html.sc-on{scrollbar-width:none}html.sc-on::-webkit-scrollbar{display:none}</style>
<script>
    if (matchMedia('(hover: hover) and (pointer: fine)').matches && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.classList.add('sc-on');
        setTimeout(function () { if (!window.barReady) document.documentElement.classList.remove('sc-on'); }, 5000);
    }
</script>
