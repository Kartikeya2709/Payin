<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookApiLogs extends Model
{
    use HasFactory;
    protected $fillable = [
        'headers',
        'user_agent',
        'ip_address',
        'http_method',
        'request_body',
        'error_message',
        'is_successful'
    ];
}
