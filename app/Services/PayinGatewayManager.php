<?php

namespace App\Services;

use App\Models\PayinGateway;
use Illuminate\Support\Facades\Log;

class PayinGatewayManager
{
    /**
     * Get the current active/default pay-in gateway
     * @return PayinGateway|null
     */
    public function getActiveGateway()
    {
        return PayinGateway::getActiveGateway();
    }

    /**
     * Get all gateways
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all()
    {
        return PayinGateway::orderBy('created_at', 'desc')->get();
    }

    /**
     * Enable or disable a gateway
     * @param PayinGateway $gateway
     * @param bool $active
     * @return bool
     */
    public function setActive(PayinGateway $gateway, bool $active)
    {
        $gateway->is_active = $active;
        // If disabling and it was default, unset default
        if (!$active && $gateway->is_default) {
            $gateway->is_default = false;
        }
        return $gateway->save();
    }

    /**
     * Set a gateway as default (must be active)
     * @param PayinGateway $gateway
     * @return bool
     */
    public function setDefault(PayinGateway $gateway)
    {
        if (!$gateway->is_active) {
            throw new \Exception('Cannot set an inactive gateway as default.');
        }
        $gateway->setAsDefault();
        return true;
    }

    /**
     * Switch gateway (business logic for routing)
     * @param string|null $gatewayCode
     * @return PayinGateway|null
     */
    public function switchGateway(?string $gatewayCode = null)
    {
        if ($gatewayCode) {
            $gateway = PayinGateway::where('code', $gatewayCode)->active()->first();
            if ($gateway) {
                return $gateway;
            }
        }
        return $this->getActiveGateway();
    }
}
