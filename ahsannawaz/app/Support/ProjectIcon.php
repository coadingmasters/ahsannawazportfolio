<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Picks a fitting icon of images/projects/icons.svg from a title typed in the admin area. */
class ProjectIcon
{
    // The first match wins, so the more exact words come first.
    private const WORDS = [
        'sheet' => ['spreadsheet', 'excel', 'csv file', 'calculator', 'checklist'],
        'bell' => ['forgot', 'reminder', 'notification', 'alert'],
        'shieldcheck' => ['verif', 'spf', 'dkim', 'security', 'secure', 'permission', 'role', 'protected', 'signed'],
        'list' => ['lists', 'listing', 'categor', 'catalog'],
        'upload' => ['import', 'upload', 'lead'],
        'sliders' => ['clean', 'organi', 'filter', 'setting', 'setup', 'segment'],
        'funnel' => ['move the pipeline', 'funnel'],
        'bars' => ['report', 'dashboard', 'analytic', 'stat'],
        'board' => ['pipeline', 'board', 'kanban', 'stage'],
        'mail' => ['inbox', 'send', 'email', 'smtp', 'campaign', 'bounce'],
        'flow' => ['sequence', 'automation', 'workflow', 'queue'],
        'chat' => ['track repl', 'reply', 'replies', 'chat', 'message', 'support', 'enquir', 'question', 'live class'],
        'search' => ['search', 'seo'],
        'tag' => ['coupon', 'deal', 'price', 'offer'],
        'cart' => ['store', 'shop', 'product', 'order'],
        'card' => ['payment', 'billing', 'invoice', 'subscription', 'checkout', 'amount', 'way to pay', 'enroll and pay'],
        'home' => ['property', 'home', 'house', 'estate'],
        'db' => ['data', 'storage', 'server'],
        'people' => ['team', 'user', 'customer', 'client', 'donor', 'recipient', 'youth', 'women', 'volunteer', 'community', 'name in'],
        'code' => ['api', 'code', 'integration'],
        'doc' => ['content', 'guide', 'generator', 'page', 'template', 'course', 'lesson'],
        'gauge' => ['speed', 'fast', 'performance'],
        'globe' => ['map', 'location', 'local', 'one country'],
        'bulb' => ['wanted'],
        'building' => ['room'],
        'phone' => ['talk', 'contact', 'call'],
        'ticksquare' => ['review', 'confirm'],
        'grow' => ['deliverability'],
        'cubes' => ['crm'],
        'tick' => ['donation'],
        'calendar' => ['schedule', 'how often', 'month', 'expir', 'friday', 'timetable', 'rhythm', 'calendar'],
    ];

    public static function for(string $title, string $else = 'bolt'): string
    {
        foreach (self::WORDS as $icon => $words) {
            if (Str::contains($title, $words, ignoreCase: true)) {
                return $icon;
            }
        }

        return $else;
    }
}
