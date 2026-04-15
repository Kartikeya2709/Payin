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
        // Add orderinfo to merchant_payins table
        if (Schema::hasTable('merchant_payins') && !Schema::hasColumn('merchant_payins', 'orderinfo')) {
            Schema::table('merchant_payins', function (Blueprint $table) {
                $table->string('orderinfo')->nullable()->after('merchant_transaction_id');
            });
        }

        // Add orderinfo to arthpay_orders table
        if (Schema::hasTable('arthpay_orders') && !Schema::hasColumn('arthpay_orders', 'orderinfo')) {
            Schema::table('arthpay_orders', function (Blueprint $table) {
                $table->string('orderinfo')->nullable()->after('merchant_order_id');
            });
        }

        // Add orderinfo to orders table if it exists
        if (Schema::hasTable('orders') && !Schema::hasColumn('orders', 'orderinfo')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('orderinfo')->nullable()->after('order_info');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop orderinfo column from merchant_payins
        if (Schema::hasTable('merchant_payins') && Schema::hasColumn('merchant_payins', 'orderinfo')) {
            Schema::table('merchant_payins', function (Blueprint $table) {
                $table->dropColumn('orderinfo');
            });
        }

        // Drop orderinfo column from arthpay_orders
        if (Schema::hasTable('arthpay_orders') && Schema::hasColumn('arthpay_orders', 'orderinfo')) {
            Schema::table('arthpay_orders', function (Blueprint $table) {
                $table->dropColumn('orderinfo');
            });
        }

        // Drop orderinfo column from orders table if it exists
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'orderinfo')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('orderinfo');
            });
        }
    }
};
