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
        Schema::create('request_status_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('service_request_id');
            $table->enum('from_status', ['pending', 'in_progress', 'completed'])->nullable();
            $table->enum('to_status', ['pending', 'in_progress', 'completed']);
            $table->uuid('changed_by_staff_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('service_request_id');
            $table->index('created_at');

            $table->foreign('service_request_id')->references('id')->on('service_requests')->onDelete('cascade');
            $table->foreign('changed_by_staff_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_status_history');
    }
};
