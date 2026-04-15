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
            $table->bigInteger('referral_id')->nullable(); // total amount
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchant_payouts', function (Blueprint $table) {
            $table->dropColumn('referral_id');
        });
    }
};
