<?php

use App\Support\PostHtml;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** A new article as a draft: the owner adds the pictures in the admin area and publishes it there. */
return new class extends Migration
{
    private const SLUG = 'gohighlevel-vs-hubspot-vs-custom-crm';

    public function up(): void
    {
        // The table is empty when the site is set up new, and the sample content comes later.
        if (! DB::table('posts')->exists() || DB::table('posts')->where('slug', self::SLUG)->exists()) {
            return;
        }
        $body = PostHtml::clean(file_get_contents(database_path('articles/'.self::SLUG.'.html')));

        DB::table('posts')->insert([
            'title' => 'GoHighLevel vs HubSpot vs Custom CRM: Which One in 2027?',
            'slug' => self::SLUG,
            'excerpt' => 'GoHighLevel, HubSpot or a custom CRM? Prices checked for 2027, hidden costs, what happens to your data, and which one fits your agency.',
            'body' => $body,
            'category' => 'crm',
            'read_minutes' => max(1, (int) round(str_word_count(strip_tags($body)) / 200)),
            'is_published' => false,
            'seo_title' => 'GoHighLevel vs HubSpot vs Custom CRM (2027 Costs)',
            'seo_description' => 'GoHighLevel, HubSpot or a custom CRM? Prices checked for 2027, hidden costs, what happens to your data, and which one fits your agency.',
            'keyword' => 'gohighlevel vs hubspot',
            'tags' => json_encode(['CRM', 'GoHighLevel', 'HubSpot', 'Agency']),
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
