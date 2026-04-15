<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\MerchantPayin;
use App\Models\MerchantCustomPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class PayinController extends Controller
{
    /**
     * Display merchant payin dashboard
     */
    public function index(Request $request)
    {
        $merchant = Auth::guard('merchant')->user();
        
        // Get orders for the authenticated merchant with formatted customer details
        $orders = Order::where('merchant_id', $merchant->id)
            ->with('merchant')
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get()
            ->map(function ($order) {
                $customerDetails = $order->customer_details ?? [];
                $order->customer_name = trim(($customerDetails['firstName'] ?? '') . ' ' . ($customerDetails['lastName'] ?? ''));
                $order->customer_email = $customerDetails['chEmail'] ?? null;
                $order->customer_phone = $customerDetails['chMobile'] ?? null;
                return $order;
            });
        // Get payins for the merchant
        $query = MerchantPayin::where('merchant_id', $merchant->id)
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $payins = $query->paginate(20);

        // Add customer details to each payin
        $payins->getCollection()->transform(function ($payin) {
            $customerName = null;
            $customerEmail = null;
            $customerPhone = null;
            
            try {
                // Try to get from request_body JSON
                $requestBody = json_decode($payin->request_body, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    // Extract from customerDetails object
                    $customerDetails = $requestBody['customerDetails'] ?? [];
                    if (!empty($customerDetails)) {
                        $firstName = $customerDetails['firstName'] ?? '';
                        $lastName = $customerDetails['lastName'] ?? '';
                        $customerName = trim("$firstName $lastName");
                        $customerEmail = $customerDetails['chEmail'] ?? null;
                        $customerPhone = $customerDetails['chMobile'] ?? null;
                    }
                    // For callback type transactions
                    elseif (isset($requestBody['customerName'])) {
                        $customerName = $requestBody['customerName'];
                        $customerPhone = $requestBody['chMobile'] ?? null;
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Error parsing customer details: ' . $e->getMessage());
            }
            
            // Debug log
            \Log::info('Processed payin data:', [
                'payin_id' => $payin->id,
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
                'raw_request' => $payin->request_body
            ]);
            
            // Add as dynamic properties
            $payin->customer_name = $customerName;
            $payin->customer_email = $customerEmail;
            $payin->customer_phone = $customerPhone;
            
            return $payin;
        });

        // Statistics for this merchant
        $stats = [
            'total_transactions' =>  merchantPayin::where('merchant_id', $merchant->id)->count(),
            'successful_transactions' => merchantPayin::where('merchant_id', $merchant->id)->where('status', 'SUCCESS')->count(),
            'failed_transactions' => merchantPayin::where('merchant_id', $merchant->id)->where('status', 'FAILURE')->count(),
            'pending_transactions' => merchantPayin::where('merchant_id', $merchant->id)->whereIn('status', ['INITIAL', 'PENDING'])->count(),
            'total_amount' => merchantPayin::where('merchant_id', $merchant->id)->where('status', 'SUCCESS')->sum('amount'),
            'today_transactions' => merchantPayin::where('merchant_id', $merchant->id)->whereDate('created_at', today())->count(),
            'today_amount' => merchantPayin::where('merchant_id', $merchant->id)->where('status', 'SUCCESS')->whereDate('created_at', today())->sum('amount')
        ];

        return view('merchant.payin.index', compact('payins', 'stats', 'orders'));
    }
    

    /**
     * Show payin transaction details
     */
    public function show(MerchantPayin $payin)
    {
        $merchant = Auth::guard('merchant')->user();
        
        // Ensure merchant can only view their own transactions
        if ($payin->merchant_id !== $merchant->id) {
            abort(403, 'Unauthorized access');
        }

        $payin->load('callbacks');
        return view('merchant.payin.show', compact('payin'));
    }

    /**
     * Display custom page settings
     */
    public function customPage()
    {
        $merchant = Auth::guard('merchant')->user();
        $customPage = MerchantCustomPage::firstOrCreate(
            ['merchant_id' => $merchant->id],
            [
                'business_name' => $merchant->business_name,
                'theme_color' => '#007bff',
                'is_active' => true
            ]
        );

        return view('merchant.payin.custom-page', compact('customPage'));
    }

    /**
     * Update custom page settings
     */
    public function updateCustomPage(Request $request)
    {
        $merchant = Auth::guard('merchant')->user();
        
        $validator = Validator::make($request->all(), [
            'business_name' => 'required|string|max:255',
            'theme_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'payment_note' => 'nullable|string|max:500',
            'success_url' => 'nullable|url',
            'failure_url' => 'nullable|url',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $customPage = MerchantCustomPage::where('merchant_id', $merchant->id)->first();
        if (!$customPage) {
            $customPage = new MerchantCustomPage(['merchant_id' => $merchant->id]);
        }

        $data = $request->only([
            'business_name',
            'theme_color',
            'payment_note',
            'success_url',
            'failure_url',
            'is_active'
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($customPage->logo_url && Storage::exists('public/' . str_replace(asset('storage/'), '', $customPage->logo_url))) {
                Storage::delete('public/' . str_replace(asset('storage/'), '', $customPage->logo_url));
            }

            $logoPath = $request->file('logo')->store('merchant-logos', 'public');
            $data['logo_url'] = $logoPath;
        }

        $customPage->fill($data);
        $customPage->save();

        return redirect()->back()
            ->with('success', 'Custom page settings updated successfully');
    }

    /**
     * Export merchant payin data
     */
    public function export(Request $request)
    {
        $merchant = Auth::guard('merchant')->user();
        
        $query = MerchantPayin::where('merchant_id', $merchant->id);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $payins = $query->get();

        $filename = 'merchant_payins_' . $merchant->id . '_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ];

        $callback = function() use ($payins) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Transaction ID',
                'Order ID',
                'Amount',
                'Status',
                'Customer Name',
                'Customer Phone',
                'UTR',
                'Gateway',
                'Merchant Ref ID',
                'Created At',
                'Transaction Date'
            ]);

            // CSV data
            foreach ($payins as $payin) {
                fputcsv($file, [
                    $payin->txn_id,
                    $payin->order_id,
                    $payin->amount,
                    $payin->status,
                    $payin->customer_name,
                    $payin->customer_phone,
                    $payin->utr,
                    $payin->gateway_name,
                    $payin->merchant_ref_id,
                    $payin->created_at->format('Y-m-d H:i:s'),
                    $payin->transaction_date?->format('Y-m-d H:i:s') ?? 'N/A'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Display merchant analytics dashboard
     */
    public function analytics(Request $request)
    {
        $merchant = Auth::guard('merchant')->user();
        
        // Date range handling
        $dateFrom = $request->get('date_from', now()->subDays(30)->format('Y-m-d'));
        $dateTo = $request->get('date_to', now()->format('Y-m-d'));
        
        $startDate = \Carbon\Carbon::parse($dateFrom)->startOfDay();
        $endDate = \Carbon\Carbon::parse($dateTo)->endOfDay();
        
        // Previous period for comparison
        $daysDiff = $startDate->diffInDays($endDate);
        $prevStartDate = $startDate->copy()->subDays($daysDiff + 1);
        $prevEndDate = $startDate->copy()->subDay();
        
        // Current period data
        $currentData = $this->getAnalyticsData($merchant->id, $startDate, $endDate);
        $previousData = $this->getAnalyticsData($merchant->id, $prevStartDate, $prevEndDate);
        
        // Calculate changes
        $analytics = [
            'total_volume' => $currentData['total_volume'],
            'total_transactions' => $currentData['total_transactions'],
            'success_rate' => $currentData['success_rate'],
            'average_amount' => $currentData['average_amount'],
            'successful_transactions' => $currentData['successful_transactions'],
            'pending_transactions' => $currentData['pending_transactions'],
            'failed_transactions' => $currentData['failed_transactions'],
            'successful_volume' => $currentData['successful_volume'],
            'pending_volume' => $currentData['pending_volume'],
            'failed_volume' => $currentData['failed_volume'],
            
            // Changes from previous period
            'volume_change' => $this->calculatePercentageChange($previousData['total_volume'], $currentData['total_volume']),
            'transaction_change' => $this->calculatePercentageChange($previousData['total_transactions'], $currentData['total_transactions']),
            'success_rate_change' => $currentData['success_rate'] - $previousData['success_rate'],
            'avg_amount_change' => $this->calculatePercentageChange($previousData['average_amount'], $currentData['average_amount']),
            
            // Charts data
            'daily_volume' => $this->getDailyVolumeData($merchant->id, $startDate, $endDate),
            'daily_transactions' => $this->getDailyTransactionData($merchant->id, $startDate, $endDate),
            'gateway_performance' => $this->getGatewayPerformance($merchant->id, $startDate, $endDate),
            'hourly_distribution' => $this->getHourlyDistribution($merchant->id, $startDate, $endDate),
            'top_customers' => $this->getTopCustomers($merchant->id, $startDate, $endDate)
        ];
        
        return view('merchant.payin.analytics', compact('analytics'));
    }
    
    /**
     * Get analytics data for a date range
     */
    private function getAnalyticsData($merchantId, $startDate, $endDate)
    {
        $transactions = Payin::where('merchant_id', $merchantId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
            
        $successfulTransactions = $transactions->where('status', 'SUCCESS');
        $pendingTransactions = $transactions->whereIn('status', ['INITIAL', 'PENDING']);
        $failedTransactions = $transactions->where('status', 'FAILURE');
        
        $totalVolume = $transactions->sum('amount');
        $successfulVolume = $successfulTransactions->sum('amount');
        
        return [
            'total_transactions' => $transactions->count(),
            'successful_transactions' => $successfulTransactions->count(),
            'pending_transactions' => $pendingTransactions->count(),
            'failed_transactions' => $failedTransactions->count(),
            'total_volume' => $totalVolume,
            'successful_volume' => $successfulVolume,
            'pending_volume' => $pendingTransactions->sum('amount'),
            'failed_volume' => $failedTransactions->sum('amount'),
            'success_rate' => $transactions->count() > 0 ? ($successfulTransactions->count() / $transactions->count()) * 100 : 0,
            'average_amount' => $transactions->count() > 0 ? $totalVolume / $transactions->count() : 0
        ];
    }
    
    /**
     * Calculate percentage change
     */
    private function calculatePercentageChange($oldValue, $newValue)
    {
        if ($oldValue == 0) {
            return $newValue > 0 ? 100 : 0;
        }
        return (($newValue - $oldValue) / $oldValue) * 100;
    }
    
    /**
     * Get daily volume data for charts
     */
    private function getDailyVolumeData($merchantId, $startDate, $endDate)
    {
        $dailyData = Payin::selectRaw('DATE(created_at) as date, SUM(CASE WHEN status = "SUCCESS" THEN amount ELSE 0 END) as volume')
            ->where('merchant_id', $merchantId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('volume', 'date')
            ->toArray();
            
        // Fill missing dates with 0
        $result = [];
        $current = $startDate->copy();
        while ($current <= $endDate) {
            $dateKey = $current->format('Y-m-d');
            $result[$dateKey] = $dailyData[$dateKey] ?? 0;
            $current->addDay();
        }
        
        return $result;
    }
    
    /**
     * Get daily transaction count data
     */
    private function getDailyTransactionData($merchantId, $startDate, $endDate)
    {
        $dailyData = Payin::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('merchant_id', $merchantId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();
            
        // Fill missing dates with 0
        $result = [];
        $current = $startDate->copy();
        while ($current <= $endDate) {
            $dateKey = $current->format('Y-m-d');
            $result[$dateKey] = $dailyData[$dateKey] ?? 0;
            $current->addDay();
        }
        
        return $result;
    }
    
    /**
     * Get gateway performance data
     */
    private function getGatewayPerformance($merchantId, $startDate, $endDate)
    {
        $gateways = Payin::selectRaw('gateway_name as name, COUNT(*) as transactions, SUM(amount) as volume, SUM(CASE WHEN status = "SUCCESS" THEN 1 ELSE 0 END) as successful')
            ->where('merchant_id', $merchantId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('gateway_name')
            ->groupBy('gateway_name')
            ->get()
            ->map(function($gateway) {
                return [
                    'name' => $gateway->name,
                    'transactions' => $gateway->transactions,
                    'volume' => $gateway->volume,
                    'success_rate' => $gateway->transactions > 0 ? ($gateway->successful / $gateway->transactions) * 100 : 0
                ];
            })
            ->toArray();
            
        return $gateways;
    }
    
    /**
     * Get hourly distribution
     */
    private function getHourlyDistribution($merchantId, $startDate, $endDate)
    {
        $hourlyData = Payin::selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
            ->where('merchant_id', $merchantId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('hour')
            ->pluck('count', 'hour')
            ->toArray();
            
        // Fill all 24 hours
        $result = [];
        for ($i = 0; $i < 24; $i++) {
            $result[sprintf('%02d:00', $i)] = $hourlyData[$i] ?? 0;
        }
        
        return $result;
    }
    
    /**
     * Get top customers by volume
     */
    private function getTopCustomers($merchantId, $startDate, $endDate)
    {
        $customers = Payin::selectRaw('customer_name as name, customer_email as email, COUNT(*) as transactions, SUM(amount) as volume, SUM(CASE WHEN status = "SUCCESS" THEN 1 ELSE 0 END) as successful, MAX(created_at) as last_transaction')
            ->where('merchant_id', $merchantId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('customer_name')
            ->groupBy('customer_name', 'customer_email')
            ->orderBy('volume', 'desc')
            ->limit(10)
            ->get()
            ->map(function($customer) {
                return [
                    'name' => $customer->name,
                    'email' => $customer->email,
                    'transactions' => $customer->transactions,
                    'volume' => $customer->volume,
                    'success_rate' => $customer->transactions > 0 ? ($customer->successful / $customer->transactions) * 100 : 0,
                    'last_transaction' => $customer->last_transaction
                ];
            })
            ->toArray();
            
        return $customers;
    }
    
    /**
     * Display checkout page
     */
    public function checkout()
    {
        $merchant = Auth::guard('merchant')->user();
        
        // Get merchant's payment settings and checkout configuration
        $checkoutSettings = [
            'theme' => $merchant->checkout_theme ?? 'default',
            'logo' => $merchant->logo,
            'brand_name' => $merchant->business_name,
            'success_url' => $merchant->success_url,
            'failure_url' => $merchant->failure_url,
            'webhook_url' => $merchant->webhook_url,
            'auto_redirect' => $merchant->auto_redirect ?? false,
            'redirect_delay' => $merchant->redirect_delay ?? 5
        ];
        
        return view('merchant.payin.checkout', compact('checkoutSettings'));
    }
    
    /**
     * Display payment settings
     */
    public function settings()
    {
        $merchant = Auth::guard('merchant')->user();
        
        return view('merchant.payin.settings', compact('merchant'));
    }
    
    /**
     * Update payment settings
     */
    public function updateSettings(Request $request)
    {
        $merchant = Auth::guard('merchant')->user();
        
        $request->validate([
            'success_url' => 'nullable|url',
            'failure_url' => 'nullable|url',
            'webhook_url' => 'nullable|url',
            'checkout_theme' => 'nullable|in:default,dark,minimal',
            'auto_redirect' => 'boolean',
            'redirect_delay' => 'integer|min:0|max:60'
        ]);
        
        $merchant->update([
            'success_url' => $request->success_url,
            'failure_url' => $request->failure_url,
            'webhook_url' => $request->webhook_url,
            'checkout_theme' => $request->checkout_theme ?? 'default',
            'auto_redirect' => $request->boolean('auto_redirect'),
            'redirect_delay' => $request->redirect_delay ?? 5
        ]);
        
        return redirect()->route('merchant.payin.settings')
            ->with('success', 'Payment settings updated successfully!');
    }


    /**
     * Display merchant gateway management page
     */
    public function gateways()
    {
        $merchant = Auth::guard('merchant')->user();
        
        // Get all active gateways that this merchant can use
        $gateways = \App\Models\PayinGateway::where('is_active', true)
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Gateway statistics for this merchant
        $stats = [
            'total_gateways' => $gateways->count(),
            'active_gateways' => $gateways->where('is_active', true)->count(),
            'default_gateway' => $gateways->where('is_default', true)->first(),
            'merchant_transactions' => Payin::where('merchant_id', $merchant->id)->count(),
            'successful_transactions' => Payin::where('merchant_id', $merchant->id)->where('status', 'SUCCESS')->count()
        ];
        
        return view('merchant.payin.gateways', compact('gateways', 'stats'));
    }

    /**
     * Get gateway details for merchant
     */
    public function gatewayDetails($gatewayId)
    {
        $merchant = Auth::guard('merchant')->user();
        $gateway = \App\Models\PayinGateway::where('is_active', true)->findOrFail($gatewayId);
        
        // Get transaction stats for this gateway and merchant
        $transactionStats = [
            'total_transactions' => Payin::where('merchant_id', $merchant->id)
                ->where('gateway_name', $gateway->name)
                ->count(),
            'successful_transactions' => Payin::where('merchant_id', $merchant->id)
                ->where('gateway_name', $gateway->name)
                ->where('status', 'SUCCESS')
                ->count(),
            'total_amount' => Payin::where('merchant_id', $merchant->id)
                ->where('gateway_name', $gateway->name)
                ->where('status', 'SUCCESS')
                ->sum('amount')
        ];
        
        return response()->json([
            'gateway' => $gateway,
            'stats' => $transactionStats
        ]);
    }
}
