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
        Schema::table('webhook_api_logs', function (Blueprint $table) {
           $table->string('webhook_type')->nullable(); // e.g., Razorpay, FlipZik
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('webhook_api_logs', function (Blueprint $table) {
            $table->dropColumn('webhook_type'); // e.g., Razorpay, FlipZik
        });
    }
};
