<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArthpayRefund extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'arthpay_order_id',
        'utr',
        'rrn',
        'refund_amount',
        'refund_status',
        'refund_response',
        'refund_reference',
        'refund_date',
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'refund_response' => 'array',
        'refund_date' => 'datetime',
    ];

    protected $attributes = [
        'refund_status' => 'INITIATED',
    ];

    // Relationships
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(PayinTransaction::class, 'transaction_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class)->through('transaction');
    }

    // Scopes
    public function scopeSuccessful($query)
    {
        return $query->where('refund_status', 'SUCCESS');
    }

    public function scopeFailed($query)
    {
        return $query->where('refund_status', 'FAILED');
    }

    public function scopeInitiated($query)
    {
        return $query->where('refund_status', 'INITIATED');
    }

    // Accessors
    public function getIsSuccessfulAttribute(): bool
    {
        return $this->refund_status === 'SUCCESS';
    }

    public function getIsFailedAttribute(): bool
    {
        return $this->refund_status === 'FAILED';
    }

    public function getIsInitiatedAttribute(): bool
    {
        return $this->refund_status === 'INITIATED';
    }

    public function getFormattedAmountAttribute(): string
    {
        return '₹' . number_format($this->refund_amount, 2);
    }
}
