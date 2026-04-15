<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Checkout - PayNinja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .payment-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .payment-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .payment-amount {
            font-size: 2.5rem;
            font-weight: bold;
            color: #0d6efd;
            margin: 20px 0;
        }
        .payment-details {
            margin: 20px 0;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        .qr-code-container {
            text-align: center;
            margin: 20px 0;
        }
        #qr-code {
            max-width: 200px;
            margin: 0 auto;
        }
        .status-message {
            text-align: center;
            margin: 15px 0;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="payment-container">
            <div class="payment-header">
                <h2>Complete Your Payment</h2>
                <div class="payment-amount">₹{{ number_format($order->amount, 2) }}</div>
                <p>Order #{{ $order->order_info }}</p>
            </div>

            <div class="payment-details">
                <div class="row">
                    <div class="col-6"><strong>Status:</strong></div>
                    <div class="col-6 text-end"><span class="badge bg-{{ $order->status === 'PAID' ? 'success' : 'warning' }}">{{ ucfirst(strtolower($order->status)) }}</span></div>
                </div>
            </div>

            <div class="qr-code-container">
                <div id="qr-code">
                    @if(isset($qrCodeUrl) && $order->status !== 'PAID')
                        <img src="{{ $qrCodeUrl }}" alt="UPI QR Code" class="img-fluid">
                    @elseif($order->status === 'PAID')
                        <div class="text-success">
                            <i class="fas fa-check-circle" style="font-size: 80px;"></i>
                        </div>
                    @endif
                </div>
                <div class="status-message">
                    @if($order->status === 'PAID')
                        Payment Successful!
                    @else
                        Scan the QR code to pay
                    @endif
                </div>
            </div>

            <div class="text-center mt-4">
                @if($order->status !== 'PAID')
                    <button id="check-status" class="btn btn-primary">Check Payment Status</button>
                    <div id="status-message" class="mt-2"></div>
                @else
                    <a href="{{ route('payninja.checkout.success', ['orderToken' => $order->token]) }}" class="btn btn-success">Continue</a>
                @endif
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://kit.fontawesome.com/your-code.js" crossorigin="anonymous"></script>
    <script>
        $(document).ready(function() {
            // Check payment status every 5 seconds
            let checkInterval = setInterval(checkPaymentStatus, 5000);
            
            // Manual status check
            $('#check-status').on('click', function() {
                checkPaymentStatus();
            });

            function checkPaymentStatus() {
                $.ajax({
                    url: '{{ route("payninja.checkout.check.status") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        order_token: '{{ $order->token }}'
                    },
                    success: function(response) {
                        if (response.status === 'PAID') {
                            clearInterval(checkInterval);
                            window.location.reload();
                        } else {
                            $('#status-message').text('Payment not received yet. Still waiting...');
                        }
                    },
                    error: function() {
                        $('#status-message').text('Error checking payment status. Please try again.');
                    }
                });
            }
        });
    </script>
</body>
</html>
 