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
        Schema::table('merchant_ledgers', function (Blueprint $table) {
            $table->tinyInteger('return_status')->default(0); // total amount
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchant_ledgers', function (Blueprint $table) {
            $table->dropColumn('return_status');
        });
    }
};
