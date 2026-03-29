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
        Schema::create('ratings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('service_request_id');
            $table->uuid('room_id');
            $table->uuid('hotel_id');
            $table->unsignedTinyInteger('rating')->min(1)->max(5);
            $table->text('comment')->nullable();
            $table->timestamp('rated_at');

            $table->index('service_request_id');
            $table->index('room_id');
            $table->index('hotel_id');
            $table->index('rated_at');

            $table->foreign('service_request_id')->references('id')->on('service_requests')->onDelete('cascade');
            $table->foreign('room_id')->references('id')->on('rooms')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
