<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayinWebhookDelivery extends Model
{
    use HasFactory;
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'payin_webhook_deliveries';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'merchant_webhook_id',
        'payload',
        'response_body',
        'status_code',
        'error_message',
        'attempt_count',
        'status',
        'in_queue',
        'next_attempt_after',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'payload' => 'array',
        'response_body' => 'array',
        'next_attempt_after' => 'datetime',
        'attempt_count' => 'integer',
        'in_queue' => 'boolean',
    ];

    /**
     * Get the webhook that this delivery belongs to.
     */
    public function webhook(): BelongsTo
    {
        return $this->belongsTo(MerchantPayinWebhook::class, 'merchant_webhook_id');
    }
}
