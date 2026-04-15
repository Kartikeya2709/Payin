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
        Schema::create('webhook_api_logs', function (Blueprint $table) {
            $table->id(); // e.g., Razorpay, FlipZik
            $table->string('http_method', 10); // e.g., GET, POST, PUT, DELETE
            $table->json('request_body')->nullable(); // JSON or text of the request payload
            $table->json('headers')->nullable(); // Headers sent with the request
            $table->string('ip_address', 45)->nullable(); // For IPv6 compatibility
            $table->string('user_agent')->nullable();
            $table->string('error_message')->nullable(); // Error message if any
            $table->boolean('is_successful')->default(true); // True if status code indicates success
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_api_logs');
    }
};
