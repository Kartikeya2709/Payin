@extends('backend.layout.app')
@section('style_content')
@endSection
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
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span>Active Merchant</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2">{{ \App\Models\Merchant::where('status', 1)->count()}}</h4>
                                {{-- <small class="text-danger">(-14%)</small> --}}
                            </div>
                            {{-- <p class="mb-0">Last week analytics</p> --}}
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="bx bx-group bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span>Pending Merchant</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2">{{ \App\Models\Merchant::where('status', 0)->count()}}</h4>
                                {{-- <small class="text-success">(+42%)</small> --}}
                            </div>
                            {{-- <p class="mb-0">Last week analytics</p> --}}
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-warning">
                                <i class="bx bx-user-voice bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span>Wallet Balance</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2">₹ {{ \App\Models\Merchant::sum('balance')}}</h4>
                                {{-- <small class="text-success">(+42%)</small> --}}
                            </div>
                            {{-- <p class="mb-0">Last week analytics</p> --}}
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-info">
                                <i class="bx bx-wallet bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
                    <button class="btn btn-danger m-1" tabindex="0" onclick="window.location.href = '{{ url('backend/merchants/lists') }}'" aria-controls="" type="button">
                        <i class="bx bx-x-circle"></i>
                    </button>
                @endif
                @if(\App\Models\User::hasAccess('Merchant Add'))
                    <div class="dt-buttons btn-group flex-wrap m-1">
                        {{-- <button class="btn buttons-collection dropdown-toggle btn-label-secondary mx-3" tabindex="0" aria-controls="" type="button" aria-haspopup="dialog" aria-expanded="false"><span><i class="bx bx-export me-1"></i>Export</span></button> --}}
                        <button class="btn btn-secondary add-new btn-primary" tabindex="0" aria-controls="" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasAddUser"><span><i
                                    class="bx bx-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Add New
                                    Merchant</span></span></button>
                        <!-- <a href="{{ url('backend/merchants/add') }}" class="btn add-new btn-primary" type="button">
                            <i class="bx bx-plus me-0 me-sm-1"></i> Add New Merchant -->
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
                        <th>Merchant</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Website</th>
                        <th>Balance</th>
                        <th class="text-center">Wallet<br>Enable|Disable</th>
                        <th class="text-center">Enable|Disable</th>
                        <th class="text-center text-nowrap">Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if($merchants->isNotEmpty())
                        @php
                            $sno = ($merchants->currentPage() - 1) * $merchants->perPage() + 1;
                        @endphp
                        @foreach ($merchants as $merchant)
                            <tr class="even">
                                <td>
                                    <div class="d-flex justify-content-start align-items-center user-name">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3">
                                                <span class="avatar-initial rounded-circle bg-label-danger">{{ $merchant->name[0] }}</span>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column"><a href="{{ url('backend/merchants/view') }}/{{EncryptionHelper::encrypt($merchant->id)}}"
                                                class="text-body text-truncate"><span class="fw-medium">{{ $merchant->name }}</span></a><small class="text-muted">{{ $merchant->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="text-truncate d-flex align-items-center">{{ $merchant->phone }}</span></td>
                                <td><span class="fw-medium">{{ $merchant->email }}</span></td>
                                <td><span class="fw-medium">{{ $merchant->website }}</span></td>
                                <td><span class="fw-medium">{{ $merchant->balance }}</span></td>
                                <td class="text-center">
                                    <div class="form-check form-switch d-inline-block">
                                        <input class="form-check-input active-inactive-switch" type="checkbox" data-action-url="{{ url('backend/merchants/change_wallet_status/'.EncryptionHelper::encrypt($merchant->id)) }}" id="flexSwitchCheckCheckedWallet" @if($merchant->wallet_is_active) checked @endif {{ (!$merchant->approved_at ? 'disabled' : '') }}>
                                        <label class="form-check-label" for="flexSwitchCheckCheckedWallet"></label>
                                    </div>
                                </td>                                
                                <td class="text-center">
                                    <div class="form-check form-switch d-inline-block">
                                        <input class="form-check-input active-inactive-switch" type="checkbox" data-action-url="{{ url('backend/merchants/change_state/'.EncryptionHelper::encrypt($merchant->id)) }}" id="flexSwitchCheckChecked" @if($merchant->status == 1) checked @endif {{ (!$merchant->approved_at ? 'disabled' : '') }}>
                                        <label class="form-check-label" for="flexSwitchCheckChecked"></label>
                                    </div>

                                    {{-- @if($merchant->status == 0)

                                        <span class="badge bg-label-secondary">Inactive</span>
                                    @else
                                        <span class="badge bg-label-success">Active</span>
                                    @endif --}}
                                </td>
                                <td class="text-center text-nowrap">
                                    @if(!$merchant->approved_at)
                                        <span class="text-danger">Not Approved</span>
                                    @else
                                        <span class="text-success">Approved</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-inline-block text-nowrap">
                                        @if(\App\Models\User::hasAccess('Merchant Edit'))
                                            <a class="btn btn-sm btn-icon" href="{{ url('backend/merchants/edit') }}/{{EncryptionHelper::encrypt($merchant->id)}}" target="__blank"><i class="bx bx-edit"></i></a>
                                        @endif
                                        @if(\App\Models\User::hasAccess('Merchant View'))
                                            <a class="btn btn-sm btn-icon" href="{{ url('backend/merchants/view') }}/{{EncryptionHelper::encrypt($merchant->id)}}" target="__blank"><i class="bx bx-show"></i></a>
                                        @endif
                                        @if(\App\Models\User::hasAccess('Merchant Approve') && !$merchant->approved_at)
                                            <a class="btn btn-sm btn-primary" href="{{ url('backend/merchants/approve') }}/{{EncryptionHelper::encrypt($merchant->id)}}">Approve</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr><td class="text-danger" colspan="99">No Record Found</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-12 p-2">
        {{ $merchants->appends(Request::all())->links() }}
    </div>
    <!-- Merchant add form -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddUser" aria-labelledby="offcanvasAddUserLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasAddUserLabel" class="offcanvas-title">Add Merchant</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0"><input type="hidden" name="merchant" id="merchant" class="form-control" value="{{ old('merchant') }}" required>
            <form action="{{ url('backend/merchants/add') }}" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="addNewUserForm" novalidate="validate" method="post">
                @csrf
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="add-user-fullname">Full Name</label>
                    <input type="text" class="form-control" id="add-user-fullname" placeholder="Enter Name" name="name" aria-label="Enter Name">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="add-user-contact">Mobile</label>
                    <input type="text" id="add-user-contact" class="form-control"
                        placeholder="Enter Mobile" aria-label="Enter Mobile" name="phone">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="add-user-email">Email</label>
                    <input type="email" id="add-user-email" class="form-control"
                        placeholder="Enter Email" aria-label="Enter Email" name="email">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>
        </div>
    </div>
@endSection
@section('script_content')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script>
        function filter_data() {
            if (event.key === "Enter") {
                document.getElementById('filter-data-search-form').submit();
            }
        }
        /*function getEditMerchantForm(merchant_id) {
            $.get(`{{ url('backend/merchants/edit') }}/${merchant_id}`, function(res, status) {
                $("#user_edit_form_area").html(res);
            });
        }*/
       $(".active-inactive-switch").change(function() {
            const switchElement = $(this);
            const isActive = switchElement.is(':checked');
            let url = $(this).data('action-url') + "/" + (isActive ? "1" : "0");
            $.get(url, function(res, status) {
                alert_toast(res.message, res.status);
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
                switchElement.prop('checked', !isActive);
                // Display an alert or notification to the user
                alert_toast(message, 'error'); // Assuming 'alert_toast' accepts a message and a status like 'error'
            });
       });
    </script>
@endSection
