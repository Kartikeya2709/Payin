<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MerchantPackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'merchant_id',
        'package_name',
        'minimum_amount',
        'maximum_amount',
        'bank_base_rate',
        'company_base_rate',
        'client_base_rate',
        'payment_mode',
        'status',
        'added_by',
        'updated_by',
        'approved_by',
        'approved_at',
    ];

    protected $dates = ['approved_at', 'deleted_at'];

    public function Gateway()
    {
        return $this->belongsTo(PayinGateway::class, 'for_gateway');
    }
}
