<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * The owner said on December 31, 2026: Laravel Course is Dollar Bull, a client project. The page gets its real name, its
 * story and a real picture. The old address leads to the new one (config/projects.php, "moved"). The row from before is
 * saved first, and the old picture stays on the disk.
 */
return new class extends Migration
{
    private const SAVED = 'project-backups/before-dollar-bull.json';

    private const PICTURE = 'projects/dollar-bull-cover.webp';

    public function up(): void
    {
        $row = DB::table('projects')->whereRaw("lower(title) = 'laravel course'")->first();
        if (! $row || DB::table('projects')->where('slug', 'dollar-bull-university')->exists()) {
            return;
        }
        if (! Storage::disk('local')->put(self::SAVED, json_encode($row, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE))) {
            throw new RuntimeException('The old project could not be saved, so nothing was changed.');
        }

        $list = fn (array $items) => json_encode($items, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $old = fn (?string $json) => json_decode($json ?? '', true) ?: [];
        $picture = Storage::disk('public')->put(self::PICTURE, file_get_contents(public_path('images/screens/d-player-1200.webp')));

        DB::table('projects')->where('id', $row->id)->update([
            'title' => 'Dollar Bull University',
            'slug' => 'dollar-bull-university',
            'tagline' => 'Course Platform for a Trading School',
            'platform' => 'Course Platform',
            'focus' => 'Protected Videos',
            'description' => 'Course platform for a trading school with protected videos, live classes, payment review and student accounts.',
            'features' => $list(['Secure Lesson Player', 'Live Class With Chat', 'Payment Review', 'Upload of Large Videos']),
            'tech_stack' => $list(array_values(array_unique([...$old($row->tech_stack), 'Agora', 'Pusher']))),
            'story' => $list((require database_path('stories/dollar-bull.php')) + $old($row->story)),
            'image' => $picture ? self::PICTURE : $row->image,
            'updated_at' => now(),
        ]);
        if (! app()->runningUnitTests()) {
            echo '  Laravel Course is now Dollar Bull University, picture: '.($picture ? 'new' : 'old').PHP_EOL;
        }
    }

    public function down(): void
    {
        $row = json_decode(Storage::disk('local')->get(self::SAVED) ?? 'null', true);
        if ($row) {
            DB::table('projects')->where('id', $row['id'])->update($row);
            Storage::disk('public')->delete(self::PICTURE);
        }
    }
};
