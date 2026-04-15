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
        Schema::create('topup_request', function (Blueprint $table) {
            $table->id();
            $table->string('merchant_id'); // Merchant name or identifier
            $table->string('bank'); // Bank account details
            $table->string('payment_mode'); // Bank account details
            $table->string('bank_account'); // Bank account details
            $table->decimal('amount', 12, 2); // Fund amount
            $table->string('utr'); // Unique Transaction Reference
            $table->string('file_upload')->nullable(); // 
            $table->integer('added_by')->nullable(); // 
            $table->integer('updated_by')->nullable(); // 
            $table->integer('approved_by')->nullable(); // 
            $table->tinyInteger('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('topup_request');
    }
};
