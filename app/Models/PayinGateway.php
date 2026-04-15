<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayinGateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'api_endpoint',
        'client_id',
        'client_secret',
        'is_active',
        'is_default',
        'config',
        'min_amount',
        'max_amount'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'config' => 'array',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    public static function getActiveGateway()
    {
        return self::active()->default()->first() ?? self::active()->first();
    }

    public function setAsDefault()
    {
        // Remove default from all other gateways
        self::where('is_default', true)->update(['is_default' => false]);
        
        // Set this gateway as default
        $this->update(['is_default' => true]);
    }

    public function merchantPayinGateways()
    {
        return $this->hasMany(MerchantPayinGateway::class, 'payin_gateway_id');
    }

    public function merchants()
    {
        return $this->belongsToMany(Merchant::class, 'merchant_payin_gateways', 'payin_gateway_id', 'merchant_id')
            ->withPivot('is_active', 'config')
            ->withTimestamps();
    }
}
