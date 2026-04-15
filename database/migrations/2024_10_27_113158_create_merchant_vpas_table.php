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
        Schema::create('merchant_vpas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained('merchants')->onDelete('cascade');
            $table->foreignId('bank_id')->nullable();
            $table->string('settlementAccountNumber')->nullable();
            $table->string('settlementAccountIfsc', 11); // IFSC is typically 11 characters
            $table->string('bankName')->nullable();
            $table->string('businessName')->nullable();
            $table->string('mobileNumber', 15)->nullable();
            $table->string('mcccode', 4)->nullable(); // Typically a 4-digit code
            $table->string('settlementAccountName');
            $table->string('emailId')->nullable();
            $table->string('sellerIdentifier')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('stateCode', 2)->nullable(); // Assuming 2-character state code
            $table->string('pincode', 10)->nullable();
            $table->string('pan', 10)->nullable(); // PAN is typically 10 characters
            $table->string('gstNumber', 15)->nullable(); // GSTIN is typically 15 characters
            $table->decimal('latitude', 10, 7)->nullable(); // For latitude values
            $table->decimal('longitude', 10, 7)->nullable(); // For longitude values
            $table->string('addressLine1')->nullable();
            $table->string('addressLine2')->nullable();
            $table->string('websiteURL')->nullable();
            $table->string('ownershipType')->nullable();
            $table->date('dOB')->nullable(); // Date of Birth
            $table->date('dOI')->nullable(); // Date of Incorporation
            $table->string('cin')->nullable(); // Corporate Identification Number
            $table->string('UdyogAadhaar')->nullable(); // Udyog Aadhaar for MSMEs
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_vpas');
    }
};
