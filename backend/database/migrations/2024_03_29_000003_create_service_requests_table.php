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
        Schema::create('service_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('conversation_id');
            $table->uuid('room_id');
            $table->uuid('hotel_id');
            $table->uuid('department_id');
            $table->uuid('message_id')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->boolean('is_urgent')->default(false);
            $table->text('description');
            $table->text('guest_details')->nullable();
            $table->decimal('ai_confidence', 5, 4)->nullable();
            $table->uuid('assigned_staff_id')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index('conversation_id');
            $table->index('room_id');
            $table->index('hotel_id');
            $table->index('department_id');
            $table->index('status');
            $table->index('is_urgent');
            $table->index('assigned_staff_id');
            $table->index('created_at');

            $table->foreign('conversation_id')->references('id')->on('conversations')->onDelete('cascade');
            $table->foreign('room_id')->references('id')->on('rooms')->onDelete('cascade');
            $table->foreign('hotel_id')->references('id')->on('hotels')->onDelete('cascade');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('restrict');
            $table->foreign('message_id')->references('id')->on('messages')->onDelete('set null');
            $table->foreign('assigned_staff_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
