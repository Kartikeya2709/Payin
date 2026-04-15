<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MerchantCustomPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'logo_url',
        'theme_color',
        'business_name',
        'payment_note',
        'success_url',
        'failure_url',
        'is_active',
        'custom_css'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'custom_css' => 'array'
    ];

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    public function getLogoUrlAttribute($value)
    {
        if ($value && !str_starts_with($value, 'http')) {
            return asset('storage/' . $value);
        }
        return $value;
    }

    public function getBusinessNameAttribute($value)
    {
        return $value ?: $this->merchant->business_name ?? 'PayNinja Merchant';
    }
}
