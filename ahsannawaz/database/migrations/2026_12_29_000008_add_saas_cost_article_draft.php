<?php

use App\Support\PostHtml;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** A new article as a draft: the owner adds the pictures in the admin area and publishes it there. */
return new class extends Migration
{
    private const SLUG = 'how-much-does-it-cost-to-build-a-saas-platform';

    public function up(): void
    {
        // The table is empty when the site is set up new, and the sample content comes later.
        if (! DB::table('posts')->exists() || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }
        $body = PostHtml::clean(file_get_contents(database_path('articles/'.self::SLUG.'.html')));

        DB::table('posts')->insert([
            'title' => 'How Much Does It Cost to Build a SaaS Platform? Real Numbers for 2027',
            'slug' => self::SLUG,
            'excerpt' => 'What a SaaS costs in 2027: prices for each part, monthly costs, Stripe and Paddle fees, AI costs, and how many customers pay it back.',
            'body' => $body,
            'category' => 'saas',
            'read_minutes' => max(1, (int) round(str_word_count(strip_tags(preg_replace('~<pre>.*?</pre>~s', '', $body))) / 200)),
            'is_published' => false,
            'seo_title' => 'How Much Does It Cost to Build a SaaS Platform in 2027?',
            'seo_description' => 'What a SaaS costs in 2027: prices for each part, monthly costs, Stripe and Paddle fees, AI costs, and how many customers pay it back.',
            'keyword' => 'how much does it cost to build a saas platform',
            'tags' => json_encode(['SaaS', 'Cost', 'Laravel', 'Stripe']),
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
