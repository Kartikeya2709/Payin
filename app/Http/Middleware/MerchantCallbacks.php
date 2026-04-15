<?php

namespace App\Http\Middleware;

use App\Jobs\LogPgCallbackJob;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MerchantCallbacks
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);
        $ipAddress = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? request()->ip();
        // Process the request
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
            'headers' => $headers,
            'endpoint' => $endpoint,
            'user_agent' => $user_agent,
            'ip_address' => $ipAddress,
            'http_method' => $httpMethod,
            'status_code' => $statusCode,
            'request_body' => $requestBody,
            'response_body' => $responseBody,
            'response_time' => $responseTime,
        ];

        LogPgCallbackJob::dispatch($logData);

        return $response;

    }
}
