<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * The owner said yes on December 30, 2026: overview, problem, solution and steps of Gharro.com and Harboify get the
 * new story (config/projects.php) also where an older text stood. The tech list only grows. Role, description and
 * features stay as they are. The rows from before are kept in storage/app/private/project-backups.
 */
return new class extends Migration
{
    private const SAVED = 'project-backups/before-2026-12-30-replace.json';

    private const TITLES = ['Gharro.com', 'Harboify'];

    private const STORY = ['overview', 'problem_title', 'problem_text', 'problems', 'solution_title', 'solution_text', 'steps'];

    private const SAMPLE = '; A sample website for prospects who have none';

    public function up(): void
    {
        $new = [];
        $rows = [];

        foreach (config('projects.starters') as $starter) {
            if (! in_array($starter['title'], self::TITLES, true)) {
                continue;
            }
            foreach (DB::table('projects')->whereRaw('lower(title) = ?', [Str::lower($starter['title'])])->get() as $row) {
                $story = json_decode($row->story ?? '', true) ?: [];
                foreach (self::STORY as $key) {
                    $story[$key] = $starter['story'][$key];
                }
                // The point about sample websites stood in the old solution, now it is one of the features.
                foreach ($story['parts'] ?? [] as $i => $part) {
                    if ($part['title'] === 'Lead Import and Lists' && ! str_contains($part['text'], 'sample website')) {
                        $story['parts'][$i]['text'] .= self::SAMPLE;
                    }
                }
                $tech = collect(json_decode($row->tech_stack ?? '', true) ?: [])->concat($starter['tech_stack'])
                    ->unique(fn (string $name) => Str::lower(trim($name)))->values()->all();

                $rows[] = $row;
                $new[$row->id] = [
                    'story' => json_encode($story, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                    'tech_stack' => json_encode($tech, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ];
                if (! app()->runningUnitTests()) {
                    echo "  {$row->title}: new story in place, tech list: ".implode(', ', $tech).PHP_EOL;
                }
            }
        }
        if (! $new) {
            return;
        }

        if (! Storage::disk('local')->put(self::SAVED, json_encode($rows, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE))) {
            throw new RuntimeException('The old project texts could not be saved, so nothing was changed.');
        }
        DB::transaction(function () use ($new) {
            foreach ($new as $id => $fields) {
                DB::table('projects')->where('id', $id)->update($fields);
            }
        });
    }

    public function down(): void
    {
        foreach (json_decode(Storage::disk('local')->get(self::SAVED) ?? '[]', true) as $row) {
            DB::table('projects')->where('id', $row['id'])->update(array_intersect_key($row, array_flip(['story', 'tech_stack', 'updated_at'])));
        }
    }
};
