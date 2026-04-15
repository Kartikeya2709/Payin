<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topup extends Model
{
    use HasFactory;
    public $table = "topup_request";

    public function Merchant() {
        return $this->hasOne(Merchant::class, 'id', 'merchant_id');
    }
}
