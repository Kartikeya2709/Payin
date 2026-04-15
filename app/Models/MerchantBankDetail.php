<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MerchantBankDetail extends Model
{
    use HasFactory;
    use SoftDeletes;
    public $table = 'merchant_bank_details';
}
