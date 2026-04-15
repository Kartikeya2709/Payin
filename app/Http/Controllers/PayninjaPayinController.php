<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ArthpayOrder;
use App\Helpers\ArthpayHelper;
use App\Models\Order;
use App\Models\ArthpayRefund;
use App\Models\PayinTransaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;
use InvalidArgumentException;

class PayninjaPayinController extends Controller
{
    // ==================== EXISTING API FUNCTIONS ====================
    
    public function createOrder(Request $request)
    {
        try {
            $data = $request->validate([
                'orderDetails' => 'required|array',
                'orderDetails.orderInfo' => 'required|string|min:6|max:40',
                'orderDetails.currency' => 'required|string|in:INR',
                'orderDetails.amount' => 'required|numeric|min:1',
                'customerDetails' => 'nullable|array',
                'customerDetails.firstName' => 'nullable|string|max:50',
                'customerDetails.lastName' => 'nullable|string|max:50',
                'customerDetails.chMobile' => 'nullable|digits:10',
                'customerDetails.chEmail' => 'nullable|email|max:40',
                'redirectionUrl' => 'nullable|url',
            ]);

            // Check for duplicate order
            $existingOrder = Order::where('order_info', $data['orderDetails']['orderInfo'])->first();

            if ($existingOrder) {
                return response()->json([
                    'success' => false,
                    'error' => 'Order already exists',
                    'message' => 'This order ID has already been used'
                ], 409);
            }

            Log::info('Order creation initiated', [
                'orderInfo' => $data['orderDetails']['orderInfo'],
                'amount' => $data['orderDetails']['amount']
            ]);

            $response = ArthpayHelper::createOrder(
                $data['orderDetails'],
                $data['customerDetails'] ?? null,
                $data['redirectionUrl'] ?? null
            );

            // Store order in database
            $this->storeOrder($data['orderDetails'], $data['customerDetails'] ?? null, $response);

            return response()->json([
                'success' => true,
                'data' => $response
            ]);

        } catch (InvalidArgumentException $e) {
            Log::warning('Order creation validation failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'message' => $e->getMessage()
            ], 422);

        } catch (Exception $e) {
            Log::error('Order creation failed', [
                'error' => $e->getMessage(),
                'orderInfo' => $data['orderDetails']['orderInfo'] ?? 'unknown'
            ]);
            return response()->json([
                'success' => false,
                'error' => 'Order creation failed',
                'message' => 'Please try again later'
            ], 500);
        }
    }

    public function createUpiOrder(Request $request)
    {
        try {
            $data = $request->validate([
                'orderDetails' => 'required|array',
                'orderDetails.orderInfo' => 'required|string|min:6|max:40',
                'orderDetails.currency' => 'required|string|in:INR',
                'orderDetails.amount' => 'required|numeric|min:1',
                'customerDetails' => 'nullable|array',
                'redirectionUrl' => 'nullable|url',
            ]);

            // Check for duplicate order
            $existingOrder = Order::where('order_info', $data['orderDetails']['orderInfo'])->first();

            if ($existingOrder) {
                return response()->json([
                    'success' => false,
                    'error' => 'Order already exists'
                ], 409);
            }

            $response = ArthpayHelper::createUpiOrder(
                $data['orderDetails'],
                $data['customerDetails'] ?? null,
                $data['redirectionUrl'] ?? null
            );

            $this->storeOrder(
                $data['orderDetails'], 
                $data['customerDetails'] ?? null, 
                $response,
                'upi_order' // Specify this is a UPI order
            );

            return response()->json([
                'success' => true,
                'data' => $response
            ]);

        } catch (Exception $e) {
            Log::error('UPI order creation failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => 'UPI order creation failed'
            ], 500);
        }
    }

    public function createUpiOrderV2(Request $request)
    {
        try {
            $data = $request->validate([
                'orderDetails' => 'required|array',
                'orderDetails.orderInfo' => 'required|string|min:6|max:40',
                'orderDetails.currency' => 'required|string|in:INR',
                'orderDetails.amount' => 'required|numeric|min:1',
                'customerDetails' => 'nullable|array',
                'whitelistedAccounts' => 'nullable|array',
                'whitelistedAccounts.*.accNo' => 'required|string',
                'whitelistedAccounts.*.ifscNo' => 'nullable|string',
                'whitelistedAccounts.*.vpa' => 'nullable|email',
                'redirectionUrl' => 'nullable|url',
            ]);

            // Check for duplicate order
            $existingOrder = Order::where('order_info', $data['orderDetails']['orderInfo'])->first();

            if ($existingOrder) {
                return response()->json([
                    'success' => false,
                    'error' => 'Order already exists'
                ], 409);
            }

            $response = ArthpayHelper::createUpiOrderV2(
                $data['orderDetails'],
                $data['customerDetails'] ?? null,
                $data['whitelistedAccounts'] ?? null,
                $data['redirectionUrl'] ?? null
            );

            $this->storeOrder(
                $data['orderDetails'], 
                $data['customerDetails'] ?? null, 
                $response,
                'upi_order' // Specify this is a UPI order V2
            );

            return response()->json([
                'success' => true,
                'data' => $response
            ]);

        } catch (Exception $e) {
            Log::error('UPI V2 order creation failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => 'UPI V2 order creation failed'
            ], 500);
        }
    }

    public function checkStatus(Request $request)
    {
        try {
            $data = $request->validate([
                'orderId' => 'required_without:order_id|string|min:6|max:40',
                'order_id' => 'required_without:orderId|string|min:6|max:40',
            ]);
            $orderId = $data['orderId'] ?? $data['order_id'];
            Log::info('Inside checkStatus - Order ID', ['orderId' => $orderId]);
            $response = ArthpayHelper::checkStatus($orderId);

            return response()->json([
                'success' => true,
                'data' => $response
            ]);

        } catch (Exception $e) {
            Log::error('Status check failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => 'Status check failed'
            ], 500);
        }
    }

    public function refund(Request $request)
    {
        try {
            $data = $request->all();
            
            $this->validate($request, [
                'orderId' => 'required|string',
                'utr' => 'required|string',
                'rrn' => 'required|string',
                'amount' => 'required|numeric|min:1',
            ]);

            // Check if refund already exists
            $existingRefund = ArthpayRefund::where('arthpay_order_id', $data['orderId'])->first();

            if ($existingRefund) {
                return response()->json([
                    'success' => false,
                    'error' => 'Refund already processed for this order'
                ], 409);
            }

            $response = ArthpayHelper::refund(
                $data['orderId'], 
                $data['utr'], 
                $data['rrn'],
                (float) $data['amount']
            );

            // Store refund record
            $this->storeRefund($data, $response);

            return response()->json([
                'success' => true,
                'data' => $response
            ]);

        } catch (Exception $e) {
            Log::error('Refund failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => 'Refund processing failed'
            ], 500);
        }
    }

    public function redirection(Request $request)
    {
        try {
            $txnDataEncoded = $request->get('txnData');

            if (!$txnDataEncoded) {
                return response()->json(['error' => 'Missing txnData'], 400);
            }

            $txnData = json_decode(base64_decode($txnDataEncoded), true);
            
            if (!$txnData) {
                return response()->json(['error' => 'Invalid txnData format'], 400);
            }

            // Log minimal data
            Log::info("Arthpay Redirection Data", [
                'orderId' => $txnData['orderId'] ?? 'unknown',
                'status' => $txnData['status'] ?? 'unknown'
            ]);

            return response()->json([
                'success' => true,
                'status' => 'redirect_received',
                'data' => [
                    'orderId' => $txnData['orderId'] ?? null,
                    'status' => $txnData['status'] ?? null,
                    'message' => $txnData['msg'] ?? null
                ]
            ]);

        } catch (Exception $e) {
            Log::error('Redirection processing failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Redirection processing failed'], 500);
        }
    }

    // ==================== CHECKOUT PAGE FUNCTIONS (MERGED) ====================

    /**
     * Show PayNinja checkout page with order details
     * 
     * @param Request $request
     * @param string $orderToken - Base64 encoded order info
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function showCheckout(Request $request, $orderToken)
    {
        try {
            // Decode order token to get order info
            $orderInfo = base64_decode($orderToken);
            
            if (!$orderInfo) {
                Log::warning('Invalid order token provided', ['token' => $orderToken]);
                return $this->redirectToError('Invalid order token');
            }
            
            // Find order in database
            $order = Order::where('order_info', $orderInfo)
                         ->whereIn('status', ['CREATED', 'PENDING', 'SUCCESS'])
                         ->first();

            if (!$order) {
                Log::warning('Order not found or invalid status', [
                    'orderInfo' => $orderInfo,
                    'token' => $orderToken
                ]);
                return $this->showError('Order not found or already processed');
            }

            // Check if order is expired (configurable - default 30 minutes)
            $expiryMinutes = config('services.arthpay.order_expiry_minutes', 30);
            if ($order->created_at->diffInMinutes(now()) > $expiryMinutes) {
                $order->update(['status_code' => '410']);
                Log::info('Order expired', ['orderInfo' => $orderInfo]);
                return $this->showError('Order has expired. Please create a new order.');
            }

            // If order is already successful, redirect to success page
            if ($order->status === 'SUCCESS') {
                return redirect()->route('payninja.checkout.success', $orderToken);
            }

            Log::info('Checkout page loaded', [
                'orderInfo' => $orderInfo,
                'amount' => $order->amount,
                'status' => $order->status
            ]);

            // Generate UPI QR code if needed
            $qrCodeUrl = null;
            if (in_array($order->status, ['CREATED', 'PENDING'])) {
                $upiLink = $order->upi_link; // Assuming this field exists in your order model
                if ($upiLink) {
                    $qrCodeUrl = $this->generateQrCodeDataUrl($upiLink);
                }
            }

            return view('payninja.checkout.payment', [
                'order' => $order,
                'orderToken' => $orderToken,
                'expiryTime' => $order->expires_at ? strtotime($order->expires_at) : $order->created_at->addMinutes($expiryMinutes)->timestamp,
                'qrCodeUrl' => $qrCodeUrl
            ]);

        } catch (Exception $e) {
            Log::error('Checkout page error', [
                'error' => $e->getMessage(),
                'token' => $orderToken,
                'trace' => $e->getTraceAsString()
            ]);
            return $this->showError('Something went wrong. Please try again.');
        }
    }

    /**
     * Generate UPI QR code for the order (AJAX endpoint)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateUpiQr(Request $request)
    {
        // dd($request->all());
        try {
            $data = $request->validate([
                'orderToken' => 'required|string'
            ]);

            $orderInfo = base64_decode($data['orderToken']);
            Log::info('Order info decoded', ['orderInfo' => $orderInfo]);
            
            if (!$orderInfo) {
                return $this->jsonError('Invalid order token', 400);
            }

            // Clean up order info - remove any existing UPI_ prefix for consistent lookup
            $cleanOrderInfo = preg_replace('/^UPI_/i', '', $orderInfo);
            
            // Try multiple variations to find the order
            $order = null;
            $triedVariants = [];
            
            // 1. Try exact match first (with any case)
            $order = ArthpayOrder::whereRaw('LOWER(merchant_order_id) = ?', [strtolower($orderInfo)])
                         ->whereIn('status_code', ['200', '201', '202'])
                         ->first();
            $triedVariants[] = $orderInfo;
            
            // 2. Try with UPI_ prefix if not already present
            if (!$order && !str_starts_with(strtoupper($orderInfo), 'UPI_')) {
                $upiPrefixed = 'UPI_' . $cleanOrderInfo;
                $order = ArthpayOrder::where('merchant_order_id', $upiPrefixed)
                            ->whereIn('status_code', ['200', '201', '202'])
                            ->first();
                $triedVariants[] = $upiPrefixed;
            }
            
            // 3. Try clean version without any prefix
            if (!$order && $cleanOrderInfo !== $orderInfo) {
                $order = ArthpayOrder::where('merchant_order_id', $cleanOrderInfo)
                            ->whereIn('status_code', ['200', '201', '202'])
                            ->first();
                $triedVariants[] = $cleanOrderInfo;
            }

            if (!$order) {
                // Log recent orders for debugging
                $recentOrders = ArthpayOrder::whereIn('status_code', ['200', '201', '202'])
                    ->orderBy('created_at', 'desc')
                    ->take(5)
                    ->pluck('order_info', 'id')
                    ->toArray();
                    
                Log::warning('Order not found for UPI QR generation', [
                    'orderInfo' => $orderInfo,
                    'cleanOrderInfo' => $cleanOrderInfo,
                    'tried_variants' => $triedVariants,
                    'recent_orders' => $recentOrders,
                    'timestamp' => now()->toDateTimeString()
                ]);
                
                return $this->jsonError('Order not found or already processed. Please check the order ID and try again.', 404);
            }

            // Check if order is expired
            $expiryMinutes = config('services.arthpay.order_expiry_minutes', 30);
            if ($order->created_at->diffInMinutes(now()) > $expiryMinutes) {
                $order->update(['status_code' => '410']);
                return $this->jsonError('Order has expired', 410);
            }

            // If UPI link already exists, return it
            if ($order->upi_deeplink && $order->arthpay_order_id) {
                // Check if order is expired
                if ($order->created_at->diffInMinutes(now()) > $expiryMinutes) {
                    $order->update(['status_code' => '410']);
                    return $this->jsonError('Order has expired', 410);
                }

                Log::info('Returning existing UPI link', [
                    'orderInfo' => $orderInfo,
                    'arthpayOrderId' => $order->arthpay_order_id,
                    'age_minutes' => $order->updated_at->diffInMinutes(now())
                ]);

                return response()->json([
                    'success' => true,
                    'upiLink' => $order->upi_deeplink,
                    'qrCode' => $this->generateQrCodeDataUrl($order->upi_deeplink),
                    'amount' => (float)$order->amount,
                    'orderId' => $order->merchant_order_id,
                    'arthpayOrderId' => $order->arthpay_order_id,
                    'expiryTime' => $order->expires_at ? strtotime($order->expires_at) : $order->created_at->addMinutes($expiryMinutes)->timestamp
                ]);
            }

            // If we reach here, the order exists but has no UPI link
            Log::error('Order found but missing UPI details', [
                'orderId' => $order->id,
                'orderInfo' => $order->merchant_order_id,
                'hasUpiDeeplink' => !empty($order->upi_deeplink),
                'hasArthpayOrderId' => !empty($order->arthpay_order_id)
            ]);
            
            return $this->jsonError('Order exists but is missing UPI details. Please create a new order.', 400);

            Log::error('ArthPay UPI order creation failed', [
                'orderInfo' => $orderInfo,
                'response' => $response
            ]);

            return $this->jsonError('Failed to generate UPI QR code. Please try again.', 500);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->jsonError('Invalid request data', 422);
        } catch (Exception $e) {
            Log::error('UPI QR generation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->jsonError('Failed to generate payment QR', 500);
        }
    }

    /**
     * Check payment status in real-time (AJAX endpoint)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkPaymentStatus(Request $request)
    {
        try {
            $data = $request->validate([
                'orderToken' => 'required|string'
            ]);

            $orderInfo = base64_decode($data['orderToken']);
            
            if (!$orderInfo) {
                return $this->jsonError('Invalid order token', 400);
            }

            $order = Order::where('order_info', $orderInfo)->first();

            if (!$order) {
                return $this->jsonError('Order not found', 404);
            }

            // Check latest transaction status from database
            $latestTransaction = $order->payinTransactions()
                                     ->orderBy('created_at', 'desc')
                                     ->first();

            if ($latestTransaction) {
                if ($latestTransaction->is_successful) {
                    // Update order status if not already updated
                    if ($order->status !== 'SUCCESS') {
                        $order->update(['status' => 'SUCCESS']);
                    }

                    Log::info('Payment status check - SUCCESS', [
                        'orderInfo' => $orderInfo,
                        'utr' => $latestTransaction->utr
                    ]);

                    return response()->json([
                        'success' => true,
                        'status' => 'SUCCESS',
                        'message' => 'Payment completed successfully!',
                        'transaction' => [
                            'utr' => $latestTransaction->utr,
                            'amount' => $latestTransaction->amount / 100,
                            'payment_mode' => $latestTransaction->payment_mode,
                            'transaction_date' => $latestTransaction->transaction_date?->format('Y-m-d H:i:s'),
                            'customer_name' => $latestTransaction->customer_name,
                            'vpa' => $latestTransaction->vpa
                        ]
                    ]);
                }

                if ($latestTransaction->is_failed) {
                    // Update order status if not already updated
                    if ($order->status !== 'FAILED') {
                        $order->update(['status' => 'FAILED']);
                    }

                    Log::info('Payment status check - FAILED', [
                        'orderInfo' => $orderInfo,
                        'statusMsg' => $latestTransaction->status_msg
                    ]);

                    return response()->json([
                        'success' => true,
                        'status' => 'FAILED',
                        'message' => 'Payment failed. Please try again.',
                        'transaction' => [
                            'status_msg' => $latestTransaction->status_msg,
                            'status_code' => $latestTransaction->status_code
                        ]
                    ]);
                }

                if ($latestTransaction->is_cancelled) {
                    return response()->json([
                        'success' => true,
                        'status' => 'CANCELLED',
                        'message' => 'Payment was cancelled.',
                        'transaction' => [
                            'status_msg' => $latestTransaction->status_msg
                        ]
                    ]);
                }
            }

            // Check if order has expired
            $expiryMinutes = config('services.arthpay.order_expiry_minutes', 30);
            if ($order->created_at->diffInMinutes(now()) > $expiryMinutes) {
                $order->update(['status_code' => '410']);
                return response()->json([
                    'success' => true,
                    'status' => 'EXPIRED',
                    'message' => 'Order has expired. Please create a new order.'
                ]);
            }

            // Still pending
            return response()->json([
                'success' => true,
                'status' => 'PENDING',
                'message' => 'Waiting for payment...',
                'timeRemaining' => max(0, $expiryMinutes * 60 - $order->created_at->diffInSeconds(now()))
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->jsonError('Invalid request data', 422);
        } catch (Exception $e) {
            Log::error('Payment status check failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return $this->jsonError('Failed to check payment status', 500);
        }
    }

    /**
     * Payment success page
     * 
     * @param Request $request
     * @param string $orderToken
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function paymentSuccess(Request $request, $orderToken)
    {
        try {
            $orderInfo = base64_decode($orderToken);
            
            if (!$orderInfo) {
                return $this->redirectToError('Invalid order token');
            }

            $order = Order::where('order_info', $orderInfo)->first();

            if (!$order) {
                return $this->redirectToError('Order not found');
            }

            if ($order->status !== 'SUCCESS') {
                Log::warning('Attempted to access success page for non-successful order', [
                    'orderInfo' => $orderInfo,
                    'status' => $order->status
                ]);
                return $this->redirectToError('Payment not completed successfully');
            }

            $transaction = $order->latestTransaction;

            if (!$transaction || !$transaction->is_successful) {
                return $this->redirectToError('Transaction details not found');
            }

            Log::info('Success page accessed', [
                'orderInfo' => $orderInfo,
                'utr' => $transaction->utr
            ]);

            return view('payninja.checkout.success', [
                'order' => $order,
                'transaction' => $transaction,
                'orderToken' => $orderToken
            ]);

        } catch (Exception $e) {
            Log::error('Success page error', [
                'error' => $e->getMessage(),
                'token' => $orderToken
            ]);
            return $this->redirectToError('Something went wrong');
        }
    }

    /**
     * Payment failure page
     * 
     * @param Request $request
     * @param string $orderToken
     * @return \Illuminate\View\View
     */
    public function paymentFailure(Request $request, $orderToken)
    {
        try {
            $orderInfo = base64_decode($orderToken);
            
            $order = null;
            $transaction = null;

            if ($orderInfo) {
                $order = Order::where('order_info', $orderInfo)->first();
                $transaction = $order?->latestTransaction;
            }

            Log::info('Failure page accessed', [
                'orderInfo' => $orderInfo,
                'orderFound' => $order !== null
            ]);

            return view('payninja.checkout.failure', [
                'order' => $order,
                'transaction' => $transaction,
                'orderToken' => $orderToken
            ]);

        } catch (Exception $e) {
            Log::error('Failure page error', [
                'error' => $e->getMessage(),
                'token' => $orderToken
            ]);
            return view('payninja.checkout.error', [
                'message' => 'Something went wrong'
            ]);
        }
    }

    /**
     * Retry payment - regenerate QR for same order
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function retryPayment(Request $request)
    {
        try {
            $data = $request->validate([
                'orderToken' => 'required|string'
            ]);

            $orderInfo = base64_decode($data['orderToken']);
            $order = Order::where('order_info', $orderInfo)->first();

            if (!$order) {
                return $this->jsonError('Order not found', 404);
            }

            // Reset order status for retry
            $order->update([
                'status' => 'PENDING',
                'checkout_url' => null, // Force regeneration of UPI link
                'arthpay_order_id' => null
            ]);

            Log::info('Payment retry initiated', ['orderInfo' => $orderInfo]);

            return response()->json([
                'success' => true,
                'message' => 'Ready to retry payment'
            ]);

        } catch (Exception $e) {
            Log::error('Payment retry failed', ['error' => $e->getMessage()]);
            return $this->jsonError('Failed to retry payment', 500);
        }
    }

    /**
     * Generic error page
     * 
     * @param string $message
     * @return \Illuminate\View\View
     */
    public function showError($message = 'An error occurred')
    {
        return view('payninja.checkout.error', [
            'message' => $message
        ]);
    }

    // ==================== PRIVATE HELPER METHODS ====================

    /**
     * Store order in database with customer details and API response
     */
    private function storeOrder(array $orderDetails, ?array $customerDetails, array $response, string $orderType = 'order'): void
    {
        try {
            if (isset($response['statusCode'])) {
                // 1. Store in the original Order model (legacy)
                if ($response['statusCode'] === 200) {
                    Order::create([
                        'order_info' => $orderDetails['orderInfo'],
                        'amount' => $orderDetails['amount'],
                        'currency' => $orderDetails['currency'],
                        'status' => 'CREATED',
                        'order_details' => $orderDetails,
                        'customer_details' => $customerDetails,
                        'arthpay_order_id' => $response['msg'] ?? null,
                        'checkout_url' => $response['obj'] ?? null,
                    ]);
                }

                // 2. Store in the new ArthpayOrder model
                $arthpayOrder = new \App\Models\ArthpayOrder([
                    'merchant_order_id' => $orderDetails['orderInfo'],
                    'arthpay_order_id' => $response['msg'] ?? null,
                    'order_type' => $orderType,
                    'amount' => $orderDetails['amount'],
                    'currency' => $orderDetails['currency'] ?? 'INR',
                    'status_code' => $response['statusCode'],
                    'status_message' => $response['msg'] ?? null,
                    'request_payload' => [
                        'orderDetails' => $orderDetails,
                        'customerDetails' => $customerDetails
                    ],
                    'response_payload' => $response,
                    'expires_at' => now()->addMinutes(30)
                ]);

                // Set type-specific fields
                if ($orderType === 'order') {
                    $arthpayOrder->redirect_url = $response['obj'] ?? null;
                } else {
                    $arthpayOrder->upi_deeplink = $response['obj'] ?? null;
                    
                    // If we have a UPI deeplink, generate a QR code URL
                    if (!empty($response['obj'])) {
                        $arthpayOrder->qr_code_url = $this->generateQrCodeDataUrl($response['obj']);
                    }
                }

                // Add customer details if available
                if (!empty($customerDetails)) {
                    $arthpayOrder->customer_first_name = $customerDetails['firstName'] ?? null;
                    $arthpayOrder->customer_last_name = $customerDetails['lastName'] ?? null;
                    $arthpayOrder->customer_mobile = $customerDetails['chMobile'] ?? null;
                    $arthpayOrder->customer_email = $customerDetails['chEmail'] ?? null;
                }

                $arthpayOrder->save();

                Log::info('Order stored successfully', [
                    'orderInfo' => $orderDetails['orderInfo'],
                    'arthpayOrderId' => $response['msg'] ?? null,
                    'orderType' => $orderType,
                    'statusCode' => $response['statusCode']
                ]);
            }
        } catch (Exception $e) {
            Log::error('Failed to store order in database', [
                'error' => $e->getMessage(),
                'orderInfo' => $orderDetails['orderInfo'] ?? 'unknown',
                'trace' => $e->getTraceAsString()
            ]);
            // Don't throw exception, just log it
        }
    }

    private function storeRefund(array $refundData, array $response): void
    {
        try {
            // Find the transaction first
            $transaction = PayinTransaction::where('arthpay_order_id', $refundData['orderId'])->first();
            
            if (!$transaction) {
                Log::warning('Transaction not found for refund', ['orderId' => $refundData['orderId']]);
                return;
            }

            ArthpayRefund::create([
                'transaction_id' => $transaction->id,
                'arthpay_order_id' => $refundData['orderId'],
                'utr' => $refundData['utr'],
                'rrn' => $refundData['rrn'],
                'refund_amount' => $transaction->amount, // Use transaction amount
                'refund_status' => $response['statusCode'] === 200 ? 'SUCCESS' : 'FAILED',
                'refund_response' => $response,
                'refund_date' => now(),
            ]);
        } catch (Exception $e) {
            Log::error('Failed to store refund in database', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Redirect to error page
     * 
     * @param string $message
     * @return \Illuminate\Http\RedirectResponse
     */
    private function redirectToError($message = 'An error occurred')
    {
        return redirect()->route('payninja.checkout.error')->with('error', $message);
    }

    /**
     * Return JSON error response
     * 
     * @param string $message
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    private function jsonError($message, $statusCode = 500)
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], $statusCode);
    }

    /**
     * Generate QR code data URL from UPI link
     * 
     * @param string $upiLink
     * @return string
     */
    private function generateQrCodeDataUrl(string $upiLink): string
    {
        try {
            // Option 1: Using External QR Service (Free & Fast)
            $qrSize = config('services.arthpay.qr_size', 256);
            $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?" . http_build_query([
                'size' => $qrSize . 'x' . $qrSize,
                'data' => $upiLink,
                'format' => 'png',
                'ecc' => 'M' // Error correction level
            ]);

            // Option 2: Using Laravel QR Package (if installed)
            // composer require simplesoftwareio/simple-qrcode
            // return QrCode::format('png')->size($qrSize)->generate($upiLink);

            // Option 3: Using Endroid QR Code (if installed)  
            // composer require endroid/qr-code
            // $qrCode = new QrCode($upiLink);
            // return $qrCode->writeDataUri();

            Log::debug('QR code generated', ['upiLink' => substr($upiLink, 0, 50) . '...']);
            
            return $qrUrl;

        } catch (Exception $e) {
            Log::error('QR generation failed', [
                'error' => $e->getMessage(),
                'upiLink' => substr($upiLink, 0, 50) . '...'
            ]);
            
            // Fallback QR with error message
            return "https://api.qrserver.com/v1/create-qr-code/?size=256x256&data=" . urlencode('QR generation error');
        }
    }
}