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
        Schema::create('payins', function (Blueprint $table) {
            $table->id();
            $table->string('txn_id')->unique();
            $table->string('order_id')->unique(); // Bank's order ID (e.g., AP1723019587934)
            $table->unsignedBigInteger('merchant_id');
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('INR');
            $table->enum('status', ['INITIAL', 'SUCCESS', 'FAILURE', 'PENDING'])->default('INITIAL');
            $table->string('upi_link')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('payer_acc_no')->nullable();
            $table->string('payer_name')->nullable();
            $table->string('utr')->nullable();
            $table->string('bank_ref_no')->nullable();
            $table->string('gateway_name')->nullable();
            $table->timestamp('transaction_date')->nullable();
            $table->string('merchant_ref_id')->nullable();
            $table->text('callback_url')->nullable();
            $table->text('redirect_url')->nullable();
            $table->json('gateway_response')->nullable();
            $table->timestamps();

            $table->foreign('merchant_id')->references('id')->on('merchants')->onDelete('cascade');
            $table->index(['merchant_id', 'status']);
            $table->index(['order_id']);
            $table->index(['txn_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payins');
    }
};
