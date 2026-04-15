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
        Schema::table('merchant_vpas', function (Blueprint $table) {
        $table->string('partnerReferenceNumber')->nullable()->after('cin');
        $table->string('yphubUsername')->unique()->after('partnerReferenceNumber');
        $table->string('merchantID')->after('yphubUsername');          
        $table->json('responsePayload')->nullable()->after('merchantID'); 
    });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('merchant_vpas', function (Blueprint $table) {
        });

    }
};
