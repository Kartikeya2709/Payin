<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CallbackLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'callback_type',
        'callback_data',
        'processed_at',
    ];

    protected $casts = [
        'callback_data' => 'array',
        'processed_at' => 'datetime',
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Scopes
    public function scopeByType($query, string $type)
    {
        return $query->where('callback_type', $type);
    }

    public function scopeProcessed($query)
    {
        return $query->whereNotNull('processed_at');
    }

    public function scopeUnprocessed($query)
    {
        return $query->whereNull('processed_at');
    }

    public function scopeTransactionCallbacks($query)
    {
        return $query->where('callback_type', 'TRANSACTION');
    }

    public function scopeSettlementCallbacks($query)
    {
        return $query->where('callback_type', 'SETTLEMENT');
    }

    // Accessors
    public function getIsProcessedAttribute(): bool
    {
        return !is_null($this->processed_at);
    }
}
