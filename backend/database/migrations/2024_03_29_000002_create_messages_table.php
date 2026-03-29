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
        Schema::create('messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('conversation_id');
            $table->uuid('room_id');
            $table->uuid('hotel_id');
            $table->enum('sender_type', ['guest', 'staff', 'ai']);
            $table->uuid('sender_id')->nullable();
            $table->text('content');
            $table->boolean('is_ai_generated')->default(false);
            $table->decimal('ai_confidence', 5, 4)->nullable();
            $table->timestamps();

            $table->index('conversation_id');
            $table->index('room_id');
            $table->index('hotel_id');
            $table->index('created_at');
            $table->foreign('conversation_id')->references('id')->on('conversations')->onDelete('cascade');
            $table->foreign('room_id')->references('id')->on('rooms')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
