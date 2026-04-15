<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Setting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Jobs\ProcessRazorpayWebhook;
use App\Jobs\ProcessFlipzipWebhook;
use Illuminate\Support\Facades\Log;
use App\Jobs\LogWebhookApiJob;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Exp;

class WebhookController extends Controller
{
    public function handle_Razorpay_Webhook(Request $request)
    {
        $error = null;
        try {
            $secret = env('RAZORPAY_WEBHOOK_SECRET');

            // Validate Razorpay webhook signature
            $signature = $request->header('X-Razorpay-Signature');
            $payload = $request->getContent();

            // if (!$this->verifySignature($payload, $signature, $secret)) {
            //     return response()->json(['message' => 'Invalid signature'], 403);
            // }
            // Dispatch the job to handle the webhook asynchronously
            ProcessRazorpayWebhook::dispatch($request->all());
        } catch (\Exception $e) {
            $error = $e->getMessage();
        }
        $httpMethod = $request->method();
        $requestBody = $request->all();
        $headers = $request->headers->all();
        $user_agent = $request->header('User-Agent');
        $ipAddress = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? request()->ip();

        $logData = [
            'webhook_type' => 'Razorpay',
            'headers' => $headers,
            'user_agent' => $user_agent,
            'ip_address' => $ipAddress,
            'http_method' => $httpMethod,
            'request_body' => $requestBody,
            'error_message' => $error,
            'is_successful' => $error ? false : true
        ];
        LogWebhookApiJob::dispatch($logData);
        if($error) {
            return response()->json(['message' => $error], 403);   
        }
        return response()->json(['message' => 'Webhook received']);
    }

    private function verifySignature($payload, $signature, $secret)
    {
        $generatedSignature = hash_hmac('sha256', $payload, $secret);
        return hash_equals($generatedSignature, $signature);
    }
    public function handle_FlipZik_Webhook(Request $request)
    {
        $error = null;
        try {
            $secret = Setting::get('flipzip_webhook_secret');
            // Validate Flipzip webhook signature
            $signature = $request->header('signature');
            $timestampAndSignature = $this->extractTimestampAndSignature($signature);
            $timestamp = $timestampAndSignature['timestamp'];
            $signature = $timestampAndSignature['signature'];
            $compactJson = json_encode($request->all(), JSON_UNESCAPED_SLASHES);
            $signed_payload = $timestamp . '.' . $compactJson;
            $expectedSignature = base64_encode(hash_hmac('sha256', $signed_payload , $secret, true));
            if (!hash_equals($signature, $expectedSignature)) {
                throw new \Exception('Invalid signature');
            }
            // Dispatch the job to handle the webhook asynchronously
            ProcessFlipzipWebhook::dispatch($request->all());
        } catch (\Exception $e) {
            $error = $e->getMessage();
        }
        $httpMethod = $request->method();
        $requestBody = $request->all();
        $headers = $request->headers->all();
        $user_agent = $request->header('User-Agent');
        $ipAddress = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? request()->ip();

        $logData = [
            'webhook_type' => 'FlipZik',
            'headers' => $headers,
            'user_agent' => $user_agent,
            'ip_address' => $ipAddress,
            'http_method' => $httpMethod,
            'request_body' => $requestBody,
            'error_message' => $error,
            'is_successful' => $error ? false : true
        ];
        LogWebhookApiJob::dispatch($logData);
        if($error) {
            return response()->json(['message' => $error], 403);   
        }
        return response()->json(['message' => 'Webhook received']);
    }
    protected function extractTimestampAndSignature($signatureHeader)
    {
        $elements = explode(',', $signatureHeader); // Split by comma
        $timestamp = null;
        $signature = null;

        foreach ($elements as $element) {
            [$prefix, $value] = explode('=', $element, 2) + [null, null]; // Split by equal sign

            if ($prefix === 't') {
                $timestamp = $value;
            } elseif ($prefix === 'v0') {
                $signature = $value;
            }
        }

        return [
            'timestamp' => $timestamp,
            'signature' => $signature, // Could be multiple signatures
        ];
    }
}
