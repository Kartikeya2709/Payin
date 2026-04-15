<?php

namespace App\Http\Controllers\Referral;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\MerchantPayouts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\MerchantVpa;
use App\Models\Referral;
use App\Models\StaticQrTransactions;
use App\Models\StaticQr;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Hash;
use App\Helpers\EncryptionHelper;

class ReferralController extends Controller
{
    public $referral_mobile;
    public function merchant(Request $request)
    {
        if ($request->has('search_key')) {
            $merchants = Merchant::where('referral_id', Auth::guard('referral')->user()->id)
            ->where(function ($query) use ($request) {
                return $query->orWhere('phone', 'LIKE', '%' . $request->get('search_key') . '%')
                    ->orWhere('name', 'LIKE', '%' . $request->get('search_key') . '%')
                    ->orWhere('email', 'LIKE', '%' . $request->get('search_key') . '%');
                })
                ->orderBy('id', 'DESC')
                ->paginate(10);
        } else {
            $merchants = Merchant::where('referral_id', Auth::guard('referral')->user()->id)
            ->orderBy('id', 'DESC')
            ->paginate(10);
        }
        return view('referral.merchant.list', compact('merchants'));
    }
    public function payput_transactions(Request $request)
    {
        // $referralId = Auth::guard('referral')->user()->id;
        // if ($request->has('search_key')) {
        //     $payout_transactions = MerchantPayouts::where('referral_id', $referralId)
        //     ->where(function ($query) use ($request) {
        //         return $query->orWhere('merchant_reference_id', 'LIKE', '%' . $request->get('search_key') . '%')
        //             ->orWhere('utr', 'LIKE', '%' . $request->get('search_key') . '%')
        //             ->orWhere('amount', 'LIKE', '%' . $request->get('search_key') . '%');
        //         })
        //     ->orderBy('id', 'DESC')
        //     ->paginate(10);
        // } else {
        //     $payout_transactions = MerchantPayouts::where('referral_id', $referralId)
        //     ->orderBy('id', 'DESC')
        //     ->paginate(10);
        // }
        $referralId = Auth::guard('referral')->user()->id;
        $merchant_where = EncryptionHelper::decrypt($request->get('merchant'));
        $search_key = $request->get('search_key');
        $reference_id = $request->get('reference_id');
        $utr = $request->get('utr');
        $mode = $request->get('mode');
        $status = $request->get('status');
        $beneficiary = $request->get('beneficiary');
        $beneficiary_phone = $request->get('beneficiary_phone');
        $min = $request->get('amount_from');
        $max = $request->get('amount_to');
        $from = $request->get('date_from');
        $to = $request->get('date_to');
        $payout_transactions = MerchantPayouts::with('merchant')->where('referral_id', $referralId)->when($search_key, function ($query, $search_key) {
            return $query->where(function ($query) use ($search_key) {
                return  $query->orWhere('merchant_reference_id', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('merchant_transaction_id', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('amount', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('bene_name', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('account_number', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('mode', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('bene_phone_number', 'LIKE', '%' . $search_key . '%');
            });
        })->when($merchant_where, function ($query, $merchant_where) {
            return $query->where('merchant_id', $merchant_where);
        })->when($reference_id, function ($query, $reference_id) {
            return $query->where('merchant_reference_id', $reference_id);
        })->when($utr, function ($query, $utr) {
            return $query->where('utr', $utr);
        })->when($mode, function ($query, $mode) {
            return $query->where('mode', $mode);
        })->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })
            ->when($beneficiary, function ($query, $beneficiary) {
                return $query->where('bene_name', $beneficiary);
            })
            ->when($beneficiary_phone, function ($query, $beneficiary_phone) {
                return $query->where('bene_phone_number', $beneficiary_phone);
            })
            ->when($min, function ($query, $min) {
                return $query->where('amount', '>=', $min);
            })
            ->when($max, function ($query, $max) {
                return $query->where('amount', '<=', $max);
            })
            ->when($from, function ($query, $from) {
                return $query->whereDate('created_at', '>=', $from);
            })
            ->when($to, function ($query, $to) {
                return $query->whereDate('created_at', '<=', $to);
            })->orderBy('id', 'DESC')
            ->paginate(10);
        $merchants = Merchant::where('referral_id', $referralId)->get();
        return view('referral.merchant.payout_transactions', compact('payout_transactions','merchants'));
    }
    public function profile() {
        $tab =  session()->get('tab') ? session()->get('tab') : 'tab1';
        $profile_details = Referral::find(Auth::guard('referral')->user()->id);
        return view('referral.profile', compact('tab', 'profile_details'));
    }
    public function update_personal_info(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|integer|min_digits:10',
            'email' => 'required|email'
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(",", $validator->errors()->all())
            ])->withInput();
        }
        try {
            $user = Referral::find(Auth::guard('referral')->user()->id);
            $user->name = $request->get('name');
            $user->mobile = $request->get('phone');
            $user->email = $request->get('email');
            $user->save();
            return redirect()->to('referral/profile')->with('success', "Personal Infomation updated successfully")->with('tab', 'tab1');
        } catch (\Exception $e) {
            return redirect()->to('referral/profile')->with('error', "Failed to update Personal Infomation")->with('tab', 'tab1');
        }
    }
    public function password_reset(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8|confirmed', // Laravel automatically checks confirmPassword
            'confirmation' => 'required'
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(",", $validator->errors()->all())
            ])->withInput();
        }
        try {
            $user = Referral::find(Auth::guard('referral')->user()->id);
            $user->password =  Hash::make($request->get('password'));
            $user->save();
            return redirect()->to('referral/profile')->with('success', "Password changed successfully successfully. Please use this password for next login")->with('tab', 'tab1');
        } catch (\Exception $e) {
            return redirect()->to('referral/profile')->with('error', "Failed to change Password, Please try again or contact to admin")->with('tab', 'tab1');
        }
    }
}
