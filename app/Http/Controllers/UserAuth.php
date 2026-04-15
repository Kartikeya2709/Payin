<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Helpers\Emails;
use stdClass;
use App\Models\OtpLog;
use Illuminate\Support\Facades\Hash;
use App\Models\LoginLog;

class UserAuth extends Controller
{
    public function authenticate(Request $request) {
        $validator = Validator::make($request->all(), [
            'email-username' => 'required|string|max:50',
            'password' => 'required|max:100',
        ]);
        if ($validator->fails()) {
            return back()->withErrors([
                'error_message' => implode(", ", $validator->errors()->all()),
            ])->onlyInput('email-username');
        }
        $result = Auth::attempt(['email' => $request->post('email-username'), 'password' =>  $request->post('password'), 'status' => 1]);
        if($result) {
            $request->session()->regenerate();
            return response()->redirectTo('backend');
        }
        return back()->withErrors([
            'error_message' => 'The provided credentials do not match our records.',
        ])->onlyInput('email-username');
    }
    public function logout(Request $request) {
        Auth::logout();
        // $request->session()->invalidate();
        // $request->session()->regenerateToken();
        return response()->redirectTo('auth-login');
    }
    public function validateLogin(Request $request) {
        if(Auth::check()) {
            return redirect('backend');
        }
        $otp = '';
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
                $user_data = User::where('email', $request->get('email-username'))->where('status', 1)->first();
                if($user_data) {
                    $otp_data = Emails::otpEmail(['toEmail' => $user_data->email, 'name' => $user_data->name]);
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
                    return view('auth_proccess', compact('user_data'));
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
            $user_data = User::where('email', session()->get('email-username'))->where('status', 1)->first();
            return view('auth_proccess', compact('user_data', 'otp'));
        }
        
    }
    public function validateAuth(Request $request) {
        if(Auth::check()) {
            return redirect('backend');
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
        $result = Auth::attempt(['email' => $request->post('email-username'), 'password' =>  $request->post('password'), 'status' => 1]);
        if($result) {
            $user = Auth::user();
            $otpLog->update(['is_verified' => true]);
            session()->remove('email-username');
            $request->session()->regenerate();
            LoginLog::create([
                'user_id' => $user->id,
                'mobile' => $user->mobile,
                'email' => $user->email,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'logged_in_at' => now()
            ]);
            return response()->redirectTo('backend');
        }
        return back()->withErrors([
            'error_message' => 'The provided credentials do not match our records.',
        ])->onlyInput('email-username');
    }
    public function sendOTP(Request $request) {
        $user_data = User::find($request->user_id)->first();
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
        if(Auth::check()) {
            return redirect('backend');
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
                $user_data = User::where('email', $request->get('email-username'))->first();
                if($user_data) {
                    if(!$user_data->status) {
                        return back()->withErrors([
                            'error_message' => 'Your account is suspended. Please contact the support.'
                        ])->onlyInput('email-username');
                    }
                    $otp_data = Emails::passwordResetotpEmail(['toEmail' => $user_data->email, 'name' => $user_data->name]);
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
                    return view('reset_proccess', compact('user_data'));
                } else {
                    return back()->withErrors([
                        'error_message' => 'Sorry, We failed to valid Email | Username. Please try with valid one'
                    ])->onlyInput('email-username');
                }
            }
        } else {
            if(!session()->get('email-username')) {
                return redirect('auth-reset');
            }
            $user_data = User::where('email', session()->get('email-username'))->where('status', 1)->first();
            return view('reset_proccess', compact('user_data'));
        }
    }
    public function authResetProcess(Request $request) {
        if(Auth::check()) {
            return redirect('backend');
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
        $user_data = User::where('email', $request->post('email-username'))->first();
        $user_data->password =  Hash::make($request->get('password'));
        $result = $user_data->save();

        if($result) {
            $otpLog->update(['is_verified' => true]);
            session()->flash('success', 'Password reset suucessfully. Please use new password to login');
            return response()->redirectTo('backend');
        }
        return back()->withErrors([
            'error_message' => 'The provided credentials do not match our records.',
        ])->onlyInput('email-username','counter');
    }
}
