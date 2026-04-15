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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained('merchants')->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->string('ref_id')->nullable(); // Reference ID for tracking - unique for each transaction by merchant
            $table->enum('status', ['pending', 'success', 'failed'])->default('pending');
            $table->timestamp('completed_at')->nullable(); // Timestamp for transaction completion
            $table->text('remarks')->nullable(); // Any additional notes or remarks
            $table->string('utr')->nullable(); // Unique Transaction Reference
            $table->string('udf1')->nullable();
            $table->string('udf2')->nullable();
            $table->string('udf3')->nullable();
            $table->string('udf4')->nullable();
            $table->string('udf5')->nullable();
            $table->string('upi_ref_id')->nullable(); // UPI Reference ID
            $table->string('chargeback_status')->nullable(); // Chargeback status, if applicable
            $table->json('response_body')->nullable(); // Store response data in JSON format
            $table->decimal('transaction_fee', 15, 2)->nullable(); // Transaction fee, if applicable
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
