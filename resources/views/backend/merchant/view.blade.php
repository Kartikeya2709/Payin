@extends('backend.layout.app')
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
            <li class="nav-item"><a class="nav-link {{ $tab == 'tab9' ? 'active' : '' }}" data-bs-toggle="tab"
                    data-bs-target="#tab9" type="button" role="tab" aria-controls="Webhook" aria-selected="true">
                    Webhook</a></li>
        </ul>
    </div>
    <div class="tab-content p-0">


        <div class="tab-pane fade {{ $tab == 'tab1' ? 'show active' : '' }}" id="tab1" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 tab-content">
                    {{-- <div class="row"> --}}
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
                    {{-- </div> --}}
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
                            {{-- <div class="mt-6">
                                <button type="submit" class="btn btn-primary me-1 ladda-button" disabled
                                    data-style="expand-right">{{ $merchant->referral_id ? 'Update' : 'Assign'}}</button>
                                <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                            </div> --}}
                        </form>
                    </div>
                </div>
            @endif
        </div>
        <div class="tab-pane fade {{ $tab == 'tab2' ? 'show active' : '' }}" id="tab2" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 tab-content">
                    <div class="row">
                        <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                            <label for="company_name" class="form-label">Company Name</label>
                            <input type="text" id="company_name" name="company_name" class="form-control"
                                value="{{ $business ? $business->company_name : '' }}" placeholder="Company Name"
                                required>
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
                                value="{{ $business ? $business->website : '' }}" placeholder="Website">
                        </div>
                        <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                            <label for="nature_of_business" class="form-label">Nature of Business</label>
                            <input type="text" id="nature_of_business" name="nature_of_business"
                                placeholder="Website" class="form-control"
                                value="{{ $business ? $business->nature_of_business : '' }}" required>
                        </div>
                        <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                            <label for="office_address" class="form-label">Office Address</label>
                            <input type="text" id="office_address" name="office_address" placeholder="Website"
                                class="form-control" value="{{ $business ? $business->office_address : '' }}" required>
                        </div>
                        <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                            <label for="state" class="form-label">State</label>
                            <select id="state" name="state" class="form-select" required
                                onchange="getDistricts(this.value, '#district')">
                                <option value="">Select State</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state->numeric_code }}"
                                        {{ $business ? ($business->state == $state->numeric_code ? 'selected' : 'disabled') : '' }}>
                                        {{ $state->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                            <label for="district" class="form-label">District</label>
                            <select id="district" name="district" class="form-select" required>
                                <option value="">Select District</option>
                                <option value="">Select State</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district->id }}"
                                        {{ $business ? ($business->district == $district->id ? 'selected' : 'disabled') : '' }}>
                                        {{ $district->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                            <label for="pincode" class="form-label">Pincode</label>
                            <input type="text" id="pincode" name="pincode" class="form-control"
                                placeholder="Pincode" value="{{ $business ? $business->pincode : '' }}" required>
                        </div>
                        <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                            <label for="gst" class="form-label">GST Number</label>
                            <input type="text" id="gst" name="gst" class="form-control"
                                placeholder="GST Number" value="{{ $business ? $business->gst_number : '' }}" required>
                        </div>
                        <div class="mb-3 col-sm-6 col-md-4 col-lg-3">
                            <label for="pan" class="form-label">PAN Number</label>
                            <input type="text" id="pan" name="pan" class="form-control"
                                placeholder="PAN Number" value="{{ $business ? $business->pan_number : '' }}"required>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade {{ $tab == 'tab3' ? 'show active' : '' }}" id="tab3" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 tab-content">
                    <div class="card-datatable table-responsive">
                        <table class="table table-bordered" id="bankTable">
                            <thead>
                                <tr>
                                    <th>Bank Name</th>
                                    <th>Account Number</th>
                                    <th>Beneficiary Name</th>
                                    <th>IFSC Code</th>
                                    <th>Bank Statement / Cancelled Cheque</th>
                                    <th>Add By</th>
                                    <th>Added AT</th>
                                    <th>Approved By</th>
                                    <th>Approved AT</th>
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
                                        <td>{{ $bank->added_by ? App\Models\User::find($bank->added_by)->name : 'By Merchant Self' }}
                                        </td>
                                        <td>{{ $bank->created_at }}</td>
                                        <td>
                                            @if ($bank->approved_at)
                                                {{ $bank->approved_by ? App\Models\User::find($bank->approved_by)->name : 'By Merchant Self' }}
                                            @else
                                                --
                                            @endif
                                        </td>
                                        <td>{{ $bank->approved_at ? $bank->approved_at : '--' }}</td>
                                        <td class="text-center">
                                            @if (!$bank->approved_at)
                                                <form
                                                    action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                                                    method="POST">
                                                    @csrf
                                                    <input type="hidden" name="bank_id" value="{{ $bank->id }}">
                                                    <input type="hidden" name="update" value="approve_bank" />
                                                    <button class="btn btn-primary btn-sm ladda-button"
                                                        data-style="expand-right">Approve</button>
                                                </form>
                                            @else
                                                <span class="text-success">Approved</span>
                                            @endif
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
                <div class="card-body col-md-12 p-4 tab-content">
                    <div class="card-datatable table-responsive">
                        <table class="table table-bordered" id="documentsTable">
                            <thead>
                                <tr>
                                    <th>Document Type</th>
                                    <th>File</th>
                                    <th>Add By</th>
                                    <th>Added AT</th>
                                    <th>Approved By</th>
                                    <th>Approved AT</th>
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
                                        <td>{{ $document->added_by ? App\Models\User::find($document->added_by)->name : 'By Merchant Self' }}
                                        </td>
                                        <td>{{ $document->created_at }}</td>
                                        <td>
                                            @if ($document->approved_at)
                                                {{ $document->approved_by ? App\Models\User::find($document->approved_by)->name : 'By Merchant Self' }}
                                            @else
                                                --
                                            @endif
                                        </td>
                                        <td>{{ $document->approved_at ? $document->approved_at : '--' }}</td>
                                        <td class="text-center">
                                            @if (!$document->approved_at)
                                                <form
                                                    action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                                                    method="POST">
                                                    @csrf
                                                    <input type="hidden" name="document_id"
                                                        value="{{ $document->id }}">
                                                    <input type="hidden" name="update" value="approve_document" />
                                                    <button class="btn btn-primary btn-sm ladda-button"
                                                        data-style="expand-right">Approve</button>
                                                </form>
                                            @else
                                                <span class="text-success">Approved</span>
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
                </div>
            </div>
        </div>
        <div class="tab-pane fade {{ $tab == 'tab5' ? 'show active' : '' }}" id="tab5" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 tab-content">
                    @if (\App\Models\User::hasAccess('Merchant IPs View'))
                        <div class="card-datatable table-responsive">
                            <table class="table table-bordered" id="documentsTable">
                                <thead>
                                    <tr>
                                        <th>IP Address</th>
                                        <th>Status</th>
                                        <th>Add By</th>
                                        <th>Added AT</th>
                                        <th>Approved By</th>
                                        <th>Approved AT</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($ips as $ip)
                                        <tr>
                                            <td>{{ $ip->ip_address }}</td>
                                            <td>
                                                @if ($ip->is_active == 0)
                                                    <span class="text-warning">Pending</span>
                                                @elseif($ip->is_active == 1)
                                                    <span class="text-success">Active</span>
                                                @else
                                                    <span class="text-danger">Rejected</span>
                                                @endif
                                            </td>
                                            <td>{{ $ip->added_by ? App\Models\User::find($ip->added_by)->name : 'By Merchant Self' }}
                                            </td>
                                            <td>{{ $ip->created_at }}</td>
                                            <td>
                                                @if ($ip->approved_at)
                                                    {{ $ip->approved_by ? App\Models\User::find($ip->approved_by)->name : 'By Merchant Self' }}
                                                @else
                                                    --
                                                @endif
                                            </td>
                                            <td>{{ $ip->approved_at ? $ip->approved_at : '--' }}</td>
                                            <td class="text-center">
                                                @if (!$ip->approved_at)
                                                    <form class="d-inline-block"
                                                        action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="ip_id"
                                                            value="{{ $ip->id }}">
                                                        <input type="hidden" name="update" value="approve_ip" />
                                                        <button class="btn btn-primary btn-sm ladda-button"
                                                            data-style="expand-right">Approve</button>
                                                    </form>
                                                    <form class="d-inline-block"
                                                        action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="ip_id"
                                                            value="{{ $ip->id }}">
                                                        <input type="hidden" name="update" value="reject_ip" />
                                                        <button
                                                            class="btn btn-warning btn-sm reject-row reject_action_btn">Reject</button>
                                                    </form>
                                                @elseif($ip->is_active == 1)
                                                    <span class="text-success">Approved</span>
                                                @elseif($ip->is_active == 2)
                                                    <span class="text-danger">Rejected</span>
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
                <div class="card-body col-md-12 p-4 tab-content">
                    @if (\App\Models\User::hasAccess('Merchant API View'))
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
                <div class="card-body col-md-12 p-4 tab-content">
                    @if (\App\Models\User::hasAccess('Merchant Package View'))
                        <div class="card-datatable table-responsive">
                            <table class="table table-bordered" id="documentsTable">
                                <thead>
                                    <tr>
                                        <th>S.no.</th>
                                        <th>Package Name</th>
                                        <th>For Gateway</th>
                                        <th>Minimum Amount</th>
                                        <th>Maximun Amount</th>
                                        <th>Bank Base Rate</th>
                                        <th>Company Base Rate</th>
                                        <th>Client Base Rate</th>
                                        <th>Payment Mode</th>
                                        <th>Add By</th>
                                        <th>Added AT</th>
                                        <th>Approved By</th>
                                        <th>Approved AT</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $sno = 1;
                                    @endphp
                                    @forelse($merchant_packages as $merchant_package)
                                        <tr>
                                            <td>{{ $sno++ }}</td>
                                            <td>{{ $merchant_package->package_name }}</td>
                                            <td>{{ $merchant_package->Gateway->name ?? 'N/A' }} ({{ $merchant_package->Gateway->code ?? 'N/A'  }})</td>
                                            <td>{{ $merchant_package->minimum_amount }}</td>
                                            <td>{{ $merchant_package->maximum_amount }}</td>
                                            <td>{{ $merchant_package->bank_base_rate }}</td>
                                            <td>{{ $merchant_package->company_base_rate }}</td>
                                            <td>{{ $merchant_package->client_base_rate }}</td>
                                            <td>{{ $merchant_package->payment_mode }}</td>
                                            <td>{{ $merchant_package->added_by ? App\Models\User::find($merchant_package->added_by)->name : 'By Merchant Self' }}
                                            </td>
                                            <td>{{ $merchant_package->created_at }}</td>
                                            <td>
                                                @if ($merchant_package->approved_at)
                                                    {{ $merchant_package->approved_by ? App\Models\User::find($merchant_package->approved_by)->name : 'By Merchant Self' }}
                                                @else
                                                    --
                                                @endif
                                            </td>
                                            <td>{{ $merchant_package->approved_at ? $merchant_package->approved_at : '--' }}
                                            </td>
                                            <td class="text-center">
                                                @if (!$merchant_package->approved_at)
                                                    <form
                                                        action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="package_id"
                                                            value="{{ $merchant_package->id }}">
                                                        <input type="hidden" name="update" value="approve_package" />
                                                        <button class="btn btn-primary btn-sm ladda-button"
                                                            data-style="expand-right">Approve</button>
                                                    </form>
                                                @else
                                                    <span class="text-success">Approved</span>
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
                <div class="card-body col-md-12 p-4 tab-content">
                    @if (\App\Models\User::hasAccess('Merchant Assign Payout Partner View'))
                        <div class="card-datatable table-responsive">
                            <table class="table table-bordered" id="documentsTable">
                                <thead>
                                    <tr>
                                        <th>S.no.</th>
                                        <th class="text-nowrap">Name</th>
                                        <th>Assigned By</th>
                                        <th>Approved By</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- @php
                                        $sno = 1;
                                    @endphp
                                    @if ($merchant->payout_partner)
                                        <tr>
                                            <td>{{ $sno++ }}</td>
                                            <td class="text-nowrap">
                                                {{ App\Models\PayoutPartners::find($merchant->payout_partner)->name }}</td>
                                            <td>
                                                @if ($merchant->payout_partner_approved_by)
                                                    {{ App\Models\User::find($merchant->payout_partner_approved_by)->name }}
                                                @else
                                                    --
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if (!$merchant->payout_partner_approved)
                                                    <form
                                                        action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="update"
                                                            value="approve_payout_partner" />
                                                        <button class="btn btn-primary btn-sm ladda-button"
                                                            data-style="expand-right">Approve</button>
                                                    </form>
                                                @else
                                                    <span class="text-success">Approved</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @else --}}
                                    
                                    @forelse($merchant->merchantPayinGateways as $payin)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="text-nowrap">{{ App\Models\PayinGateway::find($payin->payin_gateway_id)->name }} ({{ App\Models\PayinGateway::find($payin->payin_gateway_id)->code }})</td>
                                            <td>
                                                @if ($payin->assigned_by)
                                                    {{ App\Models\User::find($payin->assigned_by)->name }}
                                                @else
                                                    --
                                                @endif
                                            </td>
                                            <td>
                                                @if ($payin->approved_by)
                                                    {{ App\Models\User::find($payin->approved_by)->name }}
                                                @else
                                                    --
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if (!$payin->approved_by)
                                                    <form
                                                        action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($payin->id)) }}"
                                                        method="POST">
                                                        @csrf
                                                        <input type="hidden" name="update"
                                                            value="approve_payin_partner"/>
                                                        <button class="btn btn-primary btn-sm ladda-button"
                                                            data-style="expand-right">Approve</button>
                                                    </form>
                                                @else
                                                    <span class="text-success">Approved</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr class="no-data-found">
                                            <td colspan="99" class="text-danger">Pay-in partner not found</td>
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
        <div class="tab-pane fade {{ $tab == 'tab9' ? 'show active' : '' }}" id="tab9" role="tabpanel">
            <div class="card mt-4">
                <div class="card-body col-md-12 p-4 tab-content">
                    <div class="card-datatable table-responsive">
                        <table class="table table-bordered" id="documentsTable">
                            <thead>
                                <tr>
                                    <th>S.no.</th>
                                    <th>Webhook URL</th>
                                    <th>Secret Key</th>
                                    <th>Add By</th>
                                    <th>Added AT</th>
                                    <th>Approved By</th>
                                    <th>Approved AT</th>
                                    <th class="text-nowrap">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $sno = 1;
                                @endphp
                                @forelse($webhooks as $webhook)
                                    <tr>
                                        <td>{{ $sno++ }}</td>
                                        <td>{{ $webhook->webhook_url }}</td>
                                        <td>{{ $webhook->secret_key ?? '--' }}</td>
                                        <td>{{ $webhook->added_by ? App\Models\User::find($webhook->added_by)->name : 'By Merchant Self' }}
                                        </td>
                                        <td>{{ $webhook->created_at }}</td>
                                        <td>
                                            @if ($webhook->approved_at)
                                                {{ $webhook->approved_by ? App\Models\User::find($webhook->approved_by)->name : 'By Merchant Self' }}
                                            @else
                                                --
                                            @endif
                                        </td>
                                        <td>{{ $webhook->approved_at ? $webhook->approved_at : '--' }}</td>
                                        <td class="text-center">
                                            @if (!$webhook->approved_at || $webhook->status == 0)
                                                <form
                                                    action="{{ url('backend/merchants/edit/' . EncryptionHelper::encrypt($merchant->id)) }}"
                                                    method="POST">
                                                    @csrf
                                                    <input type="hidden" name="webhook_id"
                                                        value="{{ $webhook->id }}">
                                                    <input type="hidden" name="update" value="webhook" />
                                                    <button class="btn btn-primary btn-sm ladda-button"
                                                        data-style="expand-right">Approve</button>
                                                </form>
                                            @else
                                                <span class="text-success">Approved</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="no-data-found">
                                        <td colspan="99" class="text-danger">Webhook not found</td>
                                    </tr>
                                @endforelse
                                <!-- Rows will be dynamically added here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endSection
@section('script_content')
@endSection
