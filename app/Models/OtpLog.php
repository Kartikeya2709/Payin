<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtpLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'otp',
        'identifier',
        'type',
        'is_verified',
        'expires_at',
    ];

    /**
     * Check if the OTP is expired.
     */
    public function isExpired()
    {
        return now()->greaterThan($this->expires_at);
    }
}
