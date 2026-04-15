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
        Schema::create('staticQrTransactions', function (Blueprint $table) {
            $table->id();  // Primary key
            $table->foreignId('merchant_id')->constrained('merchants')->onDelete('cascade'); 
            $table->string('event')->nullable();
            $table->string('gatewayResponseStatus')->nullable();
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('gatewayReferenceId')->nullable();
            $table->string('payeeVPA')->nullable();
            $table->string('gatewayResponseCode')->nullable();
            $table->string('payerVPA')->nullable();
            $table->string('type')->nullable();
            $table->timestamp('transactionTimestamp')->nullable();
            $table->string('gatewayTransactionId')->nullable();
            $table->string('yppReferenceNumber')->nullable();
            $table->string('payerName')->nullable();
            $table->string('merchantRequestId')->nullable();
            $table->string('gatewayResponseMessage')->nullable();
            $table->string('CustomerName')->nullable();
            $table->string('CustomerMobileNo')->nullable();
            $table->string('txnNote')->nullable();
            $table->string('message')->nullable();
            $table->boolean('trStatus')->default(false);
            $table->integer('responsecode')->nullable();
            $table->string('event_param')->nullable();
            $table->string('txnReferance')->nullable();

            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staticQrTransactions');
    }
};
