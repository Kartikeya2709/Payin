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
        Schema::create('transaction_pg_callbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->string('txnId')->nullable();
            $table->string('event')->nullable();
            $table->string('upiRefId')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('remarks')->nullable();
            $table->string('status')->nullable();
            $table->string('utr')->nullable();
            $table->json('response_body')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_pg_callbacks');
    }
};
