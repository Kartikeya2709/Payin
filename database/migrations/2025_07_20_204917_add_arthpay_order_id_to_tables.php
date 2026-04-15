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
        // Add to orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->string('arthpay_order_id')->nullable()->after('id');
            $table->index('arthpay_order_id');
        });

        // Add to refunds table
        Schema::table('arthpay_refunds', function (Blueprint $table) {
            $table->string('arthpay_order_id')->nullable()->after('id');
            $table->index('arthpay_order_id');
        });

        // Add to settlements table
        Schema::table('settlements', function (Blueprint $table) {
            $table->string('arthpay_order_id')->nullable()->after('id');
            $table->index('arthpay_order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove from orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['arthpay_order_id']);
            $table->dropColumn('arthpay_order_id');
        });

        // Remove from refunds table
        Schema::table('arthpay_refunds', function (Blueprint $table) {
            $table->dropIndex(['arthpay_order_id']);
            $table->dropColumn('arthpay_order_id');
        });

        // Remove from settlements table
        Schema::table('settlements', function (Blueprint $table) {
            $table->dropIndex(['arthpay_order_id']);
            $table->dropColumn('arthpay_order_id');
        });
    }
};
