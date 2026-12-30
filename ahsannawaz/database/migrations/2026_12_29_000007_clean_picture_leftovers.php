<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * When the pictures were added to two new articles, their captions became headings with nothing below, single
 * words stayed behind, and one picture landed in a heading. Only these places change, and the two articles link
 * to each other. The texts from before are kept in storage/app/private/article-backups.
 */
return new class extends Migration
{
    private const SAVED = 'article-backups/before-picture-leftovers.json';

    public function up(): void
    {
        $posts = DB::table('posts')->whereIn('slug', ['gohighlevel-vs-hubspot-vs-custom-crm', 'build-your-own-crm-with-ai'])
            ->get(['id', 'slug', 'body'])->keyBy('id');
        $new = $posts->map(fn ($post) => self::changed($post->slug, (string) $post->body))
            ->filter(fn ($body, $id) => $body !== $posts[$id]->body);

        if ($new->isNotEmpty()) {
            $saved = Storage::disk('local')->put(self::SAVED, json_encode($posts->only($new->keys())->values(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
            if (! $saved) {
                throw new RuntimeException('The old article texts could not be saved, so nothing was changed.');
            }
            DB::transaction(fn () => $new->each(fn ($body, $id) => DB::table('posts')->where('id', $id)->update(['body' => $body])));
        }
        if (! app()->runningUnitTests()) {
            echo '  Articles cleaned: '.($posts->only($new->keys())->pluck('slug')->implode(', ') ?: 'none').PHP_EOL;
        }
    }

    public function down(): void
    {
        foreach (json_decode((string) Storage::disk('local')->get(self::SAVED), true) ?: [] as $post) {
            DB::table('posts')->where('id', $post['id'])->update(['body' => $post['body']]);
        }
    }

    public static function changed(string $slug, string $body): string
    {
        $gap = '(?:\s|&nbsp;|\x{00A0}|<br\s*/?>)*';
        $none = "(?:\s|<p>{$gap}</p>)*";

        if ($slug === 'build-your-own-crm-with-ai') {
            $body = preg_replace("~<h2>{$gap}(<img\b[^>]*>){$gap}</h2>~u", '<p>$1</p>', $body);

            return str_replace(
                '<a href="/blog/custom-crm-vs-hubspot-vs-salesforce">custom CRM vs HubSpot vs Salesforce</a>',
                '<a href="/blog/gohighlevel-vs-hubspot-vs-custom-crm">GoHighLevel vs HubSpot vs custom CRM</a>',
                $body
            );
        }

        foreach (['retention.' => 'Agency CRM Workflow', 'decide.' => 'Rent or Build Your CRM'] as $word => $start) {
            $body = preg_replace("~<p>{$gap}".preg_quote($word, '~')."{$gap}</p>{$none}<h2>{$gap}({$start}[^<]*?){$gap}</h2>~u", '<p><em>$1</em></p>', $body);
        }
        $body = preg_replace("~<p>{$gap}(Compare Before You Choose[^<]*?){$gap}</p>~u", '<p><em>$1</em></p>', $body);

        if (! str_contains($body, '/blog/build-your-own-crm-with-ai')) {
            $body = preg_replace(
                '~(I explain the parts in <a href="/blog/how-much-does-a-custom-crm-cost-for-an-agency"[^>]*>[^<]*</a>\.)~u',
                '$1 If you want to try it yourself first, read <a href="/blog/build-your-own-crm-with-ai">how to build your own CRM with AI</a>.',
                $body
            );
        }

        return $body;
    }
};
