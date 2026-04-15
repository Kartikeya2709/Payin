<?php

namespace App\Services;

use App\Models\MerchantPayouts;
use App\Models\MerchantPayoutWebhook;
use App\Models\PayoutWebhookDelivery;
use Illuminate\Support\Facades\Http;
use App\Models\MerchantWebhook;
use App\Models\Transaction;
use App\Models\TransactionPgCallback;
use App\Models\WebhookDelivery;
use Illuminate\Support\Facades\Log;
use App\Helpers\EncryptionHelper;
use Illuminate\Support\Str;
use App\Models\MerchantApiKey;
use Carbon\Carbon;

class ProcessMerchantCallback
{

    public function __construct() {
    }

	public function process($data, $event)
	{
		$refId = $data['refid'] ?? null;
		$transaction = Transaction::where('ref_id', $refId)->first();

		if (empty($transaction)) {
				Log::error('Transaction not found for refId: ' . $refId);
				return response()->json(['message' => 'Transaction not found', 'status' => false]);
		}

		TransactionPgCallback::create([
				'transaction_id' => $transaction->id,
				'txnId' => $data['txnid'],
				'event' => $event,
				'upiRefId' => $data['upiRefId'],
				'amount' => $data['amount'],
				'remarks' => $data['remarks'],
				'status' => $data['status'],
				'utr' => $data['utr'],
				'response_body' => json_encode($data)
		]);

		if($data['upiRefId']) {
				$transaction->upi_ref_id = $data['upiRefId'];
				$transaction->save();
		}

		$merchant = $transaction->merchant;

		$merchantApiKey = $merchant->activeApiKey;

		if (empty($merchantApiKey)) {
				Log::error('Merchant API key not found for merchant: ' . $merchant->id);
				return ['message' => 'Merchant API key not found', 'status' => false];
		}
		$secretKey = $merchantApiKey->secret_key;

		$data = [
				'event' => 'Payninja-UPI-Collect-DynamicQR',
				'data' => [
						'refId' => $transaction->merchant_ref_id,
						'upiRefId' => $transaction->upi_ref_id,
						'amount' => $transaction->amount,
						'status' => $data['status'],
				]
		];

		// sha 512 hash signature
		$hash = hash_hmac('sha512', json_encode($data), $secretKey);

		$callbackData = [
				'data' => [
						'data' => $data,
						'signature' => $hash,
				],
				'status' => true,
				'message' => 'Callback processed successfully'
		];

		// send callback to merchant, so hit the callbackurl
		$merchantWebhook = MerchantWebhook::where('merchant_id', $merchant->id)
				->where('event_type', 'Payninja-UPI-Collect-DynamicQR')->where('status', 1)->first();

		if (empty($merchantWebhook)) {
				Log::error('Merchant callback url not found for merchant: ' . $merchant->id);
				return ['message' => 'Merchant callback url not found', 'status' => false];
		}

		$callbackUrl = $merchantWebhook->webhook_url;

		$response = Http::withHeaders([
				'content-type' => 'application/json',
				'cache-control' => 'no-cache',
		])->send('POST', $callbackUrl, [
				'json' => $callbackData
		]);
		

		$response_body = null;

		if($response->successful()) {
			$response_body = json_encode($response->json());
		}

		// store the request and response
		WebhookDelivery::create([
				'merchant_webhook_id' => $merchantWebhook->id,
				'payload' => json_encode($callbackData),
				'response_body' => $response_body ?? null,
				'status_code' => $response->status() ?? null,
				'status' => $response->successful() ? 'success' : 'failed',
				'error_message' => $response->json('error') ?? null,
				'attempt_count' => 1
		]);
	}
	public function process_payout($merchant_reference_id) {
		try {
			$transaction = MerchantPayouts::where('merchant_reference_id', $merchant_reference_id)->first();
			if (empty($transaction)) {
					Log::error('Transaction not found for refId: ' . $merchant_reference_id);
					return response()->json(['message' => 'Transaction not found', 'status' => false]);
			}
			$merchantWebhook = MerchantPayoutWebhook::where('merchant_id', $transaction->merchant_id)->where('status', 1)->first();

			if (!$merchantWebhook || !$merchantWebhook->webhook_url) {
			    Log::error('Merchant callback url not found for merchant: ' . $transaction->merchant_id);
				return response()->json(['message' => 'Merchant callback url not found', 'status' => false]);
			}

			$callbackUrl = $merchantWebhook->webhook_url;
			$secret_key = $merchantWebhook->secret_key ?? '';
			$data = [
					'merchant_reference_id' => $transaction->merchant_reference_id,
					'utr' => $transaction->utr,
					'amount' => $transaction->amount,
					'status' => $transaction->status
			];
			$iv = Str::random(16);
			// sha 512 hash signature
			$encdata = EncryptionHelper::encrypt_decrypt('encrypt', json_encode($data), $secret_key, $iv);
			$callbackData = [
				'data' => $encdata,
				'iv' => $iv
			];
			$response = Http::withHeaders([
					'content-type' => 'application/json',
					'cache-control' => 'no-cache',
			])->send('POST', $callbackUrl, [
					'json' => $callbackData
			]);
			if($response->successful()) {
				$response_body = json_encode($response->json());
			}
			$total_retry_count = $merchantWebhook->retry_count;
            $time_gap = (int)(24 / $total_retry_count);
			// store the request and response
			PayoutWebhookDelivery::create([
					'merchant_webhook_id' => $merchantWebhook->id,
					'payload' => json_encode($callbackData),
					'response_body' => $response_body ?? null,
					'status_code' => $response->status() ?? null,
					'status' => ($response->successful() ? 'success' : 'failed'),
					'error_message' => $response->json('error') ?? null,
					'attempt_count' => 1,
					'next_attempt_after' => Carbon::now()->addHours($time_gap)
			]);
		} catch(\Exception $e) {
			Log::error('Error occured at ProcessMerchantCallback::process_payout: ' . $e->getMessage());
		}
	} 
}