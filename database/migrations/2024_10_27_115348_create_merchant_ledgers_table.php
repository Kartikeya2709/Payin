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
        Schema::create('merchant_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained('merchants')->onDelete('cascade');
            $table->decimal('credit', 15, 2)->nullable(); // Credit amount
            $table->decimal('debit', 15, 2)->nullable(); // Debit amount
            $table->decimal('amount', 15, 2); // Transaction amount
            $table->decimal('gst', 15, 2)->nullable(); // GST applied to transaction
            $table->string('purpose'); // Purpose of the transaction
            $table->decimal('total_amount', 15, 2); // Total amount including GST
            $table->decimal('running_balance', 15, 2); // Merchant's running balance
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_ledgers');
    }
};
