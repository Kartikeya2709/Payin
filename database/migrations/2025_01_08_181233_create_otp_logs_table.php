<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtpLogsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('otp_logs', function (Blueprint $table) {
            $table->id();
            $table->string('otp', 10); // OTP value
            $table->string('identifier')->nullable(); // For user/email/phone association
            $table->string('type')->nullable(); // OTP type (e.g., login, registration)
            $table->boolean('is_verified')->default(false); // Whether OTP is verified
            $table->timestamp('expires_at')->nullable(); // Expiry timestamp
            $table->timestamps(); // Created at and updated at timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_logs');
    }
}
