<?php

use App\Support\PostHtml;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Four new articles around the CRM demo, as drafts: the owner looks at them and publishes them in the admin area. */
return new class extends Migration
{
    /** slug => title, search title, short text for the card and for Google, main search, tags */
    private const POSTS = [
        'what-does-a-crm-look-like' => [
            'What Does a CRM Look Like? 5 Screens You Can Click',
            'What Does a CRM Look Like? 5 Screens You Can Click',
            'What a CRM looks like inside: dashboard, pipeline, contacts, reports and rules, with pictures and a live demo you can click without signing up.',
            'what does a crm look like',
            ['CRM', 'Sales Pipeline', 'Dashboard', 'Demo'],
        ],
        'crm-requirements-checklist' => [
            'CRM Requirements Checklist: What to Write Down Before You Build',
            'CRM Requirements Checklist, Template and Example (2027)',
            'A CRM requirements checklist in plain words: nine parts, a template to copy and a filled-in example, so you get a real price and the right system.',
            'crm requirements checklist',
            ['CRM', 'Requirements', 'Planning', 'Custom CRM'],
        ],
        'how-long-does-it-take-to-build-a-crm' => [
            'How Long Does It Take to Build a CRM in 2027?',
            'How Long Does It Take to Build a CRM in 2027?',
            'How many weeks a CRM takes in 2027: days for each part, a plan week by week, setup times of HubSpot and Pipedrive, and what makes projects late.',
            'how long does it take to build a crm',
            ['CRM', 'Timeline', 'Custom CRM', 'Planning'],
        ],
        'crm-for-contractors' => [
            'CRM for Contractors: From First Call to Job Won',
            'CRM for Contractors: Steps, Prices and Free Options (2027)',
            'How a CRM for contractors works, from the first call to the won job: five steps, US rules to know, prices of Jobber and others, and free options.',
            'crm for contractors',
            ['CRM', 'Contractors', 'Construction', 'Sales Pipeline'],
        ],
    ];

    public function up(): void
    {
        // The table is empty when the site is set up new, and the sample content comes later.
        if (! DB::table('posts')->exists()) {
            return;
        }
        foreach (self::POSTS as $slug => [$title, $search, $text, $keyword, $tags]) {
            if (DB::table('posts')->where('slug', $slug)->exists()) {
                continue;
            }
            $body = PostHtml::clean(file_get_contents(database_path("articles/{$slug}.html")));

            DB::table('posts')->insert([
                'title' => $title,
                'slug' => $slug,
                'excerpt' => $text,
                'body' => $body,
                'category' => 'crm',
                'read_minutes' => max(1, (int) round(str_word_count(strip_tags(preg_replace('~<pre>.*?</pre>~s', '', $body))) / 200)),
                'is_published' => false,
                'seo_title' => $search,
                'seo_description' => $text,
                'keyword' => $keyword,
                'tags' => json_encode($tags),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /** Only while they are still drafts: a published article belongs to the owner. */
    public function down(): void
    {
        DB::table('posts')->whereIn('slug', array_keys(self::POSTS))->where('is_published', false)->delete();
    }
};
