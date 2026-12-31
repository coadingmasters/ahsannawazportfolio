<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Naeem Foundation (UK), Naeem Foundation (Canada) and Laravel Charity are the same project. It gets a page of its own
 * with the whole story: /projects/naeem-foundation. The owner said on December 30, 2026: the UK and the Canada page stay
 * as they are, Laravel Charity is hidden (not deleted). Its address leads to the new page (config/projects.php, "moved").
 */
return new class extends Migration
{
    private const SLUG = 'naeem-foundation';

    private const PICTURE = 'projects/naeem-foundation-cover';

    public function up(): void
    {
        $rows = DB::table('projects')->get()->keyBy(fn ($row) => preg_replace('/-\d+$/', '', $row->slug));
        $uk = $rows->get('naeem-foundation-uk');
        if (! $uk || $rows->has(self::SLUG)) {
            return;
        }

        $new = require database_path('stories/naeem-foundation.php');
        foreach (['features', 'story'] as $list) {
            $new[$list] = json_encode($new[$list], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        }
        // A copy of the picture: when one of the two projects is deleted, the other keeps its own.
        $disk = Storage::disk('public');
        $picture = null;
        if ($uk->image && $disk->exists($uk->image)) {
            $picture = self::PICTURE.'.'.pathinfo($uk->image, PATHINFO_EXTENSION);
            $picture = $disk->copy($uk->image, $picture) ? $picture : null;
        }

        DB::transaction(function () use ($uk, $new, $picture) {
            DB::table('projects')->insert($new + [
                'image' => $picture,
                'category' => $uk->category,
                'role' => $uk->role,
                'tech_stack' => $uk->tech_stack,
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => $uk->sort_order,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('projects')->whereRaw("lower(title) = 'laravel charity'")->update(['is_active' => false, 'updated_at' => now()]);
        });
        if (! app()->runningUnitTests()) {
            echo '  new page '.self::SLUG.', picture: '.($picture ?? 'none').', Laravel Charity hidden'.PHP_EOL;
        }
    }

    public function down(): void
    {
        $row = DB::table('projects')->where('slug', self::SLUG)->first();
        if ($row) {
            DB::table('projects')->where('id', $row->id)->delete();
            if (str_starts_with((string) $row->image, self::PICTURE)) {
                Storage::disk('public')->delete($row->image);
            }
        }
        DB::table('projects')->whereRaw("lower(title) = 'laravel charity'")->update(['is_active' => true]);
    }
};
