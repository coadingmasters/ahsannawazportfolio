<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Google read the page of PargoAds and did not take it into the index: too little text of its own.
 * Only parts of the story that are empty get a text (config/projects.php). Nothing that is written is changed.
 */
return new class extends Migration
{
    public function up(): void
    {
        $starter = collect(config('projects.starters'))->firstWhere('title', 'PargoAds');

        foreach (DB::table('projects')->whereRaw('lower(title) = ?', [Str::lower($starter['title'])])->get() as $row) {
            $story = json_decode($row->story ?? '', true) ?: [];
            $empty = array_filter($starter['story'], fn (string $key) => blank($story[$key] ?? null), ARRAY_FILTER_USE_KEY);
            if ($empty) {
                DB::table('projects')->where('id', $row->id)->update([
                    'story' => json_encode($empty + $story, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);
            }
            if (! app()->runningUnitTests()) {
                echo "  {$row->title}: filled ".(implode(', ', array_keys($empty)) ?: 'nothing').PHP_EOL;
            }
        }
    }

    public function down(): void
    {
        $starter = collect(config('projects.starters'))->firstWhere('title', 'PargoAds');

        foreach (DB::table('projects')->whereRaw('lower(title) = ?', [Str::lower($starter['title'])])->get() as $row) {
            $story = json_decode($row->story ?? '', true) ?: [];
            $left = array_filter($story, fn (mixed $text, string $key) => $text !== ($starter['story'][$key] ?? null), ARRAY_FILTER_USE_BOTH);
            DB::table('projects')->where('id', $row->id)->update(['story' => $left ? json_encode($left, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE) : null]);
        }
    }
};
