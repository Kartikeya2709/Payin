<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Settlement extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'arthpay_order_id',
        'status',
        'txn_mode',
        'amount',
        'customer_vpa',
        'entity_id',
        'transaction_date',
        'settlement_date',
        'customer_name',
        'customer_acc_no',
        'customer_ifsc',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'datetime',
        'settlement_date' => 'datetime',
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Scopes
    public function scopeSettled($query)
    {
        return $query->whereNotNull('settlement_date');
    }

    public function scopePending($query)
    {
        return $query->whereNull('settlement_date');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    // Accessors
    public function getFormattedAmountAttribute(): string
    {
        return '₹' . number_format($this->amount, 2);
    }

    public function getIsSettledAttribute(): bool
    {
        return !is_null($this->settlement_date);
    }
}
