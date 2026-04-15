<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'amount',
        'ref_id',
        'merchant_ref_id',
        'status',
        'qr',
        'expiry_in_minutes',
        'completed_at',
        'utr',
        'udf1',
        'udf2',
        'udf3',
        'udf4',
        'udf5',
    ];


    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }
}
