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
        Schema::create('static_qrs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained('merchants')->onDelete('cascade');
            $table->foreignId('bankId')->nullable();
            $table->string('subVPA')->nullable(); // Sub VPA if needed
            $table->string('txnReferance')->nullable(); // Transaction Reference ID
            $table->string('txnNote')->nullable(); // Note associated with transaction
            $table->string('mobile', 15)->nullable(); // Mobile number if applicable
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('static_qr');
    }
};
