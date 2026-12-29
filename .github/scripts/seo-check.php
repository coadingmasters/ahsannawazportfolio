<?php

// Reads every page of the sitemap the way a search engine does and names what is wrong.
// Runs on the live server itself after a deploy: php -- https://127.0.0.1 https://ahsansystems.com < seo-check.php
// On a PC: php seo-check.php http://127.0.0.1:8030 http://127.0.0.1:8030
// It only reads. The log is public, so it prints addresses of public pages and nothing else.

[$connect, $site] = [rtrim($argv[1], '/'), rtrim($argv[2], '/')];
$found = 0;
$say = function (string $page, string $what) use (&$found, $site) {
    $found++;
    echo '::warning::', str_replace($site, '', $page) ?: '/', ' ', $what, "\n";
};

/** Opens many addresses, a few at a time. */
function open(array $urls, string $connect, string $site, bool $body = true): array
{
    $answers = [];
    foreach (array_chunk($urls, 4) as $part) {
        $many = curl_multi_init();
        $calls = [];
        foreach ($part as $url) {
            $calls[$url] = $call = curl_init($connect.substr($url, strlen($site)));
            curl_setopt_array($call, [CURLOPT_RETURNTRANSFER => true, CURLOPT_NOBODY => ! $body, CURLOPT_TIMEOUT => 30,
                CURLOPT_SSL_VERIFYPEER => false, CURLOPT_SSL_VERIFYHOST => 0, CURLOPT_ENCODING => '',
                CURLOPT_HTTPHEADER => ['Host: '.preg_replace('~^https?://~', '', $site)]]);
            curl_multi_add_handle($many, $call);
        }
        do {
            curl_multi_exec($many, $running);
            curl_multi_select($many, 0.5);
        } while ($running);
        foreach ($calls as $url => $call) {
            $answers[$url] = ['code' => curl_getinfo($call, CURLINFO_HTTP_CODE), 'to' => curl_getinfo($call, CURLINFO_REDIRECT_URL),
                'time' => curl_getinfo($call, CURLINFO_TOTAL_TIME), 'type' => (string) curl_getinfo($call, CURLINFO_CONTENT_TYPE), 'text' => (string) curl_multi_getcontent($call)];
            curl_multi_remove_handle($many, $call);
        }
        curl_multi_close($many);
    }

    return $answers;
}

$map = open(["$site/sitemap.xml"], $connect, $site)["$site/sitemap.xml"];
$xml = @simplexml_load_string($map['text']);
if ($map['code'] !== 200 || ! $xml) {
    echo "::warning::The sitemap answers {$map['code']} or is not valid XML.\n";
    exit;
}
$pages = [];
$dated = $pictures = 0;
foreach ($xml->url as $url) {
    $pages[] = (string) $url->loc;
    $dated += isset($url->lastmod);
    $pictures += count($url->children('http://www.google.com/schemas/sitemap-image/1.1')->image);
}
foreach (array_diff_key($pages, array_unique($pages)) as $twice) {
    $say($twice, 'is twice in the sitemap');
}
$answers = open($pages, $connect, $site);
// One more try after a moment tells a short hiccup of the server from a real error.
if ($again = array_keys(array_filter($answers, fn ($answer) => $answer['code'] === 0 || $answer['code'] >= 500))) {
    sleep(5);
    echo 'Tried again: ', implode(' ', array_map(fn ($url) => str_replace($site, '', $url), $again)), "\n";
    $answers = array_merge($answers, open($again, $connect, $site));
}

$same = $links = $schema = [];
$times = [];
foreach ($answers as $url => $answer) {
    $times[] = $answer['time'];
    if ($answer['code'] !== 200) {
        $say($url, "answers {$answer['code']} {$answer['to']}");

        continue;
    }
    $dom = new DOMDocument;
    @$dom->loadHTML('<?xml encoding="UTF-8">'.$answer['text']);
    $path = new DOMXPath($dom);
    $get = fn (string $what) => trim((string) $path->evaluate("string($what)"));

    $title = $get('//head/title');
    $about = $get('//meta[@name="description"]/@content');
    $same['title'][$title][] = $same['description'][$about][] = $url;
    // Google shows about 60 letters. The owner chose a few titles of up to 71: only the name at the end is cut.
    $long = mb_strlen($title);
    $long >= 20 && $long <= 72 || $say($url, "title has $long letters");
    $long = mb_strlen($about);
    $long >= 70 && $long <= 165 || $say($url, "description has $long letters");
    foreach (['//link[@rel="canonical"]/@href', '//meta[@property="og:url"]/@content'] as $own) {
        rtrim($get($own), '/') === rtrim($url, '/') || $say($url, "$own is ".$get($own));
    }
    foreach (['og:title', 'og:description', 'og:image'] as $tag) {
        $get("//meta[@property=\"$tag\"]/@content") !== '' || $say($url, "has no $tag");
    }
    str_contains($get('//meta[@name="robots"]/@content'), 'noindex') && $say($url, 'is in the sitemap but says noindex');
    $get('/html/@lang') !== '' || $say($url, 'has no language');
    $count = (int) $path->evaluate('count(//h1)');
    $count === 1 || $say($url, "has $count h1 headings");
    $count = (int) $path->evaluate('count(//img[not(@alt)])');
    $count === 0 || $say($url, "has $count pictures without alt text");
    foreach ($path->query('//img[contains(@src, "/storage/")][normalize-space(@alt)=""][not(ancestor-or-self::*[@aria-hidden="true"])]/@src') as $src) {
        $say($url, 'shows a picture without a text: '.basename($src->nodeValue));
    }
    preg_match('~ahsannawaz\.purrquery\.com~', $answer['text']) && $say($url, 'still names the old address');

    $kinds = [];
    foreach ($path->query('//script[@type="application/ld+json"]') as $block) {
        $data = json_decode($block->textContent, true);
        // Google drops a page's markup when a type is anything but one word, or a list of words.
        $walk = function ($part) use (&$walk, $say, $url) {
            if (isset($part['@type']) && array_filter((array) $part['@type'], fn ($type) => ! is_string($type) || ! preg_match('~^[A-Z][A-Za-z]+$~', $type))) {
                $say($url, 'has a wrong @type in its schema markup');
            }
            array_map($walk, array_filter($part, 'is_array'));
        };
        is_array($data) && $walk($data);
        $data === null ? $say($url, 'has broken schema markup') : array_walk_recursive($data, function ($value, $key) use (&$kinds) {
            $key === '@type' && $kinds[$value] = true;
        });
    }
    $kinds || $say($url, 'has no schema markup');
    foreach (array_keys($kinds) as $kind) {
        $schema[$kind] = ($schema[$kind] ?? 0) + 1;
    }
    foreach ($path->query('//a/@href | //link/@href | //img/@src | //script/@src | //source/@src | //video/@poster | //meta[@property="og:image"]/@content') as $link) {
        $link = strtok(trim($link->nodeValue), '#');
        if ($link && $link[0] === '/' && ($link[1] ?? '') !== '/') {
            $link = $site.$link;
        }
        $link && ($link === $site || str_starts_with($link, "$site/")) && $links[$link] ??= $url;
    }
}
foreach ($same as $what => $all) {
    foreach (array_filter($all, fn ($on) => count($on) > 1) as $on) {
        $say($on[0], 'has the same '.$what.' as '.implode(' ', array_map(fn ($u) => str_replace($site, '', $u), array_slice($on, 1, 4))));
    }
}
$rest = array_diff_key($links, array_flip($pages), [$site => 1]);
foreach (open(array_keys($rest), $connect, $site, false) as $url => $answer) {
    in_array($answer['code'], [200, 301, 302, 303], true) || $say($url, "answers {$answer['code']}, linked on {$rest[$url]}");
    if ($answer['code'] === 200 && str_starts_with($answer['type'], 'text/html') && ! str_contains($url, '?')) {
        echo 'Not in the sitemap: ', str_replace($site, '', $url), "\n";
    }
}
ksort($schema);
sort($times);
printf("Sitemap: %d pages, %d with a date, %d pictures. Half of the pages answer within %.2f s, the slowest took %.1f s. Other links and files checked: %d.\n", count($pages), $dated, $pictures, $times[intdiv(count($times), 2)], end($times), count($rest));
echo 'Schema: ', implode(', ', array_map(fn ($kind, $times) => "$kind $times", array_keys($schema), $schema)), "\n";
echo $found ? "Points to look at: $found\n" : "Everything is in order.\n";
