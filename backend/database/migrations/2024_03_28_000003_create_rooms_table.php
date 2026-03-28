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
        Schema::create('rooms', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('hotel_id');
            $table->string('room_number', 50);
            $table->string('qr_code', 255)->unique()->nullable();
            $table->string('qr_code_url', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('floor')->nullable();
            $table->timestamps();

            $table->unique(['hotel_id', 'room_number']);
            $table->index('qr_code');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
