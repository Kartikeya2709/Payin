<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\CompanyType;
use App\Models\District;
use App\Models\Document;
use App\Models\Topup;
use App\Models\MerchantLedger;
use App\Models\MerchantsAssignedBank;
use Illuminate\Http\Request;
use App\Models\Merchant as MerchantModel;
use App\Models\MerchantApiKey;
use App\Models\MerchantBusinessDetail;
use App\Models\MerchantBankDetail;
use App\Models\MerchantDocument;
use App\Models\MerchantIp;
use App\Models\MerchantPackage;
use App\Models\Package;
use App\Models\State;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Exception;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use App\Helpers\Emails;
use Illuminate\Contracts\Session\Session;
use App\Helpers\EncryptionHelper;
use App\Models\MerchantPayouts;
use App\Models\MerchantPayoutWebhook;
use App\Models\Order;
use App\Models\Wallet;
use Illuminate\Validation\Rule;

class PayoutController extends Controller
{
    public function getTrans(Request $request)
    {
        $orders = Order::with(['merchant', 'payinTransactions'])->orderBy('created_at', 'desc')->limit(100)->get();
        $merchant_id = Auth::guard('merchant')->user()->id;
        $search_key = $request->get('search_key');
        $transaction_id = $request->get('transaction_id');
        $merchant_reference_id = $request->get('reference_id');
        $reference_id = $request->get('reference_id');
        $utr = $request->get('utr');
        $mode = $request->get('mode');
        $status = $request->get('status');
        $payer_name = $request->get('payer_name');
        $payer_account = $request->get('payer_account');
        $min = $request->get('amount_from');
        $max = $request->get('amount_to');
        $from = $request->get('date_from');
        $to = $request->get('date_to');
        $Ledger=MerchantLedger::where('merchant_id', $merchant_id)->get();

        
        $merchants_Trans = \App\Models\MerchantPayin::where('merchant_id', $merchant_id)
            ->when($search_key, function ($query, $search_key) {
                return $query->where(function ($query) use ($search_key) {
                    return $query->orWhere('merchant_reference_id', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('merchant_transaction_id', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('amount', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('payer_name', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('payer_account_number', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('mode', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('payer_vpa', 'LIKE', '%' . $search_key . '%');
                });
            })
            ->when($reference_id, function ($query, $reference_id) {
                return $query->where('merchant_reference_id', $reference_id);
            })
            ->when($utr, function ($query, $utr) {
                return $query->where('utr', $utr);
            })
            ->when($mode, function ($query, $mode) {
                return $query->where('mode', $mode);
            })
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($payer_name, function ($query, $payer_name) {
                return $query->where('payer_name', 'LIKE', '%' . $payer_name . '%');
            })
            ->when($payer_account, function ($query, $payer_account) {
                return $query->where('payer_account_number', 'LIKE', '%' . $payer_account . '%');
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
            })
            ->orderBy('id', 'DESC')
            ->paginate(10);

            // After the merchants_Trans query and before the return statement

// Get ledger entries and key them by ref_id
$ledgerEntries = MerchantLedger::select('merchant_ledgers.credit', 'merchant_ledgers.ref_id')
->join('merchant_payins', 'merchant_ledgers.ref_id', '=', 'merchant_payins.id')
->where('merchant_ledgers.merchant_id', $merchant_id)
->where('merchant_ledgers.ref_type', 'PAYIN')
->get()
->keyBy('ref_id');

// Add creditAmount to each transaction
$merchants_Trans->getCollection()->transform(function($transaction) use ($ledgerEntries) {
$transaction->creditAmount = $ledgerEntries->get($transaction->id)?->credit ?? 0;
return $transaction;
});

// For debugging
\Log::info('Ledger Entries Sample:', $ledgerEntries->take(2)->toArray());
\Log::info('First Transaction:', $merchants_Trans->first()?->toArray() ?? []);

return view('merchant/transaction/payout_list', compact('merchants_Trans', 'orders'));
            
        // return view('merchant/transaction/payout_list', compact('merchants_Trans','orders'));
    }
}
