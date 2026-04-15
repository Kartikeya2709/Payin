<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - {{ $customPage->business_name ?? 'PayNinja' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: {{ $customPage->theme_color ?? '#28a745' }};
            --success-color: #28a745;
        }
        
        body {
            background: linear-gradient(135deg, var(--success-color), #20c997);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .success-container {
            max-width: 500px;
            width: 100%;
            padding: 0 1rem;
        }
        
        .success-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            text-align: center;
            animation: bounceIn 0.8s ease-out;
        }
        
        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .success-header {
            background: var(--success-color);
            color: white;
            padding: 3rem 2rem 2rem;
            position: relative;
        }
        
        .success-icon {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: var(--success-color);
            font-size: 3rem;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }
        
        .success-body {
            padding: 2rem;
        }
        
        .amount-display {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--success-color);
            margin: 1rem 0;
        }
        
        .transaction-details {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1.5rem;
            margin: 2rem 0;
            text-align: left;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .detail-label {
            color: #6c757d;
            font-weight: 500;
        }
        
        .detail-value {
            font-weight: 600;
            color: #495057;
        }
        
        .action-buttons {
            margin-top: 2rem;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
        }
        
        .btn-outline-secondary {
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
        }
        
        .merchant-logo {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            border: 3px solid white;
            margin-bottom: 1rem;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-card">
            <!-- Success Header -->
            <div class="success-header">
                <div class="success-icon">
                    <i class="fas fa-check"></i>
                </div>
                
                @if($customPage && $customPage->logo_url)
                    <img src="{{ $customPage->logo_url }}" alt="Logo" class="merchant-logo">
                @endif
                
                <h2>Payment Successful!</h2>
                <p class="mb-0">Your payment has been processed successfully</p>
            </div>
            
            <!-- Success Body -->
            <div class="success-body">
                <div class="amount-display">₹{{ number_format($payin->amount, 2) }}</div>
                
                <div class="transaction-details">
                    <h6 class="mb-3">Transaction Details</h6>
                    
                    <div class="detail-row">
                        <span class="detail-label">Transaction ID</span>
                        <span class="detail-value">{{ $payin->txn_id }}</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Order ID</span>
                        <span class="detail-value">{{ $payin->order_id }}</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Amount</span>
                        <span class="detail-value">₹{{ number_format($payin->amount, 2) }}</span>
                    </div>
                    
                    @if($payin->utr)
                    <div class="detail-row">
                        <span class="detail-label">UTR Number</span>
                        <span class="detail-value">{{ $payin->utr }}</span>
                    </div>
                    @endif
                    
                    @if($payin->payer_name)
                    <div class="detail-row">
                        <span class="detail-label">Paid By</span>
                        <span class="detail-value">{{ $payin->payer_name }}</span>
                    </div>
                    @endif
                    
                    <div class="detail-row">
                        <span class="detail-label">Date & Time</span>
                        <span class="detail-value">{{ $payin->transaction_date ? $payin->transaction_date->format('d M Y, h:i A') : $payin->created_at->format('d M Y, h:i A') }}</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Merchant</span>
                        <span class="detail-value">{{ $customPage->business_name ?? $payin->merchant->business_name ?? 'PayNinja Merchant' }}</span>
                    </div>
                    
                    <div class="detail-row">
                        <span class="detail-label">Status</span>
                        <span class="detail-value text-success">
                            <i class="fas fa-check-circle me-1"></i>
                            Success
                        </span>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    @if($customPage && $customPage->success_url)
                        <a href="{{ $customPage->success_url }}" class="btn btn-primary me-2">
                            <i class="fas fa-arrow-left me-2"></i>
                            Continue
                        </a>
                    @endif
                    
                    <button class="btn btn-outline-secondary" onclick="downloadReceipt()">
                        <i class="fas fa-download me-2"></i>
                        Download Receipt
                    </button>
                </div>
                
                <!-- Support Info -->
                <div class="mt-4 pt-3 border-top">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-1"></i>
                        This transaction is secured by PayNinja
                    </small>
                    <br>
                    <small class="text-muted">
                        For support, please contact the merchant with Transaction ID: {{ $payin->txn_id }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function downloadReceipt() {
            // Create a simple receipt content
            const receiptContent = `
PAYMENT RECEIPT
===============

Transaction ID: {{ $payin->txn_id }}
Order ID: {{ $payin->order_id }}
Amount: ₹{{ number_format($payin->amount, 2) }}
@if($payin->utr)
UTR: {{ $payin->utr }}
@endif
Date: {{ $payin->transaction_date ? $payin->transaction_date->format('d M Y, h:i A') : $payin->created_at->format('d M Y, h:i A') }}
Merchant: {{ $customPage->business_name ?? $payin->merchant->business_name ?? 'PayNinja Merchant' }}
Status: SUCCESS

Powered by PayNinja
            `;
            
            const blob = new Blob([receiptContent], { type: 'text/plain' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'receipt_{{ $payin->txn_id }}.txt';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);
        }
        
        // Auto-redirect after 30 seconds if success URL is provided
        @if($customPage && $customPage->success_url)
        setTimeout(() => {
            if (confirm('Redirecting to merchant website. Click OK to continue or Cancel to stay.')) {
                window.location.href = '{{ $customPage->success_url }}';
            }
        }, 30000);
        @endif
    </script>
</body>
</html>
