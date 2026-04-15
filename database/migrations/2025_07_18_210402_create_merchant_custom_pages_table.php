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
        Schema::create('merchant_custom_pages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('merchant_id');
            $table->string('logo_url')->nullable();
            $table->string('theme_color', 7)->default('#007bff'); // Hex color code
            $table->string('business_name')->nullable();
            $table->text('payment_note')->nullable();
            $table->string('success_url')->nullable();
            $table->string('failure_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('custom_css')->nullable();
            $table->timestamps();

            $table->foreign('merchant_id')->references('id')->on('merchants')->onDelete('cascade');
            $table->unique('merchant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('merchant_custom_pages');
    }
};
