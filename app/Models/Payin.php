<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payin extends Model
{
    use HasFactory;

    protected $fillable = [
        'txn_id',
        'order_id',
        'merchant_id',
        'amount',
        'currency',
        'status',
        'upi_link',
        'customer_name',
        'customer_phone',
        'customer_email',
        'payer_acc_no',
        'payer_name',
        'utr',
        'bank_ref_no',
        'gateway_name',
        'transaction_date',
        'merchant_ref_id',
        'callback_url',
        'redirect_url',
        'gateway_response'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'datetime',
        'gateway_response' => 'array'
    ];

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function callbacks(): HasMany
    {
        return $this->hasMany(PayinCallback::class);
    }

    public function isSuccessful(): bool
    {
        return $this->status === 'SUCCESS';
    }

    public function isPending(): bool
    {
        return in_array($this->status, ['INITIAL', 'PENDING']);
    }

    public function isFailed(): bool
    {
        return $this->status === 'FAILURE';
    }

    public function generateTxnId(): string
    {
        return 'PIN' . time() . rand(1000, 9999);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($payin) {
            if (empty($payin->txn_id)) {
                $payin->txn_id = $payin->generateTxnId();
            }
        });
    }
}
