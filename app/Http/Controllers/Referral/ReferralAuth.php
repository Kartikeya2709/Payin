<?php

namespace App\Http\Controllers\Referral;

use App\Http\Controllers\Controller;
use App\Models\Referral;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Helpers\Emails;
use App\Models\OtpLog;
use Illuminate\Support\Facades\Hash;

class ReferralAuth extends Controller
{
    public function authenticate(Request $request) {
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
        // Determine if the input is an email or mobile number
        $credentials = filter_var($emailOrMobile, FILTER_VALIDATE_EMAIL) 
        ? ['email' => $emailOrMobile, 'password' => $password] 
        : ['phone' => $emailOrMobile, 'password' => $password];
        $result = Auth::guard('referral')->attempt($credentials);
        $merchant_details = Auth::guard('referral')->user();
        if($result) {
            if($merchant_details->status) {
                $request->session()->regenerate();
                return response()->redirectTo('/referral');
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
        Auth::guard('referral')->logout();
        // $request->session()->invalidate();
        // $request->session()->regenerateToken();
        return redirect('/referral/login');
    }
    public function validateLogin(Request $request) {
        if(Auth::guard('referral')->check()) {
            return response()->redirectTo('/referral');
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
                $emailOrMobile = $request->post('email-username');
                if(filter_var($emailOrMobile, FILTER_VALIDATE_EMAIL)) {
                    $user_data = Referral::where('email', $request->get('email-username'))->first();
                } else {
                    $user_data = Referral::where('mobile', $request->get('email-username'))->first();
                }
                if($user_data) {
                    if(!$user_data->status) {
                        return back()->withErrors([
                            'error_message' => 'Your account is suspended. Please contact the support.'
                        ])->onlyInput('email-username');
                    }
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
                    return view('referral.auth_proccess', compact('user_data'));
                } else {
                    return back()->withErrors([
                        'error_message' => 'Sorry, We failed to valid Email | Username. Please try with valid one'
                    ])->onlyInput('email-username');
                }
            }
        } else {
            if(!session()->get('email-username')) {
                return redirect('/referral/login');
            }
            $user_data = Referral::where('email', session()->get('email-username'))->where('status', 1)->first();
            return view('referral.auth_proccess', compact('user_data'));
        }
        
    }
    public function validateAuth(Request $request) {
        if(Auth::guard('referral')->check()) {
            return response()->redirectTo('/referral');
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
        $emailOrMobile = $request->post('email-username');
        $password = $request->post('password');
        // Determine if the input is an email or mobile number
        $credentials = filter_var($emailOrMobile, FILTER_VALIDATE_EMAIL) 
        ? ['email' => $emailOrMobile, 'password' => $password] 
        : ['mobile' => $emailOrMobile, 'password' => $password];
        $credentials['status'] = 1;
        $result = Auth::guard('referral')->attempt($credentials);
        if($result) {
            $otpLog->update(['is_verified' => true]);
            session()->remove('email-username');
            $request->session()->regenerate();
            return response()->redirectTo('/referral');
        }
        return back()->withErrors([
            'error_message' => 'The provided credentials do not match our records.',
        ])->onlyInput('email-username');
    }
    public function sendOTP(Request $request) {
        $user_data = Referral::find($request->user_id)->first();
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
        if(Auth::guard('referral')->check()) {
            return response()->redirectTo('/referral');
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
                $emailOrMobile = $request->post('email-username');
                if(filter_var($emailOrMobile, FILTER_VALIDATE_EMAIL)) {
                    $user_data = Referral::where('email', $request->get('email-username'))->first();
                } else {
                    $user_data = Referral::where('mobile', $request->get('email-username'))->first();
                }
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
                    return view('referral.reset_proccess', compact('user_data'));
                } else {
                    return back()->withErrors([
                        'error_message' => 'Sorry, We failed to valid Email | Username. Please try with valid one'
                    ])->onlyInput('email-username');
                }
            }
        } else {
            if(!session()->get('email-username')) {
                return redirect('/referral/auth-reset');
            }
            $user_data = Referral::where('email', session()->get('email-username'))->where('status', 1)->first();
            return view('referral.reset_proccess', compact('user_data'));
        }
    }
    public function authResetProcess(Request $request) {
        if(Auth::guard('referral')->check()) {
            return response()->redirectTo('/referral');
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
        $referral = Referral::where('email', $request->post('email-username'))->first();
        $referral->password =  Hash::make($request->get('password'));
        $result = $referral->save();

        if($result) {
            $otpLog->update(['is_verified' => true]);
            session()->flash('success', 'Password reset suucessfully. Please use new password to login');
            return response()->redirectTo('/referral');
        }
        return back()->withErrors([
            'error_message' => 'The provided credentials do not match our records.',
        ])->onlyInput('email-username','counter');
    }
}



// <?php

// namespace App\Http\Controllers\Referral;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
// use App\Models\User;
// use App\Models\Role;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Validator;
// use App\Models\Referral as ReferralModel;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Support\Str;
// use Exception;
// class ReferralAuth extends Controller
// {
//     public function authenticate(Request $request) {
//         $validator = Validator::make($request->all(), [
//             'email-username' => 'required|string|max:50',
//             'password' => 'required|max:100',
//         ]);
//         if ($validator->fails()) {
//             return back()->withErrors([
//                 'error_message' => $validator->errors()->all(),
//             ])->onlyInput('email-username');
//         }
//         // Determine if the input is an email or mobile number
//         $emailOrMobile = $request->post('email-username');
//         $password = $request->post('password');
//         $credentials = filter_var($emailOrMobile, FILTER_VALIDATE_EMAIL) 
//         ? ['email' => $emailOrMobile, 'password' => $password] 
//         : ['mobile' => $emailOrMobile, 'password' => $password];
//         $result = Auth::guard('referral')->attempt($credentials);
//         $referral_details = Auth::guard('referral')->user();
//         if($result) {
//             if($referral_details->status) {
//                 $request->session()->regenerate();
//                 return response()->redirectTo('/referral');
//             }
//             $this->logout($request);
//             return back()->withErrors([
//                 'warning_message' => 'You are not approved yet. Please contact to admin',
//             ])->onlyInput('email-username');
//         }
//         return back()->withErrors([
//             'error_message' => 'The provided credentials do not match our records.',
//         ])->onlyInput('email-username');
//     }
//     public function signup(Request $request) {
//         $validator = Validator::make($request->all(),[
//             'name' => 'required|string|max:255',
//             'phone' => 'required|numeric|unique:referrals,mobile',
//             'email' => 'required|email|unique:referrals,email',
//             'password' => 'required|string|min:8|confirmed', // Laravel automatically checks confirmPassword
//         ]);
//         if ($validator->fails()) {
//             session()->flash('status', 'failed');
//             session()->flash('message',str_replace(".","",implode(",", $validator->errors()->all())));
//             return back()->withInput();
//         }
//         try{
//             $newReferral = new ReferralModel();
//             $newReferral->name = $request->get('name');
//             $newReferral->mobile = $request->get('phone');
//             $newReferral->email = $request->get('email');
//             $newReferral->password = Hash::make($request->get('password'));
//             $newReferral->save();
//             session()->flash('status', 'success');
//             session()->flash('message', "Your application generated successfully");
//             return back();
//         } catch(Exception $e) {
//             session()->flash('status', 'failed');
//             session()->flash('message', "Something went wrong, Please try later");
//             return back()->withInput();
//         } 
//     }
//     public function logout(Request $request) {
//         Auth::guard('referral')->logout();
//         // $request->session()->invalidate();
//         // $request->session()->regenerateToken();
//         return redirect('/referral/login');
//     }
// }
