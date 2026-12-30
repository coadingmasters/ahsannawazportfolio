<?php

use App\Support\PostHtml;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Four new articles around the email check, as drafts: the owner looks at them and publishes them in the admin area. */
return new class extends Migration
{
    /** slug => title, search title, short text for the card and for Google, main search, tags */
    private const POSTS = [
        'dmarc-quarantine-reject-policy-not-enabled' => [
            'DMARC Quarantine/Reject Policy Not Enabled: How to Fix It',
            'DMARC Quarantine/Reject Policy Not Enabled: How to Fix It',
            'What "DMARC policy not enabled" means, what to check first, the exact line to copy, and where to put it at GoDaddy, Cloudflare, Hostinger or Office 365.',
            'dmarc quarantine/reject policy not enabled',
            ['DMARC', 'Email Security', 'DNS', 'Office 365'],
        ],
        'dmarc-none-vs-quarantine-vs-reject' => [
            'DMARC p=none vs Quarantine vs Reject: Which One to Use',
            'DMARC p=none vs Quarantine vs Reject: Which One in 2027?',
            'What p=none, quarantine and reject really do, which one fits your domain, a plan by the DMARC standard of 2026, and why pct=10 is out of date.',
            'dmarc p=none vs quarantine vs reject',
            ['DMARC', 'Email Security', 'DNS', 'Deliverability'],
        ],
        'spf-too-many-dns-lookups' => [
            'SPF Too Many DNS Lookups: How to Fix the 10 Lookup Limit',
            'SPF Too Many DNS Lookups: Fix the 10 Lookup Limit (2027)',
            'Why SPF gives a PermError, how many of the 10 lookups Google, Mailgun, Zoho and others use, and five ways to get below the limit, the easiest first.',
            'spf too many dns lookups',
            ['SPF', 'DNS', 'Email Security', 'Deliverability'],
        ],
        'how-to-find-dkim-selector' => [
            'How to Find Your DKIM Selector: Four Ways',
            'How to Find Your DKIM Selector: 4 Ways, With Examples',
            'Find a DKIM selector in an email header, in Office 365 or Google Workspace, or by the usual names. Plus: how to check the key and why DKIM still fails.',
            'how to find dkim selector',
            ['DKIM', 'DNS', 'Email Security', 'Office 365'],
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
                'category' => 'email',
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
