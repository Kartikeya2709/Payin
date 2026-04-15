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
        Schema::create('merchant_packages', function (Blueprint $table) {
            $table->id();$table->unsignedBigInteger('merchant_id'); // Foreign Key for merchant
            $table->string('package_name');
            $table->decimal('minimum_amount', 12, 2); // Minimum amount for the package
            $table->decimal('maximum_amount', 12, 2); // Maximum amount for the package
            $table->decimal('bank_base_rate', 5, 2); // Base rate for banks
            $table->decimal('company_base_rate', 5, 2); // Base rate for the company
            $table->decimal('client_base_rate', 5, 2); // Base rate for the client
            $table->string('payment_mode'); // Payment mode
            $table->tinyInteger('status')->default(0);  // Status: 0 (inactive), 1 (active)
            $table->unsignedBigInteger('added_by')->nullable(); // User who added the record
            $table->unsignedBigInteger('updated_by')->nullable(); // User who updated the record
            $table->unsignedBigInteger('approved_by')->nullable(); // User who approved the record
            $table->timestamp('approved_at')->nullable(); // Approval timestamp
            $table->softDeletes(); // Adds a 'deleted_at' column for soft deletes
            $table->timestamps(); // Adds 'created_at' and 'updated_at' columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_packages');
    }
};
