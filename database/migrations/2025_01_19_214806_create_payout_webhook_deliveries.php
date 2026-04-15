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
        Schema::create('payout_webhook_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_webhook_id')->constrained('merchant_payout_webhooks')->onDelete('cascade');
            $table->text('payload'); // Store the data sent to the webhook
            $table->text('response_body')->nullable(); // Store the response from the webhook
            $table->integer('status_code')->nullable(); // HTTP status code of the response
            $table->string('error_message')->nullable(); // Store error messages if any
            $table->unsignedInteger('attempt_count')->default(0); // Count of delivery attempts
            $table->unsignedInteger('in_queue')->default(0);
            $table->timestamp('next_attempt_after');
            $table->enum('status', ['pending', 'success', 'failed', 'retrying'])->default('pending'); // Status of the delivery
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payout_webhook_deliveries');
    }
};

