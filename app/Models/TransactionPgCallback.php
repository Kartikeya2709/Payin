<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionPgCallback extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'txnId',
        'event',
        'upiRefId',
        'amount',
        'remarks',
        'status',
        'utr',
        'response_body',
    ];

}
