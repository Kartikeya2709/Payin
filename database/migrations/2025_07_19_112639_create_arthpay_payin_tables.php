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
        // Create orders table for ArthPay orders
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_info')->unique(); // Maps to ArthPay orderId
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('INR');
            $table->string('status')->default('PENDING'); // PENDING, SUCCESS, FAILED, CANCELLED
            $table->json('order_details')->nullable(); // Store complete order details
            $table->json('customer_details')->nullable(); // Store customer information
            $table->string('redirection_url')->nullable();
            $table->string('merchant_id')->nullable();
            $table->string('merchant_order_id')->nullable();
            $table->timestamps();
            
            $table->index(['status', 'created_at']);
            $table->index('merchant_id');
        });

        // Create payin_transactions table for ArthPay transaction callbacks
        Schema::create('payin_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->string('arthpay_order_id')->unique(); // ArthPay's orderId
            $table->string('status_code'); // 00=SUCCESS, 02=CANCELLED, 04=FAILED
            $table->string('status_msg')->nullable();
            $table->string('payment_mode')->nullable(); // UPI, NETBANKING, etc.
            $table->decimal('amount', 10, 2)->default(0);
            $table->decimal('convenience_fee', 10, 2)->nullable();
            $table->string('utr')->nullable(); // Unique Transaction Reference
            $table->string('rrn')->nullable(); // Retrieval Reference Number
            $table->string('vpa')->nullable(); // Virtual Payment Address
            $table->string('customer_name')->nullable();
            $table->timestamp('transaction_date')->nullable();
            $table->string('payer_acc_no')->nullable();
            $table->string('payer_acc_type')->nullable();
            $table->string('payer_ifsc')->nullable();
            $table->timestamps();
            
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->index(['status_code', 'created_at']);
            $table->index('utr');
            $table->index('rrn');
        });

        // Create settlements table for ArthPay settlement callbacks
        Schema::create('settlements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->string('status')->nullable();
            $table->string('txn_mode')->nullable();
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('customer_vpa')->nullable();
            $table->string('entity_id')->nullable();
            $table->timestamp('transaction_date')->nullable();
            $table->timestamp('settlement_date')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_acc_no')->nullable();
            $table->string('customer_ifsc')->nullable();
            $table->timestamps();
            
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->index(['status', 'settlement_date']);
            $table->index('entity_id');
        });

        // Create arthpay_callbacks table to log all callback data
        Schema::create('arthpay_callbacks', function (Blueprint $table) {
            $table->id();
            $table->string('callback_type'); // TRANSACTION, SETTLEMENT
            $table->string('order_id')->nullable(); // ArthPay orderId
            $table->json('payload'); // Complete callback payload
            $table->string('status')->default('RECEIVED'); // RECEIVED, PROCESSED, FAILED
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            
            $table->index(['callback_type', 'created_at']);
            $table->index(['order_id', 'callback_type']);
            $table->index('status');
        });

        // Create arthpay_refunds table for refund tracking
        Schema::create('arthpay_refunds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaction_id');
            // $table->string('arthpay_order_id');
            $table->string('utr');
            $table->string('rrn');
            $table->decimal('refund_amount', 10, 2);
            $table->string('refund_status')->default('INITIATED'); // INITIATED, SUCCESS, FAILED
            $table->json('refund_response')->nullable(); // ArthPay refund API response
            $table->string('refund_reference')->nullable();
            $table->timestamp('refund_date')->nullable();
            $table->timestamps();
            
            $table->foreign('transaction_id')->references('id')->on('payin_transactions')->onDelete('cascade');
            $table->index(['refund_status', 'created_at']);
            // $table->index('arthpay_order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arthpay_refunds');
        Schema::dropIfExists('arthpay_callbacks');
        Schema::dropIfExists('settlements');
        Schema::dropIfExists('payin_transactions');
        Schema::dropIfExists('orders');
    }
};
