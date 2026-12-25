<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** The skills page out of the database. The older "skills" table is left as it is. */
    public function up(): void
    {
        Schema::create('skill_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60);
            $table->string('picture', 20);
            $table->string('contact', 20)->default('crm');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('skill_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('skill_group_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->string('icon', 20)->nullable();
            $table->string('logo')->nullable();
            $table->string('level', 20)->nullable();
            $table->unsignedTinyInteger('years')->nullable();
            $table->string('description', 160)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->unsignedInteger('strip_order')->nullable();   // the place in the logo strip, empty = not there
            $table->timestamps();
        });

        // Start with what the page already shows. Without a creation date, so
        // the dashboard does not count these as new this month.
        $strip = array_flip(config('skills.strip'));
        $stars = array_flip(config('skills.stars'));

        foreach (config('skills.starters') as $i => [$name, $picture, $contact, $skills]) {
            $group = DB::table('skill_groups')->insertGetId(['name' => $name, 'picture' => $picture, 'contact' => $contact, 'sort_order' => $i + 1, 'updated_at' => now()]);

            foreach ($skills as $n => [$icon, $skill]) {
                DB::table('skill_items')->insert([
                    'skill_group_id' => $group, 'name' => $skill, 'icon' => $icon, 'sort_order' => $n + 1, 'updated_at' => now(),
                    'strip_order' => isset($strip[$skill]) ? $strip[$skill] + 1 : null,
                    'is_featured' => isset($stars[$skill]),
                ]);
                unset($strip[$skill], $stars[$skill]);   // a name that stands in two groups is in the strip once
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('skill_items');
        Schema::dropIfExists('skill_groups');
    }
};
