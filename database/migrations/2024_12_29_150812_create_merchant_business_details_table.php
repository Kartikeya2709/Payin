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
        Schema::create('merchant_business_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('merchant_id'); // Foreign key to merchants table
            $table->string('company_name');
            $table->string('company_type'); // Example: Pvt Ltd, LLP, etc.
            $table->string('website')->nullable();
            $table->string('nature_of_business');
            $table->text('office_address');
            $table->string('state');        // Example: "Maharashtra"
            $table->string('district');     // Example: "Pune"
            $table->string('pincode');
            $table->string('gst_number')->nullable();
            $table->string('pan_number')->nullable();
            $table->tinyInteger('status')->default(0);  // Status: 0 (inactive), 1 (active)
            $table->unsignedBigInteger('added_by')->nullable(); // 
            $table->unsignedBigInteger('updated_by')->nullable(); // 
            $table->unsignedBigInteger('approved_by')->nullable(); // 
            $table->timestamps();    
            $table->softDeletes();
            // Add foreign key constraint
            // $table->foreign('merchant_id')->references('id')->on('merchants')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_business_details');
    }
};
