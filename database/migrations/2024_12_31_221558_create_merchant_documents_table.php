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
        Schema::create('merchant_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('merchant_id'); // Foreign key for merchants table
            $table->string('document_type'); // Type of the document
            $table->string('document'); // Path to the stored document
            $table->tinyInteger('status')->default(0);  // Status: 0 (inactive), 1 (active)
            $table->unsignedBigInteger('added_by')->nullable(); // 
            $table->unsignedBigInteger('updated_by')->nullable(); // 
            $table->unsignedBigInteger('approved_by')->nullable(); // 
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_documents');
    }
};
