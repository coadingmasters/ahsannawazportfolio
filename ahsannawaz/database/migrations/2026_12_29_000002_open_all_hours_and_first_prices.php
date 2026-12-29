<?php

use App\Models\Setting;
use App\Support\Booking;
use App\Support\Packages;
use Illuminate\Database\Migrations\Migration;

/**
 * Asked for by the owner on 2026-12-29: calls can be booked at any hour of every day,
 * and the packages show a starting price. A price the owner saved is never changed.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Hours that were never saved come from config/booking.php, which is open all day now.
        $hours = json_decode((string) Setting::where('key', Booking::KEY)->value('value'), true);
        if (is_array($hours)) {
            Setting::put(Booking::KEY, json_encode(['days' => array_fill(1, 7, ['00:00', '00:00']), 'notice' => min(2, (int) ($hours['notice'] ?? 2))] + $hours));
        }

        $prices = json_decode((string) Setting::where('key', Packages::KEY)->value('value'), true);
        Setting::put(Packages::KEY, json_encode((is_array($prices) ? array_filter($prices) : []) + [
            'launch-website' => 1800, 'business-system' => 4500, 'saas-and-crm-platform' => 9000, 'fix-my-laravel' => 300,
        ]));
    }

    public function down(): void
    {
        // Both can be changed in the admin area at any time.
    }
};
