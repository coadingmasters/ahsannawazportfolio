<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * The owner asked for the stories of PargoAds and PurrQuery on December 30, 2026. The story parts of config/projects.php
 * replace the old ones. Role, description, features, pictures and every other part stay. The rows from before are saved first.
 */
return new class extends Migration
{
    private const SAVED = 'project-backups/before-pargoads-purrquery.json';

    private const TITLES = ['PargoAds', 'PurrQuery'];

    public function up(): void
    {
        $rows = DB::table('projects')->whereIn(DB::raw('lower(title)'), array_map('strtolower', self::TITLES))->get();
        if ($rows->isEmpty()) {
            return;
        }
        if (! Storage::disk('local')->put(self::SAVED, json_encode($rows, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE))) {
            throw new RuntimeException('The old project texts could not be saved, so nothing was changed.');
        }

        $stories = collect(config('projects.starters'))->whereIn('title', self::TITLES)->mapWithKeys(fn ($starter) => [strtolower($starter['title']) => $starter['story']]);
        foreach ($rows as $row) {
            $story = $stories[strtolower($row->title)];
            DB::table('projects')->where('id', $row->id)->update([
                'story' => json_encode($story + (json_decode($row->story ?? '', true) ?: []), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);
        }
        if (! app()->runningUnitTests()) {
            echo '  new story: '.$rows->pluck('title')->implode(', ').PHP_EOL;
        }
    }

    public function down(): void
    {
        foreach (json_decode(Storage::disk('local')->get(self::SAVED) ?? '[]', true) as $row) {
            DB::table('projects')->where('id', $row['id'])->update(['story' => $row['story'], 'updated_at' => $row['updated_at']]);
        }
    }
};
