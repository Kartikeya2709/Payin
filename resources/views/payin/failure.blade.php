<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - {{ $customPage->business_name ?? 'PayNinja' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: {{ $customPage->theme_color ?? '#dc3545' }};
            --error-color: #dc3545;
        }
        
        body {
            background: linear-gradient(135deg, var(--error-color), #c82333);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .failure-container {
            max-width: 500px;
            width: 100%;
            padding: 0 1rem;
        }
        
        .failure-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            text-align: center;
            animation: shakeIn 0.8s ease-out;
        }
        
        @keyframes shakeIn {
            0% {
                opacity: 0;
                transform: translateX(-100px);
            }
            25% {
                opacity: 0.5;
                transform: translateX(50px);
            }
            50% {
                opacity: 0.75;
                transform: translateX(-25px);
            }
            75% {
                opacity: 0.9;
                transform: translateX(10px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .failure-header {
            background: var(--error-color);
            color: white;
            padding: 3rem 2rem 2rem;
            position: relative;
        }
        
        .failure-icon {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: var(--error-color);
            font-size: 3rem;
        }
        
        .failure-body {
            padding: 2rem;
        }
        
        .amount-display {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--error-color);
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
        
        .error-reasons {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 10px;
            padding: 1rem;
            margin: 1rem 0;
            text-align: left;
        }
        
        .error-reasons h6 {
            color: #856404;
            margin-bottom: 0.5rem;
        }
        
        .error-reasons ul {
            margin: 0;
            padding-left: 1.2rem;
            color: #856404;
        }
        
        .error-reasons li {
            margin-bottom: 0.3rem;
        }
    </style>
</head>
<body>
    <div class="failure-container">
        <div class="failure-card">
            <!-- Failure Header -->
            <div class="failure-header">
                <div class="failure-icon">
                    <i class="fas fa-times"></i>
                </div>
                
                @if($customPage && $customPage->logo_url)
                    <img src="{{ $customPage->logo_url }}" alt="Logo" class="merchant-logo">
                @endif
                
                <h2>Payment Failed</h2>
                <p class="mb-0">Your payment could not be processed</p>
            </div>
            
            <!-- Failure Body -->
            <div class="failure-body">
                <div class="amount-display">₹{{ number_format($payin->amount, 2) }}</div>
                
                <!-- Error Reasons -->
                <div class="error-reasons">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Common reasons for payment failure:</h6>
                    <ul>
                        <li>Insufficient balance in your account</li>
                        <li>Network connectivity issues</li>
                        <li>Transaction timeout</li>
                        <li>Bank server temporarily unavailable</li>
                        <li>Daily transaction limit exceeded</li>
                    </ul>
                </div>
                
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
                        <span class="detail-value text-danger">
                            <i class="fas fa-times-circle me-1"></i>
                            Failed
                        </span>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="{{ route('payin.checkout', ['txn_id' => $payin->txn_id]) }}" class="btn btn-primary me-2">
                        <i class="fas fa-redo me-2"></i>
                        Try Again
                    </a>
                    
                    @if($customPage && $customPage->failure_url)
                        <a href="{{ $customPage->failure_url }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Go Back
                        </a>
                    @endif
                </div>
                
                <!-- Help Section -->
                <div class="mt-4 pt-3 border-top">
                    <h6>Need Help?</h6>
                    <p class="text-muted small">
                        If you continue to face issues, please:
                    </p>
                    <ul class="text-muted small text-start">
                        <li>Check your account balance</li>
                        <li>Try using a different payment method</li>
                        <li>Contact your bank if the issue persists</li>
                        <li>Contact merchant support with Transaction ID: {{ $payin->txn_id }}</li>
                    </ul>
                </div>
                
                <!-- Support Info -->
                <div class="mt-3 pt-3 border-top">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-1"></i>
                        This transaction is secured by PayNinja
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-redirect after 60 seconds if failure URL is provided
        @if($customPage && $customPage->failure_url)
        setTimeout(() => {
            if (confirm('Redirecting to merchant website. Click OK to continue or Cancel to stay.')) {
                window.location.href = '{{ $customPage->failure_url }}';
            }
        }, 60000);
        @endif
    </script>
</body>
</html>
