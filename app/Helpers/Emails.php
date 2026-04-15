<?php

namespace App\Helpers;

use App\Services\BrevoMailService;
use Illuminate\Support\Str;
use stdClass;
use App\Jobs\LogSentEmail;
use App\Models\EmailLog;

class Emails 
{
    public static function otpEmail($data) {
        $otp = rand(100000, 999999);
        // session()->put('otp', $otp);
        $toEmail = $data['toEmail'];
        $toName = $data['name'];
        $appName = isset($data['app_name']) ? $data['app_name'] :  env('APP_NAME');
        $brevoMailService = new BrevoMailService();
        $success = $brevoMailService->otpEmail($toEmail, $toName, $otp, $appName);
        return [
            'otp' => $otp,
            'status' => $success
        ];
    }
    public static function passwordResetotpEmail($data) {
        $otp = Str::random(6);
        // session()->put('otp', $otp);
        $toEmail = $data['toEmail'];
        $toName = $data['name'];
        $appName = isset($data['app_name']) ? $data['app_name'] :  env('APP_NAME');
        $brevoMailService = new BrevoMailService();
        $success = $brevoMailService->passwordResetotpEmail($toEmail, $toName, $otp, $appName);
        return [
            'otp' => $otp,
            'status' => $success
        ];
    }
    public static function merchantWelcomeEmail($data) {
        $toEmail = $data['toEmail'];
        $toName = $data['name'];
        $appName = isset($data['app_name']) ? $data['app_name'] :  env('APP_NAME');
        $event = new stdClass();
        $event->To = $toEmail;
        $event->Cc = null;
        $event->Bcc = null;
        $event->subject = 'Welcome to NeoPay';
        $event->body = [
            'name' => $toName,
            'email' => $toEmail,
            'password' => $data['password'],
            'app_name' => $appName
        ];
        dispatch(new LogSentEmail($event, @$data['ref_id'], 'Merchant Welcome Email', 'MERCHANT'));
        $brevoMailService = new BrevoMailService();
        return $brevoMailService->merchantWelcomeEmail($toEmail, $toName, $data['password'], $appName);
    }
    public static function referralWelcomeEmail($data) {
        
        $toEmail = $data['toEmail'];
        $toName = $data['name'];
        $appName = isset($data['app_name']) ? $data['app_name'] :  env('APP_NAME');
        $event = new stdClass();
        $event->To = $toEmail;
        $event->Cc = null;
        $event->Bcc = null;
        $event->subject = 'Welcome to NeoPay';
        $event->body = [
            'name' => $toName,
            'email' => $toEmail,
            'password' => $data['password'],
            'app_name' => $appName
        ];
        dispatch(new LogSentEmail($event, @$data['ref_id'], 'Referral Welcome Email', 'REFERRAL'));
        $brevoMailService = new BrevoMailService();
        return $brevoMailService->referralWelcomeEmail($toEmail, $toName, $data['password'], $appName);
    }
    public static function userWelcomeEmail($data) {
        $toEmail = $data['toEmail'];
        $toName = $data['name'];
        $appName = isset($data['app_name']) ? $data['app_name'] :  env('APP_NAME');
        $event = new stdClass();
        $event->To = $toEmail;
        $event->Cc = null;
        $event->Bcc = null;
        $event->subject = 'Welcome to NeoPay';
        $event->body = [
            'name' => $toName,
            'email' => $toEmail,
            'password' => $data['password'],
            'app_name' => $appName
        ];
        dispatch(new LogSentEmail($event, @$data['ref_id'], 'User Welcome Email', 'USER'));
        $brevoMailService = new BrevoMailService();
        return $brevoMailService->userWelcomeEmail($toEmail, $toName, $data['password'], $appName);
    }
}