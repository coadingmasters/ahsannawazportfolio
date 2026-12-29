<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The phones and browsers of the owner that get an alert. Address and keys are stored encrypted. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alert_devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->char('hash', 64)->unique();      // SHA-256 of the address, to find a device again
            $table->text('endpoint');
            $table->text('p256dh');
            $table->text('auth');
            $table->timestamp('last_at')->nullable();   // the last alert that arrived at the push service
            $table->timestamp('failed_at')->nullable(); // set when the last one did not
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alert_devices');
    }
};
