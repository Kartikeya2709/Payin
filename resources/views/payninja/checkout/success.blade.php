<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful - PayNinja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .success-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        .success-icon {
            font-size: 80px;
            color: #28a745;
            margin: 20px 0;
        }
        .order-details {
            margin: 30px 0;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 5px;
            text-align: left;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin: 10px 0;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .btn-done {
            margin-top: 20px;
            padding: 10px 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-container">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Payment Successful!</h2>
            <p>Thank you for your payment. Your transaction has been completed successfully.</p>
            
            <div class="order-details">
                <h5>Order Details</h5>
                <div class="detail-row">
                    <span>Order ID:</span>
                    <strong>#{{ $order->order_info }}</strong>
                </div>
                <div class="detail-row">
                    <span>Amount Paid:</span>
                    <strong>₹{{ number_format($order->amount, 2) }}</strong>
                </div>
                <div class="detail-row">
                    <span>Date:</span>
                    <strong>{{ $order->created_at->format('M d, Y H:i') }}</strong>
                </div>
                <div class="detail-row">
                    <span>Status:</span>
                    <span class="badge bg-success">Paid</span>
                </div>
            </div>

            <a href="{{ url('/') }}" class="btn btn-primary btn-done">Done</a>
            
            <div class="mt-4">
                <p>Need help? <a href="#">Contact Support</a></p>
            </div>
        </div>
    </div>
</body>
</html>
