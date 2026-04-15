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
        Schema::create('payin_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Gateway/Bank name
            $table->string('code')->unique(); // Unique code for the gateway
            $table->string('api_endpoint');
            $table->string('client_id')->nullable();
            $table->string('client_secret')->nullable();
            $table->boolean('is_active')->default(false);
            $table->boolean('is_default')->default(false);
            $table->json('config')->nullable(); // Additional configuration
            $table->decimal('min_amount', 15, 2)->default(1.00);
            $table->decimal('max_amount', 15, 2)->default(100000.00);
            $table->timestamps();

            $table->index(['is_active']);
            $table->index(['is_default']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payin_gateways');
    }
};
