<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    use HasFactory;
    protected $fillable = [
        'to',
        'cc',
        'bcc',
        'subject',
        'body',
        'attachments',
        'send_status',
        'ref_id',
        'type',
        'group'
    ];
}
