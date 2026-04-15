<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\MerchantLedger;
use App\Models\MerchantPayouts;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as MaatExcel;
use App\Helpers\EncryptionHelper;
use Illuminate\Support\Facades\DB;
use App\Models\Merchant;

class Reports extends Controller
{
    public function earningOnPayouts(Request $request) {
        $merchant_where = EncryptionHelper::decrypt($request->get('merchant'));
        $min = $request->get('amount_from');
        $max = $request->get('amount_to');
        $from = $request->get('date_from');
        $to = $request->get('date_to');


        // $total_earning = MerchantLedger::whereNotNull('credit')->select(DB::raw("SUM(CASE WHEN ref_type = 'PAYOUT' THEN credit ELSE - credit END) as total_earned_amount"))->when($min, function ($query, $min) {
        //     return $query->where('amount', '>=', $min);
        // })->when($merchant_where, function ($query, $merchant_where) {
        //     return $query->where('merchant_id', $merchant_where);
        // })
        // ->when($max, function ($query, $max) {
        //     return $query->where('amount', '<=', $max);
        // })
        // ->when($from, function ($query, $from) {
        //     return $query->whereDate('created_at', '>=', $from);
        // })
        // ->when($to, function ($query, $to) {
        //     return $query->whereDate('created_at', '<=', $to);
        // })
        // ->first();
        
        $earning_on_payouts_query = MerchantLedger::whereNotNull('credit')
            ->when($min, function ($query, $min) {
                return $query->where('amount', '>=', $min);
            })
            ->when($merchant_where, function ($query, $merchant_where) {
                return $query->where('merchant_id', $merchant_where);
            })
            ->when($max, function ($query, $max) {
                return $query->where('amount', '<=', $max);
            })
            ->when($from, function ($query, $from) {
                return $query->whereDate('created_at', '>=', $from);
            })
            ->when($to, function ($query, $to) {
                return $query->whereDate('created_at', '<=', $to);
            });

        // Get total sum from the base query
        $total_earning = (clone $earning_on_payouts_query)->sum('credit');

        // Get paginated results from the base query
        $earning_on_payouts = $earning_on_payouts_query->orderBy('id', 'DESC')->paginate(10);

        $merchants = Merchant::get();
        return view('backend.reports.earning_on_payouts', compact('total_earning', 'earning_on_payouts', 'merchants'));
    }   
    public function gst(Request $request) {
        $merchant_where = EncryptionHelper::decrypt($request->get('merchant'));
        $from = $request->get('date_from');
        $to = $request->get('date_to');

        $total_gst = MerchantLedger::whereNotNull('gst')
        ->when($from, function ($query, $from) {
            return $query->whereDate('created_at', '>=', $from);
        })
        ->when($to, function ($query, $to) {
            return $query->whereDate('created_at', '<=', $to);
        })
        ->where('ref_type', 'PAYIN')
        ->where('return_status', 0)
        ->sum('gst');

        $gst_rows = MerchantLedger::whereNotNull('gst')
        ->where('ref_type', 'PAYIN')
        ->when($from, function ($query, $from) {
            return $query->whereDate('created_at', '>=', $from);
        })
        ->when($to, function ($query, $to) {
            return $query->whereDate('created_at', '<=', $to);
        })->where('return_status', 0)->orderBy('id', 'DESC')->paginate(10);
        $merchants = Merchant::get();
        return view('backend.reports.gst', compact('total_gst', 'gst_rows', 'merchants'));
    }
}