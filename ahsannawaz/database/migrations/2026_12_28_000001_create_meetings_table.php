<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->string('token', 40)->unique();
            $table->string('topic', 20);
            $table->string('name', 100);
            $table->string('email', 150)->index();
            $table->text('note')->nullable();
            // Always in UTC. The zone is the one of the visitor.
            $table->dateTime('starts_at')->index();
            $table->unsignedSmallInteger('minutes');
            $table->string('zone', 60);
            // The start again while the call is on, empty when it is cancelled:
            // so the database itself refuses a second booking of the same time.
            $table->string('slot', 20)->nullable()->unique();
            $table->string('cancelled_by', 10)->nullable();
            $table->unsignedTinyInteger('moves')->default(0);
            $table->text('admin_note')->nullable();
            $table->boolean('is_seen')->default(false);
            $table->dateTime('reminded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
