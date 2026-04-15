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
        Schema::table('merchant_api_keys', function (Blueprint $table) {
            $table->integer('added_by')->nullable()->after('expires_at');
            $table->integer('updated_by')->nullable()->after('added_by');
            $table->integer('approved_by')->nullable()->after('updated_by');
            $table->timestamp('approved_at')->nullable()->after('approved_by');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchant_api_keys', function (Blueprint $table) {
            $table->dropColumn('added_by');
            $table->dropColumn('updated_by');
            $table->dropColumn('approved_by');
            $table->dropColumn('approved_at');
            $table->softDeletes();
        });
    }
};
