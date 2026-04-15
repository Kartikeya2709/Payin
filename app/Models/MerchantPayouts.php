<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MerchantPayouts extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'merchant_payouts';


    protected $fillable = [
        'merchant_transaction_id',
        'merchant_id',
        'merchant_reference_id',
        'reference_id',
        'transaction_id',
        'utr',
        'vpa',
        'bank_name',
        'ifsc',
        'account_number',
        'bene_name',
        'bene_phone_number',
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
        'payout_partner',
        'return_status',
        'total_amount',
        'total_commission',
        'referral_commission',
        'gst_amount',
        'referral_id'
    ];

    public function getData($id)
    {
        return static::where('merchant_id', $id)
            ->first();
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
        $payout = static::select(
            'merchant_payouts.id',
            'merchant_payouts.reference_id',
            'merchant_payouts.merchant_reference_id',
            'merchant_payouts.bene_name as ben_name',
            'merchant_payouts.ifsc as ben_ifsc',
            'merchant_payouts.bene_phone_number as ben_phone_number',
            'merchant_payouts.bank_name as ben_bank_name',
            'merchant_payouts.amount',
            'merchant_payouts.created_at',
        )
            ->where('merchant_id', $input['merchant_id']);
        if ((isset($input['merchant_reference_id']) && !empty($input['merchant_reference_id']))) {
            $payout = $payout->where('merchant_reference_id', $input['merchant_reference_id']);
        }
        if ((isset($input['reference_id']) && !empty($input['reference_id']))) {
            $payout = $payout->where('reference_id', $input['reference_id']);
        }
        $payout = $payout->orderBy('id', 'desc')
            ->first();

        return $payout;
    }
    public function charge()
    {
        return $this->hasOne(MerchantLedger::class, 'ref_id')->where('ref_type', 'PAYOUT');
    }
}
