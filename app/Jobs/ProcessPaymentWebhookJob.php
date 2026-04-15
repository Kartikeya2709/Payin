<?php

namespace App\Jobs;

use App\Services\WebhookProxyService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\Order;

class ProcessPaymentWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $merchantId;
    protected $payload;
    protected $eventType;
    protected $maxAttempts = 3;
    protected $webhookProxyService;
    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var array
     */
    public $backoff = [30, 60, 300]; // 30s, 1min, 5min

    public function __construct($merchantId, array $payload, $eventType = 'payment.callback')
    {
        $this->merchantId = $merchantId;
        $this->payload = $payload;
        $this->eventType = $eventType;
        $this->webhookProxyService = app(WebhookProxyService::class);
        Log::info('ProcessPaymentWebhookJob constructor', [
            'merchantId' => $merchantId,
            'payload' => $payload,
            'eventType' => $eventType
        ]);
    }

    public function handle()
    {
        try {
            $results = $this->webhookProxyService->forwardCallback(
                $this->merchantId,
                $this->payload,
                $this->eventType
            );

            // Log the results
            foreach ($results as $result) {
                if (($result['status'] ?? 'failed') === 'failed') {
                    throw new \Exception(sprintf(
                        'Webhook delivery failed to %s: %s',
                        $result['url'] ?? 'unknown',
                        $result['error'] ?? 'Unknown error'
                    ));
                }
            }

        } catch (\Exception $e) {
            Log::error('Error processing webhook job', [
                'merchant_id' => $this->merchantId,
                'event_type' => $this->eventType,
                'payload' => $this->payload,
                'error' => $e->getMessage(),
                'attempt' => $this->attempts(),
                'trace' => $e->getTraceAsString()
            ]);

            // Re-throw to trigger a retry (up to max attempts)
            throw $e;
        }
    }

    /**
     * Calculate the number of seconds to wait before retrying the job.
     *
     * @return array
     */
    public function backoff()
    {
        return $this->backoff;
    }
}
