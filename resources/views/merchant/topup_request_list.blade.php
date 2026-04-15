@extends('merchant.layout')
@section('style_content')
<style>
    .filePreview {
        margin-left: 10px;
        border-radius: 5px;
        object-fit: cover;
        width: 51px;
        height: 51px;
        border: 1px solid #ccc; padding: 5px;
    }
    .filePreview2 {
        margin-left: 10px;
        border-radius: 5px;
        object-fit: cover;
        width: 111px;
        height: 111px;
        border: 1px solid #ccc; padding: 5px;
    }
</style>
@endSection()
@section('body_content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show autoCloseAlert" role="alert">
            <strong><i class="bx bx-pin"></i></strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif((session('warning')))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong><i class="bx bx-pin"></i></strong> {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif((session('error')))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><i class="bx bx-pin"></i></strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="card">
        
        <div class="col-md-12 p-2">
            <div class="m-3 my-0 d-md-flex justify-content-between flex-wrap align-items-center">
                <div class="col-md-5 col-lg-4 dt-action-buttons mb-3 mb-md-0">
                    <form id="filter-data-search-form" action="" method="get">
                        <div id="" class="w-100 m-1 input-group">
                            <input type="text" class="form-control" name="search_key"
                                value="{{ request()->get('search_key') }}" placeholder="Search.." aria-controls="">
                            <div class="input-group-append" style="height: 10px;">
                                <span type="button"
                                    class="input-group-text d-inline-block btn-primary rounded-0 rounded-end m-0 ladda-button"
                                    tabindex="0" onclick="filter_data()" aria-controls="" type="button" data-style="contract" data-size="xs">
                                    <i class="bx bx-search-alt-2"></i>
                                </span>
                                @if (request()->has('search_key') && request()->get('search_key'))
                                    <span type="button"
                                        class="input-group-text d-inline-block btn-danger rounded-2 m-0 ladda-button"
                                        tabindex="0"
                                        onclick="window.location.href = '{{ url('merchant/topup_request_list') }}'"
                                        aria-controls="" type="button" data-style="contract" data-size="xs">
                                        <i class="bx bx-x-circle"></i>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
                <div
                    class="d-md-flex align-items-center dt-layout-end col-md-auto ms-auto justify-content-md-between justify-content-center d-flex flex-wrap gap-2 mb-md-0 mb-4 mt-0">
                    <div class="dt-buttons flex-wrap">
                        <button class="btn btn-secondary add-new btn-primary" tabindex="0" aria-controls="" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasAddUser"><span><i
                                class="bx bx-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Topup Request</span></span></button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-users table border-top dataTable no-footer dtr-column" id=""
                aria-describedby="">
                <thead>
                    <tr>
                        <th>S.no.</th>
                        <th>Bank</th>
                        <th>Bank Account</th>
                        <th>Amount</th>
                        <th>UTR</th>
                        <th>Payment Mode</th>
                        <th class="text-center">File Upload</th>
                        <th class="text-center">Created At</th>
                        <th class="text-center">Status</th>
                        {{-- <th class="text-center">Actions</th> --}}
                        <!-- <th>Actions</th> -->
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sno = ($fundsRequests->currentPage() - 1) * $fundsRequests->perPage() + 1;
                    @endphp
                    @forelse ($fundsRequests as $request)
                    <tr>
                        <td>{{ $sno++ }}</td>
                        <td>{{ $request->bank }}</td>
                        <td>{{ $request->bank_account }}</td>
                        <td>{{ $request->amount }}</td>
                        <td>{{ $request->utr }}</td>
                        <td>{{ $request->payment_mode }}</td>
                        <td>
                            @if (strpos($request->file_upload, '.pdf') !== false)
                                <embed src="{{ asset('storage/' . $request->file_upload) }}" type="application/pdf" style="width: 80PX; height: 80PX;object-fit: contain;">
                            @else
                                <img class="img-fluid filePreview" src="{{ asset('storage/' . $request->file_upload) }}" style="width: 80PX; height: 80PX;object-fit: contain;">
                            @endif
                            <button class="btn btn-link" onclick="openFileViewer('{{ asset('storage/' . $request->file_upload) }}')"><i class="bx bx-expand-alt"></i></button>
                            <a href="{{ asset('storage/' . $request->file_upload) }}" download="{{ basename($request->file_upload) }}" ><i class="bx bx-download"></i></a>
                        </td>
                        </td>
                        <td>{{ $request->created_at }}</td>
                        <td>
                            @if($request->status == 0)
                                <span class="badge bg-label-secondary">Pending</span>
                            @elseif($request->status == 1)
                                <span class="badge bg-label-success">Approve</span>
                            @elseif($request->status == 2)  
                                <span class="badge bg-label-danger">Rejected</span>
                            @endif
                        </td>
                        <!-- <td>
                            <div class="d-inline-block text-nowrap">
                                @if($request->status == 0)
                                    <button class="btn btn-sm btn-icon" onclick="getEditForm({{$request->id}})" tabindex="0" aria-controls="" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEdit"><i class="bx bx-edit"></i></button>
                                @endif
                            </div>
                        </td> -->
                    </tr>
                    @empty
                    <tr>
                        <tr><td class="text-danger" colspan="99">No Record Found</td></tr>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-12 p-2">
        {{ $fundsRequests->appends(Request::all())->links() }}
    </div>
    <!-- Merchant add form -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddUser" aria-labelledby="offcanvasAddUserLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasAddUserLabel" class="offcanvas-title">Topup Request Form</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            <form action="{{ url('merchant/topup_request_add') }}" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="addNewUserForm" novalidate="validate" method="post" enctype='multipart/form-data'>
                @csrf
                <div class="mb-3">
                    <label for="bank" class="form-label">Bank Name</label>
                    <select class="form-select" name="bank">
                        <option value="" data-account_no="" data-ifsc="">Select Bank</option>
                        @foreach($banks as $bank)
                            <option value="{{ $bank->id }}" {{ old('bank') == $bank->id ? 'selected' : '' }} data-account_no="{{$bank->account_no}}" data-ifsc="{{$bank->IFSC}}">{{ $bank->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="payment_mode" class="form-label">Payment Mode</label>
                    <select class="form-select" name="payment_mode">
                        <option value="">Select Payment Mode</option>
                        @foreach($payment_modes as $payment_mode)
                            <option value="{{ $payment_mode }}" {{$payment_mode == old('payment_mode') ? 'selected' : '' }}>{{ $payment_mode }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="bank_account" class="form-label">Bank Account</label>
                    <input type="text" name="bank_account" id="bank_account" class="form-control" value="{{ old('bank_account') }}" required readonly>
                </div>
                <div class="mb-3">
                    <label for="ifsc" class="form-label">IFSC</label>
                    <input type="text" name="ifsc" id="ifsc" class="form-control" value="{{old('ifsc')}}" required readonly placeholder="IFSC" readonly>
                </div>
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" name="amount" id="amount" class="form-control" value="{{ old('amount') }}" required>
                </div>

                <div class="mb-3">
                    <label for="utr" class="form-label">UTR</label>
                    <input type="text" name="utr" id="utr" class="form-control" value="{{ old('utr') }}" required>
                </div>
                
                {{-- <div class="mb-3">
                    <label for="file_upload" class="form-label">Upload File</label>
                    <input type="file" name="file_upload" id="file_upload" class="form-control">
                </div> --}}
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>
        </div>
    </div>
@endSection
@section('script_content')
    <!-- <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script> -->
    <script>
        $(document).on('change', 'select[name="bank"]', function() {
            let selectedOption = this.options[this.selectedIndex];
            let account_no = selectedOption.getAttribute('data-account_no');
            let ifsc = selectedOption.getAttribute('data-ifsc');
            $(this).closest('form').find('input[name="bank_account"]').val(account_no);
            $(this).closest('form').find('input[name="ifsc"]').val(ifsc);
        });
        function filter_data() {
            document.getElementById('filter-data-search-form').submit();
        }
        Ladda.bind('button[type=submit]');
    </script>
@endSection
