<?php

use App\Support\PostHtml;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** A new article as a draft: the owner adds the pictures in the admin area and publishes it there. */
return new class extends Migration
{
    private const SLUG = 'build-your-own-crm-with-ai';

    public function up(): void
    {
        // The table is empty when the site is set up new, and the sample content comes later.
        if (! DB::table('posts')->exists() || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }
        $body = PostHtml::clean(file_get_contents(database_path('articles/'.self::SLUG.'.html')));

        DB::table('posts')->insert([
            'title' => 'Build Your Own CRM With AI: What Works in 2027',
            'slug' => self::SLUG,
            'excerpt' => 'Can AI build your CRM? The tools, real costs, prompts to copy, a security test, and when to call a developer. Checked for 2027.',
            'body' => $body,
            'category' => 'crm',
            'read_minutes' => max(1, (int) round(str_word_count(strip_tags(preg_replace('~<pre>.*?</pre>~s', '', $body))) / 200)),
            'is_published' => false,
            'seo_title' => 'Build Your Own CRM With AI: Costs, Prompts, Risks (2027)',
            'seo_description' => 'Can AI build your CRM? The tools, real costs, prompts to copy, a security test, and when to call a developer. Checked for 2027.',
            'keyword' => 'build your own crm with ai',
            'tags' => json_encode(['CRM', 'AI', 'Claude Code', 'Security']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /** Only while it is still a draft: a published article belongs to the owner. */
    public function down(): void
    {
        DB::table('posts')->where('slug', self::SLUG)->where('is_published', false)->delete();
    }
};
