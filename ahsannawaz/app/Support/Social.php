<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Project;
use App\Models\Setting;

/** The profile links and the WhatsApp button: config/social.php, changed by what is saved in the admin settings. */
class Social
{
    public const KEY = 'social';

    /** The links with an address, in the order they are shown. */
    public const LINKS = ['linkedin' => 'LinkedIn', 'github' => 'GitHub', 'upwork' => 'Upwork', 'fiverr' => 'Fiverr', 'facebook' => 'Facebook'];

    public static function all(): array
    {
        $saved = json_decode((string) rescue(fn () => Setting::get(self::KEY), null, false), true);

        return array_merge(config('social'), is_array($saved) ? $saved : []);
    }

    /** "0314 0525292", "+92 314 0525292" or "0092314..." as WhatsApp wants it: 923140525292. */
    public static function number(?string $number): string
    {
        $digits = preg_replace('/\D/', '', (string) $number);
        $digits = preg_replace('/^00/', '', $digits);

        return preg_match('/^0\d{10}$/', $digits) ? '92'.substr($digits, 1) : $digits;
    }

    public static function chat(array $social, string $text = ''): string
    {
        return 'https://wa.me/'.$social['whatsapp'].'?text='.rawurlencode($text ?: $social['whatsapp_message']);
    }

    /** The ready message; on a project or an article it names what the visitor is looking at. */
    public static function message(array $social): string
    {
        $slug = (string) request()->segment(2);
        $title = match (true) {
            $slug === '' => null,
            request()->routeIs('project') => Project::showcase()->firstWhere('slug', $slug)?->title,
            request()->routeIs('post') => Post::published()->where('slug', $slug)->value('title'),
            default => null,
        };

        return $social['whatsapp_message'].($title ? " I am looking at \"{$title}\" on your website." : '');
    }

    /** 923140525292 as people read it: +92 314 0525292. */
    public static function pretty(string $number): string
    {
        return preg_match('/^92(\d{3})(\d{7})$/', $number, $part) ? "+92 {$part[1]} {$part[2]}" : '+'.$number;
    }
}
