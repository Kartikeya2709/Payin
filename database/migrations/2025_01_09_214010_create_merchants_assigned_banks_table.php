<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMerchantsAssignedBanksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('merchants_assigned_banks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('merchant_id');
            $table->string('api_code');
            $table->string('bank_name');
            $table->string('api_key');
            $table->string('secret_key');
            $table->string('url');
            $table->tinyInteger('status')->default(0); // Status: 0 (inactive), 1 (active)
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('added_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->timestamp('approved_at')->nullable(); // Nullable approval timestamp
            $table->softDeletes(); // creates 'deleted_at' column
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('merchants_assigned_banks');
    }
}
