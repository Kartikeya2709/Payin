<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaticQr extends Model
{
    use HasFactory;
    public function transactions()
    {
        return $this->hasMany(StaticQrTransactions::class, 'subVPA', 'payeeVPA');
    }
}
