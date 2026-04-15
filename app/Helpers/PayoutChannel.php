<?php

namespace App\Helpers;

use App\Http\Controllers\Backend\Merchant;
use App\Models\Merchant as MerchantModel;
use App\Models\MerchantPayouts;
use App\Models\MerchantsAssignedBank;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Arr;

class PayoutChannel
{
    protected $payout_partner;
    public static function payoutHandle($data)
    {
        $merchant_data = MerchantModel::find($data['merchant_id']);
        if ($merchant_data->payout_partner == 1) {
            return RazorPayXHelper::handle($data);
        } elseif ($merchant_data->payout_partner == 2) {
            return FlipzipHelper::handle($data);
        }
    }
    public static function getPayoutStatus($payout_partner, $merchant_reference_id) {
        if ($payout_partner == 1) {
            return RazorPayXHelper::CheckFundStatus($merchant_reference_id);
        } elseif ($payout_partner == 2) {
            return FlipzipHelper::CheckFundStatus($merchant_reference_id);
        }
    }
}
