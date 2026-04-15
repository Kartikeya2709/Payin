<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayinCallback extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payin_id',
        'gateway_name',
        'raw_data',
        'status_code',
        'message',
        'amount',
        'transaction_date',
        'signature',
        'verified'
    ];

    protected $casts = [
        'raw_data' => 'array',
        'amount' => 'decimal:2',
        'transaction_date' => 'datetime',
        'verified' => 'boolean'
    ];

    public function payin(): BelongsTo
    {
        return $this->belongsTo(Payin::class);
    }

    public function isSuccess(): bool
    {
        return $this->status_code === '00';
    }

    public function markAsVerified(): void
    {
        $this->update(['verified' => true]);
    }
}
