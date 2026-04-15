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
        Schema::table('arthpay_orders', function (Blueprint $table) {
            // Add status_code column if it doesn't exist
            if (!Schema::hasColumn('arthpay_orders', 'status_code')) {
                $table->string('status_code')->nullable()->after('currency');
            }
            
            // Add msg column if it doesn't exist
            if (!Schema::hasColumn('arthpay_orders', 'msg')) {
                $table->string('msg')->nullable()->after('status_code');
            }
            
            // Add obj column if it doesn't exist
            if (!Schema::hasColumn('arthpay_orders', 'obj')) {
                $table->text('obj')->nullable()->after('msg');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('arthpay_orders', function (Blueprint $table) {
            // Drop the columns if they exist
            if (Schema::hasColumn('arthpay_orders', 'status_code')) {
                $table->dropColumn('status_code');
            }
            if (Schema::hasColumn('arthpay_orders', 'msg')) {
                $table->dropColumn('msg');
            }
            if (Schema::hasColumn('arthpay_orders', 'obj')) {
                $table->dropColumn('obj');
            }
        });
    }
};
