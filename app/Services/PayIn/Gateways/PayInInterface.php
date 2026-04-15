<?php

namespace App\Services\PayIn\Gateways;

interface PayInInterface
{
    public function initiate(array $data): array;

    public function initiateUpi(array $data): array;

    public function checkStatus(string $orderId): array;

    public function handleCallback(array $payload): array;

    public function refund(array $data): array;

    public function handleRedirect(array $query): array;

    public function handleSettlement(array $payload): array;
}
