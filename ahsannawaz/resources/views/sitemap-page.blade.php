<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', [
        'title' => 'Sitemap',
        'titleFull' => "Sitemap | Ahsan Nawaz, Laravel CRM and SaaS Developer",
        'themeColor' => '#fdf4ea',
        'description' => "Every page on this site in one place — services, projects, skills, articles and contact details for Laravel developer Ahsan Nawaz.",
    ])
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/sora-latin.woff2') }}">
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/dm-sans-latin.woff2') }}">
    @styles('sitemap')
</head>
<body>
    @include('layouts.partials.header')

    <main id="main-content">
        <section class="sec sec-tint" style="padding-bottom:clamp(2rem,4vw,3rem)">
            <div class="sec-inner sec-head" style="margin-bottom:0">
                <span class="sec-eyebrow">Sitemap</span>
                <h1 class="sec-title" style="font-size:clamp(1.8rem,1.4rem+1.8vw,2.6rem)">Every page, in one place</h1>
                <p class="sec-sub">
                    A readable index of the site. Search engines use
                    <a href="{{ route('sitemap') }}" style="color:var(--accent)">the XML version</a>.
                </p>
            </div>
        </section>

        <section class="sec" style="padding-top:clamp(2rem,4vw,3rem)">
            <div class="sec-inner map-grid">

                <div class="map-col">
                    <h2>Main pages</h2>
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a><span>Laravel developer portfolio and services</span></li>
                        <li><a href="{{ route('about') }}">About</a><span>Background, how I work, and what I focus on</span></li>
                        <li><a href="{{ route('services') }}">Services</a><span>Everything I build, with example screens</span></li>
                        <li><a href="{{ route('packages') }}">Packages</a><span>Website, business system or SaaS platform, with add-ons</span></li>
                        <li><a href="{{ route('demo') }}">Live CRM Demo</a><span>Try a small custom CRM in your browser, no signup</span></li>
@if (config('mailcheck.live'))
                        <li><a href="{{ route('mailcheck') }}">Free Email Domain Check</a><span>See if strangers can send emails in your name, with SPF, DKIM and DMARC</span></li>
@endif
                        <li><a href="{{ route('cost') }}">Cost Calculator</a><span>Tick what you need and see a rough price for a website, CRM or SaaS</span></li>
                        <li><a href="{{ route('hubspot') }}">HubSpot vs Custom CRM</a><span>What both cost over 1, 3 or 5 years for your team size</span></li>
                        <li><a href="{{ route('usa') }}">For US Clients</a><span>Call hours in your time zone, payment, contract and example projects</span></li>
                        <li><a href="{{ route('skills') }}">Skills</a><span>The tools I build with, and what they are good for</span></li>
                        <li><a href="{{ route('process') }}">Process</a><span>The six steps of a project, from first call to launch</span></li>
                        <li><a href="{{ route('projects') }}">Projects</a><span>Selected client work with the stack behind each</span></li>
                        <li><a href="{{ route('blog') }}">Blog</a><span>Practical notes on Laravel, CRM and SaaS work</span></li>
                        <li><a href="{{ route('book') }}">Book a Free Call</a><span>Pick a day and time for a free video call</span></li>
                        <li><a href="{{ route('contact') }}">Contact</a><span>Start a project or ask a question</span></li>
                    </ul>
                </div>

                <div class="map-col">
                    <h2>Services</h2>
                    <ul>
                        @foreach (config('details.services') as $key => $service)
                            <li><a href="{{ route('service', $key) }}">{{ $service['name'] }}</a><span>{{ $service['sum'] }}</span></li>
                        @endforeach
                    </ul>
                </div>

                <div class="map-col">
                    <h2>Packages</h2>
                    <ul>
                        @foreach (config('packages.packages') as $key => $pack)
                            <li><a href="{{ route('package', $key) }}">{{ $pack['name'] }}</a><span>{{ $pack['for'] }}</span></li>
                        @endforeach
                    </ul>
                </div>

                <div class="map-col">
                    <h2>Help &amp; legal</h2>
                    <ul>
                        <li><a href="{{ route('faq') }}">FAQ</a><span>Cost, timelines and what happens after launch</span></li>
                        <li><a href="{{ route('privacy') }}">Privacy Policy</a><span>What data this site collects and why</span></li>
                        <li><a href="{{ route('terms') }}">Terms of Service</a><span>The terms work is carried out under</span></li>
                        <li><a href="{{ route('sitemap') }}">XML Sitemap</a><span>The machine-readable index for search engines</span></li>
                    </ul>
                </div>

                @if ($posts->isNotEmpty())
                <div class="map-col map-wide">
                    <h2>Articles</h2>
                    <ul>
                        @foreach ($posts as $post)
                            <li>
                                <a href="{{ route('post', $post) }}">{{ $post->title }}</a>
                                <span>{{ $post->date_label }} · {{ $post->read_minutes }} min read</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </section>
    </main>

    @include('layouts.partials.footer')
    @js('js/home.js')
    @stack('scripts')
</body>
</html>
