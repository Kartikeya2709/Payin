<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\PayIn\Gateways\ArthPayService;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\PayinApiController;
use Illuminate\Support\Facades\Log;

class ProcessWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $webhookData;
    protected $gatewayCode;
    protected $merchantId;

    /**
     * Create a new job instance.
     */
    public function __construct(array $webhookData, string $gatewayCode, int $merchantId)
    {
        $this->webhookData = $webhookData;
        $this->gatewayCode = $gatewayCode;
        $this->merchantId = $merchantId;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        try {
            // Create PayInGatewayFactory instance
            $factory = app()->make('App\Services\PayIn\PayInGatewayFactory');
            
            // Get gateway instance
            $gateway = $factory->make($this->gatewayCode, $this->merchantId);
            
            // Handle gateway callback
            $callbackResult = $gateway->handleCallback($this->webhookData);
            
            // Create request instance for payment callback
            $request = new Request($this->webhookData);
            
            // Handle payment callback
            $controller = app()->make(PayinApiController::class);

            
            $controller->handlePaymentCallback($request);
            
            return $callbackResult;
        } catch (\Exception $e) {
            Log::error('Webhook job processing failed', [
                'error' => $e->getMessage(),
                'data' => $this->webhookData
            ]);
            throw $e;
        }
    }
}
