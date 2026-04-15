<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_name',
        'minimum_amount',
        'maximum_amount',
        'bank_base_rate',
        'company_base_rate',
        'client_base_rate',
        'payment_mode',
        'for_gateway',
    ];

    public function gateway()
    {
        return $this->belongsTo(PayinGateway::class, 'for_gateway');
    }
}