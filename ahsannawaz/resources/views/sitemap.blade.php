<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<?php echo '<?xml-stylesheet type="text/xsl" href="'.asset('sitemap.xsl').'"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($pages as $page)
    <url>
        <loc>{{ rtrim($page['loc'], '/') === rtrim(url('/'), '/') ? url('/').'/' : $page['loc'] }}</loc>
@isset($page['lastmod'])
        <lastmod>{{ $page['lastmod'] }}</lastmod>
@endisset
        <changefreq>{{ $page['freq'] }}</changefreq>
        <priority>{{ $page['priority'] }}</priority>
@foreach ($page['images'] ?? [] as $image)
        <image:image><image:loc>{{ $image }}</image:loc></image:image>
@endforeach
    </url>
@endforeach
</urlset>
