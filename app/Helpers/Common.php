<?php

namespace App\Helpers;

class Common 
{
    /**
     * Generate a unique order ID in format PNAP{merchantId}{date}{uniqueNumber}
     * Example: PNAP01250828001
     * 
     * @param int $merchantId Merchant ID (will be padded to 2 digits)
     * @return string Generated order ID
     */

    public static function generateUniqueOrderId($merchantId = 1, $gateway = 'AP')
{
    $formattedMerchantId = str_pad($merchantId, 2, '0', STR_PAD_LEFT);
    $date = date('dmy');

    // Combine microtime + random number to avoid collisions
    $microTime = explode('.', microtime(true));
    $random = mt_rand(100, 999); // Extra randomness

    $uniquePart = substr($microTime[1] . $random, 0, 6); // 6 digits from microseconds + random

    return 'PN' . strtoupper($gateway) . $formattedMerchantId . $date . $uniquePart;
}

public static function generateUniqueUpiOrderId($merchantId = 1, $gateway )
{
    $formattedMerchantId = str_pad($merchantId, 2, '0', STR_PAD_LEFT);
    $date = date('dmy');

    // Combine microtime + random number to avoid collisions
    $microTime = explode('.', microtime(true));
    $random = mt_rand(100, 999); // Extra randomness

    $uniquePart = substr($microTime[1] . $random, 0, 6); // 6 digits from microseconds + random

    return 'PNUPI' . strtoupper($gateway) . $formattedMerchantId . $date . $uniquePart;
}


    public static function getSlags($items, $level = 3) {
        $slags = [];
        
        foreach ($items as $item) {
            if (isset($item['slag'])) {
                $slags[] = $item['slag'];
            }
            // Recursively traverse child elements up to the given level
            if (isset($item['child']) && is_array($item['child']) && $level > 1) {
                $slags = array_merge($slags, self::getSlags($item['child'], $level - 1));
            }
        }

        return $slags;
    }
    public static function maskVPA($vpa) {
        $parts = explode("@", $vpa); // Split username and UPI provider
        if (count($parts) === 2) {
            $username = $parts[0];
            $domain = $parts[1];
    
            // Mask part of the username (show only first and last character)
            if (strlen($username) > 2) {
                $masked = substr($username, 0, 2) . str_repeat('*', strlen($username) - 2);
            } else {
                $masked = substr($username, 0, 1) . '*';
            }
    
            return $masked . "@" . $domain;
        }
        return $vpa;
    }
    // Example Usage
    // $vpa = "example@upi";
    // echo maskVPA($vpa);  // Output: ex******@upi
    
    /**
     * Get the appropriate badge color class for a status
     *
     * @param string $status
     * @return string
     */
    public static function getStatusBadgeColor($status)
    {
        if (empty($status)) {
            return 'secondary';
        }
        
        $status = strtoupper($status);
        
        switch ($status) {
            case 'SUCCESS':
            case 'COMPLETED':
            case 'SUCCESSFUL':
            case 'PAID':
                return 'success';
                
            case 'PENDING':
            case 'PROCESSING':
            case 'INITIATED':
            case 'AWAITING_PAYMENT':
            case 'PENDING_VERIFICATION':
                return 'warning';
                
            case 'FAILED':
            case 'REJECTED':
            case 'DECLINED':
            case 'CANCELLED':
            case 'EXPIRED':
            case 'ERROR':
                return 'danger';
                
            case 'REFUNDED':
            case 'PARTIALLY_REFUNDED':
            case 'REVERSED':
            case 'CHARGEBACK':
                return 'info';
                
            case 'ON_HOLD':
            case 'UNDER_REVIEW':
                return 'primary';
                
            default:
                return 'secondary';
        }
    }
}