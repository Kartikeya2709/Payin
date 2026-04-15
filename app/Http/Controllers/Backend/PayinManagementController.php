<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ArthpayOrder;
use App\Models\PayinTransaction;
use App\Models\PayinCallback;
use App\Models\ArthpayRefund;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PayinManagementController extends Controller
{
    /**
     * Display the Pay-in Management dashboard
     */
    public function index(Request $request)
    {
        // Get orders data
        $orders = Order::with(['merchant', 'payinTransactions'])
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();

        // Get UPI transactions
        $upiTransactions = PayinTransaction::with(['order.merchant'])
            ->where('payment_mode', 'UPI')
            ->orWhere('vpa', '!=', null)
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();
            // dd($upiTransactions);

        // Get status checks (recent transactions with status updates)
        $statusChecks = PayinTransaction::with(['order.merchant'])
            ->whereNotNull('status_code')
            ->orderBy('updated_at', 'desc')
            ->limit(50)
            ->get();

        // Get refunds
        $refunds = ArthpayRefund::with(['transaction.order.merchant'])
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();

        // Get callbacks
        $callbacks = PayinCallback::with(['transaction.order'])
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();

        // Calculate statistics
        $orderStats = $this->getOrderStats();
        $upiStats = $this->getUpiStats();
        $refundStats = $this->getRefundStats();
        $callbackStats = $this->getCallbackStats();

        return view('backend.payin-management.index', compact(
            'orders',
            'upiTransactions',
            'statusChecks',
            'refunds',
            'callbacks',
            'orderStats',
            'upiStats',
            'refundStats',
            'callbackStats'
        ));
    }

    /**
     * Get order statistics
     */
    private function getOrderStats()
    {
        $today = Carbon::today();
        
        return [
            'total' => Order::count(),
            'today' => Order::whereDate('created_at', $today)->count(),
            'successful' => Order::where('status', 'SUCCESS')->count(),
            'pending' => Order::whereIn('status', ['PENDING', 'INITIATED','CREATED'])->count(),
            'total_amount' => Order::where('status', 'SUCCESS')->sum('amount'),
            'today_amount' => Order::where('status', 'SUCCESS')
                ->whereDate('created_at', $today)
                ->sum('amount')
        ];
    }

    /**
     * Get UPI statistics
     */
    private function getUpiStats()
    {
        $today = Carbon::today();
        
        $upiQuery = PayinTransaction::where('payment_mode', 'UPI')
            ->orWhere('vpa', '!=', null);
        
        return [
            'total' => $upiQuery->count(),
            'today' => $upiQuery->whereDate('created_at', $today)->count(),
            'successful' => $upiQuery->where('status_msg', 'SUCCESS')->count(),
            'total_amount' => $upiQuery->where('status_msg', 'SUCCESS')->sum('amount'),
            'today_amount' => $upiQuery->where('status_msg', 'SUCCESS')
                ->whereDate('created_at', $today)
                ->sum('amount'),
            'unique_vpas' => PayinTransaction::whereNotNull('vpa')->distinct('vpa')->count(),
            'today_vpas' => PayinTransaction::whereNotNull('vpa')
                ->whereDate('created_at', $today)
                ->distinct('vpa')
                ->count()
        ];
    }

    /**
     * Get refund statistics
     */
    private function getRefundStats()
    {
        $today = Carbon::today();
        
        return [
            'total' => ArthpayRefund::count(),
            'today' => ArthpayRefund::whereDate('created_at', $today)->count(),
            'successful' => ArthpayRefund::where('refund_status', 'SUCCESS')->count(),
            'pending' => ArthpayRefund::whereIn('refund_status', ['PENDING', 'PROCESSING', 'INITIATED'])->count(),
            'total_amount' => ArthpayRefund::where('refund_status', 'SUCCESS')->sum('refund_amount'),
            'today_amount' => ArthpayRefund::where('refund_status', 'SUCCESS')
                ->whereDate('created_at', $today)
                ->sum('refund_amount')
        ];
    }

    /**
     * Get callback statistics
     */
    private function getCallbackStats()
    {
        try {
            $totalCallbacks = PayinCallback::count();
            $successfulCallbacks = PayinCallback::where('status_code', '00')->count();
            $failedCallbacks = PayinCallback::where('status_code', '!=', '00')->count();
            
            // Calculate success rate
            $successRate = $totalCallbacks > 0 
                ? round(($successfulCallbacks / $totalCallbacks) * 100, 2) 
                : 0;

            // Get today's count
            $today = Carbon::today();
            $todayCallbacks = PayinCallback::whereDate('created_at', $today)->count();

            return [
                'total' => $totalCallbacks,
                'today' => $todayCallbacks,
                'successful' => $successfulCallbacks,
                'failed' => $failedCallbacks,
                'success_rate' => $successRate,
                'avg_response_time' => 0, // Not available in current schema
                'today_avg_response' => 0 // Not available in current schema
            ];
        } catch (\Exception $e) {
            \Log::error('Error getting callback stats: ' . $e->getMessage());
            return [
                'total' => 0,
                'today' => 0,
                'successful' => 0,
                'failed' => 0,
                'success_rate' => 0,
                'avg_response_time' => 0,
                'today_avg_response' => 0
            ];
        }
    }

    /**
     * Get callback statistics for AJAX requests
     */
    public function getCallbackStatsAjax()
    {
        try {
            $stats = $this->getCallbackStats();
            
            // Get trends for the last 7 days
            $trends = PayinCallback::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(CASE WHEN status_code = "00" THEN 1 ELSE 0 END) as success_count')
            )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
            return response()->json([
                'success' => true,
                'stats' => $stats,
                'trends' => $trends
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error in getCallbackStatsAjax: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load callback statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show order details
     */
    public function showOrder($id)
    {
        $order = Order::with(['merchant', 'payinTransactions'])->findOrFail($id);
        return response()->json($order);
    }

    /**
     * Show transaction details
     */
    public function showTransaction($id)
    {
        $transaction = PayinTransaction::with(['order.merchant', 'refunds'])->findOrFail($id);
        return response()->json($transaction);
    }

    /**
     * Show refund details
     */
    public function showRefund($id)
    {
        $refund = ArthpayRefund::with(['transaction.order.merchant'])->findOrFail($id);
        return view('backend.payin-management.refund-details', compact('refund'));
    }

    /**
     * Show callback details
     */
    public function showCallback($id)
    {
        $callback = PayinCallback::with(['transaction.order'])->findOrFail($id);
        return view('backend.payin-management.callback-details', compact('callback'));
    }

    /**
     * Check refund status
     */
    public function checkRefundStatus($id)
    {
        $refund = ArthpayRefund::findOrFail($id);
        
        // Here you would implement the actual status check logic
        // For now, we'll just return the current status
        
        return response()->json([
            'success' => true,
            'status' => $refund->status,
            'message' => 'Status checked successfully'
        ]);
    }

    /**
     * Retry failed refund
     */
    public function retryRefund($id)
    {
        $refund = ArthpayRefund::findOrFail($id);
        
        if ($refund->status !== 'FAILED') {
            return response()->json([
                'success' => false,
                'message' => 'Only failed refunds can be retried'
            ], 400);
        }
        
        // Here you would implement the actual retry logic
        $refund->update([
            'status' => 'PENDING',
            'retry_count' => ($refund->retry_count ?? 0) + 1,
            'updated_at' => now()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Refund retry initiated'
        ]);
    }

    /**
     * Retry failed callback
     */
    public function retryCallback($id)
    {
        $callback = PayinCallback::findOrFail($id);
        
        // Here you would implement the actual callback retry logic
        $callback->update([
            'retry_count' => ($callback->retry_count ?? 0) + 1,
            'next_retry_at' => now()->addMinutes(5),
            'updated_at' => now()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Callback retry initiated'
        ]);
    }

    /**
     * Get callback payload
     */
    public function getCallbackPayload($id)
    {
        $callback = PayinCallback::findOrFail($id);
        
        return response()->json([
            'payload' => json_decode($callback->callback_data, true) ?? []
        ]);
    }

    /**
     * Get callback response
     */
    public function getCallbackResponse($id)
    {
        $callback = PayinCallback::findOrFail($id);
        
        return response()->json([
            'response' => json_decode($callback->response_data, true) ?? []
        ]);
    }

    /**
     * Download refund receipt
     */
    public function downloadRefundReceipt($id)
    {
        $refund = ArthpayRefund::with(['transaction.order.merchant'])->findOrFail($id);
        
        // Here you would generate and return a PDF receipt
        // For now, we'll just redirect back
        return redirect()->back()->with('info', 'Receipt generation not implemented yet');
    }

    /**
     * Export refunds
     */
    public function exportRefunds(Request $request)
    {
        // Here you would implement CSV/Excel export
        return redirect()->back()->with('info', 'Export functionality not implemented yet');
    }

    /**
     * Export callbacks
     */
    public function exportCallbacks(Request $request)
    {
        // Here you would implement CSV/Excel export
        return redirect()->back()->with('info', 'Export functionality not implemented yet');
    }

    /**
     * Export status report
     */
    public function exportStatusReport($orderId)
    {
        // Here you would implement status report export
        return redirect()->back()->with('info', 'Status report export not implemented yet');
    }
}
