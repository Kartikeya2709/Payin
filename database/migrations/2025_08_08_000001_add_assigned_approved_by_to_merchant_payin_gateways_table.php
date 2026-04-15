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
        Schema::table('merchant_payin_gateways', function (Blueprint $table) {
            // Add assigned_by column as foreign key
            $table->foreignId('assigned_by')
                  ->nullable()
                  ->after('is_default')
                  ->constrained('users')
                  ->onDelete('set null');

            // Add approved_by column as foreign key
            $table->foreignId('approved_by')
                  ->nullable()
                  ->after('assigned_by')
                  ->constrained('users')
                  ->onDelete('set null');

            // Add indexes for better query performance
            $table->index('assigned_by');
            $table->index('approved_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchant_payin_gateways', function (Blueprint $table) {
            // Remove indexes first
            $table->dropIndex(['assigned_by']);
            $table->dropIndex(['approved_by']);

            // Remove foreign key constraints
            $table->dropForeign(['assigned_by']);
            $table->dropForeign(['approved_by']);

            // Drop columns
            $table->dropColumn(['assigned_by', 'approved_by']);
        });
    }
};
