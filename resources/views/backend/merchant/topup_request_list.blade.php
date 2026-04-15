@extends('backend.layout.app')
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
            <div
                class="dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-end flex-md-row flex-column mb-3 mb-md-0">
                <div id="" class="m-1">
                    <form id="filter-data-search-form" action="" method="get">
                        <label><input type="text" class="form-control" name="search_key" value="{{ request()->get('search_key') }}" placeholder="Search.." aria-controls=""></label>
                    </form>
                </div>
                @if(request()->has('search_key') && request()->get('search_key'))
                    <button class="btn btn-danger m-1" tabindex="0" onclick="window.location.href = '{{ url('backend/merchants/topup_request_list') }}'" aria-controls="" type="button">
                        <i class="bx bx-x-circle"></i>
                    </button>
                @endif
                @if(Auth::check() && \App\Models\User::hasAccess('Topup Request Add'))
                    <div class="dt-buttons btn-group flex-wrap m-1">
                        {{-- <button class="btn buttons-collection dropdown-toggle btn-label-secondary mx-3" tabindex="0" aria-controls="" type="button" aria-haspopup="dialog" aria-expanded="false"><span><i class="bx bx-export me-1"></i>Export</span></button> --}}
                        <button class="btn btn-secondary add-new btn-primary" tabindex="0" aria-controls="" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasAdd"><span><i
                                    class="bx bx-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Topup Request</span></span></button>
                        </a>
                    </div>
                @endif
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-users table border-top dataTable no-footer dtr-column" id=""
                aria-describedby="">
                <thead>
                    <tr>
                        <th>S.no.</th>
                        <th>Merchant</th>
                        <th>Bank</th>
                        <th class="text-nowrap">Bank Account</th>
                        <th>Amount</th>
                        <th>UTR</th>
                        <th class="text-nowrap">Payment Mode</th>
                        {{-- <th class="text-center text-nowrap">File Upload</th> --}}
                        <th class="text-center">Added At</th>
                        <th class="text-nowrap">Added By</th>
                        <th>Approved Date</th>
                        <th class="text-nowrap">Approve By</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sno = ($topupRequests->currentPage() - 1) * $topupRequests->perPage() + 1;
                    @endphp
                    @forelse ($topupRequests as $request)
                    <tr>
                        <td>{{ $sno++ }}</td>
                        <td class="text-nowrap">{{ ucwords($request->Merchant->name) }}</td>
                        <td class="text-nowrap">{{ $request->bank }}</td>
                        <td>{{ $request->bank_account }}</td>
                        <td>{{ $request->amount }}</td>
                        <td>{{ $request->utr }}</td>
                        <td class="text-nowrap">{{ $request->payment_mode }}</td>

                        
                        {{-- <td class="text-center text-nowrap">
                            @if (strpos($request->file_upload, '.pdf') !== false)
                                <embed src="{{ asset('storage/' . $request->file_upload) }}" type="application/pdf" style="width: 100px; height: 100px;object-fit: contain;" >
                            @else
                                <img src="{{ asset('storage/' . $request->file_upload) }}" class="img-fluid filePreview">
                            @endif
                            <button class="btn btn-link" onclick="openFileViewer('{{ asset('storage/' . $request->file_upload) }}')"><i class="bx bx-expand-alt"></i></button>
                            <a class="btn btn-link" href="{{ asset('storage/' . $request->file_upload) }}" download="{{ $request->file_upload }}" ><i class="bx bx-download"></i></a>
                        </td> --}}
                        <td class="text-center text-nowrap">{{ $request->created_at }}</td>
                        <td class="text-center text-nowrap">{{ $request->added_by ? App\Models\User::find($request->added_by)->name  : "By Merchant Self" }}</td>
                        <td class="text-center text-nowrap">{{ $request->approved_at }}</td>
                        <td class="text-center text-nowrap">{{ $request->approved_by ? App\Models\User::find($request->approved_by)->name : '--' }}</td>
                        <td class="text-center">
                            @if($request->status == 0)
                                <span class="badge bg-label-secondary">Pending</span>
                            @elseif($request->status == 1)
                                <span class="badge bg-label-success">Approved</span>
                            @elseif($request->status == 2) 
                                <span class="badge bg-label-danger">Rejeted</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-inline-block text-nowrap">
                                @if((\App\Models\User::hasAccess('Topup Request Edit') || \App\Models\User::hasAccess('Topup Request Approve') || \App\Models\User::hasAccess('Topup Request Reject')) && !$request->status)
                                    @if(\App\Models\User::hasAccess('Topup Request Edit'))
                                        <button class="btn btn-sm btn-icon" onclick="getEditForm({{$request->id}})" tabindex="0" aria-controls="" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEdit"><i class="bx bx-edit"></i></button>
                                    @endif
                                    @if(\App\Models\User::hasAccess('Topup Request Approve'))
                                        <a class="btn btn-primary btn-sm" href="{{ url('backend/merchants/topup_request_approve/'.$request->id) }}">Approve</a>
                                    @endif
                                    @if(\App\Models\User::hasAccess('Topup Request Reject'))
                                        <a class="btn btn-danger btn-sm" href="{{ url('backend/merchants/topup_request_reject/'.$request->id) }}">Reject</a>
                                    @endif
                                @else
                                    NA
                                @endif
                            </div>
                        </td>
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
        {{ $topupRequests->appends(Request::all())->links() }}
    </div>
    <!-- Merchant add form -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAdd" aria-labelledby="offcanvasAddLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasAddLabel" class="offcanvas-title">Topup Request Form</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            <form action="{{ url('backend/merchants/topup_request_add') }}" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="addNewUserForm" novalidate="validate" method="post" enctype='multipart/form-data'>
                @csrf
                <div class="mb-3">
                    <label for="bank" class="form-label">Merchant</label>
                    <select name="merchant_id" class="form-select" required>
                        <option value="">Select Merchant</option>
                        @foreach($merchants as $merchant)
                            <option value="{{$merchant->id}}" {{ old('merchant_id') == $merchant->id ? 'selected' : '' }}>{{$merchant->name}}</option>
                        @endforeach
                    </select>
                </div>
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
                    <label for="bank_account" class="form-label">Bank Account</label>
                    <input type="text" name="bank_account" id="bank_account" class="form-control" value="{{old('bank_account')}}" required readonly placeholder="Account No">
                </div>
                <div class="mb-3">
                    <label for="ifsc" class="form-label">IFSC</label>
                    <input type="text" name="ifsc" id="ifsc" class="form-control" value="{{old('ifsc')}}" required readonly placeholder="IFSC">
                </div>
                <div class="mb-3">
                    <label for="payment_mode" class="form-label">Payment Mode</label>
                    <select class="form-select" name="payment_mode">
                        <option value="">Select Payment Mode</option>
                        @foreach($payment_modes as $payment_mode)
                            <option value="{{ $payment_mode }}" {{ old('payment_mode') == $payment_mode ? 'selected' : '' }}>{{ $payment_mode }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="utr" class="form-label">UTR</label>
                    <input type="text" name="utr" id="utr" class="form-control" value="{{ old('utr') }}" required>
                </div>
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount</label>
                    <input type="number" name="amount" id="amount" class="form-control" value="{{ old('amount') }}" required>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>
        </div>
    </div>
    <!-- Merchant edit form -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEdit" aria-labelledby="offcanvasEditLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasEditLabel" class="offcanvas-title">Topup Request Edit Form</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0" id="edit_form_area">
            <div class="spinner-border spinner-grow-sm text-default m-auto" role="status">
                <span class="visually-hidden"></span>
            </div> Loading...
        </div>
    </div>
@endSection
@section('script_content')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script>
        $(document).on('change', 'select[name="bank"]', function() {
            let selectedOption = this.options[this.selectedIndex];
            let account_no = selectedOption.getAttribute('data-account_no');
            let ifsc = selectedOption.getAttribute('data-ifsc');
            $(this).closest('form').find('input[name="bank_account"]').val(account_no);
            $(this).closest('form').find('input[name="ifsc"]').val(ifsc);
        });
        // function fillBankDetails(elem) {
        //     let selectedOption = elem.options[elem.selectedIndex];
        //     let account_no = selectedOption.getAttribute('data-account_no');
        //     let ifsc = selectedOption.getAttribute('data-ifsc');
        //     $(elem).closest('form').find('input[name="bank_account"]').val(account_no);
        //     $(elem).closest('form').find('input[name="ifsc"]').val(ifsc);
        // }
        function filter_data() {
            if (event.key === "Enter") {
                document.getElementById('filter-data-search-form').submit();
            }
        }
        function getEditForm(request_id) {
            $.get(`{{ url('backend/merchants/topup_request_edit') }}/${request_id}`, function(res, status) {
                $("#edit_form_area").html(res);
            });
        }
    </script>
@endSection
