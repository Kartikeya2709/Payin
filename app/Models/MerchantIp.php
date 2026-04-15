<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MerchantIp extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $fillable = [
        'merchant_id',
        'ip_address',
        'is_active',
        'added_by',
        'updated_by',
        'approved_by',
        'approved_at',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
}
