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
        Schema::create('reverse_wallet', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('merchant_id');
            $table->float('amount', 14, 2);
            $table->string('remark')->nullable();
            $table->tinyInteger('status')->default(0)->comment("0=>pending , 1=>return/approved, 2=>cancel");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reverse_wallet');
    }
};
