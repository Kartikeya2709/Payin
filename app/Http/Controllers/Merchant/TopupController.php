<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Topup;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use stdClass;
use App\Events\Topup as TopupEvent;
class TopupController extends Controller
{
    public function topup_request_list(Request $request) {
        $merchnat = Auth::guard('merchant')->user();
        if($request->has('search_key')) {
            $searchTerm = $request->get('search_key');
            $fundsRequests = Topup::where('merchant_id', $merchnat->id)->where(function ($query) use ($searchTerm) {
                $query->where('bank', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('payment_mode', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('bank_account', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('amount', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('utr', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('status', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('created_at', 'LIKE', "%{$searchTerm}%");
            })
            ->orWhereHas('Merchant', function ($query) use ($searchTerm) {
                $query->where('name', 'LIKE', "%{$searchTerm}%");
            })
            ->orderBy('id', 'DESC')
            ->paginate(10);
        } else {
            $fundsRequests = Topup::where('merchant_id', $merchnat->id)
            ->orderBy('id', 'DESC')
            ->paginate(10);
        }
        $banks = Bank::get();
        $payment_modes = ['Net Banking', 'UPI', 'NEFT', 'RTGS', 'IMPS', 'Mobile Wallets', 'Aadhaar Enabled Payment System (AePS)', 'QR Code Payments', 'BBPS (Bharat Bill Payment System)', 'Cheques and Demand Drafts', 'Cash'];
        return view('merchant.topup_request_list', compact('fundsRequests', 'banks', 'payment_modes'));
    }
    public function topup_request_add(Request $request) {
        $validator = Validator::make($request->all(), [
            'bank' => 'required|string|max:255',
            'bank_account' => 'required|string|max:255',
            'ifsc' => 'required|string|max:255',
            // 'ifsc' => 'required|string|regex:/^[A-Za-z]{4}[a-zA-Z0-9]{7}$/',
            'payment_mode' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'utr' => 'required|string|max:255|unique:topup_request', // Ensure unique UTR
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(",",$validator->errors()->all())
            ])->withInput();
        }
        try {
            // $filePath = $request->file('file_upload')->store('merchant/topup_request', 'public');
            $topup = new Topup();
            $topup->merchant_id = Auth::guard('merchant')->user()->id;
            $topup->bank = $request->get('bank');
            $topup->payment_mode = $request->get('payment_mode');
            $topup->bank_account = $request->get('bank_account');
            $topup->amount = $request->get('amount');
            $topup->ifsc = $request->get('ifsc');
            $topup->utr = $request->get('utr');
            // $topup->file_upload = $filePath;
            $topup->save();

            $topup_e_data = new stdClass();
            $topup_e_data->id = $topup->id;
            $topup_e_data->user_id = $topup->merchant_id;
            $topup_e_data->amount = $request->get('amount');
            $topup_e_data->reference_id = $request->get('utr');
            event(new TopupEvent($topup_e_data));

            return back()->with('success', "Topup request added successfully");
        } catch(\Exception $e) {
            return back()->with('success', $e->getMessage());
        } 
    }
}