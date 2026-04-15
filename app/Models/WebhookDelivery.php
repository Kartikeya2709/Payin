<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookDelivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_webhook_id',
        'payload',
        'response_body',
        'status_code',
        'error_message',
        'attempt_count',
        'status',
    ];
}
