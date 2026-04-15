<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MerchantLedger extends Model
{
    use HasFactory;
    protected $fillable = [
        'merchant_id',
        'amount',
        'balance',
        'credit',
        'debit',
        'purpose',
        'ref_id',
        'ref_type',
        'return_status', // 0 = not returned, 1 = returned
    ];


    public function merchantPayin()
{
    return $this->belongsTo(MerchantPayin::class, 'ref_id');
}
}
