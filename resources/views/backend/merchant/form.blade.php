@extends('backend.layout.app')
@section('style_content')
    <style>
        #filePreview {
            margin-left: 10px;
            border-radius: 5px;
            object-fit: cover;
            width: 121px;
            min-height: 69px;
            height: 69px;
            border: 1px solid #ccc;
            padding: 5px;
        }
    </style>
@endSection()
@section('body_content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show autoCloseAlert" role="alert">
            <strong><i class="bx bx-pin"></i></strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong><i class="bx bx-pin"></i></strong> {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><i class="bx bx-pin"></i></strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <a href="{{ url('backend/merchants/lists') }}" class="btn btn-link mb-3 text-danger p-0 pr-2"><i
            class="bx bx-arrow-back bx-sm me-1_5"></i> Back</a>
    <div class="nav-align-top">
        <ul class="nav nav-pills flex-column flex-md-row mb-6" role="tablist">
            <li class="nav-item"><a class="nav-link {{ $tab == 'tab1' ? 'active' : '' }}" data-bs-toggle="tab"
                    data-bs-target="#tab1" type="button" role="tab" aria-controls="Personal Information"
                    aria-selected="true"><i class="bx bx-user bx-sm me-1_5"></i> Personal Information</a></li>
            <li class="nav-item"><a class="nav-link {{ $tab == 'tab2' ? 'active' : '' }}" data-bs-toggle="tab"
                    data-bs-target="#tab2" type="button" role="tab" aria-controls="Business Information"
                    aria-selected="true"><i class="bx bx-briefcase-alt-2 bx-sm me-1_5"></i> Business Information</a></li>
            <li class="nav-item"><a class="nav-link {{ $tab == 'tab3' ? 'active' : '' }}" data-bs-toggle="tab"
                    data-bs-target="#tab3" type="button" role="tab" aria-controls="Bank Information"
                    aria-selected="true"><i class="bx bx-barcode bx-sm me-1_5"></i> Bank Information</a></li>
            <li class="nav-item"><a class="nav-link {{ $tab == 'tab4' ? 'active' : '' }}" data-bs-toggle="tab"
                    data-bs-target="#tab4" type="button" role="tab" aria-controls="Documents" aria-selected="true"><i
                        class="bx bx-folder bx-sm me-1_5"></i> Documents</a></li>
            <li class="nav-item"><a class="nav-link {{ $tab == 'tab5' ? 'active' : '' }}" data-bs-toggle="tab"
                    data-bs-target="#tab5" type="button" role="tab" aria-controls="IP Request" aria-selected="true"> IP
                    Request</a></li>
            <li class="nav-item"><a class="nav-link {{ $tab == 'tab6' ? 'active' : '' }}" data-bs-toggle="tab"
                    data-bs-target="#tab6" type="button" role="tab" aria-controls="API Key" aria-selected="true"> API
                    Key</a></li>
            <li class="nav-item"><a class="nav-link {{ $tab == 'tab8' ? 'active' : '' }}" data-bs-toggle="tab"
                    data-bs-target="#tab8" type="button" role="tab" aria-controls="Assign Payout" aria-selected="true">
                    Assign Pay-in Partner</a></li>
            <li class="nav-item"><a class="nav-link {{ $tab == 'tab7' ? 'active' : '' }}" data-bs-toggle="tab"
                    data-bs-target="#tab7" type="button" role="tab" aria-controls="Package" aria-selected="true">
                    Package</a></li>
        </ul>
    </div>
    <div class="tab-content p-0">
        <div class="tab-pane fade {{ $tab == 'tab1' ? 'show active' : '' }}" id="tab1" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 ">
                    <form id="merchant_form"
                        action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                        method="POST">
                        @csrf
                        <input type="hidden" name="business_id" value="" />
                        <input type="hidden" name="update" value="merchant" />
                        <input type="hidden" name="tab" value="tab1" />
                        <div class="mb-3 col-sm-12 col-md-7 col-lg-5">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" id="name" name="name" class="form-control"
                                value="{{ $merchant->name }}" required>
                        </div>
                        <div class="mb-3 col-sm-6 col-md-5 col-lg-3">
                            <label for="phone" class="form-label">Mobile</label>
                            <input type="tel" id="phone" name="phone" class="form-control"
                                value="{{ $merchant->phone }}" required>
                        </div>
                        <div class="mb-3 col-sm-6 col-md-6 col-lg-4">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ $merchant->email }}" required>
                        </div>
                        <div class="mt-6">
                            <button type="submit" class="btn btn-primary me-1 ladda-button"
                                data-style="expand-right">Update</button>
                            <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
            @if (\App\Models\User::hasAccess('Merchant Referral Assign'))
                <div class="card mt-4">
                    <div class="card-body col-md-12 p-4 tab-content">
                        <form id="merchant_referral_form"
                            action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                            method="POST">
                            @csrf
                            <input type="hidden" name="update" value="merchant_referral" />
                            <div class="mb-3 col-sm-6 col-md-6 col-lg-4">
                                <label for="referral" class="form-label">Referral</label>
                                <select id="referral" name="referral" class="form-select">
                                    <option value="">Select Referral</option>
                                    @foreach($merchant_referral as $referral)
                                        <option value="{{ $referral->id }}"
                                            {{ $merchant->referral_id == $referral->id ? 'selected' : '' }}>
                                            {{ $referral->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="btn btn-primary me-1 ladda-button"
                                    data-style="expand-right">{{ $merchant->referral_id ? 'Update' : 'Assign'}}</button>
                                <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
        <div class="tab-pane fade {{ $tab == 'tab2' ? 'show active' : '' }}" id="tab2" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 ">
                    <form id="business_form"
                        action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                        method="POST">
                        <div class="row">
                            @csrf
                            <input type="hidden" name="update" value="business" />
                            <input type="hidden" name="business_id" value="{{ $business ? $business->id : '' }}" />
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                                <label for="company_name" class="form-label">Company Name</label>
                                <input type="text" id="company_name" name="company_name" class="form-control"
                                    value="{{ $business ? $business->company_name : old('company_name') }}"
                                    placeholder="Company Name">
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                                <label for="company_type" class="form-label">Company Type</label>
                                <select name="company_type" class="form-select" required>
                                    <option value="">Select Company Type</option>
                                    @foreach ($company_types as $type)
                                        <option value="{{ $type->id }}"
                                            {{ $business ? ($business->company_type == $type->id ? 'selected' : '') : '' }}>
                                            {{ $type->company_type }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                                <label for="website" class="form-label">Website</label>
                                <input type="url" id="website" name="website" class="form-control"
                                    value="{{ $business ? $business->website : '' }}" placeholder="Website" required>
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                                <label for="nature_of_business" class="form-label">Nature of Business</label>
                                <input type="text" id="nature_of_business" name="nature_of_business"
                                    placeholder="Nature of Business" class="form-control"
                                    value="{{ $business ? $business->nature_of_business : old('nature_of_business') }}"
                                    required>
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                                <label for="office_address" class="form-label">Office Address</label>
                                <input type="text" id="office_address" name="office_address"
                                    placeholder="Office Address" class="form-control"
                                    value="{{ $business ? $business->office_address : old('office_address') }}" required>
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                                <label for="state" class="form-label">State</label>
                                <select id="state" name="state" class="form-select" required
                                    onchange="getDistricts(this.value, '#district')">
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->numeric_code }}"
                                            {{ $business ? ($business->state == $state->numeric_code ? 'selected' : '') : ($state->numeric_code == old('state') ? 'selected' : '') }}>
                                            {{ $state->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                                <label for="district" class="form-label">District</label>
                                <select id="district" name="district" class="form-select" required>
                                    <option value="">Select District</option>
                                </select>
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                                <label for="pincode" class="form-label">Pincode</label>
                                <input type="text" id="pincode" name="pincode" class="form-control"
                                    placeholder="Pincode" value="{{ $business ? $business->pincode : old('pincode') }}"
                                    required>
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                                <label for="gst" class="form-label">GST Number</label>
                                <input type="text" id="gst" name="gst" class="form-control"
                                    placeholder="GST Number" value="{{ $business ? $business->gst_number : old('gst') }}"
                                    required>
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                                <label for="pan" class="form-label">PAN Number</label>
                                <input type="text" id="pan" name="pan" class="form-control"
                                    placeholder="PAN Number"
                                    value="{{ $business ? $business->pan_number : old('pan') }}"required>
                            </div>
                            <div class="mt-6">
                                <button type="submit" class="btn btn-primary me-1 ladda-button"
                                    data-style="expand-right">Save changes</button>
                                <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="tab-pane fade {{ $tab == 'tab3' ? 'show active' : '' }}" id="tab3" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 ">
                    <form id="bankForm" enctype="multipart/form-data"
                        action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                        method="POST">
                        <div class="row">
                            @csrf
                            <input type="hidden" name="merchant_id"
                                value="{{ EncryptionHelper::encrypt($merchant->id) }}" />
                            <input type="hidden" name="update" value="bank" />
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                                <label for="bank_name" class="form-label">Bank Name</label>
                                <input type="text" id="bank_name" name="bank_name" class="form-control"
                                    value="{{ old('bank_name') }}" placeholder="Bank Name">
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                                <label for="account_no" class="form-label">Account Number</label>
                                <input type="text" id="account_no" name="account_no" class="form-control"
                                    value="{{ old('account_no') }}" placeholder="Account Number" required>
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                                <label for="beneficiary_name" class="form-label">Beneficiary Name</label>
                                <input type="text" id="beneficiary_name" name="beneficiary_name" class="form-control"
                                    value="{{ old('beneficiary_name') }}" placeholder="Beneficiary Name" required>
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                                <label for="ifsc_code" class="form-label">IFSC Code</label>
                                <input type="text" id="ifsc_code" name="ifsc_code" class="form-control"
                                    value="{{ old('ifsc_code') }}" placeholder="IFSC Code" required>
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-5">
                                <label for="bank_document" class="form-label">Bank Statement / Cancelled Cheque</label>
                                <input type="file" id="bank_document" name="bank_statement_or_cancelled_cheque"
                                    class="form-control" placeholder="Bank Statement / Cancelled Cheque"
                                    accept="image/*,application/pdf">
                            </div>
                            <div class="mb-3 col-sm-6">
                                <div id="previewContainer" class="mb-3">
                                    <label class="form-label">Bank Statement / Cancelled Cheque Preview:</label>
                                    <div id="bank_doc_preview" class="border p-3 rounded bg-light text-center"
                                        style="min-height: 150px;">
                                        <p class="text-muted">No file selected</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 col-12">
                                <button type="submit" class="btn btn-primary me-1 ladda-button"
                                    data-style="expand-right">Add Bank</button>
                                <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                            </div>
                        </div>
                    </form>
                    <hr class="my-4">
                    <div class="card-datatable table-responsive">
                        <table class="table table-bordered" id="bankTable">
                            <thead>
                                <tr>
                                    <th>Bank Name</th>
                                    <th>Account Number</th>
                                    <th>Beneficiary Name</th>
                                    <th>IFSC Code</th>
                                    <th>Bank Statement / Cancelled Cheque</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($banks as $bank)
                                    <tr data-document-type="{{ $bank->account_number }}">
                                        <td>{{ $bank->bank_name }}</td>
                                        <td>{{ $bank->account_number }}</td>
                                        <td>{{ $bank->beneficiary_name }}</td>
                                        <td>{{ $bank->ifsc_code }}</td>
                                        <td>
                                            @if (strpos($bank->bank_statement_or_cheque_path, '.pdf') !== false)
                                                <embed
                                                    src="{{ asset('storage/' . $bank->bank_statement_or_cheque_path) }}"
                                                    type="application/pdf"
                                                    style="width: 100px; height: 100px;object-fit: contain;">
                                            @else
                                                <img src="{{ asset('storage/' . $bank->bank_statement_or_cheque_path) }}"
                                                    class="img-fluid"
                                                    style="width: 100px; height: 100px;object-fit: contain;">
                                            @endif
                                            <button class="btn btn-link"
                                                onclick="openFileViewer('{{ asset('storage/' . $bank->bank_statement_or_cheque_path) }}')"><i
                                                    class="bx bx-expand-alt"></i></button>
                                            <a href="{{ asset('storage/' . $bank->bank_statement_or_cheque_path) }}"
                                                download="{{ $bank->account_number }}_{{ $bank->bank_statement_or_cheque_path }}"><i
                                                    class="bx bx-download"></i></a>
                                        </td>
                                        <td>
                                            <form
                                                action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                                                method="POST">
                                                @csrf
                                                <input type="hidden" name="bank_id" value="{{ $bank->id }}">
                                                <input type="hidden" name="update" value="delete_bank" />
                                                <button
                                                    class="btn btn-danger btn-sm delete-row delete_action_btn">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="no-data-found">
                                        <td colspan="99" class="text-danger">Bank not found</td>
                                    </tr>
                                @endforelse
                                <!-- Rows will be dynamically added here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade {{ $tab == 'tab4' ? 'show active' : '' }}" id="tab4" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 ">
                    <form id="documentForm" enctype="multipart/form-data"
                        action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                        method="POST">
                        <div class="row">
                            @csrf
                            <input type="hidden" name="update" value="documents" />
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                                <label for="document_type" class="form-label">Document Type </label>
                                <select id="document_type" id="document_type" name="document_type" class="form-select">
                                    <option value="">Select Document Type</option>
                                    @foreach ($document_types as $document_type)
                                        <option value="{{ $document_type->id }}"
                                            {{ $document_type->id == old('document_type') ? 'selected' : '' }}
                                            data-document_name="{{ $document_type->document_name }}">
                                            {{ $document_type->document_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3 col-sm-6 col-md-4 col-lg-5">
                                <label for="document" class="form-label">Document</label>
                                <input type="file" id="document" name="document" class="form-control"
                                    accept="image/*,application/pdf">
                            </div>
                            <div class="mb-3 col-sm-6">
                                <div id="previewContainer" class="mb-3">
                                    <label class="form-label">Preview:</label>
                                    <div id="document_doc_preview" class="border p-3 rounded bg-light text-center"
                                        style="min-height: 150px;">
                                        <p class="text-muted">No file selected</p>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 col-12">
                                <button type="submit" class="btn btn-primary me-1 ladda-button"
                                    data-style="expand-right">Add Document</button>
                                <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                            </div>
                        </div>
                    </form>
                    <hr class="my-4">
                    <div class="card-datatable table-responsive">
                        <table class="table table-bordered" id="documentsTable">
                            <thead>
                                <tr>
                                    <th>Document Type</th>
                                    <th>File</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($documents as $document)
                                    <tr data-document-type="{{ $document->document_type }}">
                                        <td>{{ $document->DocumentType->document_name }}</td>
                                        <td>
                                            @if (strpos($document->document, '.pdf') !== false)
                                                <embed src="{{ asset('storage/' . $document->document) }}"
                                                    type="application/pdf"
                                                    style="width: 100px; height: 100px;object-fit: contain;">
                                            @else
                                                <img class="btn btn-link"
                                                    src="{{ asset('storage/' . $document->document) }}" class="img-fluid"
                                                    style="width: 100px; height: 100px;object-fit: contain;">
                                            @endif
                                            <button class="btn btn-link"
                                                onclick="openFileViewer('{{ asset('storage/' . $document->document) }}')"><i
                                                    class="bx bx-expand-alt"></i></button>
                                            <a href="{{ asset('storage/' . $document->document) }}"
                                                download="{{ $document->DocumentType->document_name }}_{{ basename($document->document) }}"><i
                                                    class="bx bx-download"></i></a>
                                            <!-- {{ $document->document }} -->
                                        </td>
                                        <td>
                                            <form
                                                action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                                                method="POST">
                                                @csrf
                                                <input type="hidden" name="document_id" value="{{ $document->id }}">
                                                <input type="hidden" name="update" value="delete_document" />
                                                <button
                                                    class="btn btn-danger btn-sm delete-row delete_action_btn">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="no-data-found">
                                        <td colspan="99" class="text-danger">Document not found</td>
                                    </tr>
                                @endforelse
                                <!-- Rows will be dynamically added here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade {{ $tab == 'tab5' ? 'show active' : '' }}" id="tab5" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 ">
                    @if (\App\Models\User::hasAccess('Merchant IPs Add'))
                        <form id="IPForm" enctype="multipart/form-data"
                            action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                            method="POST">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="update" value="ip_address" />
                                <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                                    <label for="ip_address" class="form-label">IP Address</label>
                                    <input type="text" id="ip_address" name="ip_address" class="form-control"
                                        value="" placeholder="IP Address">
                                </div>
                                <div class="mb-3 col-12">
                                    <button type="submit" class="btn btn-primary me-1 ladda-button"
                                        data-style="expand-right">Add IP Address</button>
                                    <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                </div>
                            </div>
                        </form>
                        <hr class="my-4">
                        <div class="card-datatable table-responsive">
                            <table class="table table-bordered" id="documentsTable">
                                <thead>
                                    <tr>
                                        <th>IP Address</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($ips as $ip)
                                        <tr>
                                            <td>{{ $ip->ip_address }}</td>
                                            <td>
                                                @if ($ip->is_active == 1)
                                                    <span class="text-success">Approved</span>
                                                @elseif($ip->is_active == 2)
                                                    <span class="text-danger">Rejected</span>
                                                @endif
                                                @if ($ip->is_active != 2)
                                                    <form class="d-inline-block"
                                                        action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="ip_id"
                                                            value="{{ $ip->id }}">
                                                        <input type="hidden" name="update" value="delete_ip" />
                                                        <button
                                                            class="btn btn-danger btn-sm delete-row delete_action_btn">Delete</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="no-data-found">
                                            <td colspan="99" class="text-danger">Document not found</td>
                                        </tr>
                                    @endforelse
                                    <!-- Rows will be dynamically added here -->
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-danger p-2">Sorry you have no access</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="tab-pane fade {{ $tab == 'tab6' ? 'show active' : '' }}" id="tab6" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 ">
                    @if (\App\Models\User::hasAccess('Merchant API Add'))
                        <form id="APIForm" enctype="multipart/form-data"
                            action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                            method="POST">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="update" value="api_key_generation" />
                                <input type="hidden" name="api_id"
                                    value="{{ $api_credentials ? $api_credentials->id : '' }}" />
                                <div class="mb-3 col-12">
                                    <button type="submit" class="btn btn-primary me-1 ladda-button"
                                        data-style="expand-right">{{ $api_credentials ? 'Regenerate' : 'Generate' }}
                                        Key</button>
                                </div>
                            </div>
                        </form>
                        <hr class="my-4">
                        <div class="row">
                            <div class="mb-3 col-12">
                                <span class="d-inline-block" style="width: 100px;">API KEY </span> : <span
                                    class="text-primary px-2 py-1">{{ $api_credentials ? $api_credentials->api_key : '' }}</span>
                            </div>
                            <div class="mb-3 col-12">
                                <span class="d-inline-block" style="width: 100px;">SECRET KEY </span> : <span
                                    class="text-primary px-2 py-1">{{ $api_credentials ? $api_credentials->secret_key : '' }}</span>
                            </div>
                        </div>
                    @else
                        <div class="text-danger p-2">Sorry you have no access</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="tab-pane fade {{ $tab == 'tab7' ? 'show active' : '' }}" id="tab7" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 ">
                    @if (\App\Models\User::hasAccess('Merchant Package Add'))
                        <form id="PackageForm" enctype="multipart/form-data"
                            action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                            method="POST">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="update" value="package" />
                                <div class="mb-3 col-sm-12">
                                    <label for="state" class="form-label">Select Package</label>
                                    <select id="package" name="package" class="form-select" required>
                                        <option value="">Select Package</option>
                                        @foreach ($packages as $package)
                                            <option value="{{ $package->id }}">{{ $package->package_name }} ::
                                                {{ $package->minimum_amount }} To {{ $package->maximum_amount }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3 col-12">
                                    <button type="submit" class="btn btn-primary me-1 ladda-button"
                                        data-style="expand-right">Assign Package</button>
                                    <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                </div>
                            </div>
                        </form>
                        <hr class="my-4">
                        <div class="card-datatable table-responsive">
                            <table class="table table-bordered" id="documentsTable">
                                <thead>
                                    <tr>
                                        <th>Package Name</th>
                                        <th>For Gateway</th>
                                        <th>Minimum Amount</th>
                                        <th>Maximun Amount</th>
                                        <th>Bank Base Rate</th>
                                        <th>Company Base Rate</th>
                                        <th>Client Base Rate</th>
                                        <th>Payment Mode</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($merchant_packages as $merchant_package)
                                        <tr>
                                            <td>{{ $merchant_package->package_name }}</td>
                                            <td>{{ $merchant_package->Gateway->name ?? 'N/A' }} ({{ $merchant_package->Gateway->code ?? 'N/A'  }})</td>
                                            <td>{{ $merchant_package->minimum_amount }}</td>
                                            <td>{{ $merchant_package->maximum_amount }}</td>
                                            <td>{{ $merchant_package->bank_base_rate }}</td>
                                            <td>{{ $merchant_package->company_base_rate }}</td>
                                            <td>{{ $merchant_package->client_base_rate }}</td>
                                            <td>{{ $merchant_package->payment_mode }}</td>
                                            <td>
                                                @if ($merchant_package->status == 0)
                                                    <form class="d-inline-block"
                                                        action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="package_id"
                                                            value="{{ $merchant_package->id }}">
                                                        <input type="hidden" name="update" value="delete_package" />
                                                        <button
                                                            class="btn btn-danger btn-sm delete-row delete_action_btn">Delete</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="no-data-found">
                                            <td colspan="99" class="text-danger">Package not found</td>
                                        </tr>
                                    @endforelse
                                    <!-- Rows will be dynamically added here -->
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-danger p-2">Sorry you have no access</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="tab-pane fade {{ $tab == 'tab8' ? 'show active' : '' }}" id="tab8" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 ">
                    @if (\App\Models\User::hasAccess('Merchant Assign Payout Partner'))
                        <form id="AssignPayinGatewayForm" onreset="$('#is_edit_mgateway').val('');" enctype="multipart/form-data"
                            action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                            method="POST">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="update" value="assign_payin_gateway" />
                                <input type="hidden" name="edit" id="is_edit_mgateway">
                                <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                                    <label for="payin_gateway" class="form-label">Pay-in Gateway</label>
                                    <select id="payin_gateway" name="payin_gateway" 
                                        class="form-select @error('payin_gateway') is-invalid @enderror">
                                        <option value="">Select Pay-in Gateway</option>
                                        @foreach ($payin_gateways as $gateway)
                                            <option value="{{ $gateway->id }}" 
                                                {{ old('payin_gateway') == $gateway->id ? 'selected' : '' }}>
                                                {{ $gateway->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('payin_gateway')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                                    <label for="merchant_key" class="form-label">Merchant Key</label>
                                    <input type="text" id="merchant_key" name="merchant_key" 
                                        class="form-control @error('merchant_key') is-invalid @enderror"
                                        placeholder="Enter Merchant Key"
                                        value="{{ old('merchant_key') }}">
                                    @error('merchant_key')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                                    <label for="secret_key" class="form-label">Secret Key</label>
                                    <input type="text" id="secret_key" name="secret_key" 
                                        class="form-control @error('secret_key') is-invalid @enderror"
                                        placeholder="Enter Secret Key"
                                        value="{{ old('secret_key') }}">
                                    @error('secret_key')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                {{-- <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                                    <label for="is_default" class="form-label">Set as Default</label>
                                    <select id="is_default" name="is_default" class="form-select">
                                        <option value="0">No</option>
                                        <option value="1">Yes</option>
                                    </select>
                                </div> --}}
                                {{-- <div class="mb-3 col-sm-12">
                                    <label for="config" class="form-label">Additional Configuration (JSON)</label>
                                    <textarea id="config" name="config" class="form-control" rows="3"
                                        placeholder='{"key": "value"}'></textarea>
                                    <small class="text-muted">Optional: Enter additional configuration in JSON format</small>
                                </div> --}}
                                <div class="mb-3 col-12">
                                    <button type="submit" class="btn btn-primary me-1 ladda-button"
                                        data-style="expand-right">Assign Gateway</button>
                                    <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                </div>
                            </div>
                        </form>
                        <hr class="my-4">
                        {{-- <form id="AssignPayoutForm" enctype="multipart/form-data"
                            action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                            method="POST">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="update" value="assign_payout_partner" />
                                <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                                    <label for="payout_partner" class="form-label">Payout Partner</label>
                                    <select id="payout_partner" id="payout_partner" name="payout_partner"
                                        class="form-select">
                                        <option value="">Select Payout Partner</option>
                                        @foreach ($payout_partners as $payout_partner)
                                            <option value="{{ $payout_partner->id }}"
                                                {{ $payout_partner->id == old('payout_partner') ? 'selected' : ($merchant->payout_partner == $payout_partner->id ? 'selected' : '') }}>
                                                {{ $payout_partner->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="mb-3 col-12">
                                <form id="payoutPartner" class="d-inline-block"
                                    action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                                    method="POST">
                                    @csrf
                                    <input type="hidden" name="update" value="delete_payout_partner" />
                                </form>
                                @if ($merchant->payout_partner)
                                    <button form="payoutPartner" class="btn btn-danger me-1 ladda-button">Delete</button>
                                @endif
                                <button type="submit" form="AssignPayoutForm" class="btn btn-primary me-1 ladda-button"
                                    data-style="expand-right">{{ $merchant->payout_partner ? 'Update' : 'Save' }}</button>
                                <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                            </div>
                        </div> --}}
                        <div class="card-datatable table-responsive">
                            <table class="table table-bordered" id="documentsTable">
                                <thead>
                                    <tr>
                                        <th>Gateway Name</th>
                                        <th>Merchant Key</th>
                                        <th>Secret Key</th>
                                        <th class="text-center">Active | Inactive</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($merchant_payin_gateways as $mpayin_gateway)
                                        <tr>
                                            <td>{{ $mpayin_gateway->payinGateway->name . ' (' . $mpayin_gateway->payinGateway->code . ')' }}</td>
                                            <td>{{ $mpayin_gateway->merchant_key }}</td>
                                            <td>{{ $mpayin_gateway->secret_key }}</td>
                                            <td class="text-center">
                                                <div class="form-check form-switch d-inline-block">
                                                    <form enctype="multipart/form-data" action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="update" value="change_merchant_gateway_status" />
                                                        <input type="hidden" name="mpayin_gateway_id" value="{{ $mpayin_gateway->id }}">
                                                        <input class="form-check-input active-inactive-switch" type="checkbox" onchange="this.form.submit()" name="is_active" value="true" @if($mpayin_gateway->is_active) checked @endif>
                                                        <label class="form-check-label" for="flexSwitchCheckChecked"></label>
                                                    </form>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0)" class="btn btn-sm btn-primary edit-mpayin-gateway" data-id="{{ $mpayin_gateway->id }}">Edit</a>
                                                {{-- <form action="{{ url('backend/merchants/delete/' . EncryptionHelper::encrypt($merchant->id)) }}" method="POST" class="d-inline-block">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form> --}}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="no-data-found">
                                            <td colspan="99" class="text-danger">Gateway not found</td>
                                        </tr>
                                    @endforelse
                                    <!-- Rows will be dynamically added here -->
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-danger p-2">Sorry you have no access</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endSection
@section('script_content')
    <script>

        $(document).ready(function() {            
            var mpayin_gateway = @json($merchant_payin_gateways ?? collect());

            $('.edit-mpayin-gateway').on('click', function() {
                var gatewayId = $(this).data('id');
                var gateway = mpayin_gateway.find(g => g.id === gatewayId);
                if (gateway) {
                    // Populate the form fields with the gateway data
                    $('#payin_gateway').val(gateway.payin_gateway_id);
                    $('#merchant_key').val(gateway.merchant_key);
                    $('#secret_key').val(gateway.secret_key);
                    $('#is_edit_mgateway').val(1);
                    $(document).scrollTop(0);
                }
            });

            // Check if a state is already selected
            let selectedState = $('#state').val();
            if (selectedState) {
                // Trigger getDistricts with the preselected state value
                getDistricts(selectedState, '#district');
            }
        });

        function getDistricts(state_code, target_elme) {
            var district = '{{ $business ? $business->district : '' }}';
            $.get(`{{ url('districts/${state_code}') }}`, {
                'state_code': state_code
            }, function(res, status) {
                $(target_elme).html('');
                if (res.status == "success") {
                    // Append a placeholder or default option
                    $(target_elme).append('<option value="">Select District</option>');
                    // Loop through the districts and append them as options
                    res.districts.forEach(function(district) {
                        $(target_elme).append(`<option value="${district.id}">${district.name}</option>`);
                    });
                    if (district) {
                        $(target_elme).val(district);
                    }
                } else {
                    // Display an error or placeholder if no districts are found
                    $(target_elme).append('<option value="" disable>No districts available</option>');
                }
            }).fail(function(jqXHR, textStatus, errorThrown) {
                // Handle errors
                let message = 'An error occurred while processing your request.';

                // Check if there's a response JSON with a message
                if (jqXHR.responseJSON && jqXHR.responseJSON.message) {
                    message = jqXHR.responseJSON.message;
                } else if (errorThrown) {
                    // Use the error thrown by the server
                    message = errorThrown;
                }

                // Display an alert or notification to the user
                alert_toast(message, 'error'); // Assuming 'alert_toast' accepts a message and a status like 'error'
            });
        }

        ////

        $('#bank_document').on('change', function(e) {
            const file = e.target.files[0];
            const previewContainer = $('#bank_doc_preview');
            previewContainer.html('');

            if (file) {
                const fileReader = new FileReader();
                fileReader.onload = function(e) {
                    if (file.type.startsWith('image/')) {
                        previewContainer.html(
                            `<img src="${e.target.result}" class="img-fluid" style="max-height: 150px;">`);
                    } else if (file.type === 'application/pdf') {
                        previewContainer.html(
                            `<embed src="${e.target.result}" type="application/pdf" style="width: 100%; height: 150px;">`
                        );
                    } else {
                        previewContainer.html('<p class="text-danger">File preview not supported.</p>');
                    }
                };
                fileReader.readAsDataURL(file);
            } else {
                previewContainer.html('<p class="text-muted">No file selected</p>');
            }
        });
        $('#document').on('change', function(e) {
            const file = e.target.files[0];
            const previewContainer = $('#document_doc_preview');
            previewContainer.html('');

            if (file) {
                const fileReader = new FileReader();
                fileReader.onload = function(e) {
                    if (file.type.startsWith('image/')) {
                        previewContainer.html(
                            `<img src="${e.target.result}" class="img-fluid" style="max-height: 150px;">`);
                    } else if (file.type === 'application/pdf') {
                        previewContainer.html(
                            `<embed src="${e.target.result}" type="application/pdf" style="width: 100%; height: 150px;">`
                        );
                    } else {
                        previewContainer.html('<p class="text-danger">File preview not supported.</p>');
                    }
                };
                fileReader.readAsDataURL(file);
            } else {
                previewContainer.html('<p class="text-muted">No file selected</p>');
            }
        });
    </script>

    <!-- <script src="{{ asset('assets/js/module/merchant_document.js') }}"></script> -->
@endSection
