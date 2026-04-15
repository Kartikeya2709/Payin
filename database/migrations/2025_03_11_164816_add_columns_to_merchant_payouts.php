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
        Schema::table('merchant_payouts', function (Blueprint $table) {
            $table->decimal('total_amount', 15, 2)->nullable(); // total amount
            $table->decimal('total_commission', 15, 2)->nullable(); // total amount
            $table->decimal('referral_commission', 15, 2)->nullable(); // total amount
            $table->decimal('gst_amount', 15, 2)->nullable(); // total amount
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchant_payouts', function (Blueprint $table) {
            $table->dropColumn(['total_amount', 'total_commission', 'referral_commission', 'gst_amount']);
        });
    }
};
