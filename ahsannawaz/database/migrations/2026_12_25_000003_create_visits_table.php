<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** One row for each page a person opens. No cookie, no IP address. */
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->char('visitor', 32);            // changes every day, cannot be turned back into a person
            $table->string('kind', 20);             // home, project, post, contact ...
            $table->string('item', 190)->nullable(); // slug of the project or article
            $table->string('source', 40)->nullable(); // where the visit came from, empty inside the site
            $table->char('country', 2)->nullable();
            $table->unsignedInteger('load_ms')->nullable();
            $table->timestamp('seen_at')->nullable()->index();
            $table->timestamp('created_at')->nullable()->index();
            $table->index(['kind', 'item']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
