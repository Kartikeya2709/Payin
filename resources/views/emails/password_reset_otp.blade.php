<!DOCTYPE html>
<html>
<head>
    <title>Welcome to {{ config('app.name') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            color: #333333;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .content {
            font-size: 16px;
            color: #555555;
            line-height: 1.6;
        }
        .content a {
            color: #007bff;
            text-decoration: none;
        }
        .content a:hover {
            text-decoration: underline;
        }
        .content .credentials {
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #666666;
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
        .otp {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="content">
            <p>Hi {{ $data['name'] }},</p>
            <p>Use the following OTP to rseet your account password:</p>
            <div class="otp">{{ $data['otp'] }}</div>
            <p>If you didn’t request this, please ignore this email and also do not share the Email|OTP with anyone.</p>
            <p>Best regards,</p>
            <p>The {{ config('app.name') }} Team</p>
            <p>info@neoforte.in</p>
        </div>
        <div class="footer">
            <p><strong>Note:</strong> This email contains sensitive information. Please keep it secure and do not share it with anyone.</p>
        </div>
    </div>
</body>
</html>
