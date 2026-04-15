<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessPaymentWebhookJob;
use App\Jobs\ProcessWebhookJob;
use App\Models\MerchantPayin;
use App\Models\MerchantPayoutWebhook;
use App\Models\Payin;
use App\Models\PayinCallback;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Services\PayIn\PayInGatewayFactory;
use App\Services\WebhookProxyService;
use App\Models\Order;
use App\Models\MerchantPackage;
use App\Models\MerchantPayinGateway;
use App\Jobs\LedgerJob;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use App\Helpers\Response;
use App\Models\Merchant;
use stdClass;

class PayinApiController extends Controller
{
    protected PayInGatewayFactory $factory;

    public function __construct(PayInGatewayFactory $factory)
    {
        $this->factory = $factory;
    }

    public function initiate(Request $request)
    {
        Log::info('PayinApiController initiate------working till here', ['request' => $request->all()]);
        $gatewayCode = $request->input('gatewaycode');
        if (!$gatewayCode) {
            return response()->json(['error' => 'gateway is required'], 422);
        }

        $gateway = \App\Models\PayinGateway::where('code', $gatewayCode)->first();
        if (!$gateway) {
            return response()->json(['error' => 'Invalid payment gateway'], 422);
        }
        
        if(!$gateway->is_active){
            return response()->json(['error' => 'Payment gateway is not active'], 422);
        }

        $mGateway = MerchantPayinGateway::where('merchant_id', $request->merchant_id)
            ->where('payin_gateway_id', $gateway->id)
            ->where('is_active', 1)
            ->whereNotNull('approved_by')
            ->first();
        if(!$mGateway) {
            return response()->json(['error' => 'Gateway not assigned, Contact to Admin'], 422);
        }

        $return = $this->validatePackageAmount($request->merchant_id, $request->amount, $gateway->id);
        Log::info('Package validation result', ['validation' => $return]);
        if (!$return->status) {
            if ($return->error) {
                // return $response->setStatusCode(HttpResponse::HTTP_NOT_ACCEPTABLE)
                // ->setMessage($return->error)
                // ->sendApiResponse();
                if ($return->limit) {
                    return response()->json([
                        'error' => $return->error,
                        'min_limit' => $return->limit,
                        'requested_amount' => (float)$request->amount
                    ], 406);
                }
                return response()->json(['error' => $return->error], 406);
            }
            // return $response->setStatusCode(HttpResponse::HTTP_NOT_ACCEPTABLE)
            //     ->setMessage('You requested amount exceeds the amount limit!')
            //     ->setApiData([
            //     'max_limit' => $return->limit,
            //     'requested_amount' => (float)$dataArray['amount']
            //     ])
            //     ->sendApiResponse();
            return response()->json([
                'error' => 'You requested amount exceeds the amount limit!',
                'max_limit' => $return->limit,
                'requested_amount' => (float)$request->amount
            ], 406);
        }

        $walletActive = Merchant::walletActive($request->merchant_id);
        $applicable_charges = $this->applicable_charges($request->merchant_id, $request->amount, $gateway->id);

        Log::info('Merchant wallet status', ['active' => $walletActive]);
        Log::info('Applicable charges', ['charges' => $applicable_charges]);

        if($walletActive){
            $balance = Merchant::balance($request->merchant_id);

            if ($applicable_charges->required_amount > $balance) {
            //   return $response->setStatusCode(HttpResponse::HTTP_NOT_ACCEPTABLE)
            //     ->setMessage('Insufficient wallet balance!')
            //     ->setErrors($validator->errors()->all())
            //     ->setApiData([
            //       'current_balance' => $balance,
            //       'required_amount' => $applicable_charges->required_amount
            //     ])->sendApiResponse();
                return response()->json([
                    'error' => 'Insufficient wallet balance!',
                    'current_balance' => $balance,
                    'required_amount' => $applicable_charges->required_amount
                ], 406);
            }
        }

        try {
            // $merchantId = $request->input('merchant_id');
            $merchantId = $request->get('merchant_id'); // or $request->attributes->get('merchant_id')
            $gatewayFactory = $this->factory->make($gatewayCode, $merchantId);
            
            // Format payload to match ArthPayService expected structure
            // $payload = [
            //     'orderDetails' => [
            //         'orderInfo' => $request->input('order_id') ?? 'order_' . uniqid(),
            //         'amount' => $request->input('amount'),
            //         'currency' => $request->input('currency', 'INR'),
            //     ],
            //     'customerDetails' =>[ $request->input('customer', [])],
            //     'redirectUrl' => $request->input('redirect_url')
            // ];

            // Generate unique order ID using the helper
            $uniqueOrderId = \App\Helpers\Common::generateUniqueOrderId($merchantId, $gatewayCode);
            
            $payload = [
                'orderDetails' => [
                    'orderInfo' => $request->input('order_id'),
                    'currency' => $request->input('currency'),
                    'cost' => $request->input('amount'),
                    'merchantOrderId' => $uniqueOrderId,
                ],
                'customerDetails' => [
                    'firstName' => $request->input('customer.first_name'),
                    'lastName' => $request->input('customer.last_name'),
                    'chMobile' => $request->input('customer.mobile'),
                    'chEmail' => $request->input('customer.email')
                ],
            ];
            Log::info('PayinApiController initiate------inside the try block', ['payload' => $payload]);

            // $payload = [
            //     'orderDetails' => [
            //         'orderInfo' => $request->input('order_id') ?? 'order_' . uniqid(),
            //         'currency' => $request->input('currency', 'INR'),
            //         'amount' => $request->input('amount'),
            //         'merchantId' => "PAYNINJA001",
            //     ],
            //     'customerDetails' => [
            //         'firstName' => $request->input('customer.first_name'),
            //         'lastName' => $request->input('customer.last_name'),
            //         'chMobile' => $request->input('customer.mobile'),
            //         'chEmail' => $request->input('customer.email')
            //     ],
            //     'redirectionUrl' => $request->input('redirect_url')
            // ];

            $response = $gatewayFactory->initiate($payload);
            Log::info('PayinApiController initiate------inside the try block', ['response' => $response]);

            if($walletActive){
                $merchantPayin = \App\Models\MerchantPayin::where('merchant_transaction_id', $payload['orderDetails']['orderInfo'])->first();
                Log::info('MerchantPayin record', ['merchantPayin' => $merchantPayin]);
            
                $ledger_data = [
                    'merchant_id' => $request->merchant_id,
                    'amount' => $applicable_charges->required_amount,
                    'purpose' => 'Fund Transfer',
                    'ref_id' => $merchantPayin->id,
                    'ref_type' => 'PAYIN'
                ];
                Log::info('Ledger data', ['ledger_data' => $ledger_data]);
                
                LedgerJob::dispatch('CREDIT', $ledger_data);

                // PayoutHandler::dispatch($merchantPayin->id, $payout_data);
                // code to deduct amount from wallet
                Merchant::Wallet($request->merchant_id)->deduct($applicable_charges->required_amount);
            }

            return response()->json($response);
        } catch (\Throwable $e) {
            Log::error('Failed to initiate payin', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to initiate payment'], 500);

        }
    }

    public function checkStatus(Request $request)
    {
        $gatewayCode = $request->input('gateway');
        if (!$gatewayCode) {
            return response()->json(['error' => 'gateway is required'], 422);
        }

        $orderId = $request->input('orderId');
        if (!$orderId) {
            return response()->json(['error' => 'orderId is required'], 422);
        }

        try {
            $merchantId = $request->input('merchant_id');
            $gateway = $this->factory->make($gatewayCode, $merchantId);
            $result = $gateway->checkStatus($orderId);

            return response()->json($result);
        } catch (\Throwable $e) {
            Log::error('Failed to check status', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Unable to check status'], 500);
        }
    }

    public function handleWebhook(Request $request)
{
    try {
        // Use a database transaction to handle race conditions
        $result = DB::transaction(function() use ($request) {
            $orderId = $request->input('orderId');
            $orderInfo = $request->input('orderInfo');

            // Lock the record for update to prevent race conditions
            $merchantPayin = MerchantPayin::where('merchant_reference_id', $orderId)
                ->lockForUpdate()
                ->first();

            if (!$merchantPayin) {
                Log::warning('No MerchantPayin found for orderId', ['orderId' => $orderId]);
                return [
                    'status' => 'error',
                    'message' => 'Order not found'
                ];
            }

            $merchantId = $merchantPayin->merchant_id;

            Log::info('Processing webhook for order', [
                'merchantId' => $merchantId,
                'orderId' => $orderId
            ]);

            $mGateway = MerchantPayin::where('merchant_reference_id', $orderId)
                ->where('orderinfo', $orderInfo)
                ->lockForUpdate()
                ->first();

            if (!$mGateway) {
                return [
                    'status' => 'error',
                    'message' => 'Gateway record not found'
                ];
            }

            $gatewaycode = $mGateway->apicode;
            
            // Dispatch the job to process the webhook
            ProcessWebhookJob::dispatch($request->all(), $gatewaycode, $merchantId)
                ->onQueue('webhooks')->onQueue('high');

            return [
                'status' => 'success',
                'message' => 'Webhook queued for processing'
            ];
        });

        return response()->json($result);

    } catch (\Throwable $e) {
        Log::error('Webhook handling failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'input' => $request->all()
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Webhook processing failed',
            'error' => $e->getMessage()
        ], 500);
    }
}
    public function refund(Request $request)
    {
        $gatewayCode = $request->input('gateway');
        if (!$gatewayCode) {
            return response()->json(['error' => 'gateway is required'], 422);
        }

        try {
            $merchantId = $request->input('merchant_id');
            $gateway = $this->factory->make($gatewayCode, $merchantId);

            $refundData = $request->only(['order_id', 'utr', 'rrn']);
            $result = $gateway->refund($refundData);

            return response()->json(['status' => 'initiated', 'data' => $result]);
        } catch (\Throwable $e) {
            Log::error('Refund failed', ['error' => $e->getMessage()]);
            
            // Parse the error message if it's a JSON string
            if (strpos($e->getMessage(), 'ArthPay API failed') !== false) {
                preg_match('/\{.*\}/', $e->getMessage(), $matches);
                if (!empty($matches)) {
                    $errorJson = json_decode($matches[0], true);
                    return response()->json([
                        'error' => $errorJson['msg'],
                        'details' => $errorJson['obj']
                    ], $errorJson['statusCode']);
                }
            }
            
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function initiateUpi(Request $request)
    {
        Log::info('PayinApiController initiateUpi called', ['request' => $request->all()]);

        $gatewayCode = $request->input('gateway');
        if (!$gatewayCode) {
            return response()->json(['error' => 'gateway is required'], 422);
        }

        $gateway = \App\Models\PayinGateway::where('code', $gatewayCode)->first();

        if (!$gateway) {
            return response()->json(['error' => 'Invalid payment gateway'], 422);
        }
        if(!$gateway->is_active){
            return response()->json(['error' => 'Payment gateway is not active'], 422);
        }

        $mGateway = MerchantPayinGateway::where('merchant_id', $request->merchant_id)
            ->where('payin_gateway_id', $gateway->id)
            ->where('is_active', 1)
            ->whereNotNull('approved_by')
            ->first();
        if(!$mGateway) {
            return response()->json(['error' => 'Gateway not assigned, Contact to Admin'], 422);
        }

        $return = $this->validatePackageAmount($request->merchant_id, $request->amount, $gateway->id);
        Log::info('Package validation result', ['validation' => $return]);
        if (!$return->status) {
            if ($return->error) {
                // return $response->setStatusCode(HttpResponse::HTTP_NOT_ACCEPTABLE)
                // ->setMessage($return->error)
                // ->sendApiResponse();
                if ($return->limit) {
                    return response()->json([
                        'error' => $return->error,
                        'min_limit' => $return->limit,
                        'requested_amount' => (float)$request->amount
                    ], 406);
                }
                return response()->json(['error' => $return->error], 406);
            }
            // return $response->setStatusCode(HttpResponse::HTTP_NOT_ACCEPTABLE)
            //     ->setMessage('You requested amount exceeds the amount limit!')
            //     ->setApiData([
            //     'max_limit' => $return->limit,
            //     'requested_amount' => (float)$dataArray['amount']
            //     ])
            //     ->sendApiResponse();
            return response()->json([
                'error' => 'You requested amount exceeds the amount limit!',
                'max_limit' => $return->limit,
                'requested_amount' => (float)$request->amount
            ], 406);
        }

        $walletActive = Merchant::walletActive($request->merchant_id);
        $applicable_charges = $this->applicable_charges($request->merchant_id, $request->amount, $gateway->id);

        Log::info('Merchant wallet status', ['active' => $walletActive]);
        Log::info('Applicable charges', ['charges' => $applicable_charges]);

        if($walletActive){
            $balance = Merchant::balance($request->merchant_id);

            if ($applicable_charges->required_amount > $balance) {
            //   return $response->setStatusCode(HttpResponse::HTTP_NOT_ACCEPTABLE)
            //     ->setMessage('Insufficient wallet balance!')
            //     ->setErrors($validator->errors()->all())
            //     ->setApiData([
            //       'current_balance' => $balance,
            //       'required_amount' => $applicable_charges->required_amount
            //     ])->sendApiResponse();
                return response()->json([
                    'error' => 'Insufficient wallet balance!',
                    'current_balance' => $balance,
                    'required_amount' => $applicable_charges->required_amount
                ], 406);
            }
        }

        try {
            $merchantId = $request->input('merchant_id');
            $gateway = $this->factory->make($gatewayCode, $merchantId);

             // Generate unique order ID using the helper
             $gatewayCode = $request->input('gatewaycode');
             $merchantId = $request->merchant_id; // Get merchant ID from authenticated user or default to 1
             $uniqueOrderId = \App\Helpers\Common::generateUniqueUpiOrderId($merchantId, $gatewayCode);
             

            $payload = [
                // 'vpa' => $request->input('vpa'),
                'orderDetails' => [
                    'orderInfo' => $request->input('orderInfo') ,
                    'cost' => $request->input('amount'),
                    'currency' => $request->input('currency'),
                    'merchantOrderId' => $uniqueOrderId,
                ],
                'customerDetails' => [
                    'firstName' => $request->input('customer.first_name'),
                    'lastName' => $request->input('customer.last_name'),
                    'chMobile' => $request->input('customer.mobile'),
                    'chEmail' => $request->input('customer.email')
                ],
                // 'redirectionUrl' => $request->input('redirect_url')
            ];

            $response = $gateway->initiateUpi($payload);

            Log::info('PayinApiController initiate upi ------ inside the try block', ['response' => $response]);
            Log::info('PayinApiController initiate upi ------ inside the try block', ['payload' => $payload]);

            if($walletActive){
                Log::info('merchant_transaction_id', ['merchant_transaction_id' => $payload['orderDetails']['merchantOrderId']]);
                $merchantPayin = \App\Models\MerchantPayin::where('merchant_transaction_id', $payload['orderDetails']['orderInfo'])->first();
                Log::info('MerchantPayin record', ['merchantPayin' => $merchantPayin]);
            
                $ledger_data = [
                    'merchant_id' => $request->merchant_id,
                    'amount' => $applicable_charges->required_amount,
                    'purpose' => 'Fund Transfer',
                    'ref_id' => $merchantPayin->id,
                    'ref_type' => 'PAYIN'
                ];
                Log::info('Ledger data', ['ledger_data' => $ledger_data]);
                
                LedgerJob::dispatch('CREDIT', $ledger_data);

                // PayoutHandler::dispatch($merchantPayin->id, $payout_data);
                // code to deduct amount from wallet
                Merchant::Wallet($request->merchant_id)->deduct($applicable_charges->required_amount);
            }

            return response()->json($response);
        } catch (\Throwable $e) {
            Log::error('Failed to initiate UPI payin', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to initiate UPI payment'], 500);
        }
    }

    public function handleRedirect(Request $request)
    {
        $gatewayCode = $request->input('gateway');
        if (!$gatewayCode) {
            return response()->json(['error' => 'gateway is required'], 422);
        }

        try {
            $merchantId = $request->input('merchant_id');
            $gateway = $this->factory->make($gatewayCode, $merchantId);
            $result = $gateway->handleRedirect($request->all());

            return response()->json(['status' => 'redirect handled', 'data' => $result]);
        } catch (\Throwable $e) {
            Log::error('Redirect handling failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Redirect failed'], 500);
        }
    }

    public function validatePackageAmount($merchant_id, $requested_amount, $gateway_id)
    {
        Log::info('Validating package amount', [
            'merchant_id'       => $merchant_id,
            'requested_amount'  => $requested_amount,
            'gateway_id'        => $gateway_id
        ]);

        $return         = new stdClass();
        $return->status = true;
        $return->error  = null;
        $return->limit  = null;

        $max_slab = MerchantPackage::where('merchant_id', $merchant_id)
            ->where('status', 1)
            ->where('for_gateway', $gateway_id)
            ->orderBy('maximum_amount', 'DESC')
            ->first();

        $min_slab = MerchantPackage::where('merchant_id', $merchant_id)
            ->where('status', 1)
            ->where('for_gateway', $gateway_id)
            ->orderBy('minimum_amount', 'ASC')
            ->first();

        Log::info('Max slab details', ['max_slab' => $max_slab]);
        Log::info('Min slab details', ['min_slab' => $min_slab]);

        if (!$max_slab) {
            $return->status = false;
            $return->error = "Package not found, Please contact to admin";
        } elseif ($max_slab && $max_slab->maximum_amount < (float)$requested_amount) {
            $return->status = false;
            $return->limit = $max_slab->maximum_amount;
        } elseif ($requested_amount < $min_slab->minimum_amount) {
            $return->status = false;
            $return->error = "Amount is below minimum limit of " . $min_slab->minimum_amount;
            $return->limit = $min_slab->minimum_amount;
        }

        return $return;
    }

    public function applicable_charges($merchant_id, $requested_amount, $gateway_id)
    {
        $applicable_charge_slab = MerchantPackage::where('merchant_id', $merchant_id)
            ->where('for_gateway', $gateway_id)
            ->where(function ($query) use ($requested_amount) {
                return $query->where('minimum_amount', '<=', $requested_amount)->orWhereNull('minimum_amount')->orWhere('minimum_amount', '');
            })
            ->where(function ($query) use ($requested_amount) {
                return $query->where('maximum_amount', '>=', $requested_amount)->orWhereNull('maximum_amount')->orWhere('maximum_amount', '');
            })
            ->where('status', 1)
            ->orderBy('maximum_amount', 'DESC')
            ->first();
        Log::info('Applicable charge slab', ['applicable_slab' => $applicable_charge_slab]);

         // Fallback: If no slab found in range, get the slab with the highest maximum_amount less than or equal to requested_amount
        if (!$applicable_charge_slab) {
            $applicable_charge_slab = MerchantPackage::where('merchant_id', $merchant_id)->where('for_gateway', $gateway_id)->where('maximum_amount', '<=', $requested_amount)->where('status', 1)->orderBy('maximum_amount', 'DESC')->first();
            Log::info('Fallback to max slab', ['max_slab' => $applicable_charge_slab]);
        }

        $return = (object) [
            'required_amount'       => 0,
            'referral_commission'   => 0,
            'charged_gst_amount'    => 0,
            'total_charged_amount'  => 0,
        ];

        if ($applicable_charge_slab) {
            $client_base_rate   = $applicable_charge_slab->client_base_rate;
            $company_base_rate  = $applicable_charge_slab->company_base_rate;

            if ($applicable_charge_slab->payment_mode === 'flat') {
                $return->required_amount     = $client_base_rate;
                $return->referral_commission = $client_base_rate - $company_base_rate;
            } else {
                $return->required_amount     = ($requested_amount * $client_base_rate) / 100;
                $return->referral_commission = ($requested_amount * ($client_base_rate - $company_base_rate)) / 100;
            }
        }

        $return->charged_gst_amount     = $return->required_amount * 0.18;
        $return->total_charged_amount   = $return->required_amount + $return->charged_gst_amount;
        $return->required_amount        = $return->total_charged_amount;
        // $return->required_amount = $return->total_charged_amount + $requested_amount;
        Log::info('Applicable charges calculated', ['charges' => $return]);
        return $return;
    }



    public function handlePaymentCallback(Request $request)
{
    Log::info('handlePaymentCallback called', ['request' => $request->all()]);
    
    try {
        // Get order ID from request
        $orderId = $request->input('order_id') ?? $request->input('orderInfo');
        
        if (!$orderId) {
            throw new \Exception('Order ID not found in request');
        }
        
        // Find the order
        $order = Order::where('order_info', $orderId)->first();
        
        if (!$order) {
            throw new \Exception('Order not found');
        }

        // Get merchant ID from payin or request
        $merchantId = $order->merchant_id ?? $request->input('merchant_id');
            
        if (!$merchantId) {
            throw new \Exception('Merchant ID not found in payment record or request');
        }
        $statusCode = $request->input('status', '');
        $statusMessage = 'CREATED'; // Default status
        
        switch ($statusCode) {
            case '00':
                $statusMessage = 'SUCCESS';
                break;
            case '04':
                $statusMessage = 'FAILED';
                break;
            case '02':
                $statusMessage = 'CANCELLED';
                break;
            // Add more status codes as needed
            default:
                $statusMessage = strtoupper($statusCode); // Fallback to the code if not in our mapping
        }
        

        // Get payment data from request
        // $status = strtoupper($request->input('status', ''));
        $status = $statusMessage;
        $statuscode = strtoupper($request->input('status', ''));
        $utr = $request->input('utr');
        $rrn = $request->input('rrn');
        $amount = $request->input('amount');
        $transactionDate = $request->input('transactionDate', now()->toDateTimeString());
        $apiCode = $request->input('apiCode', '101');
        
        // Find or create merchant payin record
        $payin = MerchantPayin::where('orderinfo', $orderId)
            ->orWhere('merchant_reference_id', $orderId)
            ->first();
            
        if (!$payin) {
            $payin = new MerchantPayin();
            $payin->orderinfo = $orderId;
        }
        
        // Update payment status and details
        $payin->status = $status;
        $payin->utr = $utr;
        $payin->reference_id = $rrn;
        $payin->amount = $amount;
        $payin->apicode = $apiCode;
        // $payin->transaction_date = $transactionDate;
        
        // Save payer details if available
        if ($request->has('payerVpa')) {
            $payin->payer_vpa = $request->input('payerVpa');
        }
        if ($request->has('payerName')) {
            $payin->payer_name = $request->input('payerName');
        }
        
        $payin->save();
        
        // Prepare webhook payload
        $webhookPayload = [
            'callback_type' => 'TRANSACTION',
            'orderInfo' => $payin->merchant_transaction_id,
            'orderId' => $payin->orderinfo,
            'status' => $statuscode,
            'msg' => $payin->narration ?? '',
            'paymentMode' => $payin->mode ?? 'UPI',
            'amount' => (float) $payin->amount,
            'convenienceFee' => $payin->convenience_fee ?? 0,
            'utr' => $payin->utr,
            'rrn' => $rrn,
            'vpa' => $payin->payer_vpa,
            'customerName' => $request->input('customerName', ''),
            'transactionDate' => $payin->created_at->toIso8601String(),
            'payerAccNo' => $payin->payer_account_number,
            'payerAccType' => $request->input('payerAccType', ''),
            'payerIfsc' => $payin->payer_ifsc,
        ];
        
        Log::info('Webhook payload prepared', ['payload' => $webhookPayload]);

        // Determine event type based on payment status
        $eventType = 'payment.callback';
        if (strtoupper($payin->mode) === 'UPI') {
            $eventType = 'payment.upi.callback';
        }
        
        // Dispatch webhook job
        ProcessPaymentWebhookJob::dispatch( (int)$merchantId,  // Ensure merchant_id is cast to integer
        $webhookPayload,
        $eventType
        )->onQueue('webhooks')->onQueue('high');
        
        return response()->json([
            'status' => 'success',
            'message' => 'Callback processed successfully'
        ]);
        
    } catch (\Exception $e) {
        Log::error('Error in handlePaymentCallback: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
}
}
