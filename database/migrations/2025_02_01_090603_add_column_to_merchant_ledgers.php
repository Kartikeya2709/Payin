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
            $table->string('ref_type')->nullable()->after('id');
            $table->unsignedInteger('ref_id')->nullable()->after('ref_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchant_ledgers', function (Blueprint $table) {
            $table->dropColumn(['ref_type', 'ref_id']);
        });
    }
};
