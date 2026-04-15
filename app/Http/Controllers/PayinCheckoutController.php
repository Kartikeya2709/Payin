<?php

namespace App\Http\Controllers;

use App\Models\Payin;
use App\Models\MerchantCustomPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PayinCheckoutController extends Controller
{
    /**
     * Display checkout page
     */
    public function checkout($txn_id)
    {
        $payin = Payin::where('txn_id', $txn_id)->with('merchant')->first();
        
        if (!$payin) {
            abort(404, 'Transaction not found');
        }

        if ($payin->status === 'SUCCESS') {
            return $this->showSuccess($payin);
        }

        if ($payin->status === 'FAILURE') {
            return $this->showFailure($payin);
        }

        // Get merchant custom page settings
        $customPage = MerchantCustomPage::where('merchant_id', $payin->merchant_id)->first();
        
        return view('payin.checkout', compact('payin', 'customPage'));
    }

    /**
     * Check payment status via AJAX
     */
    public function checkStatus($txn_id)
    {
        $payin = Payin::where('txn_id', $txn_id)->first();
        
        if (!$payin) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        return response()->json([
            'status' => $payin->status,
            'amount' => $payin->amount,
            'transaction_date' => $payin->transaction_date?->format('Y-m-d H:i:s'),
            'utr' => $payin->utr
        ]);
    }

    /**
     * Show success page
     */
    public function showSuccess(Payin $payin)
    {
        $customPage = MerchantCustomPage::where('merchant_id', $payin->merchant_id)->first();
        return view('payin.success', compact('payin', 'customPage'));
    }

    /**
     * Show failure page
     */
    public function showFailure(Payin $payin)
    {
        $customPage = MerchantCustomPage::where('merchant_id', $payin->merchant_id)->first();
        return view('payin.failure', compact('payin', 'customPage'));
    }

    /**
     * Handle redirect after payment
     */
    public function handleRedirect(Request $request, $txn_id)
    {
        $payin = Payin::where('txn_id', $txn_id)->first();
        
        if (!$payin) {
            abort(404, 'Transaction not found');
        }

        // Log the redirect for debugging
        Log::info('Payment redirect received', [
            'txn_id' => $txn_id,
            'status' => $payin->status,
            'request_data' => $request->all()
        ]);

        // Redirect based on status and custom URLs
        $customPage = MerchantCustomPage::where('merchant_id', $payin->merchant_id)->first();
        
        if ($payin->status === 'SUCCESS' && $customPage && $customPage->success_url) {
            return redirect($customPage->success_url . '?txn_id=' . $txn_id);
        }
        
        if ($payin->status === 'FAILURE' && $customPage && $customPage->failure_url) {
            return redirect($customPage->failure_url . '?txn_id=' . $txn_id);
        }

        // Default redirect to checkout page
        return redirect()->route('payin.checkout', ['txn_id' => $txn_id]);
    }
}
