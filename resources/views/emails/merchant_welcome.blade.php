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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            Welcome to {{ config('app.name') }}
        </div>
        <div class="content">
            <p>Hello {{ $data['merchantName'] }},</p>
            <p>We’re excited to have you onboard! You can now access your merchant account and start managing your business with ease.</p>
            
            <div class="credentials">
                <p>Here are your login details:</p>
                <ul>
                    <li><strong>Email:</strong> {{ $data['email'] }}</li>
                    <li><strong>Temporary Password:</strong> {{ $data['password'] }}</li>
                </ul>
            </div>
            
            <p><a href="{{ url('merchant/login') }}" target="_blank">Log in to Your Account</a></p>
            
            <h3>Next Steps:</h3>
            <ol>
                <li>Log in to your account using the above credentials.</li>
                <li>Update your password for security by navigating to the "My Profile" page.</li>
            </ol>
            
            <p>If you have any questions or need help, feel free to reach out to our support team at <a href="mailto:info@neoforte.in">info@neoforte.in</a>.</p>
            <p>Thank you for choosing {{ config('app.name') }}. We’re here to help you succeed.</p>
            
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
