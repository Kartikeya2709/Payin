<?php

namespace App\Services;


use App\Models\MerchantPayinWebhook;
use App\Models\PayinWebhookDelivery;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Order;

class WebhookProxyService
{
    /**
     * Forward callback to merchant webhook URL 
     *
     * @param int $merchantId
     * @param array $payload
     * @param string $eventType
     * @return array
     */
    public function forwardCallback(int $merchantId, array $payload, string $eventType = 'payment.callback')
    {
        Log::info('Starting webhook forwarding', [
            'merchant_id' => $merchantId,
            'event_type' => $eventType,
            'payload' => $payload,
        ]);

        // Get active webhooks for this merchant and event type
        $webhooks = MerchantPayinWebhook::where('merchant_id', $merchantId)
            ->where('status', 1)
            ->get();

        Log::info('Active webhooks fetched', [
            'count' => $webhooks->count(),
        ]);

        $results = [];
        
        foreach ($webhooks as $webhook) {
            try {
                Log::info('Processing webhook', [
                    'webhook_id' => $webhook->id,
                    'url' => $webhook->webhook_url,
                ]);

                // Generate and add signature to payload
                $payloadToSend = array_merge($payload, [
                    'webhook_id' => (string) $webhook->id,
                    'timestamp' => now()->toIso8601String(),
                    'signature' => $this->generateSignature($payload),
                ]);

                Log::info('Sending webhook request', [
                    'url' => $webhook->webhook_url,
                    'headers' => [
                        // 'X-Webhook-Signature' => $signature,
                        'X-Webhook-Event' => $eventType,
                    ],
                    'payload' => $payloadToSend,
                ]);

                // Send webhook
                $response = Http::timeout(15)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        // 'X-Webhook-Signature' => $signature,
                        'X-Webhook-Event' => $eventType,
                        'X-Webhook-Delivery' => (string) Str::uuid(),
                    ])
                    ->post($webhook->webhook_url, $payloadToSend);

                Log::info('Webhook response received', [
                    'webhook_id' => $webhook->id,
                    'status_code' => $response->status(),
                    'response' => $response->json() ?? $response->body(),
                ]);

                // Log delivery
                $this->logWebhookDelivery($webhook, $payload, [
                    'status_code' => $response->status(),
                    'response' => $response->json() ?? $response->body(),
                    'success' => $response->successful(),
                ]);

                $results[] = [
                    'webhook_id' => $webhook->id,
                    'url' => $webhook->webhook_url,
                    'status' => $response->successful() ? 'delivered' : 'failed',
                    'status_code' => $response->status(),
                    'response' => $response->json() ?? $response->body(),
                ];

            } catch (\Exception $e) {
                Log::error('Webhook delivery failed', [
                    'webhook_id' => $webhook->id ?? null,
                    'url' => $webhook->webhook_url ?? null,
                    'error' => $e->getMessage(),
                    'payload' => $payload,
                ]);

                $this->logWebhookDelivery($webhook, $payload, [
                    'status_code' => 500,
                    'response' => ['error' => $e->getMessage()],
                    'success' => false,
                ]);

                $results[] = [
                    'webhook_id' => $webhook->id ?? null,
                    'url' => $webhook->webhook_url ?? null,
                    'status' => 'failed',
                    'error' => $e->getMessage(),
                ];
            }
        }

        Log::info('Webhook forwarding finished', [
            'merchant_id' => $merchantId,
            'event_type' => $eventType,
            'results' => $results,
        ]);

        return $results;
    }

    /**
     * Generate a unique signature for the payload
     *
     * @param array $payload
     * @return string
     */
    protected function generateSignature(array $payload): string
    {
        // Create a unique signature based on payload content and timestamp
        $dataToSign = json_encode($payload) . now()->toIso8601String();
        return hash('sha256', $dataToSign);
    }

    /**
     * Log webhook delivery attempt
     *
     * @param MerchantPayinWebhook $webhook
     * @param array $payload
     * @param array $response
     * @return void
     */
    protected function logWebhookDelivery(MerchantPayinWebhook $webhook, array $payload, array $response): void
    {
        try {
            Log::info('Logging webhook delivery', [
                'merchant_webhook_id' => $webhook->id,
                'status_code' => $response['status_code'],
                'success' => $response['success'] ?? false,
            ]);

            PayinWebhookDelivery::create([
                'merchant_webhook_id' => $webhook->id,
                'payload' => is_array($payload) ? json_encode($payload) : $payload,
                'response_body' => is_array($response['response'] ?? null) ? json_encode($response['response']) : ($response['response'] ?? ''),
                'status_code' => $response['status_code'] ?? 500,
                'error_message' => !($response['success'] ?? false) ? (is_array($response['response']['error'] ?? null) ? json_encode($response['response']['error']) : ($response['response']['error'] ?? 'Unknown error')) : null,
                'attempt_count' => 1,
                'status' => ($response['success'] ?? false) ? 'success' : 'failed',
                'in_queue' => false,
                'next_attempt_after' => now()->addSeconds(5)
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log webhook delivery', [
                'error' => $e->getMessage(),
                'webhook_id' => $webhook->id ?? null,
            ]);
        }
    }

    /**
     * Verify webhook signature
     *
     * @param string $signature
     * @param array $payload
     * @return bool
     */
    public function verifySignature(string $signature, array $payload): bool
    {
        $generated = $this->generateSignature($payload);
        $valid = hash_equals($generated, $signature);

        Log::debug('Verifying webhook signature', [
            'provided_signature' => $signature,
            'generated_signature' => $generated,
            'valid' => $valid,
        ]);

        return $valid;
    }
}
