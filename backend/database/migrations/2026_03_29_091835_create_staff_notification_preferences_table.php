<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('staff_notification_preferences', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id');
            $table->boolean('browser_push_enabled')->default(true);
            $table->boolean('telegram_enabled')->default(false);
            $table->json('event_preferences')->nullable(); // { "new_assignment": true, "status_change": false, ... }
            $table->timestamps();

            $table->index('user_id');
            $table->unique('user_id');

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff_notification_preferences');
    }
};
