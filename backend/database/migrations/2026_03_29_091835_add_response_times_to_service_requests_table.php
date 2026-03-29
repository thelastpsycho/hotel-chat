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
        Schema::table('service_requests', function (Blueprint $table) {
            // For calculating response times (D-01: track three metrics separately)
            $table->timestamp('first_staff_response_at')->nullable()->after('completed_at');
            $table->timestamp('acknowledged_at')->nullable()->after('first_staff_response_at');

            $table->index('first_staff_response_at');
            $table->index('acknowledged_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_requests', function (Blueprint $table) {
            $table->dropIndex(['first_staff_response_at']);
            $table->dropIndex(['acknowledged_at']);
            $table->dropColumn(['first_staff_response_at', 'acknowledged_at']);
        });
    }
};
