<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Referral as ReferralModel;
use App\Models\State;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Exception;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Emails;

class Referral extends Controller
{
    public function index(Request $request) {
        if($request->has('search_key')) {
            $referrals = ReferralModel::where(function ($query) use ($request) {
                return $query->orWhere('name', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orWhere('email', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orWhere('company_name', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orWhere('mobile', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orWhere('address', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orWhere('created_at', 'LIKE', '%' . $request->get('search_key') . '%');
            })
            ->orderBy('id', 'DESC')
            ->paginate(10);
        } else {
            $referrals = ReferralModel::orderBy('id', 'DESC')->paginate(10);
        }
        $states = State::all();
        return view('backend.referrals.list', compact('referrals', 'states'));
    }
    public function add_referral(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string', // Assuming a 10-digit phone number
            'email' => 'required|email|unique:referrals,email',
            'address' => 'string',
            'state' => 'string',
            'dist' => 'string',
            'pincode' => 'string'
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => json_encode($validator->errors()->messages()),
            ])->withInput();
        }
        try {
            $password = Str::random(10);
            $newReferral = new ReferralModel();
            $newReferral->name = $request->get('name');
            $newReferral->mobile = $request->get('phone');
            $newReferral->email = $request->get('email');
            $newReferral->password = Hash::make($password);
            $newReferral->address = $request->get('address');
            $newReferral->state = $request->get('state');
            $newReferral->dist = $request->get('dist');
            $newReferral->pincode = $request->get('pincode');
            $newReferral->status = $request->get('status');
            $newReferral->save();
            Emails::referralWelcomeEmail(['ref_id' => $newReferral->id, 'toEmail' => $newReferral->email, 'name' => $newReferral->name, 'password' => $password]);
            return back()->with('success', "Referral saved successfully");
        } catch(Exception $e) {
            return back()->with('success', $e->getMessage());
        } 
    }
    public function edit_referral(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string', // Assuming a 10-digit phone number
            'email' => 'required|email',
            'address' => 'string',
            'state' => 'int',
            'dist' => 'int',
            'pincode' => 'int',
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => 'Please fill the required field',
            ])->withInput();
        }
        try {
            $referral = ReferralModel::find($request->get('referral_id'));
            $referral->name = $request->get('name');
            $referral->mobile = $request->get('phone');
            $referral->email = $request->get('email');
            $referral->address = $request->get('address');
            $referral->state = $request->get('state');
            $referral->dist = $request->get('district');
            $referral->pincode = $request->get('pincode');
            $referral->status = $request->get('status');
            $referral->save();
            return back()->with('success', "Referral Updated successfully");
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    public function getEditMerchantForm(Request $request, $referral_id) {
        $referral_data = ReferralModel::find($referral_id);
        $states = State::all();
        $ditricts = District::where('state_code', $referral_data->state)->get();
        try{
            if(!$referral_data) {
                throw new Exception("Merchant Details not found");
            }
            $render_html = '<form action="'.url('backend/referral/edit').'" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="addNewUserForm" novalidate="validate" method="post">
                '.csrf_field().'
                <input type="hidden" name="referral_id" value="'.$referral_id.'" />
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="edit-referral-fullname">Full Name</label>
                    <input type="text" class="form-control" id="edit-referral-fullname" value="'.$referral_data->name.'" placeholder="Enter Name" name="name" aria-label="Enter Name">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="edit-referral-contact">Mobile</label>
                    <input type="text" id="edit-referral-contact" class="form-control"
                        placeholder="Enter Mobile" value="'.$referral_data->mobile.'" aria-label="Enter Mobile" name="phone">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="edit-referral-email">Email</label>
                    <input type="email" id="edit-referral-email" class="form-control"
                        placeholder="Enter Email" value="'.$referral_data->email.'" aria-label="Enter Email" name="email">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="edit-referral-address">address</label>
                    <input type="text" id="edit-referral-address" class="form-control"
                        placeholder="Enter address" value="'.$referral_data->address.'" aria-label="Enter Address" name="address">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label for="state" class="form-label">State</label>
                    <select id="state" name="state" class="form-select" required
                        onchange="getDistricts(this.value, \'#district\')">
                        <option value="">Select State</option>';
                        foreach ($states as $state) {
                            $render_html .= '<option value="'.$state->numeric_code.'" '.($state->numeric_code == $referral_data->state ? "selected" : "").'>'.$state->name.'</option>';
                        }
                    $render_html .= '</select>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label for="district" class="form-label">District</label>
                    <select id="district" name="district" class="form-select" required>
                        <option value="">Select District</option>';
                        foreach ($ditricts as $ditrict) {
                            $render_html .= '<option value="'.$ditrict->id.'" '.($ditrict->name == $referral_data->dist ? "selected" : "").'>'.$ditrict->name.'</option>';
                        }
                    $render_html .= '</select>
                    </select>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="edit-referral-pincode">pincode</label>
                    <input type="text" id="edit-referral-pincode" class="form-control"
                        placeholder="Enter pincode" value="'.$referral_data->pincode.'" aria-label="Enter pincode" name="pincode">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-sm-6">
                        <label class="form-label" for="user-plan">Select Status</label>
                        <select id="user-plan" name="status" class="form-select">';
                            if($referral_data->status == 1) {
                                $render_html .= '<option value="1" selected>Active</option><option value="0">Inactive</option>';
                            } else {
                                if($referral_data->status == 0) {
                                    $render_html .= '<option value="0" selected>Inactive</option>
                                    <option value="1">Active</option>';
                                } else {
                                    $render_html .= '<option value="0">Inactive</option>
                                    <option value="1" selected>Active</option>';
                                }  
                            }
                        $render_html .= '</select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>';
        } catch(Exception $e) {
            $render_html  = $e->getMessage();
        }
        return $render_html;
    }
 
    public function reset_password(Request $request) {
        $validator = Validator::make($request->all(),[
            'referral_id' => 'required',
            'password' => 'required|string|min:8|confirmed', // Laravel automatically checks confirmPassword
        ]);
        if ($validator->fails()) {
            return [
                'status' => 'error',
                'message' => str_replace(".","",implode(",", $validator->errors()->all()))
            ];
        }
        $newUser = ReferralModel::find($request->get('referral_id'));
        $newUser->password = Hash::make($request->get('password'));
        $newUser->save();
        return [
            'status' => 'success',
            'message' => "Password reset successfully"
        ];
    }
}
