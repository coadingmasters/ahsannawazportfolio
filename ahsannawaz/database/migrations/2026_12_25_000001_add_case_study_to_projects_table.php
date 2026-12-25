<?php

use App\Models\Project;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** What the project pages show. Only adds columns, nothing that exists is changed. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
            $table->string('tagline')->nullable();
            $table->string('role')->nullable();
            $table->string('platform')->nullable();
            $table->string('focus')->nullable();
            $table->string('logo')->nullable(); // stored path
            $table->json('features')->nullable(); // ["Lead Import", ...]
            $table->json('story')->nullable(); // the case study, see config/projects.php
            $table->json('gallery')->nullable(); // [{"image": path, "title": "Dashboard"}]
        });

        foreach (DB::table('projects')->orderBy('id')->get(['id', 'title']) as $row) {
            DB::table('projects')->where('id', $row->id)->update(['slug' => Project::freeSlug($row->title, $row->id)]);
        }
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'tagline', 'role', 'platform', 'focus', 'logo', 'features', 'story', 'gallery']);
        });
    }
};
