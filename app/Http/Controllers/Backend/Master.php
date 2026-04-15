<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CompanyType;
use App\Models\Bank;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Package;
use App\Models\Document;
use App\Models\PayoutPartners;
use SoftDeletes;
use Illuminate\Support\Facades\Validator;
use Exception;

class Master extends Controller
{
    public function package(Request $request) {
        if($request->has('search_key')) {
            $packages = Package::with('gateway')->orWhere('package_name', 'LIKE', '%'.$request->get('search_key').'%')
                ->orWhere('payment_mode', 'LIKE', '%'.$request->get('search_key').'%')
                ->paginate(10);
        } else {
            $packages = Package::with('gateway')->paginate(10);
        }
        return view('backend.master.packages.list', compact('packages'));
    }
    public function add_package(Request $request) {
        $validator = Validator::make($request->all(), [
            'package_name' => 'required|string|max:255',
            'minimum_amount' => 'required|numeric',
            'maximum_amount' => 'required|numeric',
            'bank_base_rate' => 'required|numeric',
            'company_base_rate' => 'required|numeric',
            'client_base_rate' => 'required|numeric',
            'payment_mode' => 'required|in:flat,percent',
            'for_gateway' => 'required|exists:payin_gateways,id',
        ]);

        if ($validator->fails()) {
            return back()->with([
                'error' => implode(", ", $validator->errors()->all()),
            ])->withInput();
        }

        try {
            $newPackage = new Package();
            $newPackage->package_name = $request->get('package_name');
            $newPackage->minimum_amount = $request->get('minimum_amount');
            $newPackage->maximum_amount = $request->get('maximum_amount');
            $newPackage->bank_base_rate = $request->get('bank_base_rate');
            $newPackage->company_base_rate = $request->get('company_base_rate');
            $newPackage->client_base_rate = $request->get('client_base_rate');
            $newPackage->payment_mode = $request->get('payment_mode');
            $newPackage->for_gateway = $request->get('for_gateway');
            $newPackage->save();
            return back()->with('success', "Package saved successfully");
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        } 
    }
    public function edit_package(Request $request) {
        $validator = Validator::make($request->all(), [
            'package_name' => 'required|string|max:255',
            'minimum_amount' => 'required|numeric',
            'maximum_amount' => 'required|numeric',
            'bank_base_rate' => 'required|numeric',
            'company_base_rate' => 'required|numeric',
            'client_base_rate' => 'required|numeric',
            'payment_mode' => 'required|in:flat,percent',
            'for_gateway' => 'required|exists:payin_gateways,id',
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(", ", $validator->errors()->all()),
            ])->withInput();
        }
        try {
            $package = Package::find($request->get('package_id'));
            $package->package_name = $request->get('package_name');
            $package->minimum_amount = $request->get('minimum_amount');
            $package->maximum_amount = $request->get('maximum_amount');
            $package->bank_base_rate = $request->get('bank_base_rate');
            $package->company_base_rate = $request->get('company_base_rate');
            $package->client_base_rate = $request->get('client_base_rate');
            $package->payment_mode = $request->get('payment_mode');
            $package->for_gateway = $request->get('for_gateway');
            $package->save();
            return back()->with('success', "Package Updated successfully");
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    public function getEditPackageForm(Request $request, $package_id) {
        $package_data = Package::find($package_id);
        try{
            if(!$package_data) {
                throw new Exception("Merchant Details not found");
            }
            $gateways = \App\Models\PayinGateway::where('is_active', true)->get();
            $gateway_options = '';
            foreach($gateways as $gateway) {
                $selected = ($package_data->for_gateway == $gateway->id) ? 'selected' : '';
                $gateway_options .= '<option value="'.$gateway->id.'" '.$selected.'>'.$gateway->name.' ('.$gateway->code.')</option>';
            }
            
            $render_html = '<form action="'.url('backend/master/package/edit').'" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="editPackageForm" novalidate="validate" method="post">
                '.csrf_field().'
                <input type="hidden" name="package_id" value="'.$package_id.'" />
                <div class="mb-3">
                    <label for="for_gateway" class="form-label">Gateway <span class="text-danger">*</span></label>
                    <select name="for_gateway" id="for_gateway" class="form-select" required>
                        <option value="">Select Gateway</option>
                        '.$gateway_options.'
                    </select>
                </div>
                <div class="mb-3">
                    <label for="package_name" class="form-label">Package Name</label>
                    <input type="text" name="package_name" id="package_name" class="form-control" value="'.$package_data->package_name.'"  placeholder="Package Name" required>
                </div>
                <div class="mb-3">
                    <label for="minimum_amount" class="form-label">Minimum Amount</label>
                    <input type="number" step="0.01" name="minimum_amount" id="minimum_amount" class="form-control" value="'.$package_data->minimum_amount.'"  placeholder="Minimum Amount" required>
                </div>
                <div class="mb-3">
                    <label for="maximum_amount" class="form-label">Maximum Amount</label>
                    <input type="number" step="0.01" name="maximum_amount" id="maximum_amount" class="form-control" value="'.$package_data->maximum_amount.'"  placeholder="Maximum Amount" required>
                </div>
                <div class="mb-3">
                    <label for="bank_base_rate" class="form-label">Bank Base Rate</label>
                    <input type="number" step="0.01" name="bank_base_rate" id="bank_base_rate" class="form-control" value="'.$package_data->bank_base_rate.'"  placeholder="Bank Base Rate" required>
                </div>
                <div class="mb-3">
                    <label for="company_base_rate" class="form-label">Company Base Rate</label>
                    <input type="number" step="0.01" name="company_base_rate" id="company_base_rate" class="form-control" value="'.$package_data->company_base_rate.'" placeholder="Company Base Rate" required>
                </div>
                <div class="mb-3">
                    <label for="client_base_rate" class="form-label">Client Base Rate</label>
                    <input type="number" step="0.01" name="client_base_rate" id="client_base_rate" class="form-control" value="'.$package_data->client_base_rate.'"  placeholder="Client Base Rate" required>
                </div>
                <div class="mb-3">
                    <label for="payment_mode" class="form-label">Payment Mode</label>
                    <select name="payment_mode" id="payment_mode" class="form-select" required>
                        <option value="flat" '.(($package_data->payment_mode == 'flat') ? 'selected' : '' ).'>Flat</option>
                        <option value="percent" '.(($package_data->payment_mode == 'percent') ? 'selected' : '' ).'>Percent</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>';
        } catch(Exception $e) {
            $render_html  = $e->getMessage();
        }
        return $render_html;
    }
    public function documents(Request $request) {
        if($request->has('search_key')) {
            $documents = Document::orWhere('document_name', 'LIKE', '%'.$request->get('search_key').'%')
                ->paginate(10);
        } else {
            $documents = Document::paginate(10);
        }
        return view('backend.master.documents.list', compact('documents'));
    }
    public function add_document(Request $request) {
        $validator = Validator::make($request->all(), [
            'document_name' => 'required|string|max:255',
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(", ", $validator->errors()->all()),
            ])->withInput();
        }
        try {
            $document = new Document();
            $document->document_name = $request->get('document_name');
            $document->status = $request->get('status');
            $document->save();
            return back()->with('success', "Document saved successfully");
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        } 
    }
    public function edit_document(Request $request) {
        $validator = Validator::make($request->all(), [
            'document_name' => 'required|string|max:255',
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(", ", $validator->errors()->all()),
            ])->withInput();
        }
        try {
            $document = Document::find($request->get('document_id'));
            $document->document_name = $request->get('document_name');
            $document->status = $request->get('status');
            $document->save();
            return back()->with('success', "Document Updated successfully");
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    public function getEditDocumentForm(Request $request, $document_id) {
        $document_data = Document::find($document_id);
        try{
            if(!$document_data) {
                throw new Exception("Document Details not found");
            }
            $render_html = '<form action="'.url('backend/master/document/edit').'" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="editDocumentForm" novalidate="validate" method="post">
                '.csrf_field().'
                <input type="hidden" name="document_id" value="'.$document_id.'" />
                <div class="mb-3">
                    <label for="document_name" class="form-label">Document Name</label>
                    <input type="text" name="document_name" id="document_name" class="form-control" value="'.$document_data->document_name.'"  placeholder="Document Name" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="1" '.(($document_data->status == '1') ? 'selected' : '' ).'>Active</option>
                        <option value="0" '.(($document_data->status == '0') ? 'selected' : '' ).'>In-Active</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>';
        } catch(Exception $e) {
            $render_html  = $e->getMessage();
        }
        return $render_html;
    }
    public function company_types(Request $request) {
        if($request->has('search_key')) {
            $company_types = CompanyType::orWhere('company_type', 'LIKE', '%'.$request->get('search_key').'%')
                ->paginate(10);
        } else {
            $company_types = CompanyType::paginate(10);
        }
        return view('backend.master.company.type_list', compact('company_types'));
    }
    public function add_company_type(Request $request) {
        $validator = Validator::make($request->all(), [
            'company_type' => 'required|string|max:255',
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(", ", $validator->errors()->all()),
            ])->withInput();
        }
        try {
            $company_type = new CompanyType();
            $company_type->company_type = $request->get('company_type');
            $company_type->status = $request->get('status');
            $company_type->save();
            return back()->with('success', "Compnay Type saved successfully");
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        } 
    }
    public function edit_company_type(Request $request) {
        $validator = Validator::make($request->all(), [
            'company_type' => 'required|string|max:255',
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(", ", $validator->errors()->all()),
            ])->withInput();
        }
        try {
            $company_type = CompanyType::find($request->get('company_type_id'));
            $company_type->company_type = $request->get('company_type');
            $company_type->status = $request->get('status');
            $company_type->save();
            return back()->with('success', "Comapny Type Updated successfully");
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    public function getEditCompanyTypeForm(Request $request, $company_type_id) {
        $company_data = CompanyType::find($company_type_id);
        try{
            if(!$company_data) {
                throw new Exception("Company Type Details not found");
            }
            $render_html = '<form action="'.url('backend/master/company_type/edit').'" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" novalidate="validate" method="post">
                '.csrf_field().'
                <input type="hidden" name="company_type_id" value="'.$company_type_id.'" />
                <div class="mb-3">
                    <label for="company_type" class="form-label">Comapny Type</label>
                    <input type="text" name="company_type" id="company_type" class="form-control" value="'.$company_data->company_type.'"  placeholder="Company Type" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="1" '.(($company_data->status == '1') ? 'selected' : '' ).'>Active</option>
                        <option value="0" '.(($company_data->status == '0') ? 'selected' : '' ).'>In-Active</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>';
        } catch(Exception $e) {
            $render_html  = $e->getMessage();
        }
        return $render_html;
    }
    public function Banks(Request $request) {
        if($request->has('search_key')) {
            $banks = Bank::orWhere('name', 'LIKE', '%'.$request->get('search_key').'%')
                ->paginate(10);
        } else {
            $banks = Bank::paginate(10);
        }
        return view('backend.master.bank.list', compact('banks'));
    }
    public function add_bank(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'holder_name' => 'required|string|max:100',
            'account_no' => 'required|string|max:35',
            'ifsc' => 'required|string|max:15',
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(", ", $validator->errors()->all()),
            ])->withInput();
        }
        try {
            $bank = new Bank();
            $bank->name = $request->get('name');
            $bank->holder_name = $request->get('holder_name');
            $bank->account_no = $request->get('account_no');
            $bank->IFSC = $request->get('ifsc');
            $bank->status = $request->get('status');
            $bank->save();
            return back()->with('success', "Bank saved successfully");
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        } 
    }
    public function edit_bank(Request $request) {
        $validator = Validator::make($request->all(), [
            'bank_id' => 'required',
            'name' => 'required|string|max:100',
            'holder_name' => 'required|string|max:100',
            'account_no' => 'required|string|max:35',
            'ifsc' => 'required|string|max:15',
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(", ", $validator->errors()->all()),
            ])->withInput();
        }
        try {
            $bank = Bank::find($request->get('bank_id'));
            $bank->name = $request->get('name');
            $bank->holder_name = $request->get('holder_name');
            $bank->account_no = $request->get('account_no');
            $bank->IFSC = $request->get('ifsc');
            $bank->status = $request->get('status');
            $bank->save();
            return back()->with('success', "Bank Updated successfully");
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
    public function getEditBankForm(Request $request, $bank_id) {
        $bank_data = Bank::find($bank_id);
        try{
            if(!$bank_data) {
                throw new Exception("Bank Details not found");
            }
            $render_html = '<form action="'.url('backend/master/bank/edit').'" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" novalidate="validate" method="post">
                '.csrf_field().'
                <input type="hidden" name="bank_id" value="'.$bank_id.'" />
                <div class="mb-3">
                    <label for="name" class="form-label">Bank Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="'.$bank_data->name.'"  placeholder="Bank Name" required>
                </div>
                <div class="mb-3">
                    <label for="holder_name" class="form-label">Holder Name</label>
                    <input type="text" name="holder_name" id="holder_name" class="form-control" value="'.$bank_data->holder_name.'"  placeholder="Holder Name" required>
                </div>
                <div class="mb-3">
                    <label for="account_no" class="form-label">Account Number</label>
                    <input type="text" name="account_no" id="account_no" class="form-control" value="'.$bank_data->account_no.'"  placeholder="Account Number" required>
                </div>
                <div class="mb-3">
                    <label for="ifsc" class="form-label">IFSC</label>
                    <input type="text" class="form-control" id="ifsc" value="'.$bank_data->IFSC.'" name="ifsc" placeholder="IFSC">
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="1" '.(($bank_data->status == '1') ? 'selected' : '' ).'>Active</option>
                        <option value="0" '.(($bank_data->status == '0') ? 'selected' : '' ).'>In-Active</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>';
        } catch(Exception $e) {
            $render_html  = $e->getMessage();
        }
        return $render_html;
    }
    public function payout_partners(Request $request) {
        if($request->has('search_key')) {
            $payout_partners = PayoutPartners::orWhere('name', 'LIKE', '%'.$request->get('search_key').'%')
                ->paginate(10);
        } else {
            $payout_partners = PayoutPartners::paginate(10);
        }
        return view('backend.master.bank.payout_partner', compact('payout_partners'));
    }
    public function add_payout_partner(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:35',
            'code' => 'required|string|max:35',
            'status' => 'required',
        ]);
        if ($validator->fails()) {
            return back()->with([
                'error' => implode(", ", $validator->errors()->all()),
            ])->withInput();
        }
        try {
            $payout_partner = new PayoutPartners();
            $payout_partner->name = $request->get('name');
            $payout_partner->partner_code = $request->get('code');
            $payout_partner->status = $request->get('status');
            $payout_partner->save();
            return back()->with('success', "Payput Partner saved successfully");
        } catch(Exception $e) {
            return back()->with('error', $e->getMessage());
        } 
    }
    public function edit_payout_partner(Request $request, $id) {
        try {
            $payout_partner_data = PayoutPartners::find($id);
            if($request->method() == "GET") {
                if(!$payout_partner_data) {
                    throw new Exception("Bank Details not found");
                }
                $render_html = '<form action="'.url('backend/master/payout_partner/edit/'.$id).'" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" novalidate="validate" method="post">
                    '.csrf_field().'
                    <div class="mb-3">
                        <label for="name" class="form-label">Partner Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="'.$payout_partner_data->name.'"  placeholder="Partner Name" required>
                    </div>
                    <div class="mb-3">
                        <label for="code" class="form-label">Partner Code</label>
                        <input type="text" name="code" id="code" class="form-control" value="'.$payout_partner_data->partner_code.'"  placeholder="Partner Code" required>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="1" '.(($payout_partner_data->status == '1') ? 'selected' : '' ).'>Active</option>
                            <option value="0" '.(($payout_partner_data->status == '0') ? 'selected' : '' ).'>In-Active</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                    <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                </form>';
                return $render_html;
            }
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:35',
                'code' => 'required|string|max:35',
                'status' => 'required',
            ]);
            if ($validator->fails()) {
                return back()->with([
                    'error' => implode(", ", $validator->errors()->all()),
                ])->withInput();
            }
            $payout_partner = PayoutPartners::find($id);
            $payout_partner->name = $request->get('name');
            $payout_partner->partner_code = $request->get('code');
            $payout_partner->status = $request->get('status');
            $payout_partner->save();
            return back()->with('success', "Bank Updated successfully");
        } catch(Exception $e) {
            $render_html  = $e->getMessage();
        }
    }
}
