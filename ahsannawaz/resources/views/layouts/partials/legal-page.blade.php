{{-- The privacy policy and the terms: one flat, white page. The words are in config/legal.php. --}}
@php
    $legal = config("legal.$key");
    $name = implode(' ', $legal['title']);
    $tabs = ['privacy' => 'Privacy Policy', 'terms' => 'Terms and Conditions'];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', ['title' => $name, 'titleFull' => $metaTitle, 'description' => $metaText, 'themeColor' => '#fdf4ea', 'page' => 'WebPage'])
    @include('layouts.partials.premium-head')
    @styles($key)
</head>
<body class="home lg">
@include('layouts.partials.header')

<main id="main-content">
    <header class="lg-top">
        <div class="lg-in">
            <nav class="lg-tabs" aria-label="Legal pages">
                @foreach ($tabs as $k => $label)
                    <a href="{{ route($k) }}" @if ($k === $key) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="lg-name">
                <h1>{{ $legal['title'][0] }} <em>{{ $legal['title'][1] }}</em></h1>
                <button type="button" class="lg-print" hidden><x-hi n="doc"/>Print or save as PDF</button>
            </div>
            <dl class="lg-facts">
                <div><dt>Company</dt><dd>Ahsan Systems</dd></div>
                <div><dt>Last updated</dt><dd><time datetime="{{ date('Y-m-d', strtotime($legal['updated'])) }}">{{ $legal['updated'] }}</time></dd></div>
                <div><dt>Website</dt><dd><a href="{{ route('home') }}">ahsansystems.com</a></dd></div>
                <div><dt>Contact</dt><dd>Through the <a href="{{ route('contact') }}">contact page</a> on this website</dd></div>
            </dl>
        </div>
    </header>

    <div class="lg-in">
        <ul class="lg-key">
            @foreach ($legal['key'] as [$icon, $line])
                <li><x-hi :n="$icon"/><p>{{ $line }}</p></li>
            @endforeach
        </ul>

        <div class="lg-main">
            <nav class="lg-toc" aria-labelledby="lg-toc-h">
                <h2 id="lg-toc-h"><button type="button" aria-expanded="false" aria-controls="lg-toc-l">On this page<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></button></h2>
                <ol id="lg-toc-l">
                    @foreach (array_keys($legal['text']) as $i => $h)
                        <li><a href="#{{ Str::slug($h) }}"><span>{{ $i + 1 }}</span>{{ $h }}</a></li>
                    @endforeach
                </ol>
            </nav>

            <div class="lg-doc">
                @foreach ($legal['text'] as $h => $text)
                    <section id="{{ Str::slug($h) }}">
                        <span class="lg-n" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h2>{{ $h }}</h2>
                        <p>{!! str_replace('website contact page', '<a href="'.e(route('contact')).'">website contact page</a>', e($text)) !!}</p>
                    </section>
                @endforeach
            </div>
        </div>
    </div>

    <aside class="lg-ask">
        <div class="lg-in">
            <p><b>A question about this page?</b>Write to us and you get a clear answer.</p>
            <a class="lg-btn" href="{{ route('contact') }}"><x-hi n="mail"/>Contact Ahsan Systems</a>
        </div>
    </aside>
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/legal.js')
</body>
</html>
