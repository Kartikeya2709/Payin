<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payin;
use App\Models\PayinCallback;
use App\Models\PayinGateway;
use App\Models\Merchant;
use App\Models\MerchantWebhook;
use App\Jobs\SendMerchantWebhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PayinController extends Controller
{
    /**
     * Initiate a new pay-in transaction
     */
    public function initiate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1',
            'merchant_id' => 'required|exists:merchants,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:15',
            'customer_email' => 'nullable|email',
            'merchant_ref_id' => 'nullable|string|max:255',
            'callback_url' => 'nullable|url',
            'redirect_url' => 'nullable|url'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            // Get active gateway
            $gateway = PayinGateway::getActiveGateway();
            if (!$gateway) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active payment gateway found'
                ], 503);
            }

            // Validate amount limits
            $amount = $request->amount;
            if ($amount < $gateway->min_amount || $amount > $gateway->max_amount) {
                return response()->json([
                    'success' => false,
                    'message' => "Amount must be between {$gateway->min_amount} and {$gateway->max_amount}"
                ], 400);
            }

            // Create payin record
            $payin = Payin::create([
                'merchant_id' => $request->merchant_id,
                'amount' => $amount,
                'currency' => 'INR',
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_email' => $request->customer_email,
                'merchant_ref_id' => $request->merchant_ref_id,
                'callback_url' => $request->callback_url,
                'redirect_url' => $request->redirect_url,
                'gateway_name' => $gateway->name,
                'status' => 'INITIAL'
            ]);

            // Call gateway API to create UPI order
            $response = $this->createUpiOrder($gateway, $payin);

            if ($response['success']) {
                $payin->update([
                    'order_id' => $response['order_id'],
                    'upi_link' => $response['upi_link'],
                    'gateway_response' => $response['raw_response']
                ]);

                return response()->json([
                    'success' => true,
                    'data' => [
                        'txn_id' => $payin->txn_id,
                        'order_id' => $payin->order_id,
                        'amount' => $payin->amount,
                        'upi_link' => $payin->upi_link,
                        'checkout_url' => route('payin.checkout', ['txn_id' => $payin->txn_id])
                    ]
                ]);
            } else {
                $payin->update(['status' => 'FAILURE']);
                return response()->json([
                    'success' => false,
                    'message' => $response['message']
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Payin initiation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Internal server error'
            ], 500);
        }
    }

    /**
     * Handle webhook from payment gateway
     */
    public function webhook(Request $request)
    {
        try {
            Log::info('Payin webhook received', $request->all());

            // Store raw callback data
            $callback = PayinCallback::create([
                'order_id' => $request->orderId ?? $request->order_id,
                'gateway_name' => 'Default Gateway', // You can determine this based on request
                'raw_data' => $request->all(),
                'status_code' => $request->status,
                'message' => $request->msg ?? $request->message,
                'amount' => $request->amount,
                'transaction_date' => $request->transactionDate ?? now(),
                'signature' => $request->signature ?? null,
                'verified' => true // Add signature verification logic here
            ]);

            // Find the payin record
            $payin = Payin::where('order_id', $callback->order_id)->first();
            if (!$payin) {
                Log::error('Payin not found for order_id: ' . $callback->order_id);
                return response()->json(['status' => 'error', 'message' => 'Order not found'], 404);
            }

            // Link callback to payin
            $callback->update(['payin_id' => $payin->id]);

            // Update payin status
            $status = $callback->status_code === '00' ? 'SUCCESS' : 'FAILURE';
            $updateData = [
                'status' => $status,
                'transaction_date' => $callback->transaction_date,
            ];

            if ($status === 'SUCCESS') {
                $updateData['payer_acc_no'] = $request->payerAccNo ?? null;
                $updateData['payer_name'] = $request->payerName ?? null;
                $updateData['utr'] = $request->utr ?? $request->bankRefNo ?? null;
                $updateData['bank_ref_no'] = $request->bankRefNo ?? null;
            }

            $payin->update($updateData);

            // Send webhook to merchant
            $this->sendMerchantWebhook($payin);

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error('Payin webhook processing failed: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }

    /**
     * Check payment status
     */
    public function checkStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 400);
        }

        try {
            $gateway = PayinGateway::getActiveGateway();
            if (!$gateway) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active gateway found'
                ], 503);
            }

            // Call gateway status API
            $response = Http::withHeaders([
                'x-client-id' => $gateway->client_id,
                'x-client-secret' => $gateway->client_secret,
                'Content-Type' => 'application/json'
            ])->post($gateway->api_endpoint . '/orderStatus', [
                'orderId' => $request->order_id
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // Update local record if exists
                $payin = Payin::where('order_id', $request->order_id)->first();
                if ($payin && isset($data['obj'])) {
                    $payin->update(['status' => $data['obj']]);
                }

                return response()->json([
                    'success' => true,
                    'status' => $data['obj'] ?? 'UNKNOWN',
                    'data' => $data
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to check status'
            ], 500);

        } catch (\Exception $e) {
            Log::error('Status check failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Internal server error'
            ], 500);
        }
    }

    /**
     * Create UPI order with gateway
     */
    private function createUpiOrder($gateway, $payin)
    {
        try {
            $response = Http::withHeaders([
                'x-client-id' => $gateway->client_id,
                'x-client-secret' => $gateway->client_secret,
                'Content-Type' => 'application/json'
            ])->post($gateway->api_endpoint . '/createUpiOrder', [
                'orderDetails' => [
                    'orderInfo' => "Payment for Order {$payin->txn_id}",
                    'currency' => 'INR',
                    'amount' => $payin->amount * 100 // Convert to paisa
                ],
                'customerDetails' => [
                    'name' => $payin->customer_name,
                    'phone' => $payin->customer_phone,
                    'email' => $payin->customer_email
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['statusCode'] == 200) {
                    return [
                        'success' => true,
                        'order_id' => $data['msg'],
                        'upi_link' => $data['obj'],
                        'raw_response' => $data
                    ];
                }
            }

            return [
                'success' => false,
                'message' => $response->json()['obj'] ?? 'Gateway error',
                'raw_response' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('UPI order creation failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to create UPI order'
            ];
        }
    }

    /**
     * Send webhook to merchant
     */
    private function sendMerchantWebhook($payin)
    {
        try {
            $merchant = $payin->merchant;
            $webhookUrl = $payin->callback_url ?? $merchant->merchantWebhooks()->where('event', 'payin')->first()?->url;

            if (!$webhookUrl) {
                Log::info('No webhook URL configured for merchant: ' . $merchant->id);
                return;
            }

            $webhookData = [
                'orderId' => $payin->order_id,
                'txnId' => $payin->txn_id,
                'status' => $payin->status === 'SUCCESS' ? 'success' : 'failure',
                'amount' => (string) $payin->amount,
                'utr' => $payin->utr,
                'payerName' => $payin->payer_name,
                'payerAccount' => $payin->payer_acc_no,
                'date' => $payin->transaction_date?->format('Y-m-d H:i:s'),
                'merchantRefId' => $payin->merchant_ref_id
            ];

            // Dispatch webhook job
            SendMerchantWebhook::dispatch($webhookUrl, $webhookData, $merchant->id, 'payin');

        } catch (\Exception $e) {
            Log::error('Failed to send merchant webhook: ' . $e->getMessage());
        }
    }
}
