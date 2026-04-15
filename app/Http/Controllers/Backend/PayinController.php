<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Payin;
use App\Models\PayinCallback;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PayinTransaction;
use App\Models\Order;   
use App\Models\MerchantPayin;
use App\Services\PayinService;
use Illuminate\Support\Facades\Log;
use App\Models\MerchantLedger;
use Illuminate\View\View;
use Illuminate\Contracts\View\Factory;


class PayinController extends Controller
{
    /**
     * Display the specified payin transaction.
     *
     * @param  string  $id
     * @return \Illuminate\Http\Response
     */
    /**
     * Display the transaction status checker page
     *
     * @return \Illuminate\View\View
     */
    public function statusChecker(Request $request): View|Factory
    {
        $merchant = Merchant::all();
        $wallets = MerchantLedger::all();

    // Get wallet charges with specified conditions
    $walletQuery = MerchantLedger::query()
        ->where(function($query) {
            $query->where('purpose', 'like', '%Wallet Charge%')
                  ->orWhere('purpose', 'like', '%FundTransfer%')
                  ->orWhere('ref_type', 'PAYIN');
        });

    // Apply date filters if provided
    if ($request->filled('date_from')) {
        $walletQuery->whereDate('created_at', '>=', $request->input('date_from'));
    }
    
    if ($request->filled('date_to')) {
        $walletQuery->whereDate('created_at', '<=', $request->input('date_to'));
    }

    // Get the wallet charges
    $walletCharges = $walletQuery->get();
    $totalWalletChargesAmount = $walletCharges->sum('credit');

    \Log::info('Wallet Charges Query Results', [
        'count' => $walletCharges->count(),
        'total_amount' => $totalWalletChargesAmount,
        'query' => $walletQuery->toSql(),
        'bindings' => $walletQuery->getBindings(),
        'sample' => $walletCharges->take(2)->toArray()
    ]);
        $query = MerchantPayin::with(['merchant'])
            ->select([
                'id',
                'orderInfo',
                'merchant_transaction_id',
                'merchant_id',
                'transaction_id',
                'status',
                'amount',
                'created_at',
                'updated_at',
                'response_body',
                'payin_partner',
                'utr',
                'payer_vpa',
                'reference_id',
                'merchant_reference_id'
            ])
            ->where('return_status', 1);
            
        // Apply search filters
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where(function($q) use ($searchTerm) {
                $q->where('merchant_transaction_id', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('orderInfo', 'LIKE', '%' . $searchTerm . '%')
                   ->orWhere('orderInfo', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('merchant_reference_id', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('reference_id', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('transaction_id', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('utr', 'LIKE', '%' . $searchTerm . '%');
            });
        }
        
        // Apply date filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }
        $transactions = $query->orderBy('created_at', 'desc')
            ->paginate(10);
           
        // Transform each transaction in the collection
        foreach ($transactions as $transaction) {
            $responseData = json_decode($transaction->response_body, true);
            
            // Add additional computed fields
            $transaction->order_id = $responseData['orderId'] ?? $transaction->merchant_reference_id;
            $transaction->gateway = $transaction->payin_partner ?? 'N/A';
            $transaction->formatted_amount = $transaction->amount ? number_format($transaction->amount / 100, 2) : '0.00';
            $transaction->response_data = $responseData;
            
        }
        

        return view('backend.payin.checkstatus', [
            'totalWalletCharges' => $walletCharges,
            'totalWalletChargesAmount' => $totalWalletChargesAmount,
            'total' => $wallets,
            'merchant' => $merchant,
            'transactions' => $transactions,
            'statuses' => [
                '00' => 'Success',
                '01' => 'Pending',
                '02' => 'Failed',
                '03' => 'Refunded',
                '04' => 'Processing'
            ]
        ]);

        // return view('backend.payin.checkstatus', [
        //     'total' => $wallets,
        //     'merchant' => $merchant,
        //     'transactions' => $transactions,
        //     'statuses' => [
        //         '00' => 'Success',
        //         '01' => 'Pending',
        //         '02' => 'Failed',
        //         '03' => 'Refunded',
        //         '04' => 'Processing'
        //     ]
        // ]);
    }

    /**
     * Display the specified payin transaction.
     *
     * @param  string  $id
     * @return \Illuminate\Contracts\View\View|\Illuminate\Contracts\View\Factory
     */
    public function show($id): View|Factory
    {
        $transaction = MerchantPayin::with(['merchant'])
            ->findOrFail($id);

        // Get callbacks for this transaction if they exist in the payin_callbacks table
        $callbacks = PayinCallback::where('payin_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Prepare timeline data from callbacks and transaction
        $timeline = [
            [
                'title' => 'Transaction Created',
                'time' => $transaction->created_at,
                'icon' => 'ri-checkbox-blank-circle-fill',
                'color' => 'success',
                'description' => 'Transaction was initiated with status: ' . ($transaction->status ?? 'N/A'),
            ]
        ];

        // Add callback events to timeline
        foreach ($callbacks as $callback) {
            $timeline[] = [
                'title' => 'Status Update: ' . ($callback->status ?? 'N/A'),
                'time' => $callback->created_at,
                'icon' => 'ri-refresh-line',
                'color' => $this->getStatusColor($callback->status ?? ''),
                'description' => $callback->response_message ?? 'No status message',
            ];
        }

        // Sort timeline by time
        usort($timeline, function($a, $b) {
            return $a['time'] <=> $b['time'];
        });

        // Get callbacks for the view
        $callbacks = $transaction->payin ? $transaction->payin->callbacks : collect([]);

        return view('backend.payin.show', compact('transaction', 'timeline', 'callbacks'));
    }

    /**
     * Get color based on status code
     */
    private function getStatusColor($statusCode)
    {
        return match(strtoupper($statusCode)) {
            'SUCCESS' => 'success',
            'FAILURE', 'FAILED' => 'danger',
            'PENDING' => 'warning',
            'INITIATED' => 'info',
            default => 'secondary',
        };
    }
    /**
     * Display payin dashboard
     */
    public function index(Request $request)
    {
        $orders = Order::with(['merchant', 'payinTransactions'])
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();

        $query = MerchantPayin::with(['merchant', 'order'])
            ->select('merchant_payins.*')
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->filled('merchant_id')) {
            $query->where('merchant_id', $request->merchant_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(20);
        
        
        // Get all merchants with transactions
        $merchants = Merchant::select('merchants.id', 'merchants.name', 'merchant_custom_pages.business_name')
            ->join('merchant_payins', 'merchants.id', '=', 'merchant_payins.merchant_id')
            ->leftJoin('merchant_custom_pages', 'merchants.id', '=', 'merchant_custom_pages.merchant_id')
            ->distinct()
            ->get()
            ->map(function($merchant) {
                return (object)[
                    'id' => $merchant->id,
                    'business_name' => $merchant->business_name ?? $merchant->name
                ];
            });
            // dd($merchants);

        // Available statuses for filter
        $statuses = [
            'CREATED' => 'CREATED',
            'SUCCESS' => 'SUCCESS',
            'FAILED' => 'FAILED',
            'CANCELLED' => 'CANCELLED',
            'REFUNDED' => 'REFUNDED'
        ];

        // Get statistics with date filtering
        $dateFrom = $request->filled('date_from') ? $request->date_from : null;
        $dateTo = $request->filled('date_to') ? $request->date_to : null;
        $merchantId = $request->filled('merchant_id') ? $request->merchant_id : null;
        $status = $request->filled('status') ? $request->status : null;
        
        // Create base query
        $baseQuery = function() use ($dateFrom, $dateTo, $merchantId, $status) {
            $query = MerchantPayin::query();
            
            if ($dateFrom) {
                $query->whereDate('created_at', '>=', $dateFrom);
            }
            if ($dateTo) {
                $query->whereDate('created_at', '<=', $dateTo);
            }
            if ($merchantId) {
                $query->where('merchant_id', $merchantId);
            }
            if ($status) {
                $query->where('status', $status);
            }
            
            return $query;
        };

        // Get total count with all filters
        $totalCount = $baseQuery()->count();
        
        // Get counts for each status
        $successCount = $baseQuery()
            ->where('status', 'SUCCESS')
            ->count();
            
        $failedCount = $baseQuery()
            ->where('status', 'FAILED')
            ->count();
            
        $createdCount = $baseQuery()
            ->where('status', 'CREATED')
            ->count();
            
        // Get pending transactions (CREATED + any other pending statuses)
        $pendingCount = $baseQuery()
            ->whereIn('status', ['CREATED', 'PENDING', 'INITIATED'])
            ->count();
        
        // Calculate rates
        $successRate = $totalCount > 0 ? round(($successCount / $totalCount) * 100, 2) : 0;
        $failureRate = $totalCount > 0 ? round(($failedCount / $totalCount) * 100, 2) : 0;
        $createdRate = $totalCount > 0 ? round(($createdCount / $totalCount) * 100, 2) : 0;

        // Calculate total amount for successful transactions
        $totalAmount = $baseQuery()
            ->where('status', 'SUCCESS')
            ->sum('amount');
            
        // Calculate today's metrics
        $todayTransactions = $baseQuery()
            ->whereDate('created_at', today())
            ->count();
            
        $todayAmount = $baseQuery()
            ->where('status', 'SUCCESS')
            ->whereDate('created_at', today())
            ->sum('amount');

        // Calculate total amount today for all transactions (not just successful)
        $totalAmountToday = $baseQuery()
            ->whereDate('created_at', today())
            ->sum('amount');

        // Compile all statistics
        $stats = [
            'total_transactions' => $totalCount,
            'successful_transactions' => $successCount,
            'failed_transactions' => $failedCount,
            'created_transactions' => $createdCount,
            'pending_transactions' => $pendingCount,
            'success_rate' => $successRate,
            'failure_rate' => $failureRate,
            'created_rate' => $createdRate,
            'total_amount' => $totalAmount,
            'today_transactions' => $todayTransactions,
            'today_amount' => $todayAmount,
            'total_amount_today' => $totalAmountToday
        ];



        // Log the transaction data before returning the view
        // Log::info('Payin transactions', [
        //     'transactions' => $transactions,
        //     'merchants' => $merchants,
        //     'statuses' => $statuses,
        //     'stats' => $stats,
        //     'orders' => $orders,
        //     'filters' => $request->all()
        // ]);

        return view('backend.payin.index', [
            'transactions' => $transactions,
            'payins' => $transactions, // For backward compatibility with the view
            'merchants' => $merchants,
            'statuses' => $statuses,
            'stats' => $stats,
            'orders' => $orders,
            'filters' => $request->all()
        ]);
    }



    /**
     * Export payin data
     */
    public function export(Request $request)
    {
        $query = PayinTransaction::with(['order.merchant']);

        // Apply same filters as index
        if ($request->filled('merchant_id')) {
            $query->whereHas('order', function($q) use ($request) {
                $q->where('merchant_id', $request->merchant_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status_code', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $transactions = $query->get();

        $filename = 'payin_transactions_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ];

        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'ID',
                'Order ID',
                'Merchant',
                'Amount',
                'Status',
                'Payment Mode',
                'Transaction Date',
                'UTR',
                'RRN',
                'Customer Name',
                'VPA',
                'Created At'
            ]);

            // Add data rows
            foreach ($transactions as $transaction) {
                $merchantName = $transaction->order && $transaction->order->merchant 
                    ? $transaction->order->merchant->name 
                    : 'N/A';
                
                fputcsv($file, [
                    $transaction->id,
                    $transaction->order_id,
                    $merchantName,
                    number_format($transaction->amount, 2),
                    $transaction->status_code,
                    $transaction->payment_mode ?? 'N/A',
                    $transaction->transaction_date ? $transaction->transaction_date->format('Y-m-d H:i:s') : 'N/A',
                    $transaction->utr ?? 'N/A',
                    $transaction->rrn ?? 'N/A',
                    $transaction->customer_name ?? 'N/A',
                    $transaction->vpa ?? 'N/A',
                    $transaction->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }


    /**
     * Get analytics data for charts
     */
    public function analytics(Request $request)
    {
        $days = $request->get('days', 30);
        $startDate = now()->subDays($days);

        // Daily transaction count
        $dailyTransactions = MerchantPayin::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(CASE WHEN status = "SUCCESS" THEN amount ELSE 0 END) as amount')
            )
            ->where('created_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Status distribution
        $statusDistribution = MerchantPayin::select('status', DB::raw('COUNT(*) as count'))
            ->where('created_at', '>=', $startDate)
            ->groupBy('status')
            ->get();

        // Top merchants by transaction volume
        $topMerchants = Payin::select(
                'merchants.business_name',
                DB::raw('COUNT(payins.id) as transaction_count'),
                DB::raw('SUM(CASE WHEN payins.status = "SUCCESS" THEN payins.amount ELSE 0 END) as total_amount')
            )
            ->join('merchants', 'payins.merchant_id', '=', 'merchants.id')
            ->where('payins.created_at', '>=', $startDate)
            ->groupBy('payins.merchant_id', 'merchants.business_name')
            ->orderBy('total_amount', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'daily_transactions' => $dailyTransactions,
            'status_distribution' => $statusDistribution,
            'top_merchants' => $topMerchants
        ]);
    }

    /**
     * Check status of a transaction
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    // public function checkStatus(Request $request)
    // {
    //     $request->validate([
    //         'order_id' => 'required|string',
    //         'transaction_id' => 'nullable|exists:merchant_payins,id',
    //         'gateway' => 'nullable|string|in:arthpay,testing' // Add supported gateways here
    //     ]);

    //     try {
    //         $orderId = $request->order_id;
    //         $gateway = $request->gateway ?? 'arthpay';
    //         $transaction = null;

    //         // If we have a transaction_id, load the transaction
    //         if ($request->has('transaction_id')) {
    //             $transaction = MerchantPayin::findOrFail($request->transaction_id);
    //             // Use the transaction's gateway if not specified in request
    //             if (empty($gateway) && !empty($transaction->gateway)) {
    //                 $gateway = $transaction->gateway;
    //             }
    //         }
            
    //         // Initialize the appropriate gateway service
    //         $payinGatewayFactory = app(\App\Services\PayIn\PayInGatewayFactory::class);
    //         $payinService = $payinGatewayFactory->make($gateway, $transaction->merchant_id ?? null);
            
    //         // Check status from payment gateway
    //         $statusResponse = $payinService->checkStatus($orderId);
            
    //         if (isset($statusResponse['success']) && $statusResponse['success']) {
    //             // If we have a transaction, update it
    //             if ($transaction) {
    //                 $transaction->status = $statusResponse['status'] ?? $statusResponse['statusCode'] ?? null;
    //                 $transaction->status_msg = $statusResponse['message'] ?? $statusResponse['msg'] ?? null;
    //                 $transaction->save();
                    
    //                 // Create callback record
    //                 PayinCallback::create([
    //                 'payin_id' => $transaction->id,
    //                 'status' => $statusResponse['status'],
    //                 'message' => $statusResponse['message'] ?? null,
    //                 'raw_response' => json_encode($statusResponse['data'] ?? []),
    //             ]);
                
    //             $response = [
    //                 'success' => true,
    //                 'status' => $transaction ? $transaction->status : ($statusResponse['status'] ?? $statusResponse['statusCode'] ?? null),
    //                 'badge_class' => $this->getStatusBadgeClass($transaction ? $transaction->status : ($statusResponse['status'] ?? $statusResponse['statusCode'] ?? null)),
    //                 'updated_at' => $transaction ? $transaction->updated_at->format('d M Y H:i:s') : now()->format('d M Y H:i:s'),
    //                 'message' => 'Status checked successfully',
    //                 'raw_response' => $statusResponse // Include full response for manual checks
    //             ];
                
    //             return response()->json($response);
    //         }
            
    //         return response()->json([
    //             'success' => false,
    //             'message' => $statusResponse['message'] ?? 'Failed to check status'
    //         ], 400);
            
    //     } catch (\Exception $e) {
    //         \Log::error('Error checking transaction status: ' . $e->getMessage());
            
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'An error occurred while checking status: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }
    
    public function checkStatus(Request $request)
    {
        Log::info('Starting checkStatus method', [
            'request_data' => $request->all(),
            'request_headers' => $request->headers->all()
        ]);

        $request->validate([
            'order_id' => 'required|string',
            'gateway' => 'required',
            'merchant_id' => 'required|exists:merchants,id'
        ]);
        Log::info('Validation passed successfully');

        try {
            $orderId = $request->order_id;
            $gateway = $request->gateway;
            $merchantId = $request->merchant_id;
            $secrectKey = $request->secrect_key;

            
            Log::debug('Initial parameters', [
                'orderId' => $orderId,
                'gateway' => $gateway,
                'merchantId' => $merchantId
            ]);

            Log::info('Initializing payment gateway', [
                'gateway_type' => $gateway,
                'merchant_id' => $merchantId
            ]);

            $payinGatewayFactory = app(\App\Services\PayIn\PayInGatewayFactory::class);
            $payinService = $payinGatewayFactory->make($gateway, $merchantId);

            Log::debug('Checking payment status with gateway', [
                'order_id' => $orderId,
                'gateway' => $gateway
            ]);

            $statusResponse = $payinService->checkStatus($orderId);
            
            Log::info('Gateway status response received', [
                'response' => $statusResponse,
                'success' => isset($statusResponse['success']) ? $statusResponse['success'] : false
            ]);

            if ($statusResponse) {
                Log::info('Processing successful status response');

                $response = [
                    'success' => true,
                    'message' => 'Status checked successfully',
                    'raw_response' => $statusResponse
                ];

                return response()->json($response);
            }

            return response()->json([
                'success' => false,
                'message' => $statusResponse['message'] ?? 'Failed to check status'
            ], 400);

        } catch (\Exception $e) {
            Log::error('Error in checkStatus method', [
                'error_message' => $e->getMessage(),
                'error_code' => $e->getCode(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'stack_trace' => $e->getTraceAsString(),
                'request_data' => [
                    'order_id' => $orderId ?? null,
                    'gateway' => $gateway ?? null,
                    'merchant_id' => $merchantId ?? null,
                    'transaction_id' => $request->transaction_id ?? null
                ]
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while checking status: ' . $e->getMessage()
            ], 500);
        }
    }
}
