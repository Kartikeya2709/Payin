<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\PayinTransaction;
use App\Helpers\ArthpayHelper;
use Illuminate\Support\Facades\Log;
use Exception;

class PayInstaticQrController extends Controller
{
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
                $order->update(['status' => 'EXPIRED']);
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

            return view('payninja.checkout.payment', [
                'order' => $order,
                'orderToken' => $orderToken,
                'expiryTime' => $order->created_at->addMinutes($expiryMinutes)->timestamp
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
        try {
            $data = $request->validate([
                'orderToken' => 'required|string'
            ]);

            $orderInfo = base64_decode($data['orderToken']);
            
            if (!$orderInfo) {
                return $this->jsonError('Invalid order token', 400);
            }

            $order = Order::where('order_info', $orderInfo)
                         ->whereIn('status', ['CREATED', 'PENDING'])
                         ->first();

            if (!$order) {
                Log::warning('Order not found for UPI QR generation', ['orderInfo' => $orderInfo]);
                return $this->jsonError('Order not found or already processed', 404);
            }

            // Check if order is expired
            $expiryMinutes = config('services.arthpay.order_expiry_minutes', 30);
            if ($order->created_at->diffInMinutes(now()) > $expiryMinutes) {
                $order->update(['status' => 'EXPIRED']);
                return $this->jsonError('Order has expired', 410);
            }

            // If UPI link already exists and is fresh (< 5 minutes old), return it
            if ($order->checkout_url && $order->updated_at->diffInMinutes(now()) < 5) {
                Log::info('Returning existing UPI link', ['orderInfo' => $orderInfo]);
                return response()->json([
                    'success' => true,
                    'upiLink' => $order->checkout_url,
                    'qrCode' => $this->generateQrCodeDataUrl($order->checkout_url),
                    'amount' => $order->amount / 100, // Convert paisa to rupees
                    'orderId' => $order->order_info,
                    'arthpayOrderId' => $order->arthpay_order_id,
                    'expiryTime' => $order->created_at->addMinutes($expiryMinutes)->timestamp
                ]);
            }

            // Create UPI order via ArthPay
            $orderDetails = [
                'orderInfo' => $order->order_info,
                'currency' => $order->currency,
                'amount' => $order->amount
            ];

            $customerDetails = $order->customer_details;

            Log::info('Creating UPI order with ArthPay', [
                'orderInfo' => $orderInfo,
                'amount' => $order->amount
            ]);

            $response = ArthpayHelper::createUpiOrder($orderDetails, $customerDetails);

            if ($response['statusCode'] === 200) {
                // Update order with UPI details
                $order->update([
                    'arthpay_order_id' => $response['msg'],
                    'checkout_url' => $response['obj'],
                    'status' => 'PENDING' // Update status to pending
                ]);

                Log::info('UPI QR generated successfully', [
                    'orderInfo' => $orderInfo,
                    'arthpayOrderId' => $response['msg']
                ]);

                return response()->json([
                    'success' => true,
                    'upiLink' => $response['obj'],
                    'qrCode' => $this->generateQrCodeDataUrl($response['obj']),
                    'amount' => $order->amount / 100,
                    'orderId' => $order->order_info,
                    'arthpayOrderId' => $response['msg'],
                    'expiryTime' => $order->created_at->addMinutes($expiryMinutes)->timestamp
                ]);
            }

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
                $order->update(['status' => 'EXPIRED']);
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
}