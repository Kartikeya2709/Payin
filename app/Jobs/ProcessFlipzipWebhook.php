<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\MerchantPayouts;
use Illuminate\Support\Facades\Http;
use App\Services\ProcessMerchantCallback;
use Exception;
use App\Models\Merchant;
use App\Models\MerchantLedger;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ProcessFlipzipWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $webhook_request;
    /**
     * Create a new job instance.
     */
    public function __construct($webhook_request)
    {
        //
        $this->webhook_request = $webhook_request;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $event = $this->webhook_request['event_type'] ?? null;

        // Ensure the 'payout' key exists before proceeding
        $trans_id = Arr::get($this->webhook_request, 'data.object.id', null);
        if (!$trans_id) {
            Log::error('Missing transaction id in webhook payload', $this->webhook_request);
            return null;
        }
        $utr = Arr::get($this->webhook_request, 'data.object.bank_reference_id', null); 
        $reference_id = Arr::get($this->webhook_request, 'data.object.bank_reference_id', null);
        $merchant_reference_id = Arr::get($this->webhook_request, 'data.object.merchant_order_id', null);
        
        $trans_obj = MerchantPayouts::where('transaction_id', $trans_id)->where('merchant_reference_id', $merchant_reference_id)->first();
        if (!$trans_obj) {
            Log::error('Transaction not found for webhook payload', $this->webhook_request);
            return null;
        }
        $is_ok = true;
        $call_webhook = true;
        switch ($event) {
            case 'payout.txn_succeeded':
                // Handle payment processed event
                $trans_obj->update(['status' => 'success', 'utr' => $utr]);
                Log::info('Flipzik Payment success',$this->webhook_request);
                break;
            case 'payout.txn_failed':
                // Handle payment failed event
                try {
                    
                    DB::beginTransaction();
                    $trans_obj->update(['status' => 'failed', 'utr' => $utr]);
                    if(!$trans_obj->return_status) {
                        Merchant::Wallet($trans_obj->merchant_id)->add($trans_obj->total_amount);
                        LedgerJob::dispatch('DEBIT', [
                            'merchant_id' => $trans_obj->merchant_id,
                            'amount' => $trans_obj->total_amount,
                            'purpose' => 'Fund Transfer Charge Return',
                            'ref_id' => $trans_obj->id,
                            'ref_type' => 'RETURN_ON_PAYOUT_FAILED'
                        ]);
                        $trans_obj->update(['return_status' => 1]);
                    }                        
                    DB::commit();
                } catch(Exception $e) {
                    DB::rollBack();
                    $is_ok = false;
                    Log::error('ProcessRazorpayWebhook::failed error : '.$e->getMessage());
                }
                Log::info('Flipzik Payment failed',$this->webhook_request);
                break;
            default:
                $call_webhook = false;
                Log::info('Flipzik Unhandled event',$this->webhook_request);
        }

        // send callback to merchant, so hit the callbackurl
        if($is_ok && $call_webhook) {
            $processMerchantCallback = new ProcessMerchantCallback();
            return $processMerchantCallback->process_payout($trans_obj->merchant_reference_id);
        }
        return null;
    }
}
