<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('merchants', function (Blueprint $table) {
            $table->boolean('wallet_is_active')->default(false)->after('balance');
            $table->timestamp('wallet_activated_at')->nullable()->after('wallet_is_active');
            $table->timestamp('wallet_deactivated_at')->nullable()->after('wallet_activated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('merchants', function (Blueprint $table) {
            $table->dropColumn([
                'wallet_is_active',
                'wallet_activated_at',
                'wallet_deactivated_at'
            ]);
        });
    }
};
