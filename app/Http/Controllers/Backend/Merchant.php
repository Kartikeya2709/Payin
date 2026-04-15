<?php

namespace App\Http\Controllers\Backend;

use App\Events\NotificationsToAdmin;
use App\Http\Controllers\Controller;
use App\Models\Bank;
use App\Models\CompanyType;
use App\Models\District;
use App\Models\Document;
use App\Models\Topup;
use App\Models\MerchantLedger;
use App\Models\Referral;
use Illuminate\Http\Request;
use App\Models\Merchant as MerchantModel;
use App\Models\MerchantApiKey;
use App\Models\MerchantBusinessDetail;
use App\Models\MerchantBankDetail;
use App\Models\MerchantDocument;
use App\Models\MerchantIp;
use App\Models\MerchantPackage;
use App\Models\Package;
use App\Models\State;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Exception;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use App\Helpers\Emails;
use App\Models\PayoutPartners;
use Illuminate\Contracts\Session\Session;
use App\Helpers\EncryptionHelper;
use App\Models\MerchantPayouts;
use App\Models\MerchantPayoutWebhook;
use Illuminate\Validation\Rule;
use App\Jobs\LedgerJob;
use App\Events\NotificationsToMerchant;
use App\Models\ReverseWallets;
use App\Models\MerchantPayinGateway;
use App\Models\PayinGateway;
use stdClass;
use Illuminate\Support\Facades\Log;
use App\Models\MerchantPayinWebhook;

class Merchant extends Controller
{
    public $payment_modes;
    function __construct()
    {
        $this->payment_modes = ['Net Banking', 'UPI', 'NEFT', 'RTGS', 'IMPS', 'Mobile Wallets', 'Aadhaar Enabled Payment System (AePS)', 'QR Code Payments', 'BBPS (Bharat Bill Payment System)', 'Cheques and Demand Drafts', 'Cash'];
    }
    public function index(Request $request)
    {
        if ($request->has('search_key')) {
            $merchants = MerchantModel::with('Business')->orWhere('name', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orWhere('phone', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orWhere('email', 'LIKE', '%' . $request->get('search_key') . '%')
                ->orderBy('id', 'DESC')
                ->paginate(10);
        } else {
            $merchants = MerchantModel::with('Business')->orderBy('id', 'DESC')->paginate(10);
        }
        return view('backend.merchant.list', compact('merchants'));
    }
    public function add_merchant(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string', // Assuming a 10-digit phone number
            'email' => 'required|email|unique:merchants,email',
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => 'Please fill the required field',
            ])->withInput();
        }
        try {
            $password = Str::random(10);
            $newMerchant = new MerchantModel();
            $newMerchant->name = $request->get('name');
            $newMerchant->phone = $request->get('phone');
            $newMerchant->email = $request->get('email');
            $newMerchant->password = Hash::make($password);
            $newMerchant->save();
            return back()->with('success', "Merchant saved successfully");
        } catch (Exception $e) {
            return back()->with('success', $e->getMessage());
        }
    }
    public function edit_merchant(Request $request, $id)
    {
        $merchant_id = EncryptionHelper::decrypt($id);
        if ($request->method() == "POST") {
            if ($request->get('update') == "merchant") {
                try {
                    $tab = 'tab1';
                    $validator = Validator::make($request->all(), [
                        'name' => 'required|string|max:255',
                        'phone' => 'required|string', // Assuming a 10-digit phone number
                        'email' => 'required|email',
                    ]);
                    if ($validator->fails()) {
                        throw new Exception(implode(", ", $validator->errors()->all()));
                    }
                    $merchant = MerchantModel::find($merchant_id);
                    $merchant->name = $request->get('name');
                    $merchant->phone = $request->get('phone');
                    $merchant->email = $request->get('email');
                    $merchant->save();
                    session()->flash('success', "Merchant updated successfully");
                } catch (Exception $e) {
                    session()->flash('error', "Failed to update merchant.");
                }
            } if ($request->get('update') == "merchant_referral") {
                try {
                    $tab = 'tab1';
                    $validator = Validator::make($request->all(), [
                        'referral' => 'required|string|max:255'
                    ]);
                    if ($validator->fails()) {
                        throw new Exception(implode(", ", $validator->errors()->all()));
                    }
                    $merchant = MerchantModel::find($merchant_id);
                    $merchant->referral_id = $request->get('referral');
                    $merchant->save();
                    session()->flash('success', "Merchant referral updated successfully");
                } catch (Exception $e) {
                    session()->flash('error', "Failed to update merchant referral.");
                }
            } elseif ($request->get('update') == "business") {
                try {
                    $tab = 'tab2';
                    $validator = Validator::make($request->all(), [
                        'company_name' => 'required|string|max:255',
                        'company_type' => 'required',
                        'website' => 'required|string|max:255',
                        'nature_of_business' => 'required|string|max:255',
                        'office_address' => 'required|string|max:255',
                        'state' => 'required|string|max:2',
                        'district' => 'required|string|max:3', // Assuming a 10-digit phone number
                        'pincode' => 'required|string|max:6',
                        'gst' => 'required|string',
                        'pan' => 'required|string',
                    ]);
                    if ($validator->fails()) {
                        throw new Exception(implode(", ", $validator->errors()->all()));
                    }
                    $mesaage = '';
                    if ($request->get('business_id')) {
                        $business_Detail = MerchantBusinessDetail::find($request->get('business_id'));
                        $mesaage = 'Business detail updated successfully';
                    } else {
                        $business_Detail = new MerchantBusinessDetail();
                        $mesaage = 'Business detail saved successfully';
                    }
                    $merchant_details = MerchantModel::find($merchant_id);
                    $merchant_details->website = $request->get('website');
                    $merchant_details->save();
                    $business_Detail->merchant_id = $merchant_id;
                    $business_Detail->company_name = $request->get('company_name');
                    $business_Detail->company_type = $request->get('company_type');
                    $business_Detail->website = $request->get('website');
                    $business_Detail->nature_of_business = $request->get('nature_of_business');
                    $business_Detail->office_address = $request->get('office_address');
                    $business_Detail->state = $request->get('state');
                    $business_Detail->district = $request->get('district');
                    $business_Detail->pincode = $request->get('pincode');
                    $business_Detail->gst_number = $request->get('gst');
                    $business_Detail->pan_number = $request->get('pan');
                    $business_Detail->save();
                    session()->flash('success', $mesaage);
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
            } elseif ($request->get('update') == "bank") {
                try {
                    $tab = 'tab3';
                    $validator = Validator::make($request->all(), [
                        'merchant_id' => 'required',
                        'bank_name' => 'required|string|max:100',
                        'account_no' => 'required|digits_between:9,18',
                        'beneficiary_name' => 'required|string|max:100',
                        'ifsc_code' => 'required|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
                        'bank_statement_or_cancelled_cheque' => 'required_if:bank_id,null|file|mimes:jpg,jpeg,png,pdf|max:10240',
                    ]);
                    if ($validator->fails()) {
                        throw new Exception(implode(", ", $validator->errors()->all()));
                    }
                    $filePath = '';
                    if ($request->hasFile('bank_statement_or_cancelled_cheque')) {
                        $filePath = $request->file('bank_statement_or_cancelled_cheque')->store('merchant/bank_documents', 'public');
                    }
                    $mesaage = '';
                    if ($request->get('bank_id')) {
                        $bank_Detail = MerchantBankDetail::find($request->get('bank_id'));
                        $mesaage = 'Bank detail updated successfully';
                    } else {
                        $bank_Detail = new MerchantBankDetail();
                        $mesaage = 'Bank detail saved successfully';
                    }
                    $bank_Detail->merchant_id = $merchant_id;
                    $bank_Detail->bank_name = $request->get('bank_name');
                    $bank_Detail->account_number = $request->get('account_no');
                    $bank_Detail->beneficiary_name = $request->get('beneficiary_name');
                    $bank_Detail->ifsc_code = $request->get('ifsc_code');
                    if ($filePath) {
                        $bank_Detail->bank_statement_or_cheque_path = $filePath;
                    }
                    $bank_Detail->save();
                    session()->flash('success', $mesaage);
                } catch (Exception $e) {
                    session()->flash('success', $e->getMessage());
                }
            } elseif ($request->get('update') == "delete_bank") {
                $tab = 'tab3';
                try {
                    $staus =  MerchantBankDetail::find($request->get('bank_id'))->delete();
                    if (!$staus) {
                        throw new Exception("Something went wrong");
                    }
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
            } elseif ($request->get('update') == "approve_bank") {
                $tab = 'tab3';
                try {
                    $bank_Detail = MerchantBankDetail::find($request->get('bank_id'));
                    $bank_Detail->status = 1;
                    $bank_Detail->approved_by = Auth::user()->id;
                    $bank_Detail->approved_at = Carbon::now();
                    $staus = $bank_Detail->save();
                    if (!$staus) {
                        throw new Exception("Something went wrong");
                    }
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
                return redirect()->to('backend/merchants/view/' . $id)->with('tab', $tab);
            } elseif ($request->get('update') == "documents") {
                try {
                    $tab = 'tab4';
                    $validator = Validator::make($request->all(), [
                        'document_type' => 'required|string|max:255', // Validate document type
                        'document' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048', // Validate file type and size
                    ]);
                    if ($validator->fails()) {
                        throw new Exception(implode(", ", $validator->errors()->all()));
                    }
                    $merchantDocument = new MerchantDocument();
                    $merchantDocument->merchant_id = $merchant_id;
                    $merchantDocument->document_type = $request->get('document_type');
                    $merchantDocument->document = $request->file('document')->store('merchant/documents', 'public');
                    $merchantDocument->save();
                    session()->flash('success', "Documents added successfully.");
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
            } elseif ($request->get('update') == "delete_document") {
                $tab = 'tab4';
                try {
                    $staus = MerchantDocument::find($request->get('document_id'))->delete();
                    if (!$staus) {
                        throw new Exception("Something went wrong");
                    }
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
            } elseif ($request->get('update') == "approve_document") {
                $tab = 'tab4';
                try {
                    $merchantDocument = MerchantDocument::find($request->get('document_id'));
                    $merchantDocument->status = 1;
                    $merchantDocument->approved_by = Auth::user()->id;
                    $merchantDocument->approved_at = Carbon::now();
                    $staus = $merchantDocument->save();
                    if (!$staus) {
                        throw new Exception("Something went wrong");
                    }
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
                return redirect()->to('backend/merchants/view/' . $id)->with('tab', $tab);
            } elseif ($request->get('update') == "ip_address") {
                try {
                    $tab = 'tab5';
                    $validator = Validator::make($request->all(), [
                        'ip_address' => 'required|string|max:255', // Validate document type
                    ]);
                    if ($validator->fails()) {
                        throw new Exception(implode(", ", $validator->errors()->all()));
                    }
                    $merchantIp = new MerchantIp();
                    $merchantIp->merchant_id = $merchant_id;
                    $merchantIp->ip_address = $request->get('ip_address');
                    $merchantIp->is_active = 0;
                    $merchantIp->added_by = Auth::user()->id;
                    $merchantIp->save();
                    session()->flash('success', "IP address added successfully");
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
            } elseif ($request->get('update') == "delete_ip") {
                $tab = 'tab5';
                try {
                    $ip_row = MerchantIp::find($request->get('ip_id'));
                    $ip_row->updated_by = Auth::user()->id;
                    $ip_row->deleted_at = Carbon::now();
                    $staus = $ip_row->save();
                    if (!$staus) {
                        throw new Exception("Something went wrong");
                    }
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
            } elseif ($request->get('update') == "approve_ip") {
                $tab = 'tab5';
                try {
                    $ip_row = MerchantIp::find($request->get('ip_id'));
                    $ip_row->is_active = 1;
                    $ip_row->approved_by = Auth::user()->id;
                    $ip_row->approved_at = Carbon::now();
                    $staus = $ip_row->save();
                    if (!$staus) {
                        throw new Exception("Something went wrong");
                    } else {
                        $event_data = new stdClass();
                        $event_data->id = $ip_row->id;
                        $event_data->title = "IP Approved";
                        $event_data->user_id = $ip_row->merchant_id;
                        $event_data->reference = $ip_row->ip_address;
                        event(new NotificationsToMerchant($event_data));
                    }
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
                return redirect()->to('backend/merchants/view/' . $id)->with('tab', $tab);
            } elseif ($request->get('update') == "reject_ip") {
                $tab = 'tab5';
                try {
                    $ip_row = MerchantIp::find($request->get('ip_id'));
                    $ip_row->updated_by = Auth::user()->id;
                    $ip_row->is_active = 2;
                    $staus = $ip_row->save();
                    if (!$staus) {
                        throw new Exception("Something went wrong");
                    } else {
                        $event_data = new stdClass();
                        $event_data->id = $ip_row->id;
                        $event_data->title = "IP Rejected";
                        $event_data->user_id = $ip_row->merchant_id;
                        $event_data->reference = $ip_row->ip_address;
                        event(new NotificationsToMerchant($event_data));
                    }
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
                return redirect()->to('backend/merchants/view/' . $id)->with('tab', $tab);
            } elseif ($request->get('update') == "api_key_generation") {
                try {
                    $tab = 'tab6';
                    if ($request->get('api_id')) {
                        $merchantApiKey = MerchantApiKey::find($request->get('api_id'));
                        $message = "API Credential regenerated successfully";
                        $merchantApiKey->updated_by = Auth::user()->id;
                    } else {
                        $merchantApiKey = new MerchantApiKey();
                        $message = "API Credential generated successfully";
                        $merchantApiKey->added_by = Auth::user()->id;
                    }
                    $merchantApiKey->merchant_id = $merchant_id;
                    $merchantApiKey->api_key = Str::random(32); // Generates a 32-character random string
                    $merchantApiKey->secret_key = Str::random(64); // Generates a 64-character random string
                    $merchantApiKey->save();
                    session()->flash('success', $message);
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
            } elseif ($request->get('update') == "package") {
                try {
                    $tab = 'tab7';
                    $validator = Validator::make($request->all(), [
                        'package' => 'required|integer', // Validate document type
                    ]);
                    if ($validator->fails()) {
                        throw new Exception(implode(", ", $validator->errors()->all()));
                    }
                    $package_details = Package::find($request->get('package'));
                    $merchantPackage = new MerchantPackage();
                    $merchantPackage->merchant_id = $merchant_id;
                    $merchantPackage->for_gateway = $package_details->for_gateway;
                    $merchantPackage->package_name = $package_details->package_name;
                    $merchantPackage->minimum_amount = $package_details->minimum_amount;
                    $merchantPackage->maximum_amount = $package_details->maximum_amount;
                    $merchantPackage->bank_base_rate = $package_details->bank_base_rate;
                    $merchantPackage->company_base_rate = $package_details->company_base_rate;
                    $merchantPackage->client_base_rate = $package_details->client_base_rate;
                    $merchantPackage->payment_mode = $package_details->payment_mode;
                    $merchantPackage->status = 0;
                    $merchantPackage->added_by = Auth::user()->id;
                    $merchantPackage->save();
                    session()->flash('success', "Package assigned added successfully");
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
            } elseif ($request->get('update') == "approve_package") {
                $tab = 'tab7';
                try {
                    $merchantPackage = MerchantPackage::find($request->get('package_id'));
                    $merchantPackage->status = 1;
                    $merchantPackage->approved_by = Auth::user()->id;
                    $merchantPackage->approved_at = Carbon::now();
                    $staus = $merchantPackage->save();
                    if (!$staus) {
                        throw new Exception("Something went wrong");
                    }
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
                return redirect()->to('backend/merchants/view/' . $id)->with('tab', $tab);
            } elseif ($request->get('update') == "delete_package") {
                $tab = 'tab7';
                try {
                    $merchantPackage = merchantPackage::find($request->get('package_id'));
                    $merchantPackage->updated_by = Auth::user()->id;
                    $merchantPackage->deleted_at = Carbon::now();
                    $staus = $merchantPackage->save();
                    if (!$staus) {
                        throw new Exception("Something went wrong");
                    }
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
            } elseif ($request->get('update') == "assign_payin_gateway") {
                $tab = 'tab8';
                if($request->get('edit') == 1){
                    $validate_text = 'required|exists:payin_gateways,id';
                }else{
                    $validate_text = 'required|exists:payin_gateways,id|unique:merchant_payin_gateways,payin_gateway_id,NULL,id,merchant_id,' . $merchant_id;
                }
                $validator = Validator::make($request->all(), [
                    'payin_gateway' => $validate_text,
                    'merchant_key' => 'required|string|max:255',
                    'secret_key' => 'required|string|max:255'
                ]);
                
                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator)->withInput()->with('tab', 'tab8');
                }

                try {
                    MerchantPayinGateway::updateOrCreate(
                        ['merchant_id' => $merchant_id, 'payin_gateway_id' => $request->get('payin_gateway')],
                        [
                            'merchant_key' => $request->get('merchant_key'),
                            'secret_key' => $request->get('secret_key'),
                            'assigned_by' => Auth::user()->id
                        ]
                    );
                    session()->flash('success', "Pay-in Gateway assigned successfully");
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                    return redirect()->back()->withInput()->with('tab', 'tab8');
                }
            } elseif ($request->get('update') == "change_merchant_gateway_status"){
                $tab = 'tab8';
                $mpayin_gateway = MerchantPayinGateway::find($request->get('mpayin_gateway_id'));
                try {
                    $mpayin_gateway->is_active = $request->boolean('is_active');
                    $mpayin_gateway->save();
                    session()->flash('success', "Pay-in Gateway status updated successfully");
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }

            } elseif ($request->get('update') == "delete_payout_partner") {
                $tab = 'tab8';
                try {
                    $merchantObj = MerchantModel::find($merchant_id);
                    $merchantObj->payout_partner = null;
                    $merchantObj->payout_partner_approved = 0;
                    $merchantObj->payout_partner_approved_by = null;
                    $staus = $merchantObj->save();
                    if (!$staus) {
                        throw new Exception("Something went wrong");
                    }
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
            } elseif ($request->get('update') == "approve_payin_partner") {
                $tab = 'tab8';
                try {
                    $merchantPayinGateway = MerchantPayinGateway::find(EncryptionHelper::decrypt($id));
                    $merchantPayinGateway->approved_by = Auth::user()->id;
                    $staus = $merchantPayinGateway->save();
                    $id = $merchantPayinGateway->merchant_id;
                    if (!$staus) {
                        throw new Exception("Something went wrong");
                    }
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
                return redirect()->to('backend/merchants/view/' . EncryptionHelper::encrypt($id))->with('tab', $tab);
            } elseif ($request->get('update') == "webhook") {
                $tab = 'tab9';
                try {
                    $merchantPayoutWebhook = MerchantPayinWebhook::find($request->get('webhook_id'));
                    $merchantPayoutWebhook->status = 1;
                    $merchantPayoutWebhook->approved_by = Auth::user()->id;
                    $merchantPayoutWebhook->approved_at = Carbon::now();
                    $staus = $merchantPayoutWebhook->save();
                    if (!$staus) {
                        throw new Exception("Something went wrong");
                    } else {
                        $event_data = new stdClass();
                        $event_data->id = $merchantPayoutWebhook->id;
                        $event_data->title = "Webhook Approved";
                        $event_data->user_id = $merchantPayoutWebhook->merchant_id;
                        $event_data->reference = $merchantPayoutWebhook->webhook_url;
                        event(new NotificationsToMerchant($event_data));
                    }
                } catch (Exception $e) {
                    session()->flash('error', $e->getMessage());
                }
                return redirect()->to('backend/merchants/view/' . $id)->with('tab', $tab);
            }
            if (session()->get('error')) {
                redirect()->back()->withInput()->with('tab', $tab);
            }
            return redirect()->to('backend/merchants/edit/' . $id)->with('tab', $tab);
        }
        $tab = session()->get('tab') ? session()->get('tab') : 'tab1';
        $merchant = MerchantModel::find($merchant_id);
        // dd($merchant_id);
        $company_types = CompanyType::where('status', 1)->get();
        $states = State::orderBy('name', 'ASC')->get();
        $business = MerchantBusinessDetail::where('merchant_id', $merchant_id)->first();
        $banks = MerchantBankDetail::where('merchant_id', $merchant_id)->get();
        $document_types = Document::where('status', 1)->get();
        $documents = MerchantDocument::where('merchant_id', $merchant_id)->with('DocumentType')->get();
        $ips = MerchantIp::where('merchant_id', $merchant_id)->get();
        $api_credentials = MerchantApiKey::where('merchant_id', $merchant_id)->first();
        
        // Get active gateway IDs for this merchant
        $merchantGatewayIds = MerchantPayinGateway::where('merchant_id', $merchant_id)
            ->where('is_active', true)
            ->pluck('payin_gateway_id')
            ->toArray();
            
        // Get packages that match the merchant's active gateways
        $packages = Package::whereIn('for_gateway', $merchantGatewayIds)
            ->orWhereNull('for_gateway')
            ->get();

        $merchant_packages = MerchantPackage::with('Gateway')->where('merchant_id', $merchant_id)->get();
        // $payout_partners = PayoutPartners::where('status', 1)->get();
        $payin_gateways = PayinGateway::where('is_active', true)->get();
        $merchant_payin_gateways = MerchantPayinGateway::with('payinGateway')->where('merchant_id', $merchant_id)->get();
        $merchant_referral = Referral::where('status', 1)->get();

        // dd('Getting data of gateway relations: ', [PayinGateway::with('merchantPayinGateways')->where('is_active', true)->get()]);

        return view('backend.merchant.form', compact('tab', 'merchant', 'merchant_referral', 'company_types', 'states', 'business', 'banks', 'document_types', 'documents', 'ips', 'api_credentials', 'packages', 'merchant_packages', 'payin_gateways', 'merchant_payin_gateways'));
    }

    public function approve(Request $request, $id)
    {
        try {
            $id = EncryptionHelper::decrypt($id);
            $business_Detail = MerchantBusinessDetail::where('merchant_id', $id)->first();
            if (!$business_Detail) {
                throw new Exception("Business Details not found for merchant, Please add business details");
            }
            $password = Str::random(10);
            $merchant_details = MerchantModel::find($id);
            $merchant_details->status =  1;
            $merchant_details->password =  Hash::make($password);
            $merchant_details->approved_by =  Auth::user()->id;
            $merchant_details->approved_at =  Carbon::now();
            $status = $merchant_details->save();
            if ($status) {
                Emails::merchantWelcomeEmail(['ref_id' => $merchant_details->id, 'toEmail' => $merchant_details->email, 'name' => $business_Detail->company_name, 'password' => $password]);
            }
            return redirect('backend/merchants/lists')->with('success', 'Mechant apporved successfully');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    public function getTrans(Request $request)
    {
        $merchant_where = EncryptionHelper::decrypt($request->get('merchant'));
        $search_key = $request->get('search_key');
        $reference_id = $request->get('reference_id');
        $utr = $request->get('utr');
        $mode = $request->get('mode');
        $status = $request->get('status');
        $beneficiary = $request->get('beneficiary');
        $beneficiary_phone = $request->get('beneficiary_phone');
        $min = $request->get('amount_from');
        $max = $request->get('amount_to');
        $from = $request->get('date_from');
        $to = $request->get('date_to');
        $merchants_Trans = MerchantPayouts::with('merchant')->when($search_key, function ($query, $search_key) {
            return $query->where(function ($query) use ($search_key) {
                return  $query->orWhere('merchant_reference_id', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('merchant_transaction_id', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('amount', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('bene_name', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('account_number', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('mode', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('bene_phone_number', 'LIKE', '%' . $search_key . '%');
            });
        })->when($merchant_where, function ($query, $merchant_where) {
            return $query->where('merchant_id', $merchant_where);
        })->when($reference_id, function ($query, $reference_id) {
            return $query->where('merchant_reference_id', $reference_id);
        })->when($utr, function ($query, $utr) {
            return $query->where('utr', $utr);
        })->when($mode, function ($query, $mode) {
            return $query->where('mode', $mode);
        })->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })
            ->when($beneficiary, function ($query, $beneficiary) {
                return $query->where('bene_name', $beneficiary);
            })
            ->when($beneficiary_phone, function ($query, $beneficiary_phone) {
                return $query->where('bene_phone_number', $beneficiary_phone);
            })
            ->when($min, function ($query, $min) {
                return $query->where('amount', '>=', $min);
            })
            ->when($max, function ($query, $max) {
                return $query->where('amount', '<=', $max);
            })
            ->when($from, function ($query, $from) {
                return $query->whereDate('created_at', '>=', $from);
            })
            ->when($to, function ($query, $to) {
                return $query->whereDate('created_at', '<=', $to);
            })->orderBy('id', 'DESC')
            ->paginate(10);
        $merchants = MerchantModel::get();
        return view('backend.merchant.payouts ', compact('merchants_Trans', 'merchants'));
    }
    public function ipRequest(Request $request)
    {
        if ($request->method() == 'POST') {
            try {
                if ($request->get('action') == "add") {
                    $validator = Validator::make($request->all(), [
                        'ip_address' => 'required|string|max:255',
                    ]);
                    if ($validator->fails()) {
                        return back()->with([
                            'error' => implode(",", $validator->errors()->all())
                        ])->withInput();
                    }
                    $merchantIp = new MerchantIp();
                    $merchantIp->merchant_id = Auth::guard('merchant')->user()->id;
                    $merchantIp->ip_address = $request->get('ip_address');
                    $merchantIp->is_active = 0;
                    $status = $merchantIp->save();
                    if($status) {
                        $event_data = new stdClass();
                        $event_data->id = $merchantIp->id;
                        $event_data->title = "IP Request";
                        $event_data->user_id = $merchantIp->merchant_id;
                        $event_data->reference = $merchantIp->ip_address;
                        $event_data->merchant_name = MerchantModel::find($merchantIp->merchant_id)->name;
                        event(new NotificationsToAdmin($event_data));
                    }
                    session()->flash('success', "Your IP details saved successfully");
                } elseif ($request->get('action') == "update") {
                    $validator = Validator::make($request->all(), [
                        'ip_address' => 'required|string|max:255',
                        'ip_id' => 'required|string|max:255',
                    ]);
                    if ($validator->fails()) {
                        return back()->with([
                            'error' => implode(",", $validator->errors()->all())
                        ])->withInput();
                    }
                    $merchantIp = MerchantIp::find($request->get('ip_id'));
                    $merchantIp->merchant_id = Auth::guard('merchant')->user()->id;
                    $merchantIp->ip_address = $request->get('ip_address');
                    $merchantIp->is_active = 0;
                    $merchantIp->save();
                    session()->flash('success', "Your IP details updated successfully");
                } elseif ($request->get('action') == "delete_ip") {
                    $result = MerchantIp::find($request->get('ip_id'))->delete();
                    session()->flash('success', "Your IP details deleted successfully");
                }
            } catch (\Exception $e) {
                session()->flash('error', $e->getMessage());
            }
            return redirect()->to('merchant/ip_request');
        }
        if ($request->get('action') == "edit_form") {
            $ip_details = MerchantIp::find($request->get('ip_id'));
            $render_html = '<form id="IPForm" enctype="multipart/form-data" action="' . url('merchant/ip_request') . '" method="POST">
                <div class="row">
                    ' . csrf_field() . '
                    <input type="hidden" name="action" value="update"/>
                    <input type="hidden" name="ip_id" value="' . $ip_details->id . '" />
                    <div class="mb-3 col-12">
                        <label for="ip_address" class="form-label">IP Address</label>
                        <input type="text" id="ip_address" name="ip_address" class="form-control" value="' . $ip_details->ip_address . '" placeholder="IP Address">
                    </div>
                    <div class="mb-3 col-12">
                        <button type="submit" class="btn btn-primary me-3 ladda-button" data-style="expand-right">Save IP Address</button>
                        <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                    </div>
                </div>
            </form>';
            return $render_html;
        }
        $merchant_ips = MerchantIp::where('merchant_id', Auth::guard('merchant')->user()->id)->get();
        return view('merchant.ip_request_form', compact('merchant_ips'));
    }
    public function topup_request_list(Request $request)
    {
        $merchants = MerchantModel::where('status', 1)->get();
        if ($request->has('search_key')) {
            $searchTerm = $request->get('search_key');
            $topupRequests = Topup::with('Merchant')->where(function ($query) use ($searchTerm) {
                $query->where('bank', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('payment_mode', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('bank_account', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('amount', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('utr', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('status', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('created_at', 'LIKE', "%{$searchTerm}%");
            })
                ->orWhereHas('Merchant', function ($query) use ($searchTerm) {
                    $query->where('name', 'LIKE', "%{$searchTerm}%");
                })
                ->orderBy('id', 'DESC')
                ->paginate(10);
        } else {
            $topupRequests = Topup::with('Merchant')
                ->orderBy('id', 'DESC')
                ->paginate(10);
        }
        $banks = Bank::where('status', 1)->get();
        $payment_modes = $this->payment_modes;
        return view('backend.merchant.topup_request_list', compact('topupRequests', 'merchants', 'banks', 'payment_modes'));
    }
    public function topup_request_add(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'merchant_id' => 'required|string|max:255',
            'bank' => 'required|string|max:255',
            'bank_account' => 'required|string|max:255',
            'ifsc' => 'required|string|regex:/^[A-Za-z]{4}[a-zA-Z0-9]{7}$/',
            'payment_mode' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'utr' => 'required|string|max:255|unique:topup_request', // Ensure unique UTR
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(",", $validator->errors()->all())
            ])->withInput();
        }
        try {
            // $filePath = $request->file('file_upload')->store('merchant/topup_request', 'public');
            $filePath = null;
            $topup = new Topup();
            $topup->merchant_id = $request->get('merchant_id');
            $topup->bank = $request->get('bank');
            $topup->payment_mode = $request->get('payment_mode');
            $topup->bank_account = $request->get('bank_account');
            $topup->ifsc = $request->get('ifsc');
            $topup->amount = $request->get('amount');
            $topup->utr = $request->get('utr');
            $topup->file_upload = $filePath;
            $topup->added_by = Auth::user()->id;
            $topup->save();
            return back()->with('success', "Topup request added successfully");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    public function topup_request_edit(Request $request, $request_id)
    {
        $topup = new Topup();
        if ($request->method() == "GET") {
            $topup_data = Topup::find($request_id);
            $merchants = MerchantModel::where('status', 1)->get();
            $banks = Bank::get();
            $payment_modes = $this->payment_modes;
            try {
                if (!$topup_data) {
                    throw new Exception("User Details not found");
                }
                $render_html = '<form action="' . url('backend/merchants/topup_request_edit/' . $request_id) . '" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="addNewUserForm" novalidate="validate" method="post" enctype="multipart/form-data">
                    ' . csrf_field() . '
                    <div class="mb-3">
                        <select name="merchant_id" class="form-select" required>
                            <option value="">Select Merchant</option>';
                foreach ($merchants as $merchant) {
                    $render_html .= '<option value="' . $merchant->id . '" ' . ($topup_data->merchant_id == $merchant->id ? "selected" : "") . '>' . $merchant->name . '</option>';
                }
                $render_html .= '</select>
                    </div>
                    <div class="mb-3">
                        <label for="bank" class="form-label" onchange="fillBankDetails(this)">Bank Account</label>
                        <select class="form-select" name="bank">
                            <option value="" data-account_no="" data-ifsc="">Select Bank</option>';
                foreach ($banks as $bank) {
                    $render_html .= '<option value="' . $bank->name . '" ' . ($topup_data->bank == $bank->name ? "selected" : "") . ' data-account_no="'.$bank->account_no.'" data-ifsc="'.$bank->IFSC.'">' . $bank->name . '</option>';
                }
                $render_html .= '</select>
                    </div>
                    <div class="mb-3">
                        <label for="bank_account" class="form-label">Bank Account</label>
                        <input type="text" name="bank_account" id="bank_account" class="form-control" value="' . $topup_data->bank_account . '" required>
                    </div>
                    <div class="mb-3">
                        <label for="ifsc" class="form-label">IFSC</label>
                        <input type="text" name="ifsc" id="ifsc" class="form-control" value="'.$topup_data->ifsc.'" required readonly placeholder="IFSC">
                    </div>
                    <div class="mb-3">
                        <label for="payment_mode" class="form-label">Payment Mode</label>
                        <select class="form-select" name="payment_mode">
                            <option value="">Select Payment Mode</option>';
                foreach ($payment_modes as $payment_mode) {
                    $render_html .= '<option value="' . $payment_mode . '" ' . ($topup_data->payment_mode == $payment_mode ? "selected" : "") . '>' . $payment_mode . '</option>';
                }
                $render_html .= '</select>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="number" name="amount" id="amount" class="form-control" value="' . $topup_data->amount . '" required>
                    </div>

                    <div class="mb-3">
                        <label for="utr" class="form-label">UTR</label>
                        <input type="text" name="utr" id="utr" class="form-control" value="' . $topup_data->utr . '" required>
                    </div>';
                    // <div class="mb-3">
                    //     <label for="file_upload" class="form-label">Upload File</label>
                    //     <input type="file" name="file_upload" id="file_upload" class="form-control">
                    // </div>';
                // if ($topup_data->file_upload) {
                //     $render_html .= '<div class="mb-3">';
                //     if (strpos($request->file_upload, '.pdf') !== false) {
                //         $render_html .= '<embed class="mx-0 filePreview2" src="' . Storage::url($topup_data->file_upload) . '" type="application/pdf" style="width: 100px; height: 100px;object-fit: contain;" >';
                //     } else {
                //         $render_html .= '<img class="mx-0 filePreview2" src="' . Storage::url($topup_data->file_upload) . '" >';
                //     }
                //     $render_html .= '<span class="btn btn-link" onclick="openFileViewer(\'' . Storage::url($topup_data->file_upload) . '\')"><i class="bx bx-expand-alt"></i></span>';
                //     $render_html .= '<a class="btn btn-link" href="' . Storage::url($topup_data->file_upload) . '" download="{{ $request->file_upload }}" ><i class="bx bx-download"></i></a>';
                //     $render_html .= '</div>';
                // }
                $render_html .= '<button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                    <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                </form>';
            } catch (Exception $e) {
                $render_html  = $e->getMessage();
            }
            return $render_html;
        }
        $validator = Validator::make($request->all(), [
            'merchant_id' => 'required|string|max:255',
            'bank' => 'required|string|max:255',
            'payment_mode' => 'required|string|max:255',
            'bank_account' => 'required|string|max:255',
            'ifsc' => 'required|string|regex:/^[A-Za-z]{4}[a-zA-Z0-9]{7}$/',
            'amount' => 'required|numeric|min:0',
            'utr' => [
                'required',
                'string',
                'max:255',
                Rule::unique('topup_request')->ignore($request_id), // Exclude the current record
            ]
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(",", $validator->errors()->all())
            ])->withInput();
        }
        try {
            $topup = Topup::find($request_id);
            $topup->merchant_id = $request->get('merchant_id');
            $topup->bank = $request->get('bank');
            $topup->payment_mode = $request->get('payment_mode');
            $topup->bank_account = $request->get('bank_account');
            $topup->ifsc = $request->get('ifsc');
            $topup->amount = $request->get('amount');
            $topup->utr = $request->get('utr');
            if ($request->file('file_upload')) {
                $topup->file_upload = $request->file('file_upload')->store('merchant/topup_request', 'public');
            }
            $topup->updated_by = Auth::user()->id;
            $topup->save();
            return back()->with('success', "Topup request Updated successfully");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    // public function topup_request_approve(Request $request, $request_id)
    // {
    //     try {
    //         DB::beginTransaction();
    //         $topup_data = Topup::where('utr', $request_id)->first();
    //         // MerchantModel::Wallet($topup_data->merchant_id)->debit($topup_data->amount, 'Topup');
    //         // add to wallet
    //         MerchantModel::Wallet($topup_data->merchant_id)->add($topup_data->amount);

    //         $topup_data->approved_by = Auth::user()->id;
    //         $topup_data->status = 1;
    //         $topup_data->approved_at = Carbon::now();
    //         $status = $topup_data->save();
    //         $ledger_data = [
    //             'merchant_id' => $topup_data->merchant_id,
    //             'amount' => $topup_data->amount,
    //             'purpose' => 'Topup',
    //             'ref_id' => $request_id,
    //             'ref_type' => 'TOPUP'
    //         ];
    //         LedgerJob::dispatch('DEBIT', $ledger_data);
    //         DB::commit();
    //         if($status) {
    //             $event_data = new stdClass();
    //             $event_data->id = $topup_data->id;
    //             $event_data->title = "Topup Approved";
    //             $event_data->user_id = $topup_data->merchant_id;
    //             $event_data->amount = $topup_data->amount;
    //             $event_data->reference = $topup_data->utr;
    //             event(new NotificationsToMerchant($event_data));
    //         }
    //         return back()->with('success', "Topup request approved successfully");
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return back()->with('error', $e->getMessage());
    //     }
    // }
    public function topup_request_approve(Request $request, $request_id)
{
    try {
        DB::beginTransaction();
        
        $topup_data = Topup::findOrFail($request_id);
        
        // Check if this UTR has already been rejected in any request
        $existingRejection = Topup::where('utr', $topup_data->utr)
                                ->where('status',2) // 0 = rejected status
                                ->exists();
                                
        if ($existingRejection) {
            throw new \Exception('This UTR has already been rejected in another request and cannot be approved');
        }
        
        // Check if this UTR has already been approved in another request
        $existingApproval = Topup::where('utr', $topup_data->utr)
                                ->where('status', 1) // 1 = approved status
                                ->where('id', '!=', $request_id)
                                ->exists();
                                
        if ($existingApproval) {
            throw new \Exception('This UTR has already been approved in another request');
        }
        
        // Check if this request is already approved
        if ($topup_data->status == 1) {
            throw new \Exception('This request has already been approved');
        }
        
        // Check if this request is already rejected
        if ($topup_data->status == 2) {
            throw new \Exception('This request has already been rejected');
        }

        // Add to wallet
        MerchantModel::Wallet($topup_data->merchant_id)->add($topup_data->amount);

        $topup_data->approved_by = Auth::id();
        $topup_data->status = 1;
        $topup_data->approved_at = now();
        $status = $topup_data->save();
        
        $ledger_data = [
            'merchant_id' => $topup_data->merchant_id,
            'amount' => $topup_data->amount,
            'purpose' => 'Topup',
            'ref_id' => $request_id,
            'ref_type' => 'TOPUP'
        ];
        LedgerJob::dispatch('DEBIT', $ledger_data);
        
        DB::commit();
        
        if ($status) {
            $event_data = new stdClass();
            $event_data->id = $topup_data->id;
            $event_data->title = "Topup Approved";
            $event_data->user_id = $topup_data->merchant_id;
            $event_data->amount = $topup_data->amount;
            $event_data->reference = $topup_data->utr;
            event(new NotificationsToMerchant($event_data));
        }
        
        return back()->with('success', "Topup request approved successfully");
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
}
    
    // public function topup_request_reject(Request $request, $request_id)
    // {
    //     try {
    //         $topup_data = Topup::find($request_id);
    //         $topup_data->updated_by = Auth::user()->id;
    //         $topup_data->status = 2;
    //         $status = $topup_data->save();
    //         if($status) {
    //             $event_data = new stdClass();
    //             $event_data->id = $topup_data->id;
    //             $event_data->title = "Topup Rejected";
    //             $event_data->user_id = $topup_data->merchant_id;
    //             $event_data->amount = $topup_data->amount;
    //             $event_data->reference = $topup_data->utr;
    //             event(new NotificationsToMerchant($event_data));
    //         }
    //         return back()->with('success', "Topup request rejected successfully");
    //     } catch (\Exception $e) {
    //         return back()->with('error', $e->getMessage());
    //     }
    // }


    public function topup_request_reject(Request $request, $request_id)
    {
        try {
            DB::beginTransaction();
            
            $topup_data = Topup::findOrFail($request_id);
            
            // Check if this UTR has already been approved in any request
            $existingApproval = Topup::where('utr', $topup_data->utr)
                                    ->where('status', 1) // 1 = approved status
                                    ->exists();
                                    
            if ($existingApproval) {
                throw new \Exception('This UTR has already been approved in another request and cannot be rejected');
            }
            
            // Check if this UTR has already been rejected in another request
            $existingRejection = Topup::where('utr', $topup_data->utr)
                                    ->where('status', 2) // 0 = rejected status
                                    ->where('id', '!=', $request_id)
                                    ->exists();
                                    
            if ($existingRejection) {
                throw new \Exception('This UTR has already been rejected in another request');
            }
            
            // Check if this request is already rejected
            if ($topup_data->status == 2) {
                throw new \Exception('This request has already been rejected');
            }
            
            // Check if this request is already approved
            if ($topup_data->status == 1) {
                throw new \Exception('This request has already been approved');
            }
    
            $topup_data->updated_by = Auth::id();
            $topup_data->status = 2; // 0 = rejected status
            $status = $topup_data->save();
            
            if ($status) {
                $event_data = new stdClass();
                $event_data->id = $topup_data->id;
                $event_data->title = "Topup Rejected";
                $event_data->user_id = $topup_data->merchant_id;
                $event_data->amount = $topup_data->amount;
                $event_data->reference = $topup_data->utr;
                event(new NotificationsToMerchant($event_data));
            }
            
            DB::commit();
            return back()->with('success', "Topup request rejected successfully");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
    public function view_merchant(Request $request, $id)
    {
        try {
            $merchant_id = EncryptionHelper::decrypt($id);
            $tab = $request->get('tab') ? $request->get('tab') : (Session()->get('tab') ? Session()->get('tab') : 'tab1');
            $merchant = MerchantModel::with('merchantPayinGateways')->find($merchant_id);
            $business = MerchantBusinessDetail::where('merchant_id', $merchant_id)->first();
            $company_types = CompanyType::get();
            $states = State::orderBy('name', 'ASC')->get();
            $districts = array();
            if ($business) {
                $districts = District::where('state_code', $business->state)->orderBy('name', 'ASC')->get();
            }
            $banks = MerchantBankDetail::where('merchant_id', $merchant_id)->get();
            $document_types = Document::where('status', 1)->get();
            $documents = MerchantDocument::where('merchant_id', $merchant_id)->with('DocumentType')->get();
            $ips = MerchantIp::where('merchant_id', $merchant_id)->get();
            $api_credentials = MerchantApiKey::where('merchant_id', $merchant_id)->first();
            $merchant_packages = MerchantPackage::with('Gateway')->where('merchant_id', $merchant_id)->get();
            $webhooks = MerchantPayinWebhook::where('merchant_id', $merchant_id)->get();
            $merchant_referral = Referral::where('status', 1)->get();
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
        
        return view('backend.merchant.view', compact('tab', 'merchant', 'merchant_referral', 'company_types', 'states', 'districts', 'business', 'banks', 'document_types', 'documents', 'ips', 'api_credentials', 'merchant_packages', 'webhooks'));
    }

    public function change_state($id, $state)
    {
        try {
            $id = EncryptionHelper::decrypt($id);
            $merchant = MerchantModel::find($id);
            $merchant->status = $state;
            $merchant->save();
            return [
                'status' => 'success',
                'message' => "Merchant status changed to " . ($state == 1 ? 'active' : 'inactive') . " successfully"
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    public function change_wallet_status($id, $status)
    {
        try {
            $id = EncryptionHelper::decrypt($id);
            $merchant = MerchantModel::find($id);
            $merchant->wallet_is_active = $status;
            
            // Set appropriate timestamp based on status change
            if ($status == 1) {
                $merchant->wallet_activated_at = now();
                $merchant->wallet_deactivated_at = null;
            } else {
                $merchant->wallet_deactivated_at = now();
                $merchant->wallet_activated_at = null;
            }
            
            $merchant->save();
            return [
                'status' => 'success',
                'message' => "Merchant wallet status changed to " . ($status == 1 ? 'enabled' : 'disabled') . " successfully"
            ];
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    public function profile(Request $request)
    {
        $tab =  session()->get('tab') ? session()->get('tab') : 'tab1';
        $merchant_details = Auth::guard('merchant')->user();
        $api_credentials = MerchantApiKey::where('merchant_id', $merchant_details->id)->first();
        $webhook = MerchantPayinWebhook::where('merchant_id', $merchant_details->id)->first();
        return view('merchant.profile', compact('tab', 'merchant_details', 'api_credentials', 'webhook'));
    }
    public function update_personal_info(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|integer|min_digits:10',
            'email' => 'required|email'
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(",", $validator->errors()->all())
            ])->withInput();
        }
        try {
            $merchant = MerchantModel::find(Auth::guard('merchant')->user()->id);
            $merchant->name = $request->get('name');
            $merchant->phone = $request->get('phone');
            $merchant->email = $request->get('email');
            $merchant->save();
            return redirect()->to('merchant/profile')->with('success', "Personal Infomation updated successfully")->with('tab', 'tab1');
        } catch (\Exception $e) {
            return redirect()->to('merchant/profile')->with('error', "Failed to update Personal Infomation")->with('tab', 'tab1');
        }
    }
    public function merchant_api_key_generate(Request $request)
    {
        try {
            if ($request->get('api_id')) {
                $merchantApiKey = MerchantApiKey::where('merchant_id', Auth::guard('merchant')->user()->id)->where('id', $request->get('api_id'))->first();
                $message = "API Credential regenerated successfully";
            } else {
                $merchantApiKey = new MerchantApiKey();
                $merchantApiKey->merchant_id = Auth::guard('merchant')->user()->id;
                $message = "API Credential generated successfully";
            }
            $merchantApiKey->api_key = Str::random(32); // Generates a 32-character random string
            $merchantApiKey->secret_key = Str::random(64); // Generates a 64-character random string
            $merchantApiKey->save();
            return redirect()->to('merchant/profile')->with('success', $message)->with('tab', 'tab2');
        } catch (\Exception $e) {
            return redirect()->to('merchant/profile')->with('error', $e->getMessage())->with('tab', 'tab2');
        }
    }
    public function password_reset(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8|confirmed', // Laravel automatically checks confirmPassword
            'confirmation' => 'required'
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(",", $validator->errors()->all())
            ])->withInput();
        }
        try {
            $merchant = MerchantModel::find(Auth::guard('merchant')->user()->id);
            $merchant->password =  Hash::make($request->get('password'));
            $merchant->save();
            return redirect()->to('merchant/profile')->with('success', "Password changed successfully successfully. Please use this password for next login")->with('tab', 'tab1');
        } catch (\Exception $e) {
            return redirect()->to('merchant/profile')->with('error', "Failed to change Password, Please try again or contact to admin")->with('tab', 'tab1');
        }
    }
    public function wallet_transactions(Request $request)
    {

        $merchant = Auth::guard('merchant')->user();
        $search_key = $request->get('search_key');
        $min = $request->get('amount_from');
        $max = $request->get('amount_to');
        $from = $request->get('date_from');
        $to = $request->get('date_to');
        $merchants_Trans = MerchantLedger::where('merchant_id', $merchant->id)
            ->when($search_key, function ($query, $search_key) {
                return  $query->where(function ($query) use ($search_key) {
                    return $query->orWhere('amount', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('credit', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('debit', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('total_amount', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('running_balance', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('created_at', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('purpose', 'LIKE', '%' . $search_key . '%');
                });
            })->when($min, function ($query, $min) {
                return $query->where('amount', '>=', $min);
            })
            ->when($max, function ($query, $max) {
                return $query->where('amount', '<=', $max);
            })
            ->when($from, function ($query, $from) {
                return $query->whereDate('created_at', '>=', $from);
            })
            ->when($to, function ($query, $to) {
                return $query->whereDate('created_at', '<=', $to);
            })
            ->paginate(10);
        return view('merchant/transaction/wallet', compact('merchants_Trans'));
    }
    public function webhook_config(Request $request)
    {
        $is_new = false;
        try {
            if ($request->get('webhook_id')) {
                $merchantPayoutWebhook = MerchantPayinWebhook::find($request->get('webhook_id'));
            } else {
                $merchantPayoutWebhook = new MerchantPayinWebhook();
                $merchantPayoutWebhook->merchant_id = Auth::guard('merchant')->user()->id;
                $is_new = true;
            }
            $merchantPayoutWebhook->webhook_url = $request->get('webhook_url'); // Generates a 32-character random string
            $merchantPayoutWebhook->secret_key =  $request->get('secret_key'); // Gene  rates a 64-character random string
            $merchantPayoutWebhook->website_url = $request->get('website_url');
            $merchantPayoutWebhook->status = 0;
            $status = $merchantPayoutWebhook->save();
            if($status && $is_new) {
                $event_data = new stdClass();
                $event_data->id = $merchantPayoutWebhook->id;
                $event_data->title = "Webhook Request";
                $event_data->user_id = $merchantPayoutWebhook->merchant_id;
                $event_data->reference = $merchantPayoutWebhook->webhook_url;
                $event_data->merchant_name = MerchantModel::find($merchantPayoutWebhook->merchant_id)->name;
                event(new NotificationsToAdmin($event_data));
            }
            return redirect()->to('merchant/profile')->with('success', 'Webhook request accepted.')->with('tab', 'tab3');
        } catch (\Exception $e) {
            return redirect()->to('merchant/profile')->with('error', $e->getMessage())->with('tab', 'tab3');
        }
    }
    public function webhook_delete(Request $request, $id)
    {
        try {
            $status = MerchantPayinWebhook::find($id)->delete();
            if ($status) {
                return redirect()->to('merchant/profile')->with('success', 'Webhook deleted successfully.')->with('tab', 'tab3');
            }
            return redirect()->to('merchant/profile')->with('error', 'Failed to delete Webhook.')->with('tab', 'tab3');
        } catch (\Exception $e) {
            return redirect()->to('merchant/profile')->with('error', $e->getMessage())->with('tab', 'tab3');
        }
    }
    public function passbook(Request $request)
    {
        $merchant = EncryptionHelper::decrypt($request->get('merchant'));
        $min = $request->get('amount_from');
        $max = $request->get('amount_to');
        $from = $request->get('date_from');
        $to = $request->get('date_to');
        $trans = MerchantLedger::where('merchant_id', $merchant)
            ->when($min, function ($query, $min) {
                return $query->where('amount', '>=', $min);
            })
            ->when($max, function ($query, $max) {
                return $query->where('amount', '<=', $max);
            })
            ->when($from, function ($query, $from) {
                return $query->whereDate('created_at', '>=', $from);
            })
            ->when($to, function ($query, $to) {
                return $query->whereDate('created_at', '<=', $to);
            })
            ->paginate(10);
        $merchants = MerchantModel::where('status', 1)->get();  
        return view('backend/merchant/passbook', compact('merchants', 'trans'));
    }
    public function reverse_wallet(Request $request) {
        $walletReverseLists = ReverseWallets::orderBy('created_at', 'DESC')->paginate(10);
        $merchants = MerchantModel::where('status', 1)->get();
        return view('backend/merchant/reverseWallet', compact('walletReverseLists', 'merchants'));
    }
    public function reverse_wallet_store(Request $request) {
        $validator = Validator::make($request->all(), [
            'merchant_id' => 'required',
            'amount' => 'required|numeric',
            'remark' => 'required|string|max:255'
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(",", $validator->errors()->all())
            ])->withInput();
        }
        try {
            $reverseWallets = new ReverseWallets();
            $reverseWallets->merchant_id = $request->merchant_id;
            $reverseWallets->amount = $request->amount;
            $reverseWallets->remark = $request->remark;
            // $reverseWallets->status = 1;
            $status = $reverseWallets->save();
            if($status) {
                return back()->with([
                    'success' => "Your wallet reverse request accepted"
                ]);
            } else {
                throw new Exception("Failed to proccess wallet reverse request");
            }
        } catch(Exception $e) {
            return back()->with([
                'error' => $e->getMessage()
            ])->withInput();
        }
    }
    public function reverse_wallet_approve(Request $request, $id) { 
        try {
            $reverseWallets = ReverseWallets::findOrFail($id);
            $reverseWallets->status = 1;
            $status = $reverseWallets->save();
            if($status) {
                MerchantModel::Wallet($reverseWallets->merchant_id)->deduct($reverseWallets->amount);
                $ledger_data = [
                    'merchant_id' => $reverseWallets->merchant_id,
                    'amount' => $reverseWallets->amount,
                    'purpose' => 'Reversed Wallet',
                    'ref_id' => $reverseWallets->id,
                    'ref_type' => 'REVERSED_WALLET'
                ];
                LedgerJob::dispatch('CREDIT', $ledger_data);

                $event_data = new stdClass();
                $event_data->id = $reverseWallets->id;
                $event_data->title = "Reversed Wallet";
                $event_data->user_id = $reverseWallets->merchant_id;
                $event_data->amount = $reverseWallets->amount;
                event(new NotificationsToMerchant($event_data));

                return back()->with([
                    'success' => "Your wallet reverse request approved"
                ]);
            } else {
                throw new Exception("Failed to proccess wallet reverse request");
            }
        } catch(Exception $e) {
            return back()->with([
                'error' => $e->getMessage()
            ])->withInput();
        }
    }
    public function reverse_wallet_cancel(Request $request, $id) { 
        try {
            $reverseWallets = ReverseWallets::findOrFail($id);
            $reverseWallets->status = 2;
            $status = $reverseWallets->save();
            if($status) {
                return back()->with([
                    'success' => "Your wallet reverse request cancel"
                ]);
            } else {
                throw new Exception("Failed to proccess wallet reverse request");
            }
        } catch(Exception $e) {
            return back()->with([
                'error' => $e->getMessage()
            ])->withInput();
        }
    }
}
