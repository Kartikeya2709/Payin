<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $customPage->business_name ?? 'PayNinja' }} - Payment Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <style>
        :root {
            --primary-color: {{ $customPage->theme_color ?? '#007bff' }};
            --primary-dark: {{ $customPage->theme_color ? \App\Helpers\ColorHelper::darken($customPage->theme_color, 20) : '#0056b3' }};
        }
        
        body {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .checkout-container {
            max-width: 500px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .payment-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .payment-header {
            background: var(--primary-color);
            color: white;
            padding: 2rem;
            text-align: center;
            position: relative;
        }
        
        .merchant-logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 4px solid white;
            margin-bottom: 1rem;
            object-fit: cover;
        }
        
        .amount-display {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 1rem 0;
        }
        
        .payment-body {
            padding: 2rem;
        }
        
        .qr-container {
            text-align: center;
            margin: 2rem 0;
        }
        
        .qr-code {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            display: inline-block;
            margin-bottom: 1rem;
        }
        
        .payment-methods {
            display: flex;
            gap: 1rem;
            margin: 2rem 0;
        }
        
        .payment-method {
            flex: 1;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .payment-method.active {
            border-color: var(--primary-color);
            background: rgba(0,123,255,0.05);
        }
        
        .upi-button {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            width: 100%;
            margin: 1rem 0;
            transition: all 0.3s ease;
        }
        
        .upi-button:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .status-indicator {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 1rem;
            border-radius: 10px;
            margin: 1rem 0;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .status-success {
            background: #d1edff;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .status-failed {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .payment-note {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            border-left: 4px solid var(--primary-color);
            margin: 1rem 0;
        }
        
        .secure-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            color: #6c757d;
            font-size: 0.9rem;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <div class="payment-card">
            <!-- Payment Header -->
            <div class="payment-header">
                @if($customPage && $customPage->logo_url)
                    <img src="{{ $customPage->logo_url }}" alt="Logo" class="merchant-logo">
                @else
                    <div class="merchant-logo d-flex align-items-center justify-content-center" style="background: rgba(255,255,255,0.2);">
                        <i class="fas fa-store fa-2x"></i>
                    </div>
                @endif
                
                <h4>{{ $customPage->business_name ?? $payin->merchant->business_name ?? 'PayNinja Merchant' }}</h4>
                <div class="amount-display">₹{{ number_format($payin->amount, 2) }}</div>
                <small>Transaction ID: {{ $payin->txn_id }}</small>
            </div>
            
            <!-- Payment Body -->
            <div class="payment-body">
                @if($customPage && $customPage->payment_note)
                    <div class="payment-note">
                        <i class="fas fa-info-circle"></i>
                        {{ $customPage->payment_note }}
                    </div>
                @endif
                
                <!-- Status Indicator -->
                <div id="statusIndicator" class="status-indicator status-pending">
                    <div class="spinner"></div>
                    <span>Waiting for payment...</span>
                </div>
                
                <!-- QR Code Section -->
                <div class="qr-container">
                    <div class="qr-code">
                        <canvas id="qrcode"></canvas>
                    </div>
                    <p class="text-muted">Scan QR code with any UPI app</p>
                </div>
                
                <!-- UPI Apps -->
                <div class="payment-methods">
                    <div class="payment-method" onclick="openUpiApp('phonepe')">
                        <i class="fas fa-mobile-alt fa-2x text-purple"></i>
                        <div>PhonePe</div>
                    </div>
                    <div class="payment-method" onclick="openUpiApp('gpay')">
                        <i class="fab fa-google-pay fa-2x text-primary"></i>
                        <div>Google Pay</div>
                    </div>
                    <div class="payment-method" onclick="openUpiApp('paytm')">
                        <i class="fas fa-wallet fa-2x text-info"></i>
                        <div>Paytm</div>
                    </div>
                </div>
                
                <!-- Pay Now Button -->
                <button class="upi-button" onclick="openUpiLink()">
                    <i class="fas fa-qrcode me-2"></i>
                    Pay with UPI
                </button>
                
                <!-- Transaction Details -->
                <div class="mt-4">
                    <h6>Transaction Details</h6>
                    <div class="row text-sm">
                        <div class="col-6">Amount:</div>
                        <div class="col-6 text-end">₹{{ number_format($payin->amount, 2) }}</div>
                    </div>
                    @if($payin->customer_name)
                    <div class="row text-sm">
                        <div class="col-6">Customer:</div>
                        <div class="col-6 text-end">{{ $payin->customer_name }}</div>
                    </div>
                    @endif
                    <div class="row text-sm">
                        <div class="col-6">Gateway:</div>
                        <div class="col-6 text-end">{{ $payin->gateway_name }}</div>
                    </div>
                </div>
                
                <!-- Secure Badge -->
                <div class="secure-badge">
                    <i class="fas fa-shield-alt"></i>
                    <span>Secured by PayNinja</span>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const upiLink = @json($payin->upi_link);
        const txnId = @json($payin->txn_id);
        let statusCheckInterval;
        
        // Generate QR Code
        if (upiLink) {
            QRCode.toCanvas(document.getElementById('qrcode'), upiLink, {
                width: 200,
                height: 200,
                margin: 2,
                color: {
                    dark: '#000000',
                    light: '#FFFFFF'
                }
            });
        }
        
        // Open UPI Link
        function openUpiLink() {
            if (upiLink) {
                window.open(upiLink, '_blank');
                startStatusCheck();
            }
        }
        
        // Open specific UPI app
        function openUpiApp(app) {
            let appUrl = upiLink;
            
            // Add app-specific parameters if needed
            switch(app) {
                case 'phonepe':
                    appUrl = upiLink.replace('upi://pay', 'phonepe://pay');
                    break;
                case 'gpay':
                    appUrl = upiLink.replace('upi://pay', 'tez://upi/pay');
                    break;
                case 'paytm':
                    appUrl = upiLink.replace('upi://pay', 'paytmmp://pay');
                    break;
            }
            
            window.open(appUrl, '_blank');
            startStatusCheck();
        }
        
        // Start status checking
        function startStatusCheck() {
            if (statusCheckInterval) return;
            
            statusCheckInterval = setInterval(checkPaymentStatus, 3000);
            
            // Stop checking after 10 minutes
            setTimeout(() => {
                if (statusCheckInterval) {
                    clearInterval(statusCheckInterval);
                    statusCheckInterval = null;
                }
            }, 600000);
        }
        
        // Check payment status
        function checkPaymentStatus() {
            fetch(`/payin/status/${txnId}`)
                .then(response => response.json())
                .then(data => {
                    updateStatusIndicator(data.status);
                    
                    if (data.status === 'SUCCESS') {
                        clearInterval(statusCheckInterval);
                        statusCheckInterval = null;
                        setTimeout(() => {
                            window.location.href = `/payin/success/${txnId}`;
                        }, 2000);
                    } else if (data.status === 'FAILURE') {
                        clearInterval(statusCheckInterval);
                        statusCheckInterval = null;
                        setTimeout(() => {
                            window.location.href = `/payin/failure/${txnId}`;
                        }, 2000);
                    }
                })
                .catch(error => {
                    console.error('Status check failed:', error);
                });
        }
        
        // Update status indicator
        function updateStatusIndicator(status) {
            const indicator = document.getElementById('statusIndicator');
            
            switch(status) {
                case 'SUCCESS':
                    indicator.className = 'status-indicator status-success';
                    indicator.innerHTML = '<i class="fas fa-check-circle"></i><span>Payment Successful!</span>';
                    break;
                case 'FAILURE':
                    indicator.className = 'status-indicator status-failed';
                    indicator.innerHTML = '<i class="fas fa-times-circle"></i><span>Payment Failed</span>';
                    break;
                case 'PENDING':
                case 'INITIAL':
                default:
                    indicator.className = 'status-indicator status-pending';
                    indicator.innerHTML = '<div class="spinner"></div><span>Processing payment...</span>';
                    break;
            }
        }
        
        // Auto-start status checking after 5 seconds
        setTimeout(startStatusCheck, 5000);
    </script>
</body>
</html>
