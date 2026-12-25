<?php

namespace App\Support;

use App\Http\Controllers\Admin\SettingController;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

/**
 * The CV behind every Download CV button: the one uploaded in the admin
 * area, or the standard one that ships with the site.
 */
class Cv
{
    public const STANDARD_NAME = 'Ahsan-Nawaz-CV.pdf';

    /** Full path of the file to download, or null when there is none. */
    public static function path(): ?string
    {
        $uploaded = self::uploaded();

        if ($uploaded) {
            return Storage::disk('public')->path($uploaded);
        }

        $standard = resource_path('cv/' . self::STANDARD_NAME);

        return is_file($standard) ? $standard : null;
    }

    public static function name(): string
    {
        return (self::uploaded() ? Setting::get(SettingController::CV_NAME) : null) ?: self::STANDARD_NAME;
    }

    private static function uploaded(): ?string
    {
        $path = Setting::get(SettingController::CV_PATH);

        return $path && Storage::disk('public')->exists($path) ? $path : null;
    }
}
