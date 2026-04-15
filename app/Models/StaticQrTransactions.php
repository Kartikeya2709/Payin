<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaticQrTransactions extends Model
{
    use HasFactory;
    protected $table = "staticQrTransactions";
    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id', 'id');
    }

    public function staticQr()
    {
        return $this->belongsTo(StaticQr::class, 'payeeVPA', 'subVPA');
    }
}
