<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayinTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'arthpay_order_id',
        'status_code',
        'status_msg',
        'payment_mode',
        'amount',
        'convenience_fee',
        'utr',
        'rrn',
        'vpa',
        'customer_name',
        'transaction_date',
        'payer_acc_no',
        'payer_acc_type',
        'payer_ifsc',
        'callback_received_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'convenience_fee' => 'decimal:2',
        'transaction_date' => 'datetime',
        'callback_received_at' => 'datetime',
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(ArthpayRefund::class, 'transaction_id');
    }

    public function payin(): BelongsTo
    {
        return $this->belongsTo(Payin::class);
    }

    public function callbacks()
    {
        return $this->hasManyThrough(
            PayinCallback::class,
            Payin::class,
            'id', // Foreign key on Payin table
            'payin_id', // Foreign key on PayinCallback table
            'payin_id', // Local key on PayinTransaction table
            'id' // Local key on Payin table
        );
    }

    // Scopes
    public function scopeSuccessful($query)
    {
        return $query->where('status_code', '00');
    }

    public function scopeFailed($query)
    {
        return $query->where('status_code', '04');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status_code', '02');
    }

    public function scopeByPaymentMode($query, string $mode)
    {
        return $query->where('payment_mode', $mode);
    }

    // Accessors
    public function getIsSuccessfulAttribute(): bool
    {
        return $this->status_code === '00';
    }

    public function getIsFailedAttribute(): bool
    {
        return $this->status_code === '04';
    }

    public function getIsCancelledAttribute(): bool
    {
        return $this->status_code === '02';
    }

    public function getFormattedAmountAttribute(): string
    {
        return '₹' . number_format($this->amount, 2);
    }

    public function getStatusTextAttribute(): string
    {
        return match ($this->status_code) {
            '00' => 'SUCCESS',
            '02' => 'CANCELLED',
            '04' => 'FAILED',
            default => 'UNKNOWN',
        };
    }
}
