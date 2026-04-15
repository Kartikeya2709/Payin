<?php

namespace App\Services\PayIn;

use App\Services\PayIn\Gateways\PayInInterface;
use App\Services\PayIn\Gateways\ArthPayService;
use Illuminate\Support\Arr;
use Illuminate\Contracts\Container\BindingResolutionException;
use InvalidArgumentException;
use Illuminate\Support\Facades\Log;
/**
 * Factory responsible for resolving the correct Pay-In gateway implementation
 * that adheres to the PayInInterface contract.
 */
class PayInGatewayFactory
{
    /**
     * Gateway code => concrete implementation mapping.
     *
     * @var array<string, class-string<PayInInterface>>
     */
    protected array $map = [];

    public function __construct()
    {
        // Use array union operator (+) to preserve numeric keys
        $this->map = [
            101 => ArthPayService::class,
            'testing' => \App\Services\PayIn\Gateways\TestingService::class,
            // Add other gateways here
            // 'razorpay' => RazorpayService::class,
        ];
    }

    /**
     * Resolve gateway by its code.
     *
     * @param string $gatewayCode
     * @return PayInInterface
     *
     * @throws InvalidArgumentException|BindingResolutionException
     */
    // public function make(string $gatewayCode): PayInInterface
    // {
    //     $gatewayCode = strtolower($gatewayCode);

    //     $class = Arr::get($this->map, $gatewayCode);

    //     if (!$class) {
    //         throw new InvalidArgumentException("Unsupported Pay-In gateway: {$gatewayCode}");
    //     }

    //     return app()->make($class);
    // }

    public function make(string $gatewayCode, ?int $merchantId = null): PayInInterface
    {
        Log::info('PayInGatewayFactory make', [
            'gatewayCode' => $gatewayCode,
            'merchantId' => $merchantId,
            'original_map' => $this->map
        ]);
        
        // Convert numeric string to integer for comparison
        if (is_numeric($gatewayCode)) {
            $gatewayCode = (int)$gatewayCode;
        }
        Log::info('Gateway code after conversion', ['gatewayCode' => $gatewayCode, 'type' => gettype($gatewayCode)]);
        
        // Convert map keys to integers where applicable for proper comparison
        $normalizedMap = collect($this->map)->mapWithKeys(function($value, $key) {
            return [is_numeric($key) ? (int)$key : $key => $value];
        })->all();
        Log::info('Normalized Map', [
            'map' => $normalizedMap,
            'keys' => array_keys($normalizedMap),
            'key_types' => array_map('gettype', array_keys($normalizedMap))
        ]);

        $class = Arr::get($normalizedMap, $gatewayCode);
        Log::info('Gateway Class', ['class' => $class]);

        if (!$class) {
            throw new InvalidArgumentException("Unsupported Pay-In gateway: {$gatewayCode}");
        }

        // If the class is ArthPayService, pass merchantId
        if ($class === \App\Services\PayIn\Gateways\ArthPayService::class) {
            if (!$merchantId) {
                throw new InvalidArgumentException("merchantId is required for ArthPayService");
            }
            return new $class($merchantId);
        }

        return app()->make($class);
    }
}
