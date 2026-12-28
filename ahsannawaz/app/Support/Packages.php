<?php

namespace App\Support;

use App\Models\Setting;

/** The offers of the Packages page: config/packages.php with the prices saved in the admin settings. */
class Packages
{
    public const KEY = 'package_prices';

    /** Packages and add-ons by their key. */
    public static function offers(): array
    {
        return config('packages.packages') + config('packages.addons');
    }

    /** @return array<string, int> only the prices that were filled in */
    public static function prices(): array
    {
        $saved = json_decode((string) rescue(fn () => Setting::get(self::KEY), null, false), true);

        return array_filter(array_map('intval', is_array($saved) ? $saved : []), fn ($price) => $price > 0);
    }

    public static function name(mixed $key): ?string
    {
        return is_string($key) ? (self::offers()[$key]['name'] ?? null) : null;
    }

    /**
     * What a visitor chose, for the contact form: /contact?package=business-system
     *
     * @return array{project: string, message: string}|null
     */
    public static function chosen(mixed $key): ?array
    {
        if (! $name = self::name($key)) {
            return null;
        }

        return [
            'project' => self::offers()[$key]['project'],
            'message' => "I am interested in: {$name}.\n\nMy business: \nWhat I need: ",
        ];
    }
}
