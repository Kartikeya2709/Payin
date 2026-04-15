<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayoutWebhookDelivery extends Model
{
    use HasFactory;
    protected $table = 'payout_webhook_deliveries';
    protected $fillable = [
        'merchant_webhook_id',
        'payload',
        'response_body',
        'status_code',
        'error_message',
        'attempt_count',
        'status',
        'in_queue',
        'next_attempt_after'
    ];
}
