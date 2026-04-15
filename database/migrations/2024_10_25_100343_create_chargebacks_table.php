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
        Schema::create('chargebacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->foreignId('merchant_id')->constrained('merchants')->onDelete('cascade');
            $table->enum('status', ['initiated', 'pending', 'resolved', 'rejected'])->default('initiated'); // Example statuses
            $table->decimal('amount', 15, 2);
            $table->string('reason')->nullable(); // Reason for chargeback
            $table->string('utr')->nullable(); // Unique Transaction Reference
            $table->string('ref_id')->nullable(); // Reference ID for tracking
            $table->decimal('chargeback_fee', 15, 2)->nullable(); // Fee for chargeback processing
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chargebacks');
    }
};
