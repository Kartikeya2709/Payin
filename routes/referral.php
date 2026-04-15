<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Referral\ReferralAuth;
use App\Http\Controllers\Referral\ReferralController;
use App\Http\Controllers\Referral\Dashboard;


Route::get('login', function () {
    if (Auth::guard('referral')->check()) {
        return redirect('referral');
    }
    return view('referral.auth-login');
});
Route::post('authenticate', [ReferralAuth::class, 'authenticate']);
Route::get('logout', [ReferralAuth::class, 'logout']);
Route::get('auth-forgot', function () {
    return view('referral/auth-forgot');
});
Route::match(['get', 'post'], 'auth-reset', [ReferralAuth::class, 'authReset']);
Route::post('auth-reset-process', [ReferralAuth::class, 'authResetProcess']);
Route::get('send_otp', [ReferralAuth::class, 'sendOTP']);
Route::match(['get', 'post'], 'validateLogin', [ReferralAuth::class, 'validateLogin']);
Route::post('validateAuth', [ReferralAuth::class, 'validateAuth']);

Route::middleware(['referralAuth'])->group(function() {
    Route::get('/', function () {
        return view('referral.dashboard');
    });
    Route::get('getSummary', [Dashboard::class, 'getSummary']);
    Route::get('getDateWiseChartData', [Dashboard::class, 'getDateWiseChartData']);
    Route::get('merchant', [ReferralController::class, 'merchant']);
    Route::get('payput_transactions', [ReferralController::class, 'payput_transactions']);
    Route::get('profile',  [ReferralController::class, 'profile']);
        Route::post('update_personal_info', [ReferralController::class, 'update_personal_info']);
        Route::post('password_reset', [ReferralController::class, 'password_reset']);
});