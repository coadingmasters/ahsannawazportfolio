<?php

namespace App\Support;

/**
 * The small drawing helpers of the pages with the 3D design. A page takes them
 * with extract(Draw::kit()) and has $art, $pic, $ico, $arrow, $swoosh, $star,
 * $flower, $script and $solid, and so do the partials it includes.
 */
class Draw
{
    /** The gold and burgundy 3D picture that belongs to a line icon. */
    private const SOLID = [
        'pages' => 'home/design', 'screen' => 'skills/mon', 'search' => 'home/search', 'chat' => 'home/chat', 'gear' => 'contact/gear', 'doc' => 'services/doc',
        'shield' => 'home/shield', 'clock' => 'contact/clock', 'globe' => 'contact/globe', 'people' => 'services/team', 'bars' => 'home/dash', 'case' => 'home/crm',
        'card' => 'services/card', 'mail' => 'home/envelope', 'code' => 'home/code', 'layers' => 'services/layers', 'bill' => 'skills/tpay', 'user' => 'home/people',
        'cloud' => 'services/cloud', 'grid' => 'home/crm', 'bell' => 'skills/tmail', 'lock' => 'services/lock', 'cal' => 'contact/cal', 'tool' => 'services/tools',
        'plan' => 'skills/nodes', 'db' => 'services/db', 'test' => 'home/target', 'brush' => 'home/design', 'bolt' => 'skills/srv', 'grow' => 'about/chart',
        'copy' => 'home/layers', 'plane' => 'contact/plane', 'rocket' => 'home/rocket', 'stripe' => 'skills/stripe',
    ];

    public static function kit(): array
    {
        $sprite = asset('images/projects/icons.svg');

        return [
            'art' => fn (string $name) => asset("images/about/{$name}.webp"),
            'pic' => fn (string $name) => asset("images/contact/{$name}.webp"),
            'ico' => fn (string $name) => '<svg viewBox="0 0 24 24" aria-hidden="true"><use href="'.$sprite.'#'.$name.'"/></svg>',
            'arrow' => '<svg class="arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 12h17m-6-6 6 6-6 6"/></svg>',
            'solid' => fn (string $icon) => asset('images/'.(self::SOLID[$icon] ?? 'services/layers').'.webp'),
            'swoosh' => '<svg class="swoosh" viewBox="0 0 440 34" preserveAspectRatio="none" aria-hidden="true"><path d="M3 32C-3 29 1 24 8 22 120-6 300-10 440 22 300 0 140 2 14 31 9 33 6 33 3 32Z" fill="url(#g-gold)"/></svg>',
            'star' => '<svg class="star" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 1.5c.9 6.3 3.2 9.3 10 10.5-6.8 1.2-9.1 4.2-10 10.5-.9-6.3-3.2-9.3-10-10.5 6.8-1.2 9.1-4.2 10-10.5z"/></svg>',
            'flower' => '<svg class="flower" viewBox="0 0 560 24" aria-hidden="true"><path d="M0 12H226M334 12H560"/><path d="m280 4 8 8-8 8-8-8zM268 12c-6-10-16-10-18 0 2 10 12 10 18 0M292 12c6-10 16-10 18 0-2 10-12 10-18 0M250 12c-6-7-14-7-20 0 6 7 14 7 20 0M310 12c6-7 14-7 20 0-6 7-14 7-20 0"/></svg>',
            'script' => function (string $key, string $tone, string $class = ''): string {
                $word = config("lettering.{$key}");
                $paths = collect($word['letters'])->map(fn ($d, $i) => "<path pathLength=\"100\" style=\"--s:{$i}\" d=\"{$d}\"/>")->implode('');

                return "<svg class=\"script {$tone} {$class}\" preserveAspectRatio=\"none\" viewBox=\"{$word['box']}\" aria-hidden=\"true\">{$paths}</svg>";
            },
        ];
    }
}
