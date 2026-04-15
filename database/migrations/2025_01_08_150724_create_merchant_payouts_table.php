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
        Schema::create('merchant_payouts', function (Blueprint $table) {
            $table->id(); // id as a primary key with auto-increment
            $table->string('merchant_transaction_id')->nullable();
            $table->unsignedBigInteger('merchant_id')->nullable();
            $table->string('merchant_reference_id')->unique();
            $table->string('reference_id')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('utr')->nullable();
            $table->string('vpa')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('ifsc')->nullable();
            $table->string('account_number')->nullable();
            $table->string('bene_name')->nullable();
            $table->string('bene_phone_number')->nullable();
            $table->string('mode')->nullable();
            
            $table->double('amount')->nullable();
            $table->string('status')
                ->nullable()
                ->comment('0=Pending,1=Success,2=Failed,3=Refunded');
            $table->string('apicode')->nullable();
            $table->string('ip')->nullable();
            $table->timestamps(); // Includes created_at and updated_at columns
            $table->text('request_body')->nullable();
            $table->text('response_body')->nullable();
            $table->string('narration')->nullable();
            $table->index('merchant_transaction_id', 'merchant_payouts_merchant_transaction_id_index');
            $table->index('merchant_id', 'merchant_payouts_merchant_id_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_payouts');
    }
};
