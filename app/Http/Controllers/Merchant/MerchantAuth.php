<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Helpers\Emails;
use App\Models\OtpLog;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class MerchantAuth extends Controller
{
    public function authenticate(Request $request) {
        Log::info('Merchant login attempt started', [
            'email_username' => $request->post('email-username'),
            'method' => 'authenticate'
        ]);
        
        $validator = Validator::make($request->all(), [
            'email-username' => 'required|string|max:50',
            'password' => 'required|max:100',
        ]);
        if ($validator->fails()) {
            return back()->withErrors([
                'error_message' => 'Please use credentials to login',
            ])->onlyInput('email-username');
        }
        $emailOrMobile = $request->post('email-username');
        $password = $request->post('password');
        
        Log::info('Merchant credentials received', [
            'email_username' => $emailOrMobile,
            'is_email' => filter_var($emailOrMobile, FILTER_VALIDATE_EMAIL)
        ]);
        // Determine if the input is an email or mobile number
        $credentials = filter_var($emailOrMobile, FILTER_VALIDATE_EMAIL) 
        ? ['email' => $emailOrMobile, 'password' => $password] 
        : ['phone' => $emailOrMobile, 'password' => $password];
        
        Log::info('Merchant credentials prepared', [
            'credentials' => $credentials,
            'is_email' => filter_var($emailOrMobile, FILTER_VALIDATE_EMAIL)
        ]);
        $result = Auth::guard('merchant')->attempt($credentials);
        
        Log::info('Merchant authentication attempt result', [
            'success' => $result,
            'credentials' => $credentials
        ]);
        $merchant_details = Auth::guard('merchant')->user();
        
        if ($merchant_details) {
            Log::info('Merchant details found', [
                'merchant_id' => $merchant_details->id,
                'status' => $merchant_details->status
            ]);
        } else {
            Log::warning('No merchant details found after successful authentication');
        }
        if($result) {
            if($merchant_details->status) {
                $request->session()->regenerate();
                return response()->redirectTo('/merchant');
            }
            $this->logout($request);
            return back()->withErrors([
                'warning_message' => 'You are not approved yet. Please contact to admin',
            ])->onlyInput('email-username');
        }
        return back()->withErrors([
            'error_message' => 'The provided credentials do not match our records.',
        ])->onlyInput('email-username');
    }
    public function logout(Request $request) {
        Auth::guard('merchant')->logout();
        // $request->session()->invalidate();
        // $request->session()->regenerateToken();
        return redirect('/merchant/login');
    }
    public function validateLogin(Request $request) {
        Log::info('Merchant validateLogin started', [
            'is_authenticated' => Auth::guard('merchant')->check(),
            'method' => 'validateLogin'
        ]);
        if(Auth::guard('merchant')->check()) {
            return response()->redirectTo('/merchant');
        }
        if($request->method() == "POST") {
            $validator = Validator::make($request->all(), [
                'email-username' => 'required|string|max:50'
            ]);
            session()->put('email-username', $request->get('email-username'));
            if ($validator->fails()) {
                return back()->withErrors([
                    'error_message' => implode(", ", $validator->errors()->all()),
                ])->onlyInput('email-username');
            } else {
                $user_data = Merchant::where('email', $request->get('email-username'))->first();
                if($user_data) {
                    if(!$user_data->status) {
                        return back()->withErrors([
                            'error_message' => 'Your account is suspended. Please contact the support.'
                        ])->onlyInput('email-username');
                    }
                    $otp_data = Emails::otpEmail(['toEmail' => $user_data->email, 'name' => $user_data->name]);
            
            Log::info('OTP generation result', [
                'status' => $otp_data['status'] ?? false,
                'email' => $user_data->email
            ]);
                    $status = OtpLog::create([
                        'otp' => $otp_data['otp'],
                        'identifier' => $request->get('email-username'), // Example identifier
                        'type' => 'login',
                        'expires_at' => now()->addMinutes(3), // Expires in 5 minutes
                    ]);
                    if(!$status || !$otp_data['status']) {
                        return back()->withErrors([
                            'error_message' => 'We are facing some issues in the OTP send process. Please try after sometime'
                        ])->onlyInput('email-username');
                    }
                    return view('merchant.auth_proccess', compact('user_data'));
                } else {
                    return back()->withErrors([
                        'error_message' => 'Sorry, We failed to valid Email | Username. Please try with valid one'
                    ])->onlyInput('email-username');
                }
            }
        } else {
            if(!session()->get('email-username')) {
                return redirect('/merchant/login');
            }
            $user_data = Merchant::where('email', session()->get('email-username'))->where('status', 1)->first();
            return view('merchant.auth_proccess', compact('user_data'));
        }
        
    }
    public function validateAuth(Request $request) {
        Log::info('Merchant validateAuth started', [
            'is_authenticated' => Auth::guard('merchant')->check(),
            'method' => 'validateAuth'
        ]);
        if(Auth::guard('merchant')->check()) {
            return response()->redirectTo('/merchant');
        }
        $validator = Validator::make($request->all(), [
            'email-username' => 'required|string|max:50',
            'password' => 'required|max:100',
            'otp' => 'required|string|max:6',
        ]);
        if ($validator->fails()) {
            return back()->withErrors([
                'error_message' => implode(", ", $validator->errors()->all()),
            ])->withInput(['email-username', 'password']);
        }
        $otpLog = OtpLog::where('otp', $request->get('otp'))
        ->where('identifier',  $request->post('email-username'))
        ->where('is_verified', false)
        ->orderBy('id', 'desc')
        ->first();

        if(!$otpLog || $otpLog->isExpired()) {
            return back()->withErrors([
                'error_message' => 'Invalid or expired OTP.',
            ])->withInput(['email-username', 'password']);
        }
        $result = Auth::guard('merchant')->attempt(['email' => $request->post('email-username'), 'password' =>  $request->post('password'), 'status' => 1]);
        
        Log::info('Final merchant authentication result', [
            'success' => $result,
            'email' => $request->post('email-username'),
            'status_required' => 1
        ]);
        if($result) {
            $otpLog->update(['is_verified' => true]);
            session()->remove('email-username');
            $request->session()->regenerate();
            return response()->redirectTo('/merchant');
        }
        return back()->withErrors([
            'error_message' => 'The provided credentials do not match our records.',
        ])->onlyInput('email-username');
    }
    public function sendOTP(Request $request) {
        $user_data = Merchant::find($request->user_id)->first();
        $otp_data = Emails::otpEmail(['toEmail' => $user_data->email, 'name' => $user_data->name]);
        $status = OtpLog::create([
            'otp' => $otp_data['otp'],
            'identifier' => $user_data->email, // Example identifier
            'type' => 'login',
            'expires_at' => now()->addMinutes(3), // Expires in 5 minutes
        ]);
        // return $status;
        return (!$status || !$otp_data['status']) ? 'false' : 'true';
    }
    public function authReset(Request $request) {
        Log::info('Merchant authReset started', [
            'is_authenticated' => Auth::guard('merchant')->check(),
            'method' => 'authReset'
        ]);
        if(Auth::guard('merchant')->check()) {
            return response()->redirectTo('/merchant');
        }
        if($request->method() == "POST") {
            $validator = Validator::make($request->all(), [
                'email-username' => 'required|string|max:50'
            ]);
            session()->put('email-username', $request->get('email-username'));
            if ($validator->fails()) {
                return back()->withErrors([
                    'error_message' => implode(", ", $validator->errors()->all()),
                ])->onlyInput('email-username');
            } else {
                $user_data = Merchant::where('email', $request->get('email-username'))->first();
                if($user_data) {
                    if(!$user_data->status) {
                        return back()->withErrors([
                            'error_message' => 'Your account is suspended. Please contact the support.'
                        ])->onlyInput('email-username');
                    }
                    $otp_data = Emails::passwordResetotpEmail(['toEmail' => $user_data->email, 'name' => $user_data->name]);
            
            Log::info('Password reset OTP generation result', [
                'status' => $otp_data['status'] ?? false,
                'email' => $user_data->email
            ]);
                    $status = OtpLog::create([
                        'otp' => $otp_data['otp'],
                        'identifier' => $request->get('email-username'), // Example identifier
                        'type' => 'reset password',
                        'expires_at' => now()->addMinutes(3), // Expires in 5 minutes
                    ]);
                    if(!$status || !$otp_data['status']) {
                        return back()->withErrors([
                            'error_message' => 'We are facing some issues in the OTP send process. Please try after sometime'
                        ])->onlyInput('email-username');
                    }
                    return view('merchant.reset_proccess', compact('user_data'));
                } else {
                    return back()->withErrors([
                        'error_message' => 'Sorry, We failed to valid Email | Username. Please try with valid one'
                    ])->onlyInput('email-username');
                }
            }
        } else {
            if(!session()->get('email-username')) {
                return redirect('/merchant/auth-reset');
            }
            $user_data = Merchant::where('email', session()->get('email-username'))->where('status', 1)->first();
            return view('merchant.reset_proccess', compact('user_data'));
        }
    }
    public function authResetProcess(Request $request) {
        Log::info('Merchant authResetProcess started', [
            'is_authenticated' => Auth::guard('merchant')->check(),
            'method' => 'authResetProcess'
        ]);
        if(Auth::guard('merchant')->check()) {
            return response()->redirectTo('/merchant');
        }
        $validator = Validator::make($request->all(), [
            'email-username' => 'required|string|max:50',
            'password' => 'required|min:8|max:100|confirmed',
            'password_confirmation' => 'required',
            'otp' => 'required|string|max:6|min:6'
        ]);
        if ($validator->fails()) {
            return back()->withErrors([
                'error_message' => implode(", ", $validator->errors()->all()),
            ])->withInput(['email-username', 'password', 'counter']);
        }
        $otpLog = OtpLog::where('otp', $request->get('otp'))
        ->where('identifier',  $request->post('email-username'))
        ->where('is_verified', false)
        ->orderBy('id', 'desc')
        ->first();

        if(!$otpLog || $otpLog->isExpired()) {
            return back()->withErrors([
                'error_message' => 'Invalid or expired OTP.',
            ])->withInput(['email-username', 'password','counter']);
        }
        $merchant = Merchant::where('email', $request->post('email-username'))->first();
        
        Log::info('Merchant found for password reset', [
            'found' => $merchant !== null,
            'email' => $request->post('email-username')
        ]);
        $merchant->password =  Hash::make($request->get('password'));
        $result = $merchant->save();
        
        Log::info('Password reset save result', [
            'success' => $result,
            'merchant_id' => $merchant->id
        ]);

        if($result) {
            $otpLog->update(['is_verified' => true]);
            session()->flash('success', 'Password reset suucessfully. Please use new password to login');
            return response()->redirectTo('/merchant');
        }
        return back()->withErrors([
            'error_message' => 'The provided credentials do not match our records.',
        ])->onlyInput('email-username','counter');
    }
}
