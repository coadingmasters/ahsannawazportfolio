<?php

use App\Support\PostHtml;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Six articles were published with their rough notes in the text ("Honest order. Anyone telling every agency…").
 * They are written new, in database/articles. In the other articles only the lines with a YouTube search
 * address go. The texts from before are kept in storage/app/private/article-backups.
 */
return new class extends Migration
{
    private const SAVED = 'article-backups/before-2026-12-28.json';

    /** The rough notes each article is known by: an article that was changed since is left alone. */
    private const NOTES = [
        'custom-crm-vs-hubspot-vs-salesforce' => 'Anyone telling every agency build custom',
        'how-much-does-a-custom-crm-cost-for-an-agency' => 'Force every quote onto same scope',
        'signs-your-agency-needs-a-custom-crm' => 'needs custom CRM when way you sell',
        'lead-follow-up-system-how-agencies-stop-losing-deals' => 'Deals die slow forgotten follow-up',
        'why-agencies-outgrow-spreadsheets' => 'Table in words: spreadsheet fits',
        'crm-pipeline-stages-every-agency-should-have' => 'stages names only fail',
    ];

    public function up(): void
    {
        $new = [];
        $posts = DB::table('posts')->get(['id', 'slug', 'body', 'read_minutes', 'updated_at'])->keyBy('id');

        foreach ($posts as $post) {
            $body = (string) $post->body;
            if (isset(self::NOTES[$post->slug]) && str_contains($body, self::NOTES[$post->slug])) {
                $body = PostHtml::clean(file_get_contents(database_path("articles/{$post->slug}.html")));
                $new[$post->id] = [
                    'body' => $body,
                    'read_minutes' => max(1, (int) ceil(str_word_count(strip_tags($body)) / 200)),
                    'updated_at' => now(),
                ];
            } elseif (($clean = self::withoutSearchLines($body)) !== $body) {
                $new[$post->id] = ['body' => $clean];
            }
        }
        if (! $new) {
            return;
        }

        $saved = Storage::disk('local')->put(self::SAVED, json_encode($posts->only(array_keys($new))->values(), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
        if (! $saved) {
            throw new RuntimeException('The old article texts could not be saved, so nothing was changed.');
        }
        DB::transaction(function () use ($new) {
            foreach ($new as $id => $fields) {
                DB::table('posts')->where('id', $id)->update($fields);
            }
        });
        if (! app()->runningUnitTests()) {
            echo '  Articles written new: '.count(array_filter($new, fn ($fields) => isset($fields['updated_at']))).', search lines taken out: '.count(array_filter($new, fn ($fields) => ! isset($fields['updated_at']))).PHP_EOL;
        }
    }

    public function down(): void
    {
        foreach (json_decode((string) Storage::disk('local')->get(self::SAVED), true) ?: [] as $post) {
            DB::table('posts')->where('id', $post['id'])->update($post);
        }
    }

    public static function withoutSearchLines(string $body): string
    {
        if (! str_contains($body, 'youtube.com/results')) {
            return $body;
        }
        $gap = '(?:\s|<p>(?:\s|&nbsp;|<br\s*/?>)*</p>)*';
        $line = '(?:(?!</p>).)*youtube\.com/results(?:(?!</p>).)*</p>';

        // "Watch a walkthrough, then read the related guides below. Video: …" keeps the guides.
        $body = preg_replace('~<h2>\s*Watch and Read Next\s*</h2>~u', '<h2>Read Next</h2>', $body);
        $body = preg_replace('~<p>\s*Watch a [^.<]*?, then read ([^<]*?)\s*Video:\s*(?:<a [^>]*>)?https?://(?:www\.)?youtube\.com/results(?:(?!</p>).)*</p>~su', '<p>Read $1</p>', $body);
        $body = preg_replace("~<h2>\s*Watch Related Video\s*</h2>{$gap}<p>{$line}~su", '', $body);

        return preg_replace("~<p>\s*Video:{$line}~su", '', $body);
    }
};
