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
        Schema::create('payin_callbacks', function (Blueprint $table) {
            $table->id();
            $table->string('order_id');
            $table->unsignedBigInteger('payin_id')->nullable();
            $table->string('gateway_name');
            $table->json('raw_data'); // Store complete callback data for audit
            $table->string('status_code')->nullable();
            $table->string('message')->nullable();
            $table->decimal('amount', 15, 2)->nullable();
            $table->timestamp('transaction_date')->nullable();
            $table->string('signature')->nullable();
            $table->boolean('verified')->default(false);
            $table->timestamps();

            $table->foreign('payin_id')->references('id')->on('payins')->onDelete('set null');
            $table->index(['order_id']);
            $table->index(['gateway_name']);
            $table->index(['verified']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payin_callbacks');
    }
};
