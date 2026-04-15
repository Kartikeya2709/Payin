<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\PayinTransaction;
use App\Models\Settlement;
use App\Models\CallbackLog;
use App\Models\MerchantPayin;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Exception;
use App\Helpers\EncryptionHelper;
use App\Models\MerchantPayinWebhook;

class PayinCallbackController extends Controller
{
    public function handleCallback(Request $request)
    {
        $ip = $request->ip();
        $userAgent = $request->userAgent();
        try {
            $ip = $this->getClientIp($request);
            $userAgent = $request->userAgent();
            $data = $request->all();
            
            // Log the raw request data with IP and user agent
            Log::info('Initial Callback Request:', [
                'ip' => $ip,
                'x_forwarded_for' => $request->header('x-forwarded-for'),
                'user_agent' => $userAgent,
                'data' => $this->sanitizeCallbackData($data)
            ]);
            
            // Validate callback structure
            if (!isset($data['callbackType'])) {
                Log::warning('Callback missing callbackType', ['ip' => $request->ip()]);
                return response()->json(['error' => 'Missing callbackType'], 400);
            }

            // Optional: Verify webhook signature if ArthPay provides one
            // $this->verifyWebhookSignature($request);

            switch ($data['callbackType']) {
                case 'TRANSACTION':
                    return $this->handleTransactionCallback($data);
                case 'SETTLEMENT':
                    return $this->handleSettlementCallback($data);
                default:
                    Log::warning('Unknown callback type received', [
                        'callbackType' => $data['callbackType'],
                        'ip' => $request->ip()
                    ]);
                    // return response()->json(['error' => 'Unknown callbackType'], 400);
            return $this->handle($request);
                }

        } catch (Exception $e) {
            Log::error('Callback processing failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'ip' => $request->ip()
            ]);
            return response()->json(['error' => 'Callback processing failed'], 500);
        }
    }

    protected function getClientIp(Request $request)
    {
        $ip = $request->header('x-forwarded-for');
        if (!empty($ip)) {
            $ips = explode(',', $ip);
            return trim($ips[0]); // Get the original client IP
        }
        return $request->ip();
    }

    public function handle(Request $request)
    {
        $ip = $this->getClientIp($request);
        $userAgent = $request->userAgent();

        
        
        // Log the raw request data with IP and user agent
        Log::info('Raw Callback Request:', [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'headers' => $request->headers->all(),
            'ip' => $ip,
            'x_forwarded_for' => $request->header('x-forwarded-for'),
            'user_agent' => $userAgent
        ]);

        $txnData = $request->query('txnData');

        if (!$txnData) {
            Log::error('Missing txnData in callback', [
                'request' => $request->all(),
                'query' => $request->query->all()
            ]);
            return response()->json(['error' => 'Missing txnData parameter'], 400);
        }
        // $redirection = 'https://example.com/callback?txnData=' . urlencode($txnData);

        // Decode Base64
        $decoded = base64_decode($txnData);
        $data = json_decode($decoded, true);

        if (!$data) {
            Log::error('Invalid JSON in txnData', ['txnData' => $txnData]);
            return response()->json(['error' => 'Invalid JSON in txnData'], 400);
        }

        Log::info('Payment Webhook Data:', $data);

        try {
            DB::beginTransaction();

            $orderId = $data['orderId'] ?? null;
            $status = $data['status'] ?? null;
            $amount = $data['amount'] ?? 0;
            $paymentMode = $data['paymentMode'] ?? null;
            $transactionId = $data['transactionId'] ?? null;
            $merchantOrderId = $data['merchantOrderId'] ?? null;
        

            // Find the order
            $order = Order::where('order_info', $orderId)->first();
            
            if (!$order) {
                throw new \Exception("Order not found: {$orderId}");
            }

            // Update order status based on payment status
            $orderStatus = 'pending'; // default
            $paymentStatus = 'pending'; // default

            switch ($status) {
                case '00': // Success
                    $orderStatus = 'SUCCESS';
                    $paymentStatus = 'SUCCESS';
                    $successMessage = $data['msg'] ?? 'Payment successful';
                    Log::info("Payment successful for order: {$orderId}", $data);
                    break;

                case '02': // Cancelled
                    $orderStatus = 'CANCELLED';
                    $paymentStatus = 'CANCELLED';
                    $failureMessage = $data['msg'] ?? 'Payment cancelled';
                    Log::info("Payment cancelled for order: {$orderId}", $data);
                    break;

                case '04': // Failed
                    $orderStatus = 'FAILED';
                    $paymentStatus = 'FAILED';
                    $failureMessage = $data['msg'] ?? 'Payment failed';
                    Log::info("Payment failed for order: {$orderId}", $data);
                    break;

                default:
                    Log::warning("Unknown status code: {$status} for order: {$orderId}", $data);
                    throw new \Exception("Unknown status code: {$status}");
            }

            // Update order
            $order->update([
                'status' => $orderStatus,
                'order_details' => $data,
                // 'payment_status' => $paymentStatus,
                // 'payment_mode' => $paymentMode,
                // 'transaction_id' => $transactionId,
                // 'arthpay_order_id' => $arthpayOrderId,
                'response_message' => $successMessage ?? ($failureMessage ?? null),
                'updated_at' => now()
            ]);

            // Update or create merchant payin record
            $merchantPayin = MerchantPayin::updateOrCreate(
                ['orderinfo' => $orderId],
                [
                    'merchant_id' => $order->merchant_id,
                    'amount' => $amount , // Convert to rupees if amount is in paise
                    'status' => $paymentStatus,
                    'apicode' => 101,
                    'payin_partner' => 'Arthpay',
                    'mode' => $paymentMode,
                    'transaction_id' => $transactionId,
                    'merchant_order_id' => $merchantOrderId,
                    'response_body' => json_encode($data),
                    // 'callback_received_at' => now(),
                    'updated_at' => now()
                ]
            );


            DB::commit();
            
            // return response()->json([
            //     'status' => 'success',
            //     'message' => 'Payment status updated successfully'
            // ]);

            // $redirection = $order->redirection_url . '?status=' . strtolower($orderStatus) . '&message=' . urlencode($successMessage ?? ($failureMessage ?? ''));

           
            $redirectionurl=MerchantPayinWebhook::where('merchant_id',$order->merchant_id)->first();
             Log::info('Redirecting to:', ['url' => $redirectionurl->website_url]);
            return redirect()->away($redirectionurl->website_url);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing payment callback: ' . $e->getMessage(), [
                'exception' => $e,
                'data' => $data
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to process payment callback',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    private function handleTransactionCallback(array $data, Request $request = null)
    {
        $ip = $request ? $request->ip() : null;
        
        Log::info('ArthPay Transaction Callback Received:', [
            'ip' => $ip,
            'data' => $data
        ]);
        
        try {
            // Required fields validation
            $arthpayOrderId = $data['orderId'] ?? null;
            $statusCode = $data['status'] ?? null;

            if (!$arthpayOrderId || !$statusCode) {
                Log::warning('Transaction callback missing required fields', [
                    'orderId' => $arthpayOrderId,
                    'status' => $statusCode
                ]);
                return response()->json(['error' => 'Missing required transaction fields'], 400);
            }

            // Check for duplicate callback processing
            $existingTransaction = PayinTransaction::where('arthpay_order_id', $arthpayOrderId)
                ->where('status_code', $statusCode)
                ->first();

            if ($existingTransaction) {
                Log::info('Duplicate transaction callback ignored', [
                    'arthpayOrderId' => $arthpayOrderId,
                    'status' => $statusCode
                ]);
                return response()->json(['status' => 'Already processed'], 200);
            }

            // Find local order by arthpay_order_id
            $order = Order::where('arthpay_order_id', $arthpayOrderId)->first();

            if (!$order) {
                // Fallback to check order_info for backward compatibility
                $order = Order::where('order_info', $arthpayOrderId)->first();
                
                if (!$order) {
                    Log::warning("Order not found for ArthPay Order ID", [
                        'arthpayOrderId' => $arthpayOrderId,
                        'search_columns' => ['arthpay_order_id', 'order_info']
                    ]);
                    return response()->json(['error' => 'Order not found'], 404);
                }
                
                // Update the order with arthpay_order_id for future reference
                $order->update(['arthpay_order_id' => $arthpayOrderId]);
            }

            // Database transaction for consistency
            DB::beginTransaction();

            try {
                // Insert or update transaction
                $transaction = PayinTransaction::updateOrCreate(
                    ['arthpay_order_id' => $arthpayOrderId],
                    [
                        'order_id' => $order->id,
                        'status_code' => $statusCode,
                        'status_msg' => $data['msg'] ?? '',
                        'payment_mode' => $data['paymentMode'] ?? '',
                        'amount' => $data['amount'] ?? 0,
                        'convenience_fee' => $data['convenienceFee'] ?? null,
                        'utr' => $data['utr'] ?? null,
                        'rrn' => $data['rrn'] ?? null,
                        'vpa' => $data['vpa'] ?? null,
                        'customer_name' => $data['customerName'] ?? null,
                        'transaction_date' => $data['transactionDate'] ?? now(),
                        'payer_acc_no' => $data['payerAccNo'] ?? null,
                        'payer_acc_type' => $data['payerAccType'] ?? null,
                        'payer_ifsc' => $data['payerIfsc'] ?? null,
                        // 'callback_received_at' => now(),
                    ]
                );

                // Create or update merchant payin record
                $merchantPayinData = [
                   
                    'merchant_reference_id' => $order->merchant_reference_id ?? $arthpayOrderId,
                    'reference_id' => $data['rrn'] ?? $arthpayOrderId,
                    'transaction_id' => $data['transactionId'] ?? null,
                    'utr' => $data['utr'] ?? null,
                    'payer_vpa' => $data['vpa'] ?? null,
                    'payer_name' => $data['customerName'] ?? null,
                    'payer_bank_name' => $data['payerBankName'] ?? null,
                    'payer_ifsc' => $data['payerIfsc'] ?? null,
                    'payer_account_number' => $data['payerAccNo'] ?? null,
                    'mode' => $data['paymentMode'] ?? null,
                    'amount' => $data['amount'] ?? 0,
                    'status' => $data['msg'] ?? 'Transaction processed',
                    'apicode' => $data['apiCode'] ?? null,
                    'ip' => request()->ip(),
                    'request_body' => json_encode($data),
                    'response_body' => json_encode($data['response'] ?? []),
                    'narration' => $data['msg'] ?? 'Transaction processed',
                    'error' => $data['error'] ?? null,
                    'payin_partner' => 'ArthPay',
                    'total_amount' => $data['amount'] ?? 0,
                    'transaction_date' => $data['transactionDate'] ?? now(),
                    'apicode' => $data['apiCode'] ?? 101,
                ];
                info('MerchantPayin Data', $merchantPayinData);

                // Check if merchant payin already exists
                $merchantPayin = \App\Models\MerchantPayin::where('merchant_reference_id', $merchantPayinData['merchant_reference_id'])
                    ->first();

                if ($merchantPayin) {
                    $merchantPayin->update($merchantPayinData);
                } else {
                    info('MerchantPayin not found', $merchantPayinData);
                    // \App\Models\MerchantPayin::create($merchantPayinData);
                }

                // Update order status
                $newStatus = $this->mapTransactionStatus($statusCode);
                $order->update(['status' => $newStatus]);

                // Store raw callback data for audit
                CallbackLog::create([
                    'order_id' => $order->id,
                    'callback_type' => 'TRANSACTION',
                    'callback_data' => $data,
                    'processed_at' => now(),
                ]);

                DB::commit();

                Log::info('Transaction callback processed successfully', [
                    'arthpayOrderId' => $arthpayOrderId,
                    'newStatus' => $newStatus,
                    'amount' => $data['amount'] ?? 0
                ]);

                // Trigger any business logic (notifications, etc.)
                // $this->triggerPostTransactionActions($order, $data);

                return response()->json(['status' => 'Transaction callback processed'], 200);

            } catch (Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (Exception $e) {
            Log::error('Transaction callback processing failed', [
                'error' => $e->getMessage(),
                'arthpayOrderId' => $arthpayOrderId ?? 'unknown'
            ]);
            return response()->json(['error' => 'Transaction processing failed'], 500);
        }
    }

    private function handleSettlementCallback(array $data)
    {
        try {
            $arthpayOrderId = $data['orderId'] ?? null;

            if (!$arthpayOrderId) {
                Log::warning('Settlement callback missing orderId');
                return response()->json(['error' => 'Missing settlement orderId'], 400);
            }

            // Check for duplicate settlement
            $existingSettlement = Settlement::where('arthpay_order_id', $arthpayOrderId)->first();

            if ($existingSettlement) {
                Log::info('Duplicate settlement callback ignored', [
                    'arthpayOrderId' => $arthpayOrderId
                ]);
                return response()->json(['status' => 'Already processed'], 200);
            }

            // Find local order
            $order = Order::where('order_info', $arthpayOrderId)->first();
      $arthpayOrderIdorg = $order->arthpay_order_id;
            if (!$order) {
                Log::warning("Order not found for settlement", [
                    'arthpayOrderId' => $arthpayOrderId
                ]);
                return response()->json(['error' => 'Order not found'], 404);
            }

            // Insert settlement record
            $settlement = Settlement::create([
                'order_id' => $order->id,
                'arthpay_order_id' => $arthpayOrderId,
                'status' => $data['status'] ?? null,
                'txn_mode' => $data['txnMode'] ?? null,
                'amount' => $data['amount'] ?? 0,
                'customer_vpa' => $data['customerVpa'] ?? null,
                'entity_id' => $data['entityId'] ?? null,
                'transaction_date' => Carbon::parse($data['transactionDate'] ?? now()),
                'settlement_date' => Carbon::parse($data['settlementDate'] ?? now()),
                'customer_name' => $data['customerName'] ?? null,
                'customer_acc_no' => $data['customerAccNo'] ?? null,
                'customer_ifsc' => $data['customerIfsc'] ?? null,
            ]);

            // Create reversed merchant payin entry
            $merchantPayinData = [
                'merchant_id' => $order->merchant_id ?? null,
                'order_id' => $order->id,
                'merchant_transaction_id' => $arthpayOrderId,
                'merchant_reference_id' => $arthpayOrderIdorg . '_REFUNDED_' . time(), // Adding unique reference ID
                'status' => 'Reversed',
                'amount' => $data['amount'] ?? 0,
                'currency' => $data['currency'] ?? 'INR',
                'payment_mode' => $data['txnMode'] ?? null,
                'vpa' => $data['customerVpa'] ?? null,
                'utr' => $data['utr'] ?? null,
                'rrn' => $data['rrn'] ?? null,
                'transaction_date' => Carbon::parse($data['transactionDate'] ?? now()),
                'callback_received_at' => now(),
                'settlement_id' => $settlement->id,
                'notes' => 'Auto-generated reversed entry from settlement callback',
            ];

            // Create the reversed merchant payin entry
            \App\Models\MerchantPayin::create($merchantPayinData);
            
            Log::info('Created reversed merchant payin entry', [
                'order_id' => $order->id,
                'arthpay_order_id' => $arthpayOrderId,
                'amount' => $data['amount'] ?? 0,
                'status' => 'Reversed'
            ]);

            // Store callback log
            CallbackLog::create([
                'order_id' => $order->id,
                'callback_type' => 'SETTLEMENT',
                'callback_data' => $data,
                'processed_at' => now(),
            ]);

            Log::info('Settlement callback processed successfully', [
                'arthpayOrderId' => $arthpayOrderId,
                'amount' => $data['amount'] ?? 0
            ]);

            return response()->json(['status' => 'Settlement callback processed'], 200);

        } catch (Exception $e) {
            Log::error('Settlement callback processing failed', [
                'error' => $e->getMessage(),
                'arthpayOrderId' => $arthpayOrderId ?? 'unknown'
            ]);
            return response()->json(['error' => 'Settlement processing failed'], 500);
        }
    }

    private function mapTransactionStatus($code)
    {
        return match ($code) {
            '00' => 'SUCCESS',
            '02' => 'CANCELLED',
            '04' => 'FAILED',
            default => 'UNKNOWN',
        };
    }

    private function sanitizeCallbackData(array $data): array
    {
        $sensitiveFields = [
            'vpa', 'customerName', 'payerAccNo', 'customerAccNo', 
            'customerVpa', 'amount', 'utr', 'rrn'
        ];

        $sanitized = $data;
        foreach ($sensitiveFields as $field) {
            if (isset($sanitized[$field]) && !empty($sanitized[$field])) {
                $sanitized[$field] = substr($sanitized[$field], 0, 3) . '***';
            }
        }

        return $sanitized;
    }

    private function triggerPostTransactionActions($order, array $callbackData): void
    {
        try {
            $status = $this->mapTransactionStatus($callbackData['status'] ?? '');
            
            if ($status === 'SUCCESS') {
                // Handle successful payment
                Log::info('Payment successful - triggering success actions', [
                    'orderId' => $order->id
                ]);
                
                // Example: Dispatch job for post-payment processing
                // ProcessSuccessfulPayment::dispatch($order, $callbackData);
            }
        } catch (Exception $e) {
            // Don't let post-processing failures affect callback response
            Log::error('Post-transaction actions failed', [
                'error' => $e->getMessage(),
                'orderId' => $order->id ?? 'unknown'
            ]);
        }
    }

    /**
     * Map transaction status to merchant payin status format
     *
     * @param string $statusCode
     * @return string
     */
    private function mapToMerchantPayinStatus($statusCode)
    {
        $statusMap = [
            'SUCCESS' => '1', // Success
            'FAILED' => '2',  // Failed
            'PENDING' => '0', // Pending
            'REFUNDED' => '3', // Refunded
            'CANCELLED' => '2', // Failed
            'TIMEOUT' => '2',  // Failed
            // Add more mappings as needed
        ];

        return $statusMap[strtoupper($statusCode)] ?? '0'; // Default to Pending if status not found
    }

    // Optional: Add webhook signature verification if ArthPay provides it
    /**
     * Handle UPI payment callback and forward to merchant's callback URL
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handleUpiPaymentCallback(Request $request)
    {
        Log::info('UPI Payment callback received', ['data' => $request->all()]);

        try {
            $data = $request->all();
            $signature = $data['signature'] ?? '';
            $orderId = $data['order_id'] ?? null;

            if (!$orderId) {
                return response()->json(['status' => 'error', 'message' => 'Order ID is required'], 400);
            }

            // Find the merchant payin record
            $merchantPayin = \App\Models\MerchantPayin::where('merchant_reference_id', $orderId)
                ->orWhere('merchant_transaction_id', $orderId)
                ->first();

            if (!$merchantPayin) {
                Log::warning('Merchant payin not found', ['order_id' => $orderId]);
                return response()->json(['status' => 'error', 'message' => 'Merchant payin not found'], 404);
            }

            // Get merchant's callback URL from merchant settings or merchant_payins table
            $merchant = $merchantPayin->merchant;
            $callbackUrl = $merchant->callback_url ?? null;

            if (!$callbackUrl) {
                Log::warning('Callback URL not found for merchant', ['merchant_id' => $merchant->id]);
                return response()->json(['status' => 'error', 'message' => 'Callback URL not configured'], 400);
            }

            // Prepare callback data
            $callbackData = [
                'order_id' => $orderId,
                'merchant_reference_id' => $merchantPayin->merchant_reference_id,
                'merchant_transaction_id' => $merchantPayin->merchant_transaction_id,
                'status' => $data['status'] ?? $merchantPayin->status,
                'amount' => $merchantPayin->amount,
                'currency' => $merchantPayin->currency ?? 'INR',
                'transaction_id' => $data['transaction_id'] ?? $merchantPayin->transaction_id,
                'utr' => $data['utr'] ?? $merchantPayin->utr,
                'vpa' => $data['vpa'] ?? $merchantPayin->vpa,
                'payer_name' => $data['payer_name'] ?? $merchantPayin->payer_name,
                'payer_bank_name' => $data['payer_bank_name'] ?? $merchantPayin->payer_bank_name,
                'payer_ifsc' => $data['payer_ifsc'] ?? $merchantPayin->payer_ifsc,
                'payer_account_number' => $data['payer_account_number'] ?? $merchantPayin->payer_account_number,
                'transaction_date' => $data['transaction_date'] ?? now()->toDateTimeString(),
                'callback_received_at' => now()->toDateTimeString(),
            ];

            // Forward callback to merchant's URL
            $client = new \GuzzleHttp\Client();
            $response = $client->post($callbackUrl, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ],
                'json' => $callbackData,
                'timeout' => 30,
                'connect_timeout' => 10,
                'http_errors' => false,
                'verify' => true,
            ]);

            $statusCode = $response->getStatusCode();
            $responseBody = $response->getBody()->getContents();

            // Log the callback forwarding
            Log::info('Callback forwarded to merchant', [
                'merchant_id' => $merchant->id,
                'merchant_url' => $callbackUrl,
                'status_code' => $statusCode,
                'response' => $responseBody,
                'callback_data' => $callbackData
            ]);

            if ($statusCode >= 200 && $statusCode < 300) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Callback forwarded successfully',
                    'response' => json_decode($responseBody, true)
                ]);
            } else {
                Log::error('Failed to forward callback to merchant', [
                    'status_code' => $statusCode,
                    'response' => $responseBody,
                    'callback_data' => $callbackData
                ]);
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to forward callback to merchant',
                    'status_code' => $statusCode,
                    'response' => $responseBody
                ], 500);
            }

        } catch (\Exception $e) {
            Log::error('Error in UPI callback forwarding', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $request->all()
            ]);
            return response()->json([
                'status' => 'error',
                'message' => 'Error processing callback: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validate the signature from payment gateway
     *
     * @param array $data
     * @param string $signature
     * @return bool
     * @throws \Exception
     */
    protected function validateSignature($data, $signature)
    {
        // TODO: Implement signature validation logic
        return true;
    }

    // Optional: Add webhook signature verification if ArthPay provides it
    private function verifyWebhookSignature(Request $request): bool
    {
        // Implement if ArthPay provides webhook signature verification
        // $signature = $request->header('X-ArthPay-Signature');
        // $payload = $request->getContent();
        // $secret = config('services.arthpay.webhook_secret');
        // 
        // return hash_equals($signature, hash_hmac('sha256', $payload, $secret));
        
        return true; // For now, always return true
    }
}