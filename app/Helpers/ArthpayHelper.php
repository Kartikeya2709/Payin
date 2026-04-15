<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;
use InvalidArgumentException;

class ArthpayHelper
{
    protected static $baseUrl;
    protected static $clientId;
    protected static $clientSecret;

    public static function init()
    {
        self::$baseUrl = config('services.arthpay.base_url');
        self::$clientId = config('services.arthpay.client_id');
        self::$clientSecret = config('services.arthpay.client_secret');
        
        if (!self::$baseUrl || !self::$clientId || !self::$clientSecret) {
            throw new Exception('ArthPay configuration missing. Check your config/services.php');
        }
    }

    protected static function headers()
    {
        return [
            'x-client-id' => self::$clientId,
            'x-client-secret' => self::$clientSecret,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];
    }

    protected static function makeRequest(string $method, string $endpoint, array $payload = [])
    {
        self::init();
        
        Log::info('ArthPay API Request', [
            'method' => $method,
            'endpoint' => $endpoint,
            'payload' => $payload
        ]);

        $response = Http::timeout(30)
            ->withHeaders(self::headers())
            ->$method(self::$baseUrl . $endpoint, $payload);

        Log::info('ArthPay API Response', [
            'status' => $response->status(),
            'body' => $response->json()
        ]);

        if ($response->failed()) {
            Log::error('ArthPay API Failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
            throw new Exception("ArthPay API failed with status {$response->status()}: " . $response->body());
        }
        $data['extra_info'] = 'something more';
        return $response->json($data);
    }

    public static function createOrder(array $orderDetails, ?array $customerDetails = null, ?string $redirectUrl = null)
    {
        // Validate required fields
        self::validateOrderDetails($orderDetails);

        $payload = ['orderDetails' => $orderDetails];
        
        if ($customerDetails) {
            $payload['customerDetails'] = $customerDetails;
        }
        
        if ($redirectUrl) {
            $payload['redirectionUrl'] = $redirectUrl;
        }

        return self::makeRequest('post', '/orderCreate', $payload);
    }

    public static function createUpiOrder(array $orderDetails, ?array $customerDetails = null, ?string $redirectUrl = null)
    {
        self::validateOrderDetails($orderDetails);

        $payload = ['orderDetails' => $orderDetails];
        
        if ($customerDetails) {
            $payload['customerDetails'] = $customerDetails;
        }
        
        if ($redirectUrl) {
            $payload['redirectionUrl'] = $redirectUrl;
        }

        return self::makeRequest('post', '/createUpiOrder', $payload);
    }

    public static function createUpiOrderV2(array $orderDetails, ?array $customerDetails = null, ?string $redirectUrl = null)
    {
        self::validateOrderDetails($orderDetails);

        $payload = ['orderDetails' => $orderDetails];
        
        if ($customerDetails) {
            $payload['customerDetails'] = $customerDetails;
        }
        
        if ($redirectUrl) {
            $payload['redirectionUrl'] = $redirectUrl;
        }

        return self::makeRequest('post', '/v2/createUpiOrder', $payload);
    }

    public static function checkStatus(string $orderId)
    {
        if (empty($orderId)) {
            throw new InvalidArgumentException('Order ID is required');
        }

        return self::makeRequest('post', '/orderStatus', ['orderId' => $orderId]);
    }

    public static function refund(string $orderId, string $utr, string $rrn, float $amount)
    {
        if (empty($orderId) || empty($utr) || empty($rrn) || empty($amount)) {
            throw new InvalidArgumentException('Order ID, UTR, RRN, and amount are all required for refund');
        }

        self::init();
        
        $url = self::$baseUrl . "/refund/{$orderId}/{$utr}/{$rrn}";
        
        Log::info('ArthPay Refund Request', [
            'orderId' => $orderId,
            'utr' => $utr,
            'rrn' => $rrn,
            'amount' => $amount
        ]);

        $response = Http::timeout(30)
            ->withHeaders(self::headers())
            ->post($url, [
                'amount' => $amount
            ]);

        if ($response->failed()) {
            Log::error('ArthPay Refund Failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
            throw new Exception("ArthPay refund failed: " . $response->body());
        }

        return $response->json();
    }

    protected static function validateOrderDetails(array $orderDetails)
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

    // Helper method to create whitelisted accounts for V2
    public static function createWhitelistedAccount(string $accNo, ?string $ifscNo = null, ?string $vpa = null): array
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
}