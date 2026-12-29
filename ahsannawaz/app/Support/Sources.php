<?php

namespace App\Support;

/** The official pages behind an article (config/article-sources.php). The saved text of the article stays as it is. */
class Sources
{
    /** @return list<array{name: string, url: string, what: string, words: list<string>}> */
    public static function of(string $slug): array
    {
        $rows = array_filter(config('article-sources.articles')[$slug] ?? [], 'is_int', ARRAY_FILTER_USE_KEY);

        return array_values(array_map(function ($row) {
            [$name, $url] = config('article-sources.pages')[$row[0]];

            return ['name' => $name, 'url' => $url, 'what' => $row[1], 'words' => $row[2]];
        }, $rows));
    }

    /** A real screen that fits the article, a key of config/screens.php. */
    public static function screen(string $slug): ?string
    {
        return config('article-sources.articles')[$slug]['screen'] ?? null;
    }

    /** The first place where the article speaks of a source leads to it. Headings, links and code are left alone. */
    public static function link(string $html, array $sources): string
    {
        foreach ($sources as $source) {
            // The author has linked it already.
            if (str_contains($html, 'href="'.$source['url'])) {
                continue;
            }
            foreach ($source['words'] as $words) {
                $linked = self::first($html, $words, '<a href="'.e($source['url']).'" target="_blank" rel="noopener">');
                if ($linked !== null) {
                    $html = $linked;
                    break;
                }
            }
        }

        return $html;
    }

    private static function first(string $html, string $words, string $open): ?string
    {
        $parts = preg_split('~(<[^>]+>)~', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        $closed = 0;
        foreach ($parts as $i => $part) {
            if ($i % 2) {
                if (preg_match('~^<(/?)(a|h[1-6]|pre|blockquote)\b~i', $part, $tag)) {
                    $closed += $tag[1] ? -1 : 1;
                }

                continue;
            }
            if ($closed || ! preg_match('~(?<![\w/.-])'.preg_quote(e($words, false), '~').'(?![\w-])~u', $part, $m, PREG_OFFSET_CAPTURE) || self::busy($parts, $i)) {
                continue;
            }
            $parts[$i] = substr($part, 0, $m[0][1]).$open.$m[0][0].'</a>'.substr($part, $m[0][1] + strlen($m[0][0]));

            return implode('', $parts);
        }

        return null;
    }

    /** One new link in a paragraph is enough. */
    private static function busy(array $parts, int $at): bool
    {
        foreach ([-1, 1] as $step) {
            for ($i = $at + $step; isset($parts[$i]) && ! preg_match('~^</?(?:p|li|h[1-6])\b~i', $parts[$i]); $i += $step) {
                if (str_contains($parts[$i], 'rel="noopener"')) {
                    return true;
                }
            }
        }

        return false;
    }
}
