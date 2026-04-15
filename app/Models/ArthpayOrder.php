<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ArthpayOrder extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'merchant_order_id',
        'arthpay_order_id',
        'order_type',
        'amount',
        'currency',
        'status_code',
        'status_message',
        'msg',
        'obj',
        'redirect_url',
        'upi_deeplink',
        'qr_code_url',
        'customer_first_name',
        'customer_last_name',
        'customer_mobile',
        'customer_email',
        'request_payload',
        'response_payload',
        'expires_at',
        'orderinfo',
        
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'request_payload' => 'array',
        'response_payload' => 'array',
        'expires_at' => 'datetime',
        'status_code' => 'integer',
    ];

    /**
     * Get the merchant that owns the order.
     */
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    /**
     * Get the transaction associated with the order.
     */
    public function transaction()
    {
        return $this->hasOne(Transaction::class, 'merchant_order_id', 'merchant_order_id');
    }

    /**
     * Scope a query to only include orders of a given type.
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('order_type', $type);
    }

    /**
     * Scope a query to only include successful orders.
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status_code', 200);
    }

    /**
     * Check if the order is successful.
     */
    public function isSuccessful(): bool
    {
        return $this->status_code === 200;
    }

    /**
     * Get the order amount in rupees.
     */
    public function getAmountInRupees(): float
    {
        return (float) $this->amount / 100; // Convert from paisa to rupees
    }

    /**
     * Get the UPI deeplink for this order.
     */
    public function getUpiDeeplink(): ?string
    {
        return $this->upi_deeplink;
    }

    /**
     * Get the redirect URL for this order.
     */
    public function getRedirectUrl(): ?string
    {
        return $this->redirect_url;
    }

    /**
     * Create a new order from API response.
     */
    public static function createFromApiResponse(
        array $apiResponse,
        array $requestData,
        string $orderType = 'order'
    ): self {
        $order = new self([
            'order_type' => $orderType,
            'status_code' => $apiResponse['statusCode'] ?? null,
            'status_message' => $apiResponse['msg'] ?? null,
            'request_payload' => $requestData,
            'response_payload' => $apiResponse,
        ]);

        // Set order IDs
        if ($orderType === 'order') {
            $order->merchant_order_id = $requestData['orderDetails']['orderInfo'] ?? null;
            $order->arthpay_order_id = $apiResponse['msg'] ?? null;
            $order->redirect_url = $apiResponse['obj'] ?? null;
        } else {
            $order->merchant_order_id = $requestData['orderDetails']['orderInfo'] ?? null;
            $order->arthpay_order_id = $apiResponse['msg'] ?? null;
            $order->upi_deeplink = $apiResponse['obj'] ?? null;
        }

        // Set amount and currency
        $order->amount = $requestData['orderDetails']['amount'] ?? 0;
        $order->currency = $requestData['orderDetails']['currency'] ?? 'INR';

        // Set customer details if available
        if (isset($requestData['customerDetails'])) {
            $customer = $requestData['customerDetails'];
            $order->customer_first_name = $customer['firstName'] ?? null;
            $order->customer_last_name = $customer['lastName'] ?? null;
            $order->customer_mobile = $customer['chMobile'] ?? null;
            $order->customer_email = $customer['chEmail'] ?? null;
        }

        // Set expiry (default to 30 minutes from now)
        $order->expires_at = now()->addMinutes(30);

        return $order;
    }
}
