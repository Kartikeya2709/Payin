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
        Schema::create('merchant_payins', function (Blueprint $table) {
            $table->id();
            $table->string('merchant_transaction_id')->nullable();
            $table->unsignedBigInteger('merchant_id')->nullable();
            $table->string('merchant_reference_id')->unique();
            $table->string('reference_id')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('utr')->nullable();
            $table->string('payer_vpa')->nullable();
            $table->string('payer_name')->nullable();
            $table->string('payer_bank_name')->nullable();
            $table->string('payer_ifsc')->nullable();
            $table->string('payer_account_number')->nullable();
            $table->string('mode')->nullable();
            $table->double('amount')->nullable();
            $table->string('status')->nullable()->comment('0=Pending,1=Success,2=Failed,3=Refunded');
            $table->string('apicode')->nullable();
            $table->string('ip')->nullable();
            $table->timestamps();
            $table->text('request_body')->nullable();
            $table->text('response_body')->nullable();
            $table->string('narration')->nullable();
            $table->string('error')->nullable();
            $table->string('payin_partner')->nullable();
            $table->tinyInteger('return_status')->default(0);
            $table->double('total_amount')->nullable();
            $table->double('total_commission')->nullable();
            $table->double('referral_commission')->nullable();
            $table->double('gst_amount')->nullable();
            $table->unsignedBigInteger('referral_id')->nullable();

            $table->index('merchant_transaction_id');
            $table->index('merchant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_payins');
    }
};
