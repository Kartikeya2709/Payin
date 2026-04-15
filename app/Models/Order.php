<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\MerchantPayin;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_info',
        'amount',
        'currency',
        'status',
        'order_details',
        'customer_details',
        'redirection_url',
        'merchant_id',
        'merchant_order_id',
        'arthpay_order_id',
        'payment_mode',
        'payin_gateway',
        'payin_gateway_code'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'order_details' => 'array',
        'customer_details' => 'array',
    ];

    protected $attributes = [
        'currency' => 'INR',
        'status' => 'PENDING',
    ];

    // Relationships
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function payinTransactions(): HasMany
    {
        return $this->hasMany(PayinTransaction::class);
    }

    public function settlements(): HasMany
    {
        return $this->hasMany(Settlement::class);
    }

    public function callbackLogs(): HasMany
    {
        return $this->hasMany(CallbackLog::class);
    }

    public function latestTransaction(): HasOne
    {
        return $this->hasOne(PayinTransaction::class)->latestOfMany();
    }

    // Scopes
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'SUCCESS');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'PENDING');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'FAILED');
    }

    // Accessors & Mutators
    public function getFormattedAmountAttribute(): string
    {
        return '₹' . number_format($this->amount, 2);
    }

    public function getIsSuccessfulAttribute(): bool
    {
        return $this->status === 'SUCCESS';
    }

    public function getIsPendingAttribute(): bool
    {
        return $this->status === 'PENDING';
    }
}
