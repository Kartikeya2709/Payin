<?php

namespace App\Services;

use SendinBlue\Client\Api\TransactionalEmailsApi;
use SendinBlue\Client\Configuration;
use GuzzleHttp\Client;
use stdClass;

class BrevoMailService
{
    protected $apiInstance;
    protected $key;
    protected $email_from;

    public function __construct()
    {
        $this->key = env('BREVO_API_KEY');
        $this->email_from = env('MAIL_FROM_ADDRESS', 'neopayorg@gmail.com');
        $config = Configuration::getDefaultConfiguration()->setApiKey('api-key', $this->key);
        $this->apiInstance = new TransactionalEmailsApi(new Client(), $config);
    }

    public function otpEmail($toEmail, $toName, $otp, $appName)
    {
        $emailContent = view('emails.otp', [
            'data' => [
                'name' => $toName,
                'otp' => $otp,
                'app_name' => $appName,
            ]
        ])->render();

        $emailData = [
            'sender' => ['name' => $appName, 'email' => $this->email_from],
            'to' => [['email' => $toEmail, 'name' => $toName]],
            'subject' => 'OTP to Login verification',
            'htmlContent' => $emailContent,
        ];

        try {
            $this->apiInstance->sendTransacEmail($emailData);
            return true;
        } catch (\Exception $e) {
            return false; // Handle exceptions as needed
            // return $e->getMessage();
        }
    }
    public function merchantWelcomeEmail($toEmail, $toName, $password, $appName)
    {
        $emailContent = view('emails.merchant_welcome', [
            'data' => [
                'merchantName' => $toName,
                'email' => $toEmail,
                'password' => $password
            ]
        ])->render();
        $emailData = [
            'sender' => ['name' => $appName, 'email' => $this->email_from],
            'to' => [['email' => $toEmail, 'name' => $toName]],
            'subject' => 'Welcome message!',
            'htmlContent' => $emailContent,
        ];

        try {
            $this->apiInstance->sendTransacEmail($emailData);
            return true;
        } catch (\Exception $e) {
            return false; // Handle exceptions as needed
            // return $e->getMessage();
        }
    }
    public function passwordResetotpEmail($toEmail, $toName, $otp, $appName)
    {
        $emailContent = view('emails.password_reset_otp', [
            'data' => [
                'name' => $toName,
                'otp' => $otp,
                'app_name' => $appName,
            ]
        ])->render();

        $emailData = [
            'sender' => ['name' => $appName, 'email' => $this->email_from],
            'to' => [['email' => $toEmail, 'name' => $toName]],
            'subject' => 'OTP to reset password',
            'htmlContent' => $emailContent,
        ];

        try {
            $this->apiInstance->sendTransacEmail($emailData);
            return true;
        } catch (\Exception $e) {
            return false; // Handle exceptions as needed
            // return $e->getMessage();
        }
    }
    public function referralWelcomeEmail($toEmail, $toName, $password, $appName)
    {
        $emailContent = view('emails.referral_welcome', [
            'data' => [
                'name' => $toName,
                'email' => $toEmail,
                'password' => $password
            ]
        ])->render();
        $emailData = [
            'sender' => ['name' => $appName, 'email' => $this->email_from],
            'to' => [['email' => $toEmail, 'name' => $toName]],
            'subject' => 'Welcome message!',
            'htmlContent' => $emailContent,
        ];

        try {
            $this->apiInstance->sendTransacEmail($emailData);
            return true;
        } catch (\Exception $e) {
            return false; // Handle exceptions as needed
            // return $e->getMessage();
        }
    }
    public function userWelcomeEmail($toEmail, $toName, $password, $appName)
    {
        $emailContent = view('emails.user_welcome', [
            'data' => [
                'name' => $toName,
                'email' => $toEmail,
                'password' => $password
            ]
        ])->render();
        $emailData = [
            'sender' => ['name' => $appName, 'email' => $this->email_from],
            'to' => [['email' => $toEmail, 'name' => $toName]],
            'subject' => 'Welcome message!',
            'htmlContent' => $emailContent,
        ];

        try {
            $this->apiInstance->sendTransacEmail($emailData);
            return true;
        } catch (\Exception $e) {
            return false; // Handle exceptions as needed
            // return $e->getMessage();
        }
    }
}
