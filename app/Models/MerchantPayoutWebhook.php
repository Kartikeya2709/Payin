<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MerchantPayoutWebhook extends Model
{
    use HasFactory;
    use SoftDeletes;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'merchant_id',
        'webhook_url',
        'status',
        'retry_count',
        'secret_key',
    ];

    /**
     * Define the relationship with the Merchant model.
     */
    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }
}
