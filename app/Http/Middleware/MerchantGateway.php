<?php

namespace App\Http\Middleware;

use App\Helpers\Setting;
use App\Jobs\LogMerchantApiJob;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use App\Models\Merchant;
use App\Models\MerchantApiKey;
use App\Models\MerchantIp;
use App\Models\MerchantApiLog;
use App\Models\PayinGateway;
use Illuminate\Support\Facades\Log;
class MerchantGateway
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);
        $apiKey    = $request->header('api-Key');
        $secretKey = $request->header('secret-Key');
        $ipAddress = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? request()->ip();

        // validate API Key, using api_key and status is 1
        $merchantApiKey = MerchantApiKey::where('api_key', $apiKey)->where('status', 1)->first();
        Log::info('Merchant API Key', ['apiKey' => $apiKey, 'merchantApiKey' => $merchantApiKey]);
        Log::info('Merchant IP', ['ipAddress' => $ipAddress]);
        if (!$merchantApiKey) {
            return response()->json(['message' => 'Invalid API Key'], 401);
        }

        $merchantSecretKey = MerchantApiKey::where('secret_key', $secretKey)->where('status', 1)->first();
        Log::info('Merchant Secret Key', ['merchantSecretKey' => $merchantSecretKey]);
        if (!$merchantSecretKey) {
            return response()->json(['message' => 'Invalid Secret Key'], 401);
        }

        // Check if the merchant is enabled
        $merchant = Merchant::where('id', $merchantApiKey->merchant_id)
            ->where('status', 1)
            ->first();
        if (!$merchant) {
            return response()->json(['message' => 'Merchant is not enabled'], 403);
        }

        $merchantid = Merchant::where('id', $merchantApiKey->merchant_id)->first(); 
        Log::info('Merchant ID', ['merchantid' => $merchantid]);
        $gatewaycode = $request->input('gateway');

        // $gateway = PayinGateway::where('code', $gatewaycode)->first()->name;
        // Log::info('Gateway', ['gateway' => $gateway]);

        Log::info('Gateway Code', ['gatewaycode' => $gatewaycode]);

        // Validate IP Address
        $merchantIp = MerchantIp::where('merchant_id', $merchantApiKey->merchant_id)
            ->where('ip_address', $ipAddress)->where('is_active', 1)
            ->first();
        if (!$merchantIp) {
            return response()->json(['message' => 'IP Address not allowed','IP' => $ipAddress], 403);
        }

        // Add merchant and gateway data to the request
        $request->merge([
            'merchant_id' => $merchant->id,
            'merchant_ip' => $merchantIp->ip_address,
            'secret_key'  => $merchantApiKey->secret_key,
            // 'gateway'     => $gateway, // Default to ARTHPAY if not provided
            'gatewaycode' => $gatewaycode
        ]);
        $response = $next($request);

        $endTime = microtime(true);
        $responseTime = $endTime - $startTime;

        $endpoint = $request->path();
        $httpMethod = $request->method();
        $requestBody = $request->all();
        $statusCode = $response->getStatusCode();
        $responseBody = $response->getContent();
        $headers = $request->headers->all();
        $user_agent = $request->header('User-Agent');

        $logData = [
            'merchant_id' => $merchant->id,
            'api_key' => $apiKey,
            'headers' => $headers,
            'endpoint' => $endpoint,
            'user_agent' => $user_agent,
            'ip_address' => $ipAddress,
            'http_method' => $httpMethod,
            'status_code' => $statusCode,
            'request_body' => $requestBody,
            'response_body' => $responseBody,
            'response_time' => $responseTime,
            // 'gateway' => $gateway,
            'gatewaycode' => $gatewaycode
        ];

        LogMerchantApiJob::dispatch($logData);

        return $response;

    }
}
