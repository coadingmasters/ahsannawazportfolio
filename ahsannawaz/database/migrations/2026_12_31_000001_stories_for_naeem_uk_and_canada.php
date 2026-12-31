<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * The owner asked on December 31, 2026 for real stories on the UK and the Canada page too. The stories of database/stories
 * replace the old ones. Role, description, features, pictures and every other part stay.
 * The rows from before are saved first.
 */
return new class extends Migration
{
    private const SAVED = 'project-backups/before-naeem-countries.json';

    /** Title in small letters => file in database/stories. */
    private const STORIES = ['naeem foundation (uk)' => 'naeem-foundation-uk', 'naeem foundation (canada)' => 'naeem-foundation-canada'];

    public function up(): void
    {
        $rows = DB::table('projects')->whereIn(DB::raw('lower(title)'), array_keys(self::STORIES))->get();
        if ($rows->isEmpty()) {
            return;
        }
        if (! Storage::disk('local')->put(self::SAVED, json_encode($rows, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE))) {
            throw new RuntimeException('The old project texts could not be saved, so nothing was changed.');
        }

        foreach ($rows as $row) {
            $story = require database_path('stories/'.self::STORIES[strtolower($row->title)].'.php');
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
