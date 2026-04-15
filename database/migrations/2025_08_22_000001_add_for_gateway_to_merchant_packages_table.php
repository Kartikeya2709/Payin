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
        Schema::table('merchant_packages', function (Blueprint $table) {
            // Add for_gateway column after payment_mode column
            // This will be a foreign key referencing payin_gateways table
            $table->foreignId('for_gateway')
                  ->nullable()
                  ->after('merchant_id')
                  ->constrained('payin_gateways')
                  ->onDelete('set null');

            // Add index for better query performance
            $table->index('for_gateway');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchant_packages', function (Blueprint $table) {
            // Remove foreign key constraint first
            $table->dropForeign(['for_gateway']);
            
            // Remove index
            $table->dropIndex(['for_gateway']);
            
            // Remove column
            $table->dropColumn('for_gateway');
        });
    }
};
