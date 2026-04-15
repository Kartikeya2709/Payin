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
        Schema::table('merchants', function (Blueprint $table) {
            $table->timestamp('approved_at')->nullable()->after('updated_at'); // Nullable approval timestamp
            $table->unsignedBigInteger('approved_by')->nullable()->after('approved_at'); // Foreign key for approver
            $table->unsignedBigInteger('added_by')->nullable()->after('approved_by'); // Foreign key for who added the merchant
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchants', function (Blueprint $table) {
            $table->dropColumn(['approved_at', 'approved_by', 'added_by']);
        });
    }
};
