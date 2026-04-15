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
        Schema::table('merchants', function (Blueprint $table) { 
            $table->decimal('vpaCreateCharge', 15, 2)->default(0.00)->after('balance');
            $table->decimal('vpaMonthlyCharge', 15, 2)->default(0.00)->after('vpaCreateCharge');
            $table->decimal('qrTransactionCharge', 15, 2)->default(0.00)->after('vpaMonthlyCharge');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchants', function (Blueprint $table) {
            //
        });
    }
};
