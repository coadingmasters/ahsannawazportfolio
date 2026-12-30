<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * The case studies of Gharro.com and Harboify get their real story, as the owner told it (config/projects.php).
 * Only empty fields and fields that still have the first text (database/stories) are changed: what the owner wrote
 * in the admin area stays. The rows from before are kept in storage/app/private/project-backups.
 */
return new class extends Migration
{
    private const SAVED = 'project-backups/before-2026-12-30.json';

    private const FIELDS = ['tagline', 'role', 'platform', 'focus', 'description'];

    private const LISTS = ['features', 'tech_stack'];

    public function up(): void
    {
        $before = json_decode(file_get_contents(database_path('stories/before-2026-12-30.json')), true, 512, JSON_THROW_ON_ERROR);
        $new = [];
        $rows = [];

        foreach (config('projects.starters') as $starter) {
            if (! isset($before[$starter['title']], $starter['story'])) {
                continue;
            }
            $first = $before[$starter['title']];
            foreach (DB::table('projects')->whereRaw('lower(title) = ?', [Str::lower($starter['title'])])->get() as $row) {
                $kept = [];
                $change = [];
                // The new text, or null when the owner wrote something else.
                $pick = function (string $name, mixed $now, mixed $old, mixed $next) use (&$kept) {
                    if (blank($now) || self::plain($now) === self::plain($old)) {
                        return $next;
                    }
                    self::plain($now) === self::plain($next) || $kept[] = $name;

                    return null;
                };
                foreach ([...self::FIELDS, ...self::LISTS] as $field) {
                    $list = in_array($field, self::LISTS, true);
                    $now = $list ? json_decode($row->$field ?? '', true) : $row->$field;
                    $next = $pick($field, $now, $first[$field] ?? null, $starter[$field] ?? null);
                    if (filled($next)) {
                        $change[$field] = $list ? json_encode($next, JSON_UNESCAPED_UNICODE) : $next;
                    }
                }
                $story = json_decode($row->story ?? '', true) ?: [];
                foreach ($starter['story'] as $key => $text) {
                    $next = $pick("story.{$key}", $story[$key] ?? null, $first['story'][$key] ?? null, $text);
                    if ($next !== null) {
                        $story[$key] = $next;
                    }
                }
                $change['story'] = json_encode($story, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
                $new[$row->id] = $change + ['updated_at' => now()];
                $rows[] = $row;
                if (! app()->runningUnitTests()) {
                    echo "  {$row->title}: ".count($change).' fields, kept from the owner: '.(implode(', ', $kept) ?: 'none').'; own screenshots: '.count(json_decode($row->gallery ?? '', true) ?: []).PHP_EOL;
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
            DB::table('projects')->where('id', $row['id'])->update(array_intersect_key($row, array_flip([...self::FIELDS, ...self::LISTS, 'story', 'updated_at'])));
        }
    }

    /** The words alone: the admin area can change spaces and line breaks. */
    private static function plain(mixed $value): string
    {
        return Str::squish(is_array($value) ? implode(' ', array_map(self::plain(...), $value)) : (string) $value);
    }
};
