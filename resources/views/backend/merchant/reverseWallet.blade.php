@extends('backend.layout.app')
@section('style_content')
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
                    <button class="btn btn-danger m-1" tabindex="0" onclick="window.location.href = '{{ url('backend/merchants/revers_wallet') }}'" aria-controls="" type="button">
                        <i class="bx bx-x-circle"></i>
                    </button>
                @endif
                @if(Auth::check() && \App\Models\User::hasAccess('Reverse Wallet Request Store'))
                    <div class="dt-buttons btn-group flex-wrap m-1">
                        {{-- <button class="btn buttons-collection dropdown-toggle btn-label-secondary mx-3" tabindex="0" aria-controls="" type="button" aria-haspopup="dialog" aria-expanded="false"><span><i class="bx bx-export me-1"></i>Export</span></button> --}}
                        <button class="btn btn-secondary add-new btn-primary" tabindex="0" aria-controls="" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasAdd"><span><i
                                    class="bx bx-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Reverse Wallet</span></span></button>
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
                        <th>amount</th>
                        <th class="text-center">Status</th>
                        <th class="text-nowrap">remark</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sno = ($walletReverseLists->currentPage() - 1) * $walletReverseLists->perPage() + 1;
                    @endphp
                    @forelse ($walletReverseLists as $request)
                        @php
                            $merchant = \App\Models\Merchant::find($request->merchant_id);
                        @endphp
                    <tr>
                        <td>{{ $sno++ }}</td>
                        <td class="text-nowrap">{{ $merchant ? ucwords($merchant->name) : '--' }}</td>
                        <td class="text-nowrap">{{ $request->amount }}</td>
                        <td class="text-center">
                            @if($request->status == 0)
                                <span class="badge bg-label-secondary">Pending</span>
                            @elseif($request->status == 1)
                                <span class="badge bg-label-success">Returned</span>
                            @elseif($request->status == 2) 
                                <span class="badge bg-label-danger">Cancel</span>
                            @endif
                        </td>
                        <td class="text-nowrap">{{ $request->remark }}</td>
                        <td class="text-center">
                            <div class="d-inline-block text-nowrap">
                                @if((\App\Models\User::hasAccess('Reverse Wallet Request Approve') || \App\Models\User::hasAccess('Reverse Wallet Request Cancel')) && !$request->status)
                                    @if(\App\Models\User::hasAccess('Reverse Wallet Request Approve'))
                                        <button class="btn btn-primary btn-sm ladda-button" data-style="expand-right" onclick="location.href='{{ url('backend/merchants/reverse_wallet_approve/' . $request->id) }}'">Approve</button>
                                    @endif
                                    @if(\App\Models\User::hasAccess('Reverse Wallet Request Cancel'))
                                        <button class="btn btn-danger btn-sm ladda-button" data-style="expand-right" onclick="location.href='{{ url('backend/merchants/reverse_wallet_cancel/'.$request->id) }}'">Reject</button>
                                    @endif
                                @else
                                    <i class="bx bx-no-entry me-0 me-sm-1"></i>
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
        {{ $walletReverseLists->appends(Request::all())->links() }}
    </div>
    <!-- Merchant add form -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAdd" aria-labelledby="offcanvasAddLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasAddLabel" class="offcanvas-title">Reverse Wallet Form</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            <form action="{{ url('backend/merchants/reverse_wallet_store') }}" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="addNewUserForm" novalidate="validate" method="post" enctype='multipart/form-data'>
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
                    <label for="amount" class="form-label">Account</label>
                    <input type="text" name="amount" id="amount" class="form-control" value="{{old('amount')}}" required placeholder="Amount">
                </div>
                <div class="mb-3">
                    <label for="remark" class="form-label">Remark</label>
                    <textarea type="text" name="remark" id="remark" class="form-control" required placeholder="Remark">{{old('remark')}}</textarea>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>
        </div>
    </div>
@endSection
@section('script_content')
    <script>
        function filter_data() {
            if (event.key === "Enter") {
                document.getElementById('filter-data-search-form').submit();
            }
        }
    </script>
@endSection
