<?php

namespace App\Jobs;

use App\Helpers\PayoutChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use App\Models\MerchantPayouts;
use App\Models\MerchantLedger;
use App\Models\Merchant;
use App\Http\Controllers\Api\PayoutController;
use App\Services\ProcessMerchantCallback;
use App\Jobs\LedgerJob;

class PayoutHandler implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $payout_data;
    protected $trans_id;

    public function __construct($trans_id, array $payout_data)
    {
        $this->trans_id = $trans_id;
        $this->payout_data = $payout_data;
    }

    public function handle(): void
    {
        try {
            $response = PayoutChannel::payoutHandle($this->payout_data);
            $error = Arr::get($response, 'response.error', null);
            if ($error && !is_string($error)) {
                $error = json_encode($error);
            }
            $status = $error ? 'failed' : null;
            $merchantPayout = MerchantPayouts::find($this->trans_id);
            if (!$merchantPayout) {
                Log::error("Payout ID {$this->trans_id} not found.");
                return;
            }

            if (!$status) {
                $merchantPayout->update([
                    'merchant_transaction_id' => Arr::get($response, 'response.fund_account_id'),
                    'reference_id' => Arr::get($response, 'response.reference_id'),
                    'transaction_id' => Arr::get($response, 'response.transaction_id'),
                    'status' => PayoutController::findTransStatus(Arr::get($response, 'response.status', 'pending')),
                    'error' => $error
                ]);
            } else {
                $merchantPayout->update([
                    'merchant_transaction_id' => null,
                    'reference_id' => null,
                    'transaction_id' => null,
                    'status' => 'failed',
                    'error' => $error,
                ]);
                (new ProcessMerchantCallback())->process_payout($merchantPayout->merchant_reference_id);
            }
            if (in_array($status, ['failed', 'reversed']) && !$merchantPayout->return_status) {
                DB::beginTransaction();
                try {
                    $trans = MerchantLedger::where('ref_id', $this->trans_id)
                        ->where('ref_type', 'PAYOUT')
                        ->first();
                    Merchant::Wallet($merchantPayout->merchant_id)->add($trans->total_amount);
                    LedgerJob::dispatch('DEBIT', [
                        'merchant_id' => $merchantPayout->merchant_id,
                        'amount' => $trans->total_amount,
                        'purpose' => 'Fund Transfer Charge Return',
                        'ref_id' => $this->trans_id,
                        'ref_type' => 'RETURN_ON_PAYOUT_FAILED'
                    ]);

                    $merchantPayout->update(['return_status' => 1]);
                    DB::commit();
                } catch (\Exception $e) {
                    if (DB::transactionLevel() > 0) {
                        DB::rollBack();
                    }
                    Log::error("Payout Refund Failed: " . $e->getMessage());
                }
            }
        } catch (\Exception $e) {
            Log::error("Payout Job Failed: " . $e->getMessage());
        }
    }
}
