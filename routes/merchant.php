<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Merchant\MerchantAuth;
use App\Http\Controllers\Backend\Merchant;
use App\Http\Controllers\Merchant\TopupController;
use App\Http\Controllers\Merchant\Dashboard;
use App\Http\Controllers\Merchant\PayoutController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Report\MerchantReport;
use App\Http\Controllers\Merchant\Notification;
use App\Http\Controllers\Common;

Route::get('login', function () {
    if (Auth::guard('merchant')->check()) {
        return redirect('merchant');
    }
    return view('merchant.auth-login');
});
Route::post('authenticate', [MerchantAuth::class, 'authenticate']);
Route::get('logout', [MerchantAuth::class, 'logout']);
Route::get('auth-forgot', function () {
    return view('merchant/auth-forgot');
});
Route::match(['get', 'post'], 'auth-reset', [MerchantAuth::class, 'authReset']);
Route::post('auth-reset-process', [MerchantAuth::class, 'authResetProcess']);
Route::get('send_otp', [MerchantAuth::class, 'sendOTP']);
Route::match(['get', 'post'], 'validateLogin', [MerchantAuth::class, 'validateLogin']);
Route::post('validateAuth', [MerchantAuth::class, 'validateAuth']);
Route::middleware(['merchantAuth'])->name('merchant.')->group(function () {
    Route::get('/', function () {
        return view('merchant.dashboard');
    })->name('dashboard');
    Route::get('getSummary', [Dashboard::class, 'getSummary']);
    Route::get('getDateWiseChartData', [Dashboard::class, 'getDateWiseChartData']);
    Route::get('payout/transactions', [PayoutController::class, 'getTrans']);
    Route::get('wallet/transactions', [Merchant::class, 'wallet_transactions']);
    Route::match(['get', 'post'], 'ip_request', [Merchant::class, 'ipRequest']);
    Route::get('topup_request_list',  [TopupController::class, 'topup_request_list']);
    Route::post('topup_request_add',  [TopupController::class, 'topup_request_add']);
    Route::get('profile',  [Merchant::class, 'profile']);
    Route::post('update_personal_info', [Merchant::class, 'update_personal_info']);
    Route::post('password_reset', [Merchant::class, 'password_reset']);
    Route::post('merchant_api_key_generate', [Merchant::class, 'merchant_api_key_generate']);
    Route::post('webhook_config', [Merchant::class, 'webhook_config']);
    Route::post('webhook_delete/{id}', [Merchant::class, 'webhook_delete']);
    Route::get('report/walletLedger', [MerchantReport::class, 'walletLedger']);
    Route::get('report/payouts', [MerchantReport::class, 'payouts']);
    Route::get('notifications', [Notification::class, 'index']);
    Route::get('notification/read/{id?}', [Common::class, 'notification_read']);
});
