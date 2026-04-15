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

class ProcessRazorpayWebhook implements ShouldQueue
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
        $event = $this->webhook_request['event'] ?? null;

        // Ensure the 'payout' key exists before proceeding
        $entity = Arr::get($this->webhook_request, 'payload.payout.entity', null);
        if (!$entity) {
            Log::error('Missing "payout" key in webhook payload', $this->webhook_request);
            return null;
        }

        // Safely retrieve values
        $pout = Arr::get($this->webhook_request, 'payload.payout.entity.id', null);
        $fund_account_id = Arr::get($this->webhook_request, 'payload.payout.entity.fund_account_id', null);
        $utr = Arr::get($this->webhook_request, 'payload.payout.entity.utr', null);
        
        // Validate required fields
        if (!$pout || !$fund_account_id) {
            Log::error('Invalid webhook payload structure', $this->webhook_request);
            return null;
        }

        $trans_obj = MerchantPayouts::where('transaction_id', $pout)->where('merchant_transaction_id', $fund_account_id)->first();
        $is_ok = true;
        $call_webhook = true;
        switch ($event) {
            case 'payout.pending':
            case 'payout.queued':
                    // Handle payment processed event
                    $trans_obj->update(['status' => 'pending']);
                    // Log::info('Payment pending',$this->webhook_request);
                    break;
            case 'payout.initiated':
                // Handle payment processed event
                $trans_obj->update(['status' => 'processing']);
                // Log::info('Payment processing',$this->webhook_request);
                break;
            case 'payout.processed':
                // Handle payment processed event
                $trans_obj->update(['status' => 'success', 'utr' => $utr]);
                // Log::info('Payment success',$this->webhook_request);
                break;
            // case 'payout.updated':
            case 'payout.reversed':
                try {
                    DB::beginTransaction();
                    $trans_obj->update(['status' => 'reversed', 'utr' => $utr]);
                    if(!$trans_obj->return_status) {
                        // $trans = MerchantLedger::where('ref_id', $trans_obj->id)->where('ref_type', 'PAYOUT')->first();
                        Merchant::Wallet($trans_obj->merchant_id)->add($trans_obj->total_amount);
                        LedgerJob::dispatch('DEBIT', [
                            'merchant_id' => $trans_obj->merchant_id,
                            'amount' => $trans_obj->total_amount,
                            'purpose' => 'Fund Transfer Charge Return',
                            'ref_id' => $trans_obj->id,
                            'ref_type' => 'RETURN_ON_PAYOUT_FAILED'
                        ]);
                        // Merchant::Wallet($trans_obj->merchant_id)->debit($trans->total_amount, "Fund Transfer Charge Return", $trans->ref_id, 'RETURN_ON_PAYOUT_FAILED');
                        $trans_obj->update(['return_status' => 1]);
                    }                
                    DB::commit();
                } catch(Exception $e) {
                    DB::rollBack();
                    $is_ok = false;
                    Log::error('ProcessRazorpayWebhook::reversed error : '.$e->getMessage());
                }
                // Log::info('Payment reversed',$this->webhook_request);
                break;
            case 'payout.rejected':
            case 'payout.failed':
                // Handle payment failed event
                try {
                    
                    DB::beginTransaction();
                    $trans_obj->update(['status' => 'failed', 'utr' => $utr]);
                    if(!$trans_obj->return_status) {
                        // $trans = MerchantLedger::where('ref_id', $trans_obj->id)->where('ref_type', 'PAYOUT')->first();
                        // Merchant::Wallet($trans_obj->merchant_id)->debit($trans->total_amount, "Fund Transfer Charge Return", $trans->ref_id, 'RETURN_ON_PAYOUT_FAILED');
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
                // Log::info('Payment failed',$this->webhook_request);
                break;
            default:
                $call_webhook = false;
                Log::info('Unhandled event',$this->webhook_request);
        }

        // send callback to merchant, so hit the callbackurl
        if($is_ok && $call_webhook) {
            $processMerchantCallback = new ProcessMerchantCallback();
            return $processMerchantCallback->process_payout($trans_obj->merchant_reference_id);
        }
        return null;
    }
}
