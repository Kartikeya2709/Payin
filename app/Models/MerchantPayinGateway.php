<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MerchantPayinGateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'payin_gateway_id',
        'merchant_key',
        'secret_key',
        'assigned_by',
        'approved_by',
        'is_active',
        'config'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'config' => 'array'
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    public function payinGateway()
    {
        return $this->belongsTo(PayinGateway::class);
    }
}
