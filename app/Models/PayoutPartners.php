<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayoutPartners extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'payout_partners';

    protected $fillable = [
        'bank_name',
        'api_code',
        'status'
    ];
}
