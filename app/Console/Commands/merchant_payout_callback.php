<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PayoutWebhookDelivery;
use App\Models\MerchantPayoutWebhook;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
class merchant_payout_callback extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'webhook:merchant_payout_callback';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $transactions = PayoutWebhookDelivery::whereNot('status', 'success')->where('in_queue', 0)->whereDate('created_at', '>=', Carbon::now()->subDay())->where(function($query) {
                return $query->where('next_attempt_after', '<=', Carbon::now())->orWhereNull('next_attempt_after');
            })->get();
            foreach($transactions as $transaction) {
                $transaction->update(['in_queue' => 1]);
                $merchantWebhook = MerchantPayoutWebhook::find($transaction->merchant_webhook_id);
                if($transaction->attempt_count > $merchantWebhook->retry_count) {
                    continue;
                }
                $total_retry_count = $merchantWebhook->retry_count;
                $time_gap = (int)(24 / $total_retry_count);
                $callbackUrl = $merchantWebhook->webhook_url;

                $response = Http::withHeaders([
                    'content-type' => 'application/json',
                    'cache-control' => 'no-cache',
                ])->send('POST', $callbackUrl, [
                        'json' => $transaction->payload
                ]);

                $response_body = null;

                if($response->successful()) {
                    $response_body = json_encode($response->json());
                }

                // store the request and response
                $transaction->update([
                        'response_body' => $response_body ?? null,
                        'status_code' => $response->status() ?? null,
                        'status' => ($response->successful() ? 'success' : 'failed'),
                        'error_message' => $response->json('error') ?? null,
                        'in_queue' => 0,
                        'attempt_count' => $transaction->attempt_count + 1,
                        'next_attempt_after' => Carbon::now()->addHours($time_gap)
                ]);
            }
        } catch(Exception $e) {
            Log::error("merchant_payout_callback::handle", $e->getMessage());
        }
        
    }
}
