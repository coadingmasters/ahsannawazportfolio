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

    /** The chat page of this site, which computers see before WhatsApp opens. */
    public static function talk(?array $about = null): string
    {
        return route('chat', $about ? [$about[0] => $about[1]] : []);
    }

    /**
     * The project, article, package or service the visitor is looking at, on the chat page the one they came from.
     *
     * @return array{0: string, 1: string, 2: string}|null what it is, its slug and its title
     */
    public static function subject(): ?array
    {
        if (request()->routeIs('chat') && $name = Packages::name(request()->query('package'))) {
            return ['package', request()->query('package'), $name];
        }

        if (request()->routeIs('package', 'service') && $name = Packages::name($key = request()->segment(2))) {
            return ['package', $key, $name];
        }

        foreach (['project', 'post'] as $kind) {
            $slug = request()->routeIs($kind) ? request()->segment(2) : (request()->routeIs('chat') ? request()->query($kind) : null);
            if (! is_string($slug) || $slug === '') {
                continue;
            }
            $title = $kind === 'project'
                ? Project::showcase()->firstWhere('slug', $slug)?->title
                : Post::published()->where('slug', $slug)->value('title');

            return $title ? [$kind, $slug, $title] : null;
        }

        return null;
    }

    /** The ready message; it names the project or article the visitor is looking at. */
    public static function message(array $social, ?array $about = null): string
    {
        return $social['whatsapp_message'].match ($about[0] ?? null) {
            null => '',
            'package' => " I am interested in \"{$about[2]}\" from your ".(config("details.services.{$about[1]}") ? 'services' : 'packages').'.',
            default => " I am looking at \"{$about[2]}\" on your website.",
        };
    }

    /** 923140525292 as people read it: +92 314 0525292. */
    public static function pretty(string $number): string
    {
        return preg_match('/^92(\d{3})(\d{7})$/', $number, $part) ? "+92 {$part[1]} {$part[2]}" : '+'.$number;
    }
}
