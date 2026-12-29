<?php

use App\Models\Setting;
use App\Support\Packages;
use Illuminate\Database\Migrations\Migration;

/** Asked for by the owner on 2026-12-29: the first website price was too high. A price the owner changed since then stays. */
return new class extends Migration
{
    public function up(): void
    {
        $prices = Packages::prices();
        if (($prices['launch-website'] ?? null) === 1800) {
            Setting::put(Packages::KEY, json_encode(['launch-website' => 900] + $prices));
        }
    }

    public function down(): void
    {
        // The price can be changed in the admin area at any time.
    }
};
