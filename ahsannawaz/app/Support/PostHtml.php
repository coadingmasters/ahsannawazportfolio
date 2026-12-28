<?php

namespace App\Support;

use HTMLPurifier;
use HTMLPurifier_Config;
use Illuminate\Support\Str;

class PostHtml
{
    /**
     * Clean the HTML an article was written with.
     *
     * The editor is a contenteditable field, so whatever a browser (or a
     * paste from Word) produces can arrive here. Everything is run through
     * an allowlist on save: what is stored is already safe, so the article
     * template can print it without escaping.
     */
    public static function clean(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        $config = HTMLPurifier_Config::createDefault();
        $config->set('Cache.SerializerPath', storage_path('framework/cache'));

        $config->set('HTML.Allowed', implode(',', [
            'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's',
            'h2', 'h3', 'h4',
            'ul', 'ol', 'li',
            'blockquote', 'pre', 'code',
            'a[href|title|target|rel]',
            'img[src|alt|width|height]',
            'hr',
        ]));

        // Outbound links open in a new tab and must not pass along referrer
        // trust — added here rather than trusted from the editor's markup.
        $config->set('HTML.TargetBlank', true);
        $config->set('HTML.Nofollow', false);
        $config->set('AutoFormat.RemoveEmpty', true);
        $config->set('AutoFormat.AutoParagraph', false);

        return trim((new HTMLPurifier($config))->purify($html));
    }

    /**
     * The article the way a visitor sees it. Texts pasted from a document lose their format: answers end up
     * in a heading, steps and code in one paragraph, empty lines stay. Only the format changes here, never
     * a word, and the saved text stays as it is.
     */
    public static function show(?string $html): string
    {
        $html = preg_replace('~<p>(?:\s|&nbsp;|\x{00A0}|<br\s*/?>)*</p>~u', '', (string) $html);

        // "…live credentials.Practical Setup Guide" as one heading: the end is the heading, the rest a text.
        $html = preg_replace_callback('~<h([23])>(.*?)</h\1>~su', function ($m) {
            $text = trim($m[2]);
            if (mb_strlen(strip_tags($text)) <= 110) {
                return $m[0];
            }

            return preg_match('~^(.*[a-z0-9)][.!?])(\p{Lu}[^.!?<]{2,90})$~su', $text, $cut)
                ? "<p>{$cut[1]}</p><h{$m[1]}>{$cut[2]}</h{$m[1]}>" : "<p>{$text}</p>";
        }, $html);

        $faq = false;
        $html = preg_replace_callback('~<h2>(.*?)</h2>|<p>(.*?)</p>~su', function ($m) use (&$faq) {
            if (! isset($m[2])) {
                $faq = (bool) preg_match('/\bFAQ|questions/i', strip_tags($m[1]));

                return $m[0];
            }

            return self::steps($m[2]) ?? self::table($m[2]) ?? ($faq ? self::answers($m[2]) : null) ?? self::parts($m[2]);
        }, $html);

        // "☐ …" lines in a row are a list, lines of code in a row are one block.
        $html = preg_replace_callback('~(?:<p>\s*☐[^<]*</p>\s*){2,}~u', fn ($m) => '<ul>'.preg_replace('~<p>\s*☐\s*([^<]*)</p>\s*~u', '<li>$1</li>', $m[0]).'</ul>', $html);
        $html = preg_replace_callback('~(?:<p>[^<]+</p>\s*)+~u', function ($m) {
            preg_match_all('~<p>([^<]+)</p>~u', $m[0], $lines);
            $out = '';
            $code = [];
            foreach ([...$lines[1], null] as $line) {
                if ($line !== null && self::isCode($line)) {
                    $code[] = trim($line);

                    continue;
                }
                $out .= ($code ? '<pre><code>'.implode("\n", $code).'</code></pre>' : '').($line === null ? '' : "<p>{$line}</p>");
                $code = [];
            }

            return $out;
        }, $html);

        return preg_replace_callback('~<img\b([^>]*?)\s*/?>~i', function ($m) {
            $src = preg_match('~\bsrc="([^"]*)"~i', $m[1], $found) ? html_entity_decode($found[1]) : '';
            $more = '';
            if (! preg_match('~\balt="[^"]+"~i', $m[1])) {
                $m[1] = preg_replace('~\s*\balt="[^"]*"~i', '', $m[1]);
                $file = public_path(ltrim(rawurldecode((string) parse_url($src, PHP_URL_PATH)), '/'));
                $more .= ' alt="'.e(! str_contains($src, '..') && is_file($file) ? config('article-pics')[md5_file($file)] ?? '' : '').'"';
            }
            if (! preg_match('~\bwidth=~i', $m[1])) {
                $more .= rtrim(' '.Pic::size($src));
            }

            return "<img{$m[1]}{$more} loading=\"lazy\" decoding=\"async\">";
        }, $html);
    }

    /** "Step 1: … Step 2: …" in one paragraph becomes a numbered list. */
    private static function steps(string $text): ?string
    {
        $parts = preg_split('~Step (\d+)[:.]\s*~', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        $numbers = array_values(array_filter($parts, fn ($i) => $i % 2 === 1, ARRAY_FILTER_USE_KEY));
        if (count($numbers) < 3 || $numbers != range(1, count($numbers)) || ! self::whole($parts)) {
            return null;
        }
        $before = trim($parts[0]);
        $list = '';
        for ($i = 2; $i < count($parts); $i += 2) {
            $list .= '<li>'.trim($parts[$i]).'</li>';
        }

        return ($before === '' ? '' : "<p>{$before}</p>")."<ol>{$list}</ol>";
    }

    /** "Decision table: Expired card — ask for a new one. Lost card — …" becomes a list. */
    private static function table(string $text): ?string
    {
        if (! str_starts_with($text, 'Decision table:')) {
            return null;
        }
        $sentences = self::sentences($text);
        $row = fn (string $sentence) => preg_match('~^([^<:—]{3,90})( — |: (?=.+ versus ))(.+)$~u', $sentence, $m) ? $m : null;
        $list = [];
        $intro = '<p>Decision table:</p>';
        $first = trim(mb_substr(array_shift($sentences), 15));
        // The first line may only name the columns.
        if (! ($one = $row($first)) || ($two = $row($sentences[0] ?? '')) && $two[2] !== $one[2]) {
            $intro = "<p>Decision table: {$first}</p>";
        } else {
            $list[] = $one;
        }
        while ($sentences && ($next = $row($sentences[0]))) {
            $list[] = $next;
            array_shift($sentences);
        }
        if (count($list) < 3) {
            return null;
        }

        return $intro.'<ul>'.implode('', array_map(fn ($m) => "<li><strong>{$m[1]}</strong>{$m[2]}{$m[3]}</li>", $list)).'</ul>'
            .($sentences ? self::parts(implode(' ', $sentences)) : '');
    }

    /** "How long does it take? Two weeks. Can I …? Yes." becomes headings with their answers. */
    private static function answers(string $text): ?string
    {
        $out = '';
        $answer = [];
        $asked = false;
        foreach (self::sentences($text) as $sentence) {
            if (str_ends_with($sentence, '?') && ! str_contains($sentence, '<') && mb_strlen($sentence) > 7 && mb_strlen($sentence) < 110 && (! $asked || $answer)) {
                $out .= ($answer ? '<p>'.implode(' ', $answer).'</p>' : '')."<h3>{$sentence}</h3>";
                $answer = [];
                $asked = true;
            } else {
                $answer[] = $sentence;
            }
        }

        // A question without an answer is no heading.
        return $asked && $answer ? $out.'<p>'.implode(' ', $answer).'</p>' : null;
    }

    /** Long blocks are hard to read on a phone. */
    private static function parts(string $text): string
    {
        $sentences = self::sentences($text);
        if (str_word_count(strip_tags($text)) <= 95 || count($sentences) < 4) {
            return "<p>{$text}</p>";
        }
        $out = [''];
        foreach ($sentences as $sentence) {
            if (str_word_count(strip_tags(end($out))) >= 50) {
                $out[] = '';
            }
            $out[count($out) - 1] = trim(end($out).' '.$sentence);
        }
        // No short leftover at the end.
        if (count($out) > 1 && str_word_count(strip_tags(end($out))) < 18) {
            $last = array_pop($out);
            $out[count($out) - 1] .= ' '.$last;
        }

        return '<p>'.implode('</p><p>', $out).'</p>';
    }

    /** @return list<string> */
    private static function sentences(string $text): array
    {
        $all = preg_split('~(?<=[a-z0-9)%"”][.!?])(?:\s+(?=[\p{Lu}<])|(?=\p{Lu}[a-z]+ ))~u', trim($text));

        // A link or bold text may hold more than one sentence: those stay together.
        $out = [];
        foreach ($all as $part) {
            if ($out && ! self::whole([end($out)])) {
                $out[count($out) - 1] .= ' '.$part;
            } else {
                $out[] = $part;
            }
        }

        return $out;
    }

    /** No tag may be cut in two. */
    private static function whole(array $parts): bool
    {
        foreach ($parts as $part) {
            if (preg_match_all('~<(?!/|br|img)[a-z]~i', $part) !== preg_match_all('~</[a-z]~i', $part)) {
                return false;
            }
        }

        return true;
    }

    private static function isCode(string $line): bool
    {
        $line = trim(html_entity_decode($line));

        return preg_match('/^[A-Z][A-Z0-9_]{2,}=\S*$/', $line)
            || preg_match('/^(php artisan|composer|npm|sudo|git|certbot) [^.?!]{2,110}$/', $line)
            || preg_match('/^[})\]]+;?$/', $line)
            || preg_match('/(->|::|=>|\$\w).*[;{,]$/', $line);
    }

    /** Plain text for meta descriptions and card excerpts. */
    public static function toText(?string $html, int $limit = 160): string
    {
        return Str::limit(
            trim(preg_replace('/\s+/', ' ', strip_tags((string) $html))),
            $limit
        );
    }
}
