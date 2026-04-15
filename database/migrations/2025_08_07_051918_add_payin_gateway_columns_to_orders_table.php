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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payin_gateway')->nullable()->after('status');
            $table->integer('payin_gateway_code')->nullable()->after('payin_gateway');
            
            // Add index for better query performance
            $table->index('payin_gateway_code', 'orders_payin_gateway_code_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_payin_gateway_code_index');
            $table->dropColumn(['payin_gateway', 'payin_gateway_code']);
        });
    }
};
