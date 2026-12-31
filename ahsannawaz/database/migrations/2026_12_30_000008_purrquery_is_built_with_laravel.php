<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** The owner confirmed on December 30, 2026 that PurrQuery is built with Laravel. It is added in front, the rest of the list stays. */
return new class extends Migration
{
    public function up(): void
    {
        $this->change(fn (array $tech) => ['Laravel', ...array_filter($tech, fn ($name) => strtolower(trim($name)) !== 'laravel')]);
    }

    public function down(): void
    {
        $this->change(fn (array $tech) => array_values(array_diff($tech, ['Laravel'])));
    }

    private function change(callable $to): void
    {
        foreach (DB::table('projects')->whereRaw("lower(title) = 'purrquery'")->get() as $row) {
            $tech = $to(json_decode($row->tech_stack ?? '', true) ?: []);
            DB::table('projects')->where('id', $row->id)->update(['tech_stack' => json_encode($tech, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE), 'updated_at' => now()]);
            if (! app()->runningUnitTests()) {
                echo '  PurrQuery: '.implode(', ', $tech).PHP_EOL;
            }
        }
    }
};
