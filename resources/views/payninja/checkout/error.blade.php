<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - PayNinja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .error-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .error-icon {
            font-size: 80px;
            color: #dc3545;
            margin: 20px 0;
        }
        .btn-retry {
            margin-top: 20px;
            padding: 10px 30px;
        }
        .error-details {
            margin: 20px 0;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            text-align: left;
            color: #dc3545;
            font-family: monospace;
            max-height: 200px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-container">
            <div class="error-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <h2>Something Went Wrong</h2>
            <p>We encountered an error while processing your request.</p>
            
            @if(isset($error))
                <div class="error-details">
                    <strong>Error:</strong> {{ $error }}
                    @if(isset($order))
                        <div class="mt-2">
                            <div>Order ID: {{ $order->order_info ?? 'N/A' }}</div>
                            <div>Status: {{ $order->status ?? 'UNKNOWN' }}</div>
                        </div>
                    @endif
                </div>
            @endif

            <div class="mt-4">
                <a href="{{ route('payninja.checkout.payment', ['orderToken' => $order->token ?? '']) }}" class="btn btn-primary btn-retry">
                    <i class="fas fa-sync-alt me-2"></i>Try Again
                </a>
                <a href="{{ url('/') }}" class="btn btn-outline-secondary ms-2">
                    <i class="fas fa-home me-2"></i>Return Home
                </a>
            </div>
            
            <div class="mt-4">
                <p>If the problem persists, please contact our support team.</p>
                <a href="#" class="btn btn-link">
                    <i class="fas fa-headset me-1"></i> Contact Support
                </a>
            </div>
        </div>
    </div>
</body>
</html>
