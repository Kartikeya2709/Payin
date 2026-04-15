<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MerchantApiLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'api_key',
        'headers',
        'endpoint',
        'user_agent',
        'ip_address',
        'http_method',
        'status_code',
        'request_body',
        'response_body',
        'responseTime',
    ];

}
