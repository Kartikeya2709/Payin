<?php

namespace App\Services\PayIn\Gateways;

use Illuminate\Support\Facades\Http;
use App\Models\ArthpayOrder;
use App\Models\ArthpayRefund;
use App\Models\Order;
use App\Models\PayinTransaction;
use App\Models\Settlement;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use App\Services\PayIn\Gateways\PayInInterface;
use App\Models\MerchantPayin;
use App\Models\CallbackLog;
use App\Models\MerchantPayinWebhook;

class ArthPayService implements PayInInterface
{
    /**
     * The merchant ID for which this service operates.
     * @var int
     */
    protected $merchantId;

    /**
     * ArthPay API base URL (from DB)
     * @var string|null
     */
    protected $baseUrl;

    /**
     * ArthPay client ID (from DB)
     * @var string|null
     */
    protected $clientId;

    /**
     * ArthPay client secret (from DB)
     * @var string|null
     */
    protected $clientSecret;

    /**
     * Create a new ArthPayService instance for a merchant
     * @param int $merchantId
     */
    public function __construct(int $merchantId)
    {
        $this->merchantId = $merchantId;
    }
    /**
     * Create a regular order
     *
     * @param array $orderDetails
     * @param array|null $customerDetails
     * @param string|null $redirectUrl
     * @return array
     * @throws Exception
     */
    public function createOrder(array $orderDetails, ?array $customerDetails = null, ?string $redirectUrl = null): array
    {
        $amount = $orderDetails['cost'];
        $merchantOrderId = $orderDetails['merchantOrderId'];
        // Check for duplicate order
        $this->checkDuplicateOrder($orderDetails['orderInfo']);

        Log::info('Order creation initiated', [
            'orderInfo' => $orderDetails['orderInfo'],
            'amount' => $amount,
            'orderDetails' => $orderDetails,
            'customerDetails' => $customerDetails,
            'redirectUrl' => $redirectUrl
        ]);

        // $payload = ['orderDetails' => $orderDetails,'amount' => $amount];
        $payload = [
            'orderDetails' => [
                'orderInfo' => $merchantOrderId ?? 'order_' . uniqid(),
                'currency' => $orderDetails['currency'],
                'amount' => $amount*100,
                // 'merchantId' => $orderDetails['merchantOrderId'],
            ],
            'customerDetails' => [
                'firstName' => $customerDetails['firstName'],
                'lastName' => $customerDetails['lastName'],
                'chMobile' => $customerDetails['chMobile'],
                'chEmail' => $customerDetails['chEmail']
            ],
            'redirectionUrl' => $redirectUrl
        ];

        if ($customerDetails) {
            $payload['customerDetails'] = $customerDetails;
        }
        if ($redirectUrl) {
            $payload['redirectionUrl'] = $redirectUrl;
        }
        Log::info('Payload ', ['payload' => $payload]);
        $response = $this->makeApiRequest('post', '/orderCreate', $payload);

        Log::info('Response ', ['response' => $response]);
        // Store order in database
        $this->storeOrder($orderDetails, $customerDetails, $response, 'order');

        return $response;
    }

    /**
     * Create a UPI order
     *
     * @param array $orderDetails
     * @param array|null $customerDetails
     * @param string|null $redirectUrl
     * @return array
     * @throws Exception
     */
    public function createUpiOrder(array $orderDetails, ?array $customerDetails = null, ?string $redirectUrl = null): array
    {
        $amount = $orderDetails['cost'];
        $merchantOrderId = $orderDetails['merchantOrderId'];
        // Check for duplicate order
        // $this->checkDuplicateOrder($orderDetails['orderInfo']);

        Log::info('Order creation initiated', [
            'orderInfo' => $orderDetails['orderInfo'],
            'amount' => $amount,
            'orderDetails' => $orderDetails,
            'customerDetails' => $customerDetails,
            'redirectUrl' => $redirectUrl
        ]);


        // $payload = ['orderDetails' => $orderDetails,'amount' => $amount];
        $payload = [
            'orderDetails' => [
                'orderInfo' => $merchantOrderId ?? 'order_' . uniqid(),
                'currency' => $orderDetails['currency'],
                'amount' => $amount*100,
                // 'merchantId' => $orderDetails['merchantOrderId'],
            ],
            'customerDetails' => [
                'firstName' => $customerDetails['firstName'],
                'lastName' => $customerDetails['lastName'],
                'chMobile' => $customerDetails['chMobile'],
                'chEmail' => $customerDetails['chEmail']
            ],
            'redirectionUrl' => $redirectUrl
            ];
        if ($customerDetails) {
            $payload['customerDetails'] = $customerDetails;
        }
        if ($redirectUrl) {
            $payload['redirectionUrl'] = $redirectUrl;
        }
        Log::info('Payload ', ['payload' => $payload]);
        $response = $this->makeApiRequest('post', '/createUpiOrder', $payload);

        // Store order in database
        $this->storeOrder($orderDetails, $customerDetails, $response, 'upi_order');

        return $response;
    }

    /**
     * Create a UPI order V2 with whitelisted accounts
     *
     * @param array $orderDetails
     * @param array|null $customerDetails
     * @param array|null $whitelistedAccounts
     * @param string|null $redirectUrl
     * @return array
     * @throws Exception
     */
    public function createUpiOrderV2(array $orderDetails, ?array $customerDetails = null, ?array $whitelistedAccounts = null, ?string $redirectUrl = null): array
    {
        // Check for duplicate order
        $this->checkDuplicateOrder($orderDetails['orderInfo']);

        Log::info('UPI V2 order creation initiated', [
            'orderInfo' => $orderDetails['orderInfo'],
            'amount' => $orderDetails['amount'],
            'whitelistedAccountsCount' => count($whitelistedAccounts ?? [])
        ]);

        // Prepare payload for V2 API
        $payload = ['orderDetails' => $orderDetails];
        
        if ($customerDetails) {
            $payload['customerDetails'] = $customerDetails;
        }
        
        if ($whitelistedAccounts) {
            $payload['whitelistedAccounts'] = $whitelistedAccounts;
        }
        
        if ($redirectUrl) {
            $payload['redirectionUrl'] = $redirectUrl;
        }

        $response = $this->makeApiRequest('post', '/v2/createUpiOrder', $payload);

        // Store order in database with whitelisted accounts info
        $this->storeOrder($orderDetails, $customerDetails, $response, 'upi_order_v2', $whitelistedAccounts);

        return $response;
    }

    /**
     * Check order status
     *
     * @param string $orderId
     * @return array
     * @throws Exception
     */
    public function checkOrderStatus(string $orderId): array
    {
        if (empty($orderId)) {
            throw new InvalidArgumentException('Order ID is required');
        }

        Log::info('Checking order status', ['orderId' => $orderId]);

        $response = $this->makeApiRequest('post', '/orderStatus', ['orderId' => $orderId]);

        // Update local order status if needed
        $this->updateLocalOrderStatus($orderId, $response);

        return $response;
    }

    /**
     * Process refund
     *
     * @param string $orderId
     * @param string $utr
     * @param string $rrn
     * @return array
     * @throws Exception
     */
    public function processRefund(string $orderId, string $utr, string $rrn): array
    {
        // Check if refund already exists
        $existingRefund = ArthpayRefund::where('arthpay_order_id', $orderId)->first();

        if ($existingRefund) {
            throw new Exception('Refund already processed for this order');
        }

        Log::info('Refund processing initiated', [
            'orderId' => $orderId,
            'utr' => $utr,
            'rrn' => $rrn
        ]);

        $endpoint = sprintf('/refund/%s/%s/%s', $orderId, $utr, $rrn);
        log::info('Refund API endpoint', ['endpoint' => $endpoint]);
        $response = $this->makeApiRequest('post', $endpoint);

        // Store refund record
        $this->storeRefund($orderId, $utr, $rrn, $response);

        return $response;
    }

    /**
     * Find order by token (handles multiple variations)
     *
     * @param string $orderToken
     * @return ArthpayOrder|null
     */
    public function findOrderByToken(string $orderToken): ?ArthpayOrder
    {
        $orderInfo = base64_decode($orderToken);
        
        if (!$orderInfo) {
            return null;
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
            $recentOrders = ArthpayOrder::whereIn('status_code', ['200', '201', '202'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
                
            Log::warning('Order not found for UPI QR generation', [
                'orderInfo' => $orderInfo,
                'cleanOrderInfo' => $cleanOrderInfo,
                'recent_orders' => $recentOrders,
                'timestamp' => now()->toDateTimeString()
            ]);
        }
        
        return $order;

    /**
     * Get order statistics and metrics
     *
     * @param array $filters
     * @return array
     */
}
    public function getOrderStatistics(array $filters = []): array
    {
        try {
            $query = ArthpayOrder::query();

            // Apply date filters
            if (!empty($filters['start_date'])) {
                $query->whereDate('created_at', '>=', $filters['start_date']);
            }

            if (!empty($filters['end_date'])) {
                $query->whereDate('created_at', '<=', $filters['end_date']);
            }

            // Apply status filters
            if (!empty($filters['status_codes'])) {
                $query->whereIn('status_code', $filters['status_codes']);
            }

            // Apply order type filters
            if (!empty($filters['order_types'])) {
                $query->whereIn('order_type', $filters['order_types']);
            }

            $stats = [
                'total_orders' => $query->count(),
                'successful_orders' => (clone $query)->where('status_code', 200)->count(),
                'failed_orders' => (clone $query)->whereNotIn('status_code', [200, 201, 202])->count(),
                'pending_orders' => (clone $query)->whereIn('status_code', [201, 202])->count(),
                'total_amount' => (clone $query)->where('status_code', 200)->sum('amount'),
                'average_amount' => (clone $query)->where('status_code', 200)->avg('amount'),
                'orders_by_type' => (clone $query)->groupBy('order_type')->selectRaw('order_type, count(*) as count')->pluck('count', 'order_type'),
                'orders_by_status' => (clone $query)->groupBy('status_code')->selectRaw('status_code, count(*) as count')->pluck('count', 'status_code'),
            ];

            return $stats;

        } catch (Exception $e) {
            Log::error('Failed to get order statistics', [
                'error' => $e->getMessage(),
                'filters' => $filters
            ]);
            throw new Exception('Failed to retrieve order statistics');
        }
    }

    /**
     * Get order details by merchant order ID
     *
     * @param string $merchantOrderId
     * @return ArthpayOrder|null
     */
    public function getOrderByMerchantId(string $merchantOrderId): ?ArthpayOrder
    {
        return ArthpayOrder::where('merchant_order_id', $merchantOrderId)->first();
    }

    /**
     * Get all orders with pagination
     *
     * @param array $filters
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getOrdersPaginated(array $filters = [], int $perPage = 15)
    {
        $query = ArthpayOrder::query();

        // Apply filters
        if (!empty($filters['merchant_order_id'])) {
            $query->where('merchant_order_id', 'like', '%' . $filters['merchant_order_id'] . '%');
        }

        if (!empty($filters['arthpay_order_id'])) {
            $query->where('arthpay_order_id', 'like', '%' . $filters['arthpay_order_id'] . '%');
        }

        if (!empty($filters['status_code'])) {
            $query->where('status_code', $filters['status_code']);
        }

        if (!empty($filters['order_type'])) {
            $query->where('order_type', $filters['order_type']);
        }

        if (!empty($filters['start_date'])) {
            $query->whereDate('created_at', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->whereDate('created_at', '<=', $filters['end_date']);
        }

        if (!empty($filters['customer_email'])) {
            $query->where('customer_email', 'like', '%' . $filters['customer_email'] . '%');
        }

        if (!empty($filters['customer_mobile'])) {
            $query->where('customer_mobile', 'like', '%' . $filters['customer_mobile'] . '%');
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get refunds with pagination
     *
     * @param array $filters
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getRefundsPaginated(array $filters = [], int $perPage = 15)
    {
        $query = ArthpayRefund::with(['transaction']);

        // Apply filters
        if (!empty($filters['arthpay_order_id'])) {
            $query->where('arthpay_order_id', 'like', '%' . $filters['arthpay_order_id'] . '%');
        }

        if (!empty($filters['utr'])) {
            $query->where('utr', 'like', '%' . $filters['utr'] . '%');
        }

        if (!empty($filters['refund_status'])) {
            $query->where('refund_status', $filters['refund_status']);
        }

        if (!empty($filters['start_date'])) {
            $query->whereDate('refund_date', '>=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $query->whereDate('refund_date', '<=', $filters['end_date']);
        }

        return $query->orderBy('refund_date', 'desc')->paginate($perPage);
    }

    /**
     * Bulk update order statuses (for maintenance/cleanup)
     *
     * @param array $criteria
     * @param array $updates
     * @return int Number of affected rows
     */
    public function bulkUpdateOrderStatus(array $criteria, array $updates): int
    {
        try {
            $query = ArthpayOrder::query();

            foreach ($criteria as $field => $value) {
                if (is_array($value)) {
                    $query->whereIn($field, $value);
                } else {
                    $query->where($field, $value);
                }
            }

            $affected = $query->update($updates);

            Log::info('Bulk order status update completed', [
                'criteria' => $criteria,
                'updates' => $updates,
                'affected_rows' => $affected
            ]);

            return $affected;

        } catch (Exception $e) {
            Log::error('Bulk order status update failed', [
                'error' => $e->getMessage(),
                'criteria' => $criteria,
                'updates' => $updates
            ]);
            throw new Exception('Failed to update order statuses');
        }
    }

    /**
     * Clean up expired orders (set status to expired)
     *
     * @return int Number of orders marked as expired
     */
    public function cleanupExpiredOrders(): int
    {
        try {
            $expiryMinutes = config('services.arthpay.order_expiry_minutes', 30);
            $expiryTime = now()->subMinutes($expiryMinutes);

            $affected = ArthpayOrder::where('created_at', '<', $expiryTime)
                ->whereIn('status_code', ['200', '201', '202'])
                ->whereNotIn('status_code', ['410']) // Don't update already expired
                ->update([
                    'status_code' => '410',
                    'status_message' => 'Order expired',
                    'updated_at' => now()
                ]);

            if ($affected > 0) {
                Log::info('Expired orders cleanup completed', [
                    'affected_orders' => $affected,
                    'expiry_minutes' => $expiryMinutes
                ]);
            }

            return $affected;

        } catch (Exception $e) {
            Log::error('Expired orders cleanup failed', [
                'error' => $e->getMessage()
            ]);
            return 0;
        }
    }

    /**
     * Get transaction details by UTR
     *
     * @param string $utr
     * @return PayinTransaction|null
     */
    public function getTransactionByUtr(string $utr): ?PayinTransaction
    {
        return PayinTransaction::where('utr', $utr)->first();
    }

    /**
     * Get transaction details by RRN
     *
     * @param string $rrn
     * @return PayinTransaction|null
     */
    public function getTransactionByRrn(string $rrn): ?PayinTransaction
    {
        return PayinTransaction::where('rrn', $rrn)->first();
    }

    /**
     * Validate customer details
     *
     * @param array $customerDetails
     * @throws InvalidArgumentException
     */
    public function validateCustomerDetails(array $customerDetails): void
    {
        if (!empty($customerDetails['chMobile']) && !preg_match('/^\d{10}$/', $customerDetails['chMobile'])) {
            throw new InvalidArgumentException('Mobile number must be 10 digits');
        }

        if (!empty($customerDetails['chEmail']) && !filter_var($customerDetails['chEmail'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email format');
        }

        if (!empty($customerDetails['firstName']) && strlen($customerDetails['firstName']) > 50) {
            throw new InvalidArgumentException('First name cannot exceed 50 characters');
        }

        if (!empty($customerDetails['lastName']) && strlen($customerDetails['lastName']) > 50) {
            throw new InvalidArgumentException('Last name cannot exceed 50 characters');
        }
    }

    /**
     * Validate whitelisted accounts for V2 API
     *
     * @param array $whitelistedAccounts
     * @throws InvalidArgumentException
     */
    public function validateWhitelistedAccounts(array $whitelistedAccounts): void
    {
        foreach ($whitelistedAccounts as $index => $account) {
            if (empty($account['accNo'])) {
                throw new InvalidArgumentException("Account number is required for whitelisted account at index {$index}");
            }

            // Validate VPA format if provided
            if (!empty($account['vpa']) && !filter_var($account['vpa'], FILTER_VALIDATE_EMAIL)) {
                throw new InvalidArgumentException("Invalid VPA format for whitelisted account at index {$index}");
            }

            // Validate IFSC format if provided
            if (!empty($account['ifscNo']) && !preg_match('/^[A-Z]{4}0[A-Z0-9]{6}$/', $account['ifscNo'])) {
                throw new InvalidArgumentException("Invalid IFSC code format for whitelisted account at index {$index}");
            }
        }
    }

    /**
     * Get dashboard metrics
     *
     * @param string $period 'today'|'week'|'month'|'year'
     * @return array
     */
    public function getDashboardMetrics(string $period = 'today'): array
    {
        try {
            $startDate = match($period) {
                'today' => now()->startOfDay(),
                'week' => now()->startOfWeek(),
                'month' => now()->startOfMonth(),
                'year' => now()->startOfYear(),
                default => now()->startOfDay()
            };

            $query = ArthpayOrder::where('created_at', '>=', $startDate);

            $metrics = [
                'period' => $period,
                'total_orders' => $query->count(),
                'successful_orders' => (clone $query)->where('status_code', 200)->count(),
                'failed_orders' => (clone $query)->whereNotIn('status_code', [200, 201, 202])->count(),
                'pending_orders' => (clone $query)->whereIn('status_code', [201, 202])->count(),
                'total_revenue' => (clone $query)->where('status_code', 200)->sum('amount'),
                'average_order_value' => (clone $query)->where('status_code', 200)->avg('amount'),
                'success_rate' => 0,
                'order_types' => (clone $query)->groupBy('order_type')->selectRaw('order_type, count(*) as count')->pluck('count', 'order_type')->toArray(),
                'hourly_distribution' => []
            ];

            // Calculate success rate
            if ($metrics['total_orders'] > 0) {
                $metrics['success_rate'] = round(($metrics['successful_orders'] / $metrics['total_orders']) * 100, 2);
            }

            // Get hourly distribution for today
            if ($period === 'today') {
                $metrics['hourly_distribution'] = (clone $query)
                    ->selectRaw('HOUR(created_at) as hour, count(*) as count')
                    ->groupBy('hour')
                    ->orderBy('hour')
                    ->pluck('count', 'hour')
                    ->toArray();
            }

            return $metrics;

        } catch (Exception $e) {
            Log::error('Failed to get dashboard metrics', [
                'error' => $e->getMessage(),
                'period' => $period
            ]);
            throw new Exception('Failed to retrieve dashboard metrics');
        }
    }

    /**
     * Export orders to CSV
     *
     * @param array $filters
     * @return string CSV content
     */
    public function exportOrdersToCsv(array $filters = []): string
    {
        try {
            $query = ArthpayOrder::query();

            // Apply same filters as pagination
            foreach ($filters as $field => $value) {
                if (!empty($value)) {
                    switch ($field) {
                        case 'merchant_order_id':
                        case 'arthpay_order_id':
                        case 'customer_email':
                        case 'customer_mobile':
                            $query->where($field, 'like', '%' . $value . '%');
                            break;
                        case 'status_code':
                        case 'order_type':
                            $query->where($field, $value);
                            break;
                        case 'start_date':
                            $query->whereDate('created_at', '>=', $value);
                            break;
                        case 'end_date':
                            $query->whereDate('created_at', '<=', $value);
                            break;
                    }
                }
            }

            $orders = $query->orderBy('created_at', 'desc')->get();

            // Generate CSV content
            $csvContent = "Order ID,ArthPay Order ID,Order Type,Amount,Currency,Status Code,Status Message,Customer Name,Customer Email,Customer Mobile,Created At,Updated At\n";

            foreach ($orders as $order) {
                $customerName = trim(($order->customer_first_name ?? '') . ' ' . ($order->customer_last_name ?? ''));
                
                $csvContent .= sprintf(
                    "%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s\n",
                    $this->escapeCsvField($order->merchant_order_id),
                    $this->escapeCsvField($order->arthpay_order_id),
                    $this->escapeCsvField($order->order_type),
                    $order->amount,
                    $this->escapeCsvField($order->currency),
                    $order->status_code,
                    $this->escapeCsvField($order->status_message),
                    $this->escapeCsvField($customerName),
                    $this->escapeCsvField($order->customer_email),
                    $this->escapeCsvField($order->customer_mobile),
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->updated_at->format('Y-m-d H:i:s')
                );
            }

            Log::info('Orders exported to CSV', [
                'total_orders' => $orders->count(),
                'filters' => $filters
            ]);

            return $csvContent;

        } catch (Exception $e) {
            Log::error('Failed to export orders to CSV', [
                'error' => $e->getMessage(),
                'filters' => $filters
            ]);
            throw new Exception('Failed to export orders');
        }
    }

    /**
     * Check system health and connectivity
     *
     * @return array
     */
    public function checkSystemHealth(): array
    {
        $health = [
            'status' => 'healthy',
            'checks' => [],
            'timestamp' => now()->toISOString()
        ];

        try {
            // Check database connectivity
            $health['checks']['database'] = [
                'status' => 'ok',
                'message' => 'Database connection successful',
                'orders_count' => ArthpayOrder::count()
            ];
        } catch (Exception $e) {
            $health['checks']['database'] = [
                'status' => 'error',
                'message' => 'Database connection failed: ' . $e->getMessage()
            ];
            $health['status'] = 'unhealthy';
        }

        try {
            // Check ArthPay API connectivity
            $this->ensureConfig();
            $health['checks']['arthpay_api'] = [
                'status' => 'ok',
                'message' => 'ArthPay configuration loaded successfully'
            ];
        } catch (Exception $e) {
            $health['checks']['arthpay_api'] = [
                'status' => 'error',
                'message' => 'ArthPay configuration error: ' . $e->getMessage()
            ];
            $health['status'] = 'unhealthy';
        }

        try {
            // Check QR service connectivity
            $testQr = $this->generateQrCodeDataUrl('test');
            $health['checks']['qr_service'] = [
                'status' => 'ok',
                'message' => 'QR code service accessible'
            ];
        } catch (Exception $e) {
            $health['checks']['qr_service'] = [
                'status' => 'warning',
                'message' => 'QR code service issue: ' . $e->getMessage()
            ];
        }

        return $health;
    }

    /**
     * Escape CSV field to prevent CSV injection and handle special characters
     *
     * @param string|null $field
     * @return string
     */
    private function escapeCsvField(?string $field): string
    {
        if ($field === null) {
            return '';
        }

        // If the field contains comma, newline, or double quote, wrap in quotes and escape quotes
        if (strpbrk($field, ",\"\n") !== false) {
            return '"' . str_replace('"', '""', $field) . '"';
        }

        return $field;
    }

    /**
     * Ensure ArthPay configuration is present
     *
     * @throws Exception
     */
    private function ensureConfig(): void
    {
        // Load PayinGateway for ArthPay
        $payinGateway = \App\Models\PayinGateway::where('code', '101')->where('is_active', true)->first();
        if (!$payinGateway) {
            throw new Exception('Active ArthPay gateway configuration missing in payin_gateways table.');
        }

        // Load MerchantPayinGateway for this merchant and gateway
        $merchantGateway = \App\Models\MerchantPayinGateway::where('merchant_id', $this->merchantId)
            ->where('payin_gateway_id', $payinGateway->id)
            ->where('is_active',true)
            ->first();
        if (!$merchantGateway) {
            throw new Exception('ArthPay merchant credentials missing in merchant_payin_gateways table.');
        }
        
        $this->baseUrl = $payinGateway->api_endpoint ?? $payinGateway->config['base_url'] ?? null;
        $this->clientId = $merchantGateway->merchant_key ?? null;
        $this->clientSecret = $merchantGateway->secret_key ?? null;
        Log::info('ArthPay configuration', [
            'baseUrl' => $this->baseUrl,
            'clientId' => $this->clientId,
            'clientSecret' => $this->clientSecret
        ]);

        if (!$this->baseUrl || !$this->clientId || !$this->clientSecret) {
            throw new Exception('ArthPay configuration incomplete. Please check payin_gateways and merchant_payin_gateways tables.');
        }
    }

    /**
     * Get common headers for ArthPay API
     *
     * @return array
     */
    private function getAuthHeaders(): array
    {
        return [
            // 'x-client-id'     => config('services.arthpay.client_id'),
            // 'x-client-secret' => config('services.arthpay.client_secret'),
             'x-client-id'     => $this->clientId,
            'x-client-secret' => $this->clientSecret,
            'Accept'          => 'application/json',
            'Content-Type'    => 'application/json',
        ];
    }

    /**
     * Make HTTP request to ArthPay API
     *
     * @param string $method
     * @param string $endpoint
     * @param array  $payload
     * @return array
     * @throws Exception
     */
    // private function makeApiRequest(string $method, string $endpoint, array $payload = []): array
    // {
    //     $this->ensureConfig();

    //     // $baseUrl = rtrim(config('services.arthpay.base_url'), '/');
    //     $baseUrl = rtrim($this->baseUrl);
    //     $url     = $baseUrl . $endpoint;

    //     Log::info('ArthPay API Request', [
    //         'method'   => strtoupper($method),
    //         'endpoint' => $endpoint,
    //         'payload'  => $payload
    //     ]);

    //     $response = Http::timeout(30)
    //         ->withHeaders($this->getAuthHeaders())
    //         ->{$method}($url, $payload);

    //     Log::info('ArthPay API Response', [
    //         'status' => $response->status(),
    //         'body'   => $response->json()
    //     ]);

    //     if ($response->failed()) {
    //         Log::error('ArthPay API Failed', [
    //             'status' => $response->status(),
    //             'body'   => $response->body()
    //         ]);
    //         throw new Exception("ArthPay API failed with status {$response->status()}: " . $response->body());
    //     }
        
    //     $res = $response->json();

    //     // Handle both response formats
    //     $body = $res['body'] ?? $res;

    //     if (!isset($body['statusCode'])) {
    //         throw new \Exception('Invalid ArthPay response: ' . json_encode($res));
    //     }

    //     // Add orderInfo as transaction_id
    //     $body['transaction_id'] = $this->payload['orderDetails']['orderInfo'];
    
    //     return $body;

    //     // return $response->json();
    // }

    private function makeApiRequest(string $method, string $endpoint, array $payload = []): array
{
    $this->ensureConfig();

    $baseUrl = rtrim($this->baseUrl);
    $url     = $baseUrl . $endpoint;

    Log::info('ArthPay API Request', [
        'method'   => strtoupper($method),
        'endpoint' => $endpoint,
        'payload'  => $payload
    ]);

    $response = Http::timeout(30)
        ->withHeaders($this->getAuthHeaders())
        ->{$method}($url, $payload);

    Log::info('ArthPay API Response', [
        'status' => $response->status(),
        'body'   => $response->json()
    ]);

    if ($response->failed()) {
        Log::error('ArthPay API Failed', [
            'status' => $response->status(),
            'body'   => $response->body()
        ]);
        throw new Exception("ArthPay API failed with status {$response->status()}: " . $response->body());
    }

    // $res = $response->json();

    // // Handle both formats (sometimes body key, sometimes flat)
    // $body = $res['body'] ?? $res;

    // if (!isset($body['statusCode'])) {
    //     throw new \Exception('Invalid ArthPay response: ' . json_encode($res));
    // }

    // // Preserve ArthPay msg as merchant_reference_id
    // $msg = $body['msg'] ?? null;
    // // if ($msg) {
    // //     $body['merchant_reference_id'] = $msg;
    // // }

    // // Remove msg so it won’t leak in outward API response
    // // unset($body['msg']);

    // // Only set transaction_id if orderDetails exists in payload
    // if (isset($payload['orderDetails']['orderInfo'])) {
    //     $body['transaction_id'] = $payload['orderDetails']['orderInfo'];
    // } elseif (isset($payload['orderInfo'])) {
    //     $body['transaction_id'] = $payload['orderInfo'];
    // }

    // return $body;
    return $response->json();
    
}

    /*
     * =============================================================
     * Implementation of PayInInterface
     * =============================================================
     */
    public function initiate(array $data): array
    {
        // Expecting $data to contain orderDetails and optionally customerDetails / redirectUrl
        return $this->createOrder(
            $data['orderDetails'] ?? $data,
            $data['customerDetails'] ?? null,
            $data['redirectUrl'] ?? null
        );
    }

    /**
     * Initiate a UPI order (used by API layer)
     *
     * @param array $data Should contain orderDetails, customerDetails, currency, vpa, redirectUrl
     * @return array
     */
    public function initiateUpi(array $data): array
    {
        return $this->createUpiOrder(
            $data['orderDetails'] ?? [
                'orderInfo' => $data['orderDetails']['merchantOrderId'] ,
                'amount' => $data['amount'] ?? $data['orderDetails']['amount'] ?? 0,
                'currency' => $data['currency'] 
            ],
            $data['customerDetails'] ?? null,
            $data['redirectionUrl'] ?? null
        );
    }

    public function checkStatus(string $orderId): array
    {
        return $this->checkOrderStatus($orderId);
    }


    public function refund(array $data): array
    {
        return $this->processRefund(
            $data['orderId'] ?? ($data['order_id'] ?? ''),
            $data['utr'] ?? ($data['UTR'] ?? ''),
            $data['rrn'] ?? ($data['RRN'] ?? '')
        );
    }

    public function handleRedirect(array $query): array
    {
        return $this->processRedirection($query['txnData'] ?? ($query['txndata'] ?? ''));
    }

    public function handleSettlement(array $payload): array
    {
        // ArthPay does not provide a dedicated settlement webhook yet
        Log::info('Settlement payload received (noop)', ['payload' => $payload]);
        return ['success' => true, 'message' => 'No settlement handling required'];
    }

    /**
     * Check if order is expired
     *
     * @param ArthpayOrder $order
     * @return bool
     */
    public function isOrderExpired(ArthpayOrder $order): bool
    {
        $expiryMinutes = config('services.arthpay.order_expiry_minutes', 30);
        $isExpired = $order->created_at->diffInMinutes(now()) > $expiryMinutes;

        if ($isExpired && $order->status_code !== '410') {
            $order->update(['status_code' => '410']);
        }

        return $isExpired;
    }

    /**
     * Get order status with transaction details
     *
     * @param string $orderToken
     * @return array
     */
    public function getOrderStatusWithDetails(string $orderToken): array
    {
        $orderInfo = base64_decode($orderToken);
        
        if (!$orderInfo) {
            throw new InvalidArgumentException('Invalid order token');
        }

        $order = Order::where('order_info', $orderInfo)->first();

        if (!$order) {
            throw new Exception('Order not found');
        }

        // Check if order is expired
        if ($this->isOrderExpiredLegacy($order)) {
            return [
                'status' => 'EXPIRED',
                'message' => 'Order has expired. Please create a new order.',
                'order' => $order
            ];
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

                return [
                    'status' => 'SUCCESS',
                    'message' => 'Payment completed successfully!',
                    'order' => $order,
                    'transaction' => [
                        'utr' => $latestTransaction->utr,
                        'amount' => $latestTransaction->amount / 100,
                        'payment_mode' => $latestTransaction->payment_mode,
                        'transaction_date' => $latestTransaction->transaction_date?->format('Y-m-d H:i:s'),
                        'customer_name' => $latestTransaction->customer_name,
                        'vpa' => $latestTransaction->vpa
                    ]
                ];
            }

            if ($latestTransaction->is_failed) {
                // Update order status if not already updated
                if ($order->status !== 'FAILED') {
                    $order->update(['status' => 'FAILED']);
                }

                return [
                    'status' => 'FAILED',
                    'message' => 'Payment failed. Please try again.',
                    'order' => $order,
                    'transaction' => [
                        'status_msg' => $latestTransaction->status_msg,
                        'status_code' => $latestTransaction->status_code
                    ]
                ];
            }

            if ($latestTransaction->is_cancelled) {
                return [
                    'status' => 'CANCELLED',
                    'message' => 'Payment was cancelled.',
                    'order' => $order,
                    'transaction' => [
                        'status_msg' => $latestTransaction->status_msg
                    ]
                ];
            }
        }

        // Still pending
        $expiryMinutes = config('services.arthpay.order_expiry_minutes', 30);
        return [
            'status' => 'PENDING',
            'message' => 'Waiting for payment...',
            'order' => $order,
            'timeRemaining' => max(0, $expiryMinutes * 60 - $order->created_at->diffInSeconds(now()))
        ];
    }

    /**
     * Generate UPI QR code for existing order
     *
     * @param string $orderToken
     * @return array
     * @throws Exception
     */
    public function generateUpiQrCode(string $orderToken): array
    {
        $order = $this->findOrderByToken($orderToken);

        if (!$order) {
            // Log recent orders for debugging
            $this->logRecentOrdersForDebugging($orderToken);
            throw new Exception('Order not found or already processed. Please check the order ID and try again.');
        }

        // Check if order is expired
        if ($this->isOrderExpired($order)) {
            throw new Exception('Order has expired');
        }

        // If UPI link already exists, return it
        if ($order->upi_deeplink && $order->arthpay_order_id) {
            Log::info('Returning existing UPI link', [
                'orderInfo' => $order->merchant_order_id,
                'arthpayOrderId' => $order->arthpay_order_id,
                'age_minutes' => $order->updated_at->diffInMinutes(now())
            ]);

            $expiryMinutes = config('services.arthpay.order_expiry_minutes', 30);
            
            return [
                'success' => true,
                'upiLink' => $order->upi_deeplink,
                'qrCode' => $this->generateQrCodeDataUrl($order->upi_deeplink),
                'amount' => (float)$order->amount,
                'orderId' => $order->merchant_order_id,
                'arthpayOrderId' => $order->arthpay_order_id,
                'expiryTime' => $order->expires_at ? strtotime($order->expires_at) : $order->created_at->addMinutes($expiryMinutes)->timestamp
            ];
        }

        // If we reach here, the order exists but has no UPI link
        Log::error('Order found but missing UPI details', [
            'orderId' => $order->id,
            'orderInfo' => $order->merchant_order_id,
            'hasUpiDeeplink' => !empty($order->upi_deeplink),
            'hasArthpayOrderId' => !empty($order->arthpay_order_id)
        ]);
        
        throw new Exception('Order exists but is missing UPI details. Please create a new order.');
    }

    /**
     * Retry payment for an existing order
     *
     * @param string $orderToken
     * @return bool
     * @throws Exception
     */
    public function retryPayment(string $orderToken): bool
    {
        $orderInfo = base64_decode($orderToken);
        
        if (!$orderInfo) {
            throw new InvalidArgumentException('Invalid order token');
        }

        $order = Order::where('order_info', $orderInfo)->first();

        if (!$order) {
            throw new Exception('Order not found');
        }

        // Reset order status for retry
        $order->update([
            'status' => 'PENDING',
            'checkout_url' => null, // Force regeneration of UPI link
            'arthpay_order_id' => null
        ]);

        Log::info('Payment retry initiated', ['orderInfo' => $orderInfo]);

        return true;
    }

    /**
     * Get order details for checkout
     *
     * @param string $orderToken
     * @return array
     * @throws Exception
     */
    public function getOrderForCheckout(string $orderToken): array
    {
        $orderInfo = base64_decode($orderToken);
        
        if (!$orderInfo) {
            throw new InvalidArgumentException('Invalid order token');
        }
        
        // Find order in database
        $order = Order::where('order_info', $orderInfo)
                     ->whereIn('status', ['CREATED', 'PENDING', 'SUCCESS'])
                     ->first();

        if (!$order) {
            throw new Exception('Order not found or already processed');
        }

        // Check if order is expired
        $expiryMinutes = config('services.arthpay.order_expiry_minutes', 30);
        if ($order->created_at->diffInMinutes(now()) > $expiryMinutes) {
            $order->update(['status_code' => '410']);
            throw new Exception('Order has expired. Please create a new order.');
        }

        // Generate UPI QR code if needed
        $qrCodeUrl = null;
        if (in_array($order->status, ['CREATED', 'PENDING']) && $order->upi_link) {
            $qrCodeUrl = $this->generateQrCodeDataUrl($order->upi_link);
        }

        return [
            'order' => $order,
            'orderToken' => $orderToken,
            'expiryTime' => $order->expires_at ? strtotime($order->expires_at) : $order->created_at->addMinutes($expiryMinutes)->timestamp,
            'qrCodeUrl' => $qrCodeUrl
        ];
    }

    /**
     * Get successful order details
     *
     * @param string $orderToken
     * @return array
     * @throws Exception
     */
    public function getSuccessfulOrder(string $orderToken): array
    {
        $orderInfo = base64_decode($orderToken);
        
        if (!$orderInfo) {
            throw new InvalidArgumentException('Invalid order token');
        }

        $order = Order::where('order_info', $orderInfo)->first();

        if (!$order) {
            throw new Exception('Order not found');
        }

        if ($order->status !== 'SUCCESS') {
            throw new Exception('Payment not completed successfully');
        }

        $transaction = $order->latestTransaction;

        if (!$transaction || !$transaction->is_successful) {
            throw new Exception('Transaction details not found');
        }

        Log::info('Success page data retrieved', [
            'orderInfo' => $orderInfo,
            'utr' => $transaction->utr
        ]);

        return [
            'order' => $order,
            'transaction' => $transaction,
            'orderToken' => $orderToken
        ];
    }

    /**
     * Get failed order details
     *
     * @param string $orderToken
     * @return array
     */
    public function getFailedOrder(string $orderToken): array
    {
        $orderInfo = base64_decode($orderToken);
        
        $order = null;
        $transaction = null;

        if ($orderInfo) {
            $order = Order::where('order_info', $orderInfo)->first();
            $transaction = $order?->latestTransaction;
        }

        Log::info('Failure page data retrieved', [
            'orderInfo' => $orderInfo,
            'orderFound' => $order !== null
        ]);

        return [
            'order' => $order,
            'transaction' => $transaction,
            'orderToken' => $orderToken
        ];
    }

    /**
     * Process redirection data from ArthPay
     *
     * @param string $txnDataEncoded
     * @return array
     * @throws Exception
     */
    public function processRedirection(string $txnDataEncoded): array
    {
        if (!$txnDataEncoded) {
            throw new InvalidArgumentException('Missing txnData');
        }

        $txnData = json_decode(base64_decode($txnDataEncoded), true);
        
        if (!$txnData) {
            throw new InvalidArgumentException('Invalid txnData format');
        }

        // Log minimal data for security
        Log::info("Arthpay Redirection Data", [
            'orderId' => $txnData['orderId'] ?? 'unknown',
            'status' => $txnData['status'] ?? 'unknown'
        ]);

        return [
            'success' => true,
            'status' => 'redirect_received',
            'data' => [
                'orderId' => $txnData['orderId'] ?? null,
                'status' => $txnData['status'] ?? null,
                'message' => $txnData['msg'] ?? null
            ]
        ];
    }

    /**
     * Generate QR code data URL from UPI link
     *
     * @param string $upiLink
     * @return string
     */
    public function generateQrCodeDataUrl(string $upiLink): string
    {
        try {
            $qrSize = config('services.arthpay.qr_size', 256);
            $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?" . http_build_query([
                'size' => $qrSize . 'x' . $qrSize,
                'data' => $upiLink,
                'format' => 'png',
                'ecc' => 'M' // Error correction level
            ]);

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
     * Create whitelisted account array for V2 API
     *
     * @param string $accNo
     * @param string|null $ifscNo
     * @param string|null $vpa
     * @return array
     */
    public function createWhitelistedAccount(string $accNo, ?string $ifscNo = null, ?string $vpa = null): array
    {
        $account = ['accNo' => $accNo];
        if ($ifscNo) {
            $account['ifscNo'] = $ifscNo;
        }
        if ($vpa) {
            $account['vpa'] = $vpa;
        }
        return $account;
    }

    /**
     * Validate order details
     *
     * @param array $orderDetails
     * @throws InvalidArgumentException
     */
    public function validateOrderDetails(array $orderDetails): void
    {
        $required = ['orderInfo', 'currency', 'amount'];
        
        foreach ($required as $field) {
            if (empty($orderDetails[$field])) {
                throw new InvalidArgumentException("Required field '{$field}' is missing in orderDetails");
            }
        }

        // Validate amount
        if (!is_numeric($orderDetails['amount']) || $orderDetails['amount'] <= 0) {
            throw new InvalidArgumentException('Amount must be a positive number');
        }

        // Validate currency
        if ($orderDetails['currency'] !== 'INR') {
            throw new InvalidArgumentException('Currency must be INR');
        }

        // Validate orderInfo length
        $orderInfoLength = strlen($orderDetails['orderInfo']);
        if ($orderInfoLength < 6 || $orderInfoLength > 40) {
            throw new InvalidArgumentException('Order info must be between 6-40 characters');
        }
    }

    // ==================== PRIVATE HELPER METHODS ====================

    /**
     * Check for duplicate order
     *
     * @param string $orderInfo
     * @throws Exception
     */
    private function checkDuplicateOrder(string $orderInfo): void
    {
        $existingOrder = Order::where('order_info', $orderInfo)->first();

        if ($existingOrder) {
            throw new Exception('Order already exists - This order ID has already been used');
        }
    }

    /**
     * Store order in database with all details
     *
     * @param array $orderDetails
     * @param array|null $customerDetails
     * @param array $response
     * @param string $orderType
     * @param array|null $whitelistedAccounts
     */
    private function storeOrder(array $orderDetails, ?array $customerDetails, array $response, string $orderType = 'order', ?array $whitelistedAccounts = null): void
    {
        try {
            Log::info('ArthPay Order stored', [
                'orderDetails' => $orderDetails,
                'customerDetails' => $customerDetails,
                'response' => $response,
                'orderType' => $orderType,
                'whitelistedAccounts' => $whitelistedAccounts
            ]);
            DB::transaction(function () use ($orderDetails, $customerDetails, $response, $orderType, $whitelistedAccounts) {
                if (isset($response['statusCode'])) {
                    // 1. Store in the original Order model (legacy compatibility)
                    if ($response['statusCode'] === 200) {
                        Order::create([
                            'order_info' => $orderDetails['merchantOrderId'],
                            'merchant_order_id' => $orderDetails['orderInfo'],
                            'merchant_id' => request('merchant_id'),
                            'amount' => $orderDetails['cost'],
                            'currency' => $orderDetails['currency'],
                            'status' => 'CREATED',
                            'payin_gateway' => 101,
                            'payin_gateway_code' => 101,
                            'order_details' => $orderDetails,
                            'customer_details' => $customerDetails,
                            'arthpay_order_id' => $response['msg'] ?? null,
                            'checkout_url' => $response['obj'] ?? null,
                        ]);
                    

                    // Create merchant payin record
                    \App\Models\MerchantPayin::create([
                        'apicode' => 101,
                        'payin_partner' => 'ArthPay',
                        'merchant_transaction_id' => $orderDetails['orderInfo'],
                        'orderinfo' =>  $orderDetails['merchantOrderId'],
                        'merchant_reference_id' => $response['msg'] ?? null,
                        'amount' => $orderDetails['cost'],
                        'status' => 'CREATED',
                        'merchant_id' => request('merchant_id'),
                        // 'merchant_id' => $orderDetails['merchant_id'] ?? null,
                        'request_body' => json_encode([
                            'orderDetails' => $orderDetails,
                            'customerDetails' => $customerDetails
                        ]),
                        'response_body' => json_encode($response),
                    ]);

                    // 2. Store in the new ArthpayOrder model
                    $arthpayOrder = new ArthpayOrder([
                        'merchant_order_id' => $orderDetails['orderInfo'],
                        'orderinfo' => $orderDetails['merchantOrderId'],
                        'arthpay_order_id' => $response['msg'] ?? null,
                        'order_type' => $orderType,
                        'amount' => $orderDetails['cost'],
                        'currency' => $orderDetails['currency'] ?? 'INR',
                        'status_code' => $response['statusCode'],
                        'status_message' => $response['msg'] ?? null,
                        'request_payload' => [
                            'orderDetails' => $orderDetails,
                            'customerDetails' => $customerDetails,
                            'whitelistedAccounts' => $whitelistedAccounts
                        ],
                        'response_payload' => $response,
                        'expires_at' => now()->addMinutes(config('services.arthpay.order_expiry_minutes', 30))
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

                    // Store whitelisted accounts for V2
                    if (!empty($whitelistedAccounts)) {
                        $arthpayOrder->whitelisted_accounts = $whitelistedAccounts;
                    }

                    $arthpayOrder->save();

                    Log::info('Order stored successfully', [
                        'orderInfo' => $orderDetails['merchantOrderId'],
                        'arthpayOrderId' => $response['msg'] ?? null,
                        'orderType' => $orderType,
                        'statusCode' => $response['statusCode']
                    ]);
                }
            }
            });
        } catch (Exception $e) {
            Log::error('Failed to store order in database', [
                'error' => $e->getMessage(),
                'orderInfo' => $orderDetails['merchantOrderId'] ?? 'unknown',
                'trace' => $e->getTraceAsString()
            ]);
            throw new Exception('Failed to store order data');
        }
    }

    /**
     * Store refund record
     *
     * @param string $orderId
     * @param string $utr
     * @param string $rrn
     * @param array $response
     */
    private function storeRefund(string $orderId, string $utr, string $rrn, array $response): void
    {
        try {
            // Find the transaction first
            $transaction = PayinTransaction::where('arthpay_order_id', $orderId)->first();
            
            if (!$transaction) {
                Log::warning('Transaction not found for refund', ['orderId' => $orderId]);
                return;
            }

            ArthpayRefund::create([
                'transaction_id' => $transaction->id,
                'arthpay_order_id' => $orderId,
                'utr' => $utr,
                'rrn' => $rrn,
                'refund_amount' => $transaction->amount, // Use transaction amount
                'refund_status' => $response['statusCode'] === 200 ? 'SUCCESS' : 'FAILED',
                'refund_response' => $response,
                'refund_date' => now(),
            ]);

            Log::info('Refund stored successfully', [
                'orderId' => $orderId,
                'utr' => $utr,
                'status' => $response['statusCode'] === 200 ? 'SUCCESS' : 'FAILED'
            ]);

        } catch (Exception $e) {
            Log::error('Failed to store refund in database', [
                'error' => $e->getMessage(),
                'orderId' => $orderId
            ]);
            throw new Exception('Failed to store refund data');
        }
    }

    /**
     * Update local order status based on API response
     *
     * @param string $orderId
     * @param array $response
     */
    private function updateLocalOrderStatus(string $orderId, array $response): void
    {
        try {
            $order = ArthpayOrder::where('arthpay_order_id', $orderId)->first();
            
            if ($order && isset($response['statusCode'])) {
                $order->update([
                    'status_code' => $response['statusCode'],
                    'status_message' => $response['msg'] ?? null,
                    'updated_at' => now()
                ]);

                Log::debug('Local order status updated', [
                    'orderId' => $orderId,
                    'statusCode' => $response['statusCode']
                ]);
            }
        } catch (Exception $e) {
            Log::error('Failed to update local order status', [
                'error' => $e->getMessage(),
                'orderId' => $orderId
            ]);
        }
    }

    /**
     * Check if legacy order is expired
     *
     * @param Order $order
     * @return bool
     */
    private function isOrderExpiredLegacy(Order $order): bool
    {
        $expiryMinutes = config('services.arthpay.order_expiry_minutes', 30);
        $isExpired = $order->created_at->diffInMinutes(now()) > $expiryMinutes;

        if ($isExpired && $order->status_code !== '410') {
            $order->update(['status_code' => '410']);
        }

        return $isExpired;
    }

    /**
     * Log recent orders for debugging when order not found
     *
     * @param string $orderToken
     */
    private function logRecentOrdersForDebugging(string $orderToken): void
    {
        $orderInfo = base64_decode($orderToken);
        $cleanOrderInfo = preg_replace('/^UPI_/i', '', $orderInfo);
        
        $recentOrders = ArthpayOrder::whereIn('status_code', ['200', '201', '202'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->pluck('merchant_order_id', 'id')
            ->toArray();
            
        Log::warning('Order not found', [
            'orderToken' => $orderToken,
            'recentOrders' => $recentOrders
        ]);
    }
    /**
     * Handle payment callback from gateway
     *
     * @param array $data The callback payload
     * @return array
     */
    public function handleCallback(array $data): array
    {
        try {
            $ip = request()->ip();
            $userAgent = request()->userAgent();
            
            // If data is empty, try to get it from request
            if (empty($data) && request()->has('txnData')) {
                $txnData = request()->query('txnData');
                $decoded = base64_decode($txnData);
                $data = json_decode($decoded, true) ?: [];
            }
            
            // Log the raw request data with IP and user agent
            $xForwardedFor = request()->header('x-forwarded-for');
            Log::info('Initial Callback Request:', [
                'ip' => $ip,
                'x_forwarded_for' => $xForwardedFor,
                'user_agent' => $userAgent,
                'data' => $this->sanitizeCallbackData($data)
            ]);
            
            // Validate callback structure
            if (!isset($data['callbackType'])) {
                Log::warning('Callback missing callbackType', ['ip' => $ip]);
                return ['error' => 'Missing callbackType', 'status' => 'error'];
            }

            // Optional: Verify webhook signature if ArthPay provides one
            // $this->verifyWebhookSignature($data);

            switch ($data['callbackType']) {
                case 'TRANSACTION':
                    return $this->handleTransactionCallback($data);
                case 'SETTLEMENT':
                    return $this->handleSettlementCallback($data);
                default:
                    Log::warning('Unknown callback type received', [
                        'callbackType' => $data['callbackType'],
                        'ip' => $ip
                    ]);
                    // Fall back to legacy handle method if needed
                    return $this->handleLegacyCallback($data);
            }

        } catch (\Exception $e) {
            $ip = request()->ip();
            Log::error('Callback processing failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'ip' => $ip,
                'data' => $data ?? null
            ]);
            return [
                'status' => 'error',
                'message' => 'Callback processing failed',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Handle legacy callback format
     * 
     * @param array $data
     * @return array
     */
    protected function handleLegacyCallback(array $data): array
    {
        try {
            // Try to process as a direct payment callback
            if (isset($data['orderId']) || isset($data['status'])) {
                return $this->handleTransactionCallback($data);
            }
            
            return [
                'status' => 'error',
                'message' => 'Unsupported callback format',
                'data' => $data
            ];
        } catch (\Exception $e) {
            Log::error('Legacy callback processing failed', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);
            
            return [
                'status' => 'error',
                'message' => 'Failed to process legacy callback',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Get client IP from request
     * 
     * @return string
     */
    protected function getClientIp(?Request $request = null): string
    {
        $request = $request ?? request();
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
            $redirectionurl=MerchantPayinWebhook::where('merchant_id',$order->merchant_id)->first();
log::info('Redirection URL:', ['url' => $redirectionurl->webhook_url]);
            return redirect()->away($redirectionurl->webhook_url);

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
    
    /**
     * Handle transaction callback from payment gateway
     * 
     * @param array $data
     * @param Request|null $request
     * @return array
     */
    private function handleTransactionCallback(array $data, $request = null): array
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
                $error = 'Missing required transaction fields';
                Log::warning($error, [
                    'orderId' => $arthpayOrderId,
                    'status' => $statusCode
                ]);
                return [
                    'status' => 'error',
                    'message' => $error,
                    'code' => 400
                ];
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
                return [
                    'status' => 'success',
                    'message' => 'Already processed',
                    'code' => 200
                ];
            }

            // Find local order by arthpay_order_id
            $order = Order::where('arthpay_order_id', $arthpayOrderId)->first();

            if (!$order) {
                // Fallback to check order_info for backward compatibility
                $order = Order::where('order_info', $arthpayOrderId)->first();
                
                if (!$order) {
                    $error = "Order not found for ArthPay Order ID: {$arthpayOrderId}";
                    Log::warning($error, [
                        'arthpayOrderId' => $arthpayOrderId,
                        'search_columns' => ['arthpay_order_id', 'order_info']
                    ]);
                    return [
                        'status' => 'error',
                        'message' => 'Order not found',
                        'code' => 404
                    ];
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
                    'apicode' => $data['apiCode'] ?? 101,
                    'ip' => request()->ip(),
                    'request_body' => json_encode($data),
                    'response_body' => json_encode($data['response'] ?? []),
                    'narration' => $data['msg'] ?? 'Transaction processed',
                    'error' => $data['error'] ?? null,
                    'payin_partner' => 'ArthPay',
                    'total_amount' => $data['amount'] ?? 0,
                    'transaction_date' => $data['transactionDate'] ?? now(),
                ];
                info('MerchantPayin Data', $merchantPayinData);

                // Check if merchant payin already exists
                $merchantPayin = MerchantPayin::where('merchant_reference_id', $merchantPayinData['merchant_reference_id'])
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

                return [
                    'status' => 'success',
                    'message' => 'Transaction callback processed',
                    'code' => 200,
                    'data' => [
                        'orderId' => $order->id,
                        'status' => $newStatus,
                        'amount' => $data['amount'] ?? 0
                    ]
                ];

            } catch (Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (Exception $e) {
            $error = 'Transaction callback processing failed: ' . $e->getMessage();
            Log::error($error, [
                'arthpayOrderId' => $arthpayOrderId ?? 'unknown',
                'trace' => $e->getTraceAsString()
            ]);
            return [
                'status' => 'error',
                'message' => 'Transaction processing failed',
                'error' => $e->getMessage(),
                'code' => 500
            ];
        }
    }

    /**
     * Handle settlement callback from payment gateway
     * 
     * @param array $data
     * @return array
     */
    private function handleSettlementCallback(array $data): array
    {
        try {
            $arthpayOrderId = $data['orderId'] ?? null;

            if (!$arthpayOrderId) {
                $error = 'Settlement callback missing orderId';
                Log::warning($error);
                return [
                    'status' => 'error',
                    'message' => 'Missing settlement orderId',
                    'code' => 400
                ];
            }

            // Check for duplicate settlement
            $existingSettlement = Settlement::where('arthpay_order_id', $arthpayOrderId)->first();

            if ($existingSettlement) {
                Log::info('Duplicate settlement callback ignored', [
                    'arthpayOrderId' => $arthpayOrderId
                ]);
                return [
                    'status' => 'success',
                    'message' => 'Already processed',
                    'code' => 200
                ];
            }

            // Find local order
            $order = Order::where('order_info', $arthpayOrderId)->first();
      $arthpayOrderIdorg = $order->arthpay_order_id;
            if (!$order) {
                $error = "Order not found for settlement: {$arthpayOrderId}";
                Log::warning($error, [
                    'arthpayOrderId' => $arthpayOrderId
                ]);
                return [
                    'status' => 'error',
                    'message' => 'Order not found',
                    'code' => 404
                ];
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

            return [
                'status' => 'success',
                'message' => 'Settlement callback processed',
                'code' => 200,
                'data' => [
                    'settlementId' => $settlement->id,
                    'orderId' => $order->id,
                    'amount' => $data['amount'] ?? 0
                ]
            ];

        } catch (Exception $e) {
            $error = 'Settlement callback processing failed: ' . $e->getMessage();
            Log::error($error, [
                'arthpayOrderId' => $arthpayOrderId ?? 'unknown',
                'trace' => $e->getTraceAsString()
            ]);
            return [
                'status' => 'error',
                'message' => 'Settlement processing failed',
                'error' => $e->getMessage(),
                'code' => 500
            ];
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
        