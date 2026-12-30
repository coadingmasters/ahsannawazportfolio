<?php

use App\Support\PostHtml;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * People find two articles with "woocommerce add to cart slow" and "paypal laravel", so both get the part that
 * answers this (database/articles/parts). The WooCommerce article also said that the cart script runs on every
 * page by default, which ended with WooCommerce 7.8. The texts from before are kept in storage/app/private/article-backups.
 */
return new class extends Migration
{
    private const SAVED = 'article-backups/before-search-parts.json';

    public function up(): void
    {
        $posts = DB::table('posts')->whereIn('slug', ['speed-up-woocommerce-store', 'adding-paypal-checkout-to-a-laravel-saas'])
            ->get(['id', 'slug', 'body', 'read_minutes', 'updated_at'])->keyBy('id');
        $new = [];

        foreach ($posts as $post) {
            $body = self::changed($post->slug, (string) $post->body);
            if ($body !== null) {
                $new[$post->id] = [
                    'body' => $body,
                    'read_minutes' => max(1, (int) ceil(str_word_count(strip_tags(preg_replace('~<pre>.*?</pre>~s', '', $body))) / 200)),
                    'updated_at' => now(),
                ];
            }
        }
        if ($new) {
            $saved = Storage::disk('local')->put(self::SAVED, json_encode($posts->only(array_keys($new))->values(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
            if (! $saved) {
                throw new RuntimeException('The old article texts could not be saved, so nothing was changed.');
            }
            DB::transaction(function () use ($new) {
                foreach ($new as $id => $fields) {
                    DB::table('posts')->where('id', $id)->update($fields);
                }
            });
        }
        if (! app()->runningUnitTests()) {
            echo '  Articles extended: '.($posts->only(array_keys($new))->pluck('slug')->implode(', ') ?: 'none').PHP_EOL;
        }
    }

    public function down(): void
    {
        foreach (json_decode((string) Storage::disk('local')->get(self::SAVED), true) ?: [] as $post) {
            DB::table('posts')->where('id', $post['id'])->update($post);
        }
    }

    /** The article with its new part, or null when it is not the text this change was written for. */
    public static function changed(string $slug, string $body): ?string
    {
        if ($slug === 'speed-up-woocommerce-store') {
            $part = self::heading($body, '4. Cart fragments on every page');
            $next = self::heading($body, '5. Images');
            $end = self::heading($body, 'Where to start');
            if (! $part || ! $next || ! $end || $next[0] < $part[1] || $end[0] < $next[1] || self::heading($body, 'Why Is Add to Cart Slow?')
                || ! str_contains(substr($body, $part[1], $next[0] - $part[1]), 'by default it runs on')) {
                return null;
            }

            return substr($body, 0, $part[1])."\n".self::part('woocommerce-cart-fragments')."\n"
                .substr($body, $next[0], $end[0] - $next[0]).self::part('woocommerce-add-to-cart')."\n".substr($body, $end[0]);
        }

        $next = self::heading($body, 'States, Access, and Failed Payments');
        if (! $next || self::heading($body, 'PayPal Checkout Code for Laravel')) {
            return null;
        }
        $body = substr($body, 0, $next[0]).self::part('paypal-code')."\n".substr($body, $next[0]);

        // One word was cut in two when the text was pasted.
        return preg_replace('~renewa\s*(?:</p>\s*<p>\s*)?l terms~u', 'renewal terms', $body);
    }

    private static function part(string $name): string
    {
        return PostHtml::clean(file_get_contents(database_path("articles/parts/{$name}.html")));
    }

    /** @return array{int, int}|null where the heading starts and ends */
    private static function heading(string $body, string $title): ?array
    {
        preg_match_all('~<h2\b[^>]*>(.*?)</h2>~su', $body, $found, PREG_OFFSET_CAPTURE);
        foreach ($found[1] as $i => [$text]) {
            $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5);
            if (trim(preg_replace('~[\s\x{00A0}]+~u', ' ', $text)) === $title) {
                return [$found[0][$i][1], $found[0][$i][1] + strlen($found[0][$i][0])];
            }
        }

        return null;
    }
};
