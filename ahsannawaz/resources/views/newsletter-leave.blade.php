@php extract(App\Support\Draw::kit()); @endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="home-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.seo', ['title' => 'Unsubscribe', 'description' => 'Stop the emails from Ahsan Nawaz about new articles.', 'themeColor' => '#fdf4ea', 'robots' => 'noindex, nofollow'])
    @include('layouts.partials.premium-head')
    @styles('blog')
</head>
<body class="home about contact svp prj cs jl">
@include('layouts.partials.header')
@include('layouts.partials.design-kit')
<main id="main-content">
<section class="jl-bye" data-live>
    <div class="wrap"><div class="jl-bye-c head">
        <img src="{{ $pic('env') }}" alt="" width="320" height="320">
        @if ($subscriber->left_at)
            <h1>You Are Off the List</h1>
            <p role="status">Your address is off the list. You will not get any more emails about new articles.</p>
            <a href="{{ route('blog') }}" class="btn btn-burg big">Back to the Blog {!! $arrow !!}</a>
        @else
            <h1>Stop the Emails?</h1>
            <p>Press the button and <b>{{ $subscriber->email }}</b> is taken off the list.</p>
            <form method="POST" action="{{ route('newsletter.left', $subscriber) }}">@csrf<button type="submit" class="btn btn-burg big">Unsubscribe {!! $arrow !!}</button></form>
        @endif
    </div></div>
</section>
</main>
@include('layouts.partials.footer')
@js('js/vendor/lenis.min.js')
@js('js/premium.js')
</body>
</html>
