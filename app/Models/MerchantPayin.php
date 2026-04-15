<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MerchantPayin extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'merchant_payins';

    protected $fillable = [
        'merchant_transaction_id',
        'merchant_id',
        'merchant_reference_id',
        'reference_id',
        'transaction_id',
        'utr',
        'payer_vpa',
        'payer_name',
        'payer_bank_name',
        'payer_ifsc',
        'payer_account_number',
        'mode',
        'status',
        'amount',
        'apicode',
        'ip',
        'created_at',
        'updated_at',
        'request_body',
        'response_body',
        'narration',
        'error',
        'payin_partner',
        'return_status',
        'total_amount',
        'total_commission',
        'referral_commission',
        'gst_amount',
        'referral_id',
        'orderinfo'
    ];

    /**
     * Get the order associated with the payin.
     */
    public function order()
    {
        return $this->hasOne(Order::class, 'arthpay_order_id', 'merchant_reference_id');
    }

    public function getData($id)
    {
        return static::where('merchant_id', $id)->first();
    }

    public function findData($id)
    {
        return static::find($id);
    }

    public function storeData($input)
    {
        return self::create($input);
    }

    public function merchant()
    {
        return $this->belongsTo('App\Models\Merchant');
    }

    public function getApiData($input)
    {
        $payin = static::select(
            'merchant_payins.id',
            'merchant_payins.reference_id',
            'merchant_payins.merchant_reference_id',
            'merchant_payins.payer_name as ben_name',
            'merchant_payins.payer_ifsc as ben_ifsc',
            'merchant_payins.payer_bank_name as ben_bank_name',
            'merchant_payins.amount',
            'merchant_payins.created_at',
            'merchant_payins.orderinfo'
        )
        ->where('merchant_id', $input['merchant_id']);

        if (!empty($input['merchant_reference_id'])) {
            $payin = $payin->where('merchant_reference_id', $input['merchant_reference_id']);
        }

        if (!empty($input['reference_id'])) {
            $payin = $payin->where('reference_id', $input['reference_id']);
        }

        return $payin->orderBy('id', 'desc')->first();
    }

    public function charge()
    {
        return $this->hasOne(MerchantLedger::class, 'ref_id')->where('ref_type', 'PAYIN');
    }
}
