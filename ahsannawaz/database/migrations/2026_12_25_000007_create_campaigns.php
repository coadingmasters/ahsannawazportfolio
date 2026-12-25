<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscribers', function (Blueprint $table) {
            $table->string('name', 100)->nullable()->after('email');
            $table->string('source', 20)->nullable()->after('name');   // the page with the form
            $table->timestamp('seen_at')->nullable()->after('left_at'); // last opened or clicked
        });

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 12)->default('campaign');           // campaign, article, welcome, back
            $table->string('subject', 150);
            $table->string('preview', 200)->nullable();
            $table->text('body')->nullable();
            $table->foreignId('post_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 12)->default('draft')->index();   // draft, scheduled, sending, sent, stopped, auto
            $table->timestamp('send_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('campaign_sends', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subscriber_id')->nullable()->constrained()->nullOnDelete();
            $table->string('token', 40)->unique();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('clicked_at')->nullable();
            $table->boolean('failed')->default(false);
            $table->timestamps();
            $table->unique(['campaign_id', 'subscriber_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_sends');
        Schema::dropIfExists('campaigns');
        Schema::table('subscribers', fn (Blueprint $table) => $table->dropColumn(['name', 'source', 'seen_at']));
    }
};
