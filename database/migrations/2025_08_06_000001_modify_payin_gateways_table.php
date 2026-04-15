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
        Schema::table('payin_gateways', function (Blueprint $table) {
            // Drop columns
            $table->dropColumn('client_id');
            $table->dropColumn('client_secret');
            $table->dropColumn('min_amount');
            $table->dropColumn('max_amount');
            $table->dropColumn('is_default');

            // Change code column to integer
            $table->dropUnique(['code']); // Remove unique constraint first
            $table->integer('code')->change();
            $table->unique('code'); // Add unique constraint back
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payin_gateways', function (Blueprint $table) {
            // Recreate dropped columns
            $table->string('client_id')->nullable();
            $table->string('client_secret')->nullable();
            $table->decimal('min_amount', 15, 2)->default(1.00);
            $table->decimal('max_amount', 15, 2)->default(100000.00);
            $table->json('config')->nullable();

            // Change code back to string and make it unique
            $table->string('code')->change();
            $table->unique('code');
        });
    }
};
