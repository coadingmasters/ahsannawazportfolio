@php
    extract(App\Support\Draw::kit());
    [$before, $word, $after] = array_map('trim', $post->title_parts);
    $url = route('post', $post);
    $published = $post->published_at ?? $post->created_at;
    $words = str_word_count(strip_tags($post->body));

    // Every article leads to one service and one project that fit its topic.
    [$key, $name] = config('offer.reading')[$post->topics[0] ?? ''] ?? ['custom-crm', 'harboify'];
    $service = [$key, config("offer.services.{$key}")];
    $proof = App\Models\Project::showcase()->first(fn ($project) => $project->key_name === $name) ?? App\Models\Project::front(1)->first();

    // The official pages behind the text (config/article-sources.php) and a real screen that fits.
    $sources = App\Support\Sources::of($post->slug);
    $screen = App\Support\Sources::screen($post->slug);
    $built = $screen ? App\Models\Project::showcase()->first(fn ($project) => $project->key_name === config("screens.{$screen}")[2]) : null;

    // Every h2 gets an id, so the list of contents and the headings always agree.
    $toc = [];
    $body = preg_replace_callback('/<h2>(.*?)<\/h2>/is', function ($m) use (&$toc) {
        $text = html_entity_decode(trim(strip_tags($m[1])), ENT_QUOTES);
        $id = Str::slug($text) ?: 'section-'.(count($toc) + 1);
        if (in_array($id, array_column($toc, 'id'), true)) {
            $id .= '-'.(count($toc) + 1);
        }
        $toc[] = ['id' => $id, 'text' => $text];

        return '<h2 id="'.$id.'"><span>'.$m[1].'</span></h2>';
    }, App\Support\Sources::link(App\Models\Post::withoutDrafts(App\Support\PostHtml::show($post->body)), $sources));
    // The last sentence of a quote is written by hand.
    $body = preg_replace('/(<blockquote>(?:<p>)?[^<]+?[.!?]) ([^<.!?]{4,60}[.!?])(?=(?:<\/p>)?<\/blockquote>)/u', '$1 <em class="jl-pen">$2</em>', $body);

    $share = [
        ['LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?'.http_build_query(['url' => $url]), 'M4.500 9H8v11H4.500zM6.250 3.800a2 2 0 1 1 0 4 2 2 0 0 1 0-4zM10 9h3.300v1.500c.6-1 1.8-1.8 3.500-1.800 3 0 4.200 1.800 4.200 5V20h-3.500v-5.700c0-1.600-.5-2.600-1.900-2.600-1.500 0-2.100 1.100-2.100 2.600V20H10z'],
        ['X', 'https://twitter.com/intent/tweet?'.http_build_query(['url' => $url, 'text' => $post->title]), 'M17.700 3h3.300l-7.200 8.200L22.200 21h-6.600l-5.200-6.300L4.500 21H1.200l7.700-8.800L1 3h6.800l4.700 5.800zm-1.200 16.200h1.800L6.600 4.700H4.700z'],
        ['WhatsApp', 'https://wa.me/?'.http_build_query(['text' => $post->title.' '.$url]), 'M12 2a9.900 9.900 0 0 0-8.500 15L2 22l5.100-1.400A9.900 9.900 0 1 0 12 2zm0 1.800a8.100 8.100 0 1 1-4.300 15l-.4-.2-2.900.8.8-2.800-.2-.4A8.100 8.100 0 0 1 12 3.800zM8.600 7.300c-.2 0-.5 0-.7.300-.3.300-1 .9-1 2.300s1 2.700 1.200 2.900c.1.200 2 3.100 4.900 4.200 2.400 1 2.900.8 3.400.7.5 0 1.700-.7 1.900-1.300.2-.7.2-1.200.2-1.300-.1-.2-.3-.2-.6-.4l-1.900-.9c-.2-.1-.4-.1-.6.100l-.8 1.100c-.2.2-.3.200-.6.100-.3-.2-1.200-.4-2.300-1.400-.8-.7-1.400-1.600-1.600-1.900-.1-.3 0-.4.1-.6l.5-.5.300-.5v-.5l-.9-2.100c-.2-.5-.4-.4-.6-.4z'],
    ];
    $link = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 14a4.500 4.500 0 0 0 6.400 0l3.300-3.300a4.500 4.500 0 0 0-6.400-6.400L12 5.600M14 10a4.500 4.500 0 0 0-6.400 0l-3.300 3.300a4.500 4.500 0 0 0 6.400 6.400l1.300-1.300"/></svg>';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', array_filter([
        'title' => $post->title,
        // The headline itself is the search title, for every article the same way. Google shows the site name above it.
        'titleFull' => Str::limit(preg_replace('/\s*[|–—-]\s*Ahsan Nawaz\s*$/u', '', $post->seo_title ?: $post->title), 65, ''),
        'description' => $post->seo_description ?: $post->search_text,
        'keywords' => collect($post->topics)->map(fn ($t) => config("blog.topics.{$t}.name"))->prepend($post->keyword)->concat($post->tags ?? [])->push('Laravel developer')->filter()->unique()->implode(', '),
        'image' => $post->image_url,
        'type' => 'article',
        'themeColor' => '#fdf4ea',
        'crumbs' => [['Blog', route('blog')]],
        'page' => 'WebPage',
        'schema' => [array_filter([
            '@type' => ['Article', 'BlogPosting'],
            '@id' => $url.'#article',
            'headline' => Str::limit($post->title, 107),
            'description' => $post->summary,
            'image' => $post->image_url ?: asset('images/ahsannawaz.webp'),
            'datePublished' => $published->toAtomString(),
            'dateModified' => $post->updated_at->toAtomString(),
            'author' => ['@id' => url('/').'#person'],
            'publisher' => ['@id' => url('/').'#person'],
            'mainEntityOfPage' => $url,
            'isPartOf' => ['@type' => 'Blog', '@id' => route('blog').'#blog', 'name' => 'Notes From Building Real Systems', 'url' => route('blog')],
            'articleSection' => $post->topic['name'],
            'keywords' => collect($post->topics)->map(fn ($t) => config("blog.topics.{$t}.name"))->all(),
            'wordCount' => $words,
            'timeRequired' => "PT{$post->read_minutes}M",
            'inLanguage' => 'en',
            'citation' => array_map(fn ($source) => ['@type' => 'WebPage', 'name' => $source['name'], 'url' => $source['url']], $sources),
        ])],
    ]))
    <meta property="article:published_time" content="{{ $published->toAtomString() }}">
    <meta property="article:modified_time" content="{{ $post->updated_at->toAtomString() }}">
    @include('layouts.partials.premium-head')
    @styles('post')
</head>
<body class="home about contact svp prj cs jl ar">
@include('layouts.partials.header')
@include('layouts.partials.design-kit')
<div class="ar-bar" id="ar-bar" aria-hidden="true"></div>

<main id="main-content">
<article>
{{-- ═════════ TITLE ═════════ --}}
<header class="ar-hero" data-live>
    <div class="scene" aria-hidden="true">
        <div class="silk ar-sl" data-p=".08"><img src="{{ $art('drape') }}" alt="" width="620" height="820"></div>
        <div class="silk ar-sr" data-p=".08"><img src="{{ $art('drape') }}" alt="" width="620" height="820"></div>
        <i class="spark ar-s1"></i><i class="spark ar-s2"></i>
        <div class="o ar-r1" data-p=".14"><img class="float f2" src="{{ $art('ring-b') }}" alt="" width="320" height="320"></div>
        <div class="o ar-r2" data-p=".14"><img class="float f2" src="{{ $art('ring-b') }}" alt="" width="320" height="320"></div>
        <div class="o ar-b1" data-p=".18"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
        <div class="o ar-b2" data-p=".1"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
        <div class="o ar-b3" data-p=".18"><img class="float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"></div>
        <div class="o ar-b4" data-p=".1"><img class="float f3" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"></div>
    </div>
    <div class="wrap">
        <nav class="crumbs in" style="--i:0" aria-label="You are here"><a href="{{ route('home') }}">{!! $ico('home') !!}Home</a><i></i><a href="{{ route('blog') }}">Blog</a><i></i><b>{{ $post->topic['name'] }}</b></nav>
        <a class="ar-kind in" style="--i:1" href="{{ route('blog') }}?topic={{ $post->topics[0] }}#articles">{!! $ico($post->topic['icon']) !!}{{ $post->topic['name'] }}</a>
        <h1 @class(['long' => max(mb_strlen($before), mb_strlen($after)) > 28])>
            @if ($before !== '')<span class="ar-t in" style="--i:2">{{ $before }}</span>
            @endif
            @if ($word)<span class="ar-w"><span class="jl-pen">{{ $word }}</span>{!! $swoosh !!}</span>
            @endif
            @if ($after !== '')<span class="ar-t in" style="--i:5">{{ $after }}</span>
            @endif
        </h1>
        <p class="ar-lead in" style="--i:6">{{ $post->summary }}</p>
        <div class="ar-who in" style="--i:7">
            <img src="{{ asset('images/blog/author.webp') }}" alt="Ahsan Nawaz" width="160" height="160">
            <p><b>Ahsan Nawaz</b><span>Laravel CRM &amp; SaaS Developer</span><small>{!! $ico('gauge') !!}{{ $post->read_minutes }} min read {!! $ico('calendar') !!}<time datetime="{{ $post->updated_at->toDateString() }}">Updated {{ $post->updated_at->format('F Y') }}</time></small></p>
            <div class="ar-share"><span>Share:</span>
                @foreach ($share as $i => [$name, $to, $d])<a @class(['ar-sh', 'is-wa' => $i === 2]) href="{{ $to }}" target="_blank" rel="noopener" aria-label="Share on {{ $name }}"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="{{ $d }}"/></svg></a>@endforeach
                <button type="button" class="ar-sh is-link" data-copy="{{ $url }}" aria-label="Copy the link">{!! $link !!}</button>
            </div>
        </div>
    </div>
</header>

{{-- ═════════ THE BIG PICTURE ═════════ --}}
<section class="ar-pic" data-live>
    <div class="wrap">
        <figure>
            <div class="ar-cover" data-r="rise">
                @if ($post->image_url)
                    <div class="ar-in"><img class="ar-photo" src="{{ $post->image_url }}" alt="{{ $post->title }}" {!! App\Support\Pic::size($post->image_url) !!} fetchpriority="high"></div>
                @else
                    <div class="ar-in" aria-hidden="true">
                        @foreach (['about/swirl' => [700, 700], 'home/silk-burg' => [1000, 600], 'about/gold' => [900, 480], 'home/silk-gold' => [860, 860]] as $src => [$w, $h])<img class="ar-k{{ $loop->iteration }}" src="{{ asset("images/{$src}.webp") }}" alt="" width="{{ $w }}" height="{{ $h }}" decoding="async">@endforeach
                    </div>
                    <div class="ar-win" aria-hidden="true"><p><i></i><i></i><i></i>{{ $post->topic['card'][0] }}</p><div class="psc"><div class="ui">@include('layouts.partials.example-screen', ['key' => $post->topic['screen']])</div></div></div>
                    <b class="ar-plate" aria-hidden="true">{{ $post->topic['name'] }}</b>
                    <img class="ar-o1" src="{{ asset("images/{$post->topic['art'][0]}.webp") }}" alt="" width="320" height="320"><img class="ar-o2 bob" src="{{ asset("images/{$post->topic['art'][1]}.webp") }}" alt="" width="320" height="320"><img class="ar-o3 float f3" src="{{ $pic('ball') }}" alt="" width="260" height="260"><img class="ar-o4 float f2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260"><img class="ar-o5" src="{{ $pic('gear') }}" alt="" width="320" height="320">
                @endif
            </div>
            <figcaption data-r="up">{{ $post->image_url ? $post->title : 'An example screen, drawn for this article.' }}</figcaption>
        </figure>
    </div>
</section>

{{-- ═════════ THE ARTICLE ═════════ --}}
<div class="ar-main">
    <div class="wrap ar-cols">
        <aside class="ar-side">
            @if (count($toc) > 1)
            <nav class="ar-toc" aria-label="In this article">
                <details open>
                    <summary><b>In This Article</b><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h12v18l-6-5-6 5z"/></svg></summary>
                    <span class="rule-d" aria-hidden="true"></span>
                    <ol>@foreach ($toc as $i => $item)<li><a href="#{{ $item['id'] }}" data-toc @class(['on' => $i === 0])><i>{{ $i + 1 }}</i>{{ $item['text'] }}</a></li>@endforeach</ol>
                </details>
            </nav>
            @endif
            <div class="ar-mail">
                <span class="ar-seal" aria-hidden="true"><img src="{{ $pic('env') }}" alt="" width="320" height="320" loading="lazy" decoding="async"></span>
                <h2>Get One Practical <em>Email a Week.</em></h2>
                <p>One short, useful lesson on Laravel, CRM, SaaS or email systems, straight to your inbox. No theory, just what works in production.</p>
                @if (session('joined'))
                    <p class="ar-ok" role="status">{{ session('joined') }}</p>
                @else
                    <form method="POST" action="{{ route('newsletter.join') }}">@csrf<label class="sr" for="ar-email">Your email address</label><input id="ar-email" type="email" name="email" placeholder="Enter your email" autocomplete="email" maxlength="150" required><input class="jl-trap" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true"><button type="submit">Subscribe {!! $arrow !!}</button></form>
                @endif
                <small>{!! $ico('shieldcheck') !!}<span>No spam. One useful lesson a week at most. <i>Unsubscribe anytime.</i></span></small>
            </div>
        </aside>

        <div class="ar-sheet">
            {{-- Cleaned on save by App\Support\PostHtml, so it is safe to print. --}}
            <div class="ar-body" id="ar-body">{!! $body !!}</div>
            @if ($screen)
            <figure class="ar-mine">
                <x-real :n="$screen" sizes="(max-width: 860px) 90vw, 680px"/>
                <figcaption><b>From My Own Work:</b> the {{ config("screens.{$screen}")[1] }} screen of {{ config("screens.{$screen}")[0] }}, a system I built. @if ($built)<a href="{{ $built->url }}">See the project</a>@endif</figcaption>
            </figure>
            @endif
            @if ($sources)
            <section class="ar-src" aria-labelledby="sources">
                <h2 id="sources">Official Sources</h2>
                <ol>@foreach ($sources as $source)<li><a href="{{ $source['url'] }}" target="_blank" rel="noopener">{{ $source['name'] }}</a><span>{{ $source['what'] }}</span></li>@endforeach</ol>
                <small>Links checked on {{ Carbon\Carbon::parse(config('article-sources.articles')[$post->slug]['checked'] ?? config('article-sources.checked'))->format('F j, Y') }}.</small>
            </section>
            @endif
            <div class="ar-tags">{!! $ico('tag') !!}<ul>@foreach ($post->topics as $t)<li><a href="{{ route('blog') }}?topic={{ $t }}#articles">{{ config("blog.topics.{$t}.name") }}</a></li>@endforeach</ul></div>
            @if ($service)
            <aside class="ar-do" aria-label="Related service and project">
                <a href="{{ route('service', $service[0]) }}"><img src="{{ asset("images/{$service[1][0]}.webp") }}" alt="{{ implode(' ', $service[1][1]) }} icon" width="320" height="320" loading="lazy" decoding="async"><span><small>Related Service</small><b>{{ implode(' ', $service[1][1]) }}</b><em>{{ $service[1][2] }}</em></span></a>
                @if ($proof)<a href="{{ $proof->url }}">@include('layouts.partials.project-logo', ['project' => $proof])<span><small>Related Project</small><b>{{ $proof->title }}</b><em>{{ $proof->line }}</em></span></a>@endif
            </aside>
            @endif
            <div class="ar-share low"><svg class="ar-nodes" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.700" aria-hidden="true"><circle cx="6" cy="12" r="2.600"/><circle cx="17.500" cy="5.500" r="2.600"/><circle cx="17.500" cy="18.500" r="2.600"/><path d="m8.300 10.800 6.900-4M8.300 13.200l6.900 4"/></svg><span>Share This Article</span>
                @foreach ($share as $i => [$name, $to, $d])<a class="ar-sh" href="{{ $to }}" target="_blank" rel="noopener" aria-label="Share on {{ $name }}"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="{{ $d }}"/></svg></a>@endforeach
                <button type="button" class="ar-sh is-wa" data-copy="{{ $url }}" aria-label="Copy the link">{!! $link !!}</button><em id="ar-said" role="status"></em>
            </div>
        </div>
    </div>
</div>
</article>

{{-- ═════════ THE WRITER ═════════ --}}
<section class="ar-by" data-live>
    <div class="wrap">
        <div class="ar-card" data-r="rise">
            <div class="ar-card-bg" aria-hidden="true"><img src="{{ $pic('river') }}" alt="" width="1000" height="480" loading="lazy" decoding="async"></div>
            <div class="ar-arch" aria-hidden="true"><span><img src="{{ $art('me-480') }}" alt="Ahsan Nawaz, Laravel CRM and SaaS developer" width="480" height="869" loading="lazy" decoding="async"></span></div>
            <img class="ar-a1" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async"><img class="ar-a2" src="{{ $art('ball-gold') }}" alt="" width="260" height="260" loading="lazy" decoding="async"><img class="ar-a3" src="{{ $pic('ball') }}" alt="" width="260" height="260" loading="lazy" decoding="async">
            <div class="ar-bio">
                <p class="ar-eye">Written By</p><h2>Ahsan Nawaz</h2><p class="ar-job">Laravel CRM &amp; SaaS Developer</p>
                <p>I build Laravel CRM and SaaS systems that help agencies close more deals, follow up without friction, and grow with clarity. Practical systems, built from production experience.</p>
                <div><a href="{{ route('projects') }}" class="btn btn-gold big-g">View Projects {!! $arrow !!}</a><a href="{{ route('contact') }}" class="btn ar-ghost">Start a Project</a></div>
            </div>
        </div>

        @if ($older || $newer)
        <nav @class(['ar-next', 'one' => ! $older || ! $newer]) aria-label="More articles">
            @if ($older)<a class="ar-n a" href="{{ route('post', $older) }}" rel="prev" data-r="left3"><i>{!! $arrow !!}</i><span><small>Previous Article</small><b>{{ $older->title }}</b></span></a>@endif
            @if ($newer)<a class="ar-n b" href="{{ route('post', $newer) }}" rel="next" data-r="right3"><span><small>Next Article</small><b>{{ $newer->title }}</b></span><i>{!! $arrow !!}</i></a>@endif
        </nav>
        @endif
    </div>
</section>

@if ($related->isNotEmpty())
{{-- ═════════ RELATED ═════════ --}}
<section class="ar-rel" id="related" data-live>
    <div class="wrap">
        <div class="head flat" data-r="up"><h2>Related <span class="hand jl-w-art"><span class="sr">Articles</span>{!! $script('articles', 'is-burg') !!}</span></h2></div>
        <div class="jl-grid">@foreach ($related as $i => $post)@include('layouts.partials.post-card')@endforeach</div>
    </div>
</section>
@endif

@include('layouts.partials.newsletter')
@include('layouts.partials.build-cta')
@include('layouts.partials.free-call')
</main>

@include('layouts.partials.footer')

@js('js/vendor/lenis.min.js')
@js('js/premium.js')
@js('js/article.js')
</body>
</html>
