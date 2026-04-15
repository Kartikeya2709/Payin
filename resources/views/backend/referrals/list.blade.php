@extends('backend.layout.app')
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
                            <span>Active Referral</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2">{{ \App\Models\Referral::where('status', 1)->count()}}</h4>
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
                            <span>Pending Referral</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2">{{ \App\Models\Referral::where('status', 0)->count()}}</h4>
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
                    <button class="btn btn-danger m-1" tabindex="0" onclick="window.location.href = '{{ url('backend/referrals/lists') }}'" aria-controls="" type="button">
                        <i class="bx bx-x-circle"></i>
                    </button>
                @endif
                @if(\App\Models\User::hasAccess('Referral Add'))
                    <div class="dt-buttons btn-group flex-wrap m-1">
                        {{-- <button class="btn buttons-collection dropdown-toggle btn-label-secondary mx-3" tabindex="0" aria-controls="" type="button" aria-haspopup="dialog" aria-expanded="false"><span><i class="bx bx-export me-1"></i>Export</span></button> --}}
                        <button class="btn btn-secondary add-new btn-primary" tabindex="0" aria-controls="" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasAddUser"><span><i
                                    class="bx bx-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Add New
                                    referral</span></span></button>
                    </div>
                @endif
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-users table border-top dataTable no-footer dtr-column" id=""
                aria-describedby="">
                <thead>
                    <tr>
                        <th>Referral</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if($referrals->isNotEmpty())
                        @foreach ($referrals as $referral)
                            <tr class="even">
                                <td>
                                    <div class="d-flex justify-content-start align-items-center user-name">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3">
                                                <span class="avatar-initial rounded-circle bg-label-danger">{{ $referral->name[0] }}</span>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            {{-- <a href="app-user-view-account.html" class="text-body text-truncate"> --}}
                                                <span class="fw-medium">{{ $referral->name }}</span>
                                            {{-- </a> --}}
                                                <small class="text-muted">{{ $referral->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="text-truncate d-flex align-items-center">{{ $referral->mobile }}</span></td>
                                <td><span class="fw-medium">{{ $referral->email }}</span></td>
                                <td><span class="fw-medium">{{ $referral->address }}</span></td>
                                <td>
                                    @if($referral->status == 0)
                                        <span class="badge bg-label-secondary">Inactive</span>
                                    @else
                                        <span class="badge bg-label-success">Active</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-inline-block text-nowrap">
                                        @if(\App\Models\User::hasAccess('Referral Edit'))
                                            <button class="btn btn-sm btn-icon" onclick="getEditMerchantForm({{$referral->id}})" tabindex="0" aria-controls="" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEditUser"><i class="bx bx-edit"></i></button>
                                        @endif
                                        <button class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded me-2"></i></button>
                                        <div class="dropdown-menu dropdown-menu-end m-0">
                                            <!-- <a href="app-user-view-account.html" class="dropdown-item">View</a> -->
                                            <span class="dropdown-item btn btn-link" onclick="resetPassword({{$referral->id}})" tabindex="0" aria-controls="" data-bs-toggle="offcanvas" data-bs-target="#offcanvasResetPassword">Reset Password</span>
                                        </div>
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
        {{ $referrals->appends(Request::all())->links() }}
    </div>
    <!-- referral add form -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddUser" aria-labelledby="offcanvasAddUserLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasAddUserLabel" class="offcanvas-title">Add Referral</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            <form action="{{ url('backend/referral/add') }}" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="addNewUserForm" novalidate="validate" method="post">
                @csrf
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="add-user-fullname">Full Name</label>
                    <input type="text" class="form-control" id="add-user-fullname" placeholder="Enter Name" value="{{ old('name') }}" name="name" aria-label="Enter Name">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="add-user-contact">Mobile</label>
                    <input type="text" id="add-user-contact" class="form-control"
                        placeholder="Enter Mobile" aria-label="Enter Mobile" value="{{ old('phone') }}" name="phone">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="add-user-email">Email</label>
                    <input type="email" id="add-user-email" class="form-control"
                        placeholder="Enter Email" aria-label="Enter Email" value="{{ old('email') }}" name="email">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="edit-referral-address">address</label>
                    <input type="text" id="edit-referral-address" class="form-control"
                        placeholder="Enter address" aria-label="Enter Address" value="{{ old('address') }}" name="address">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label for="state" class="form-label">State</label>
                    <select id="state" name="state" class="form-select" required
                        onchange="getDistricts(this.value, '#district')">
                        <option value="">Select State</option>
                        @foreach ($states as $state)
                            <option value="{{ $state->numeric_code }}"
                                {{ $state->numeric_code == old('state') ? 'selected' : '' }}>
                                {{ $state->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label for="district" class="form-label">District</label>
                    <select id="district" name="district" class="form-select" required>
                        <option value="">Select District</option>
                    </select>
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="edit-referral-pincode">pincode</label>
                    <input type="text" id="edit-referral-pincode" class="form-control"
                        placeholder="Enter pincode" aria-label="Enter pincode" value="{{ old('pincode') }}" name="pincode">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-sm-6">
                        <label class="form-label" for="user-plan">Select Status</label>
                        <select id="user-plan" name="status" class="form-select">
                            <option value="">Select Status</option>
                            <option value="0">Inactive</option>
                            <option value="1">Active</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>
        </div>
    </div>
    <!-- referral edit form -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEditUser" aria-labelledby="offcanvasEditUserLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasEditUserLabel" class="offcanvas-title">Add referral</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0" id="user_edit_form_area">
            <div class="spinner-border spinner-grow-sm text-default m-auto" role="status">
                <span class="visually-hidden"></span>
            </div> Loading...
        </div>
    </div>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasResetPassword" aria-labelledby="offcanvasResetPasswordLabel">
        <div class="offcanvas-header">
            <h5 id="offcanvasResetPasswordLabel" class="offcanvas-title">Reset Password</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0" id="user_password_reset_form_area">
            <form action="{{ url('backend/referrals/reset_password') }}" class="pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="reset_password_form" novalidate="validate" method="get">
                <input type="hidden" class="form-control" id="reset_referral_id" value="" name="referral_id">
                <div class="mb-3 form-password-toggle">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group input-group-merge">
                    <input
                        type="password"
                        id="password"
                        class="form-control"
                        name="password"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        aria-describedby="password" />
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                    </div>
                </div>
                <div class="mb-3 form-password-toggle">
                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                    <div class="input-group input-group-merge">
                    <input
                        type="password"
                        id="confirmPassword"
                        class="form-control"
                        name="password_confirmation"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        aria-describedby="password" />
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                    </div>
                </div>
                <button type="submit" id="signup-btn" class="btn btn-success mb-1 w-100 ladda-button" data-style="expand-right">Reset</button>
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
        function getEditMerchantForm(referral_id) {
            $.get(`{{ url('backend/referral/edit') }}/${referral_id}`, function(res, status) {
                $("#user_edit_form_area").html(res);
            });
        }
        function resetPassword(referral_id) {
            $("#reset_referral_id").val(referral_id);
        }
        $("#reset_password_form").submit(function(event) {
            event.preventDefault();
            $("#signup-btn").html(`<div class="spinner-border text-default m-auto" role="status" style="height: 1.5em;width: 1.5em;">
                <span class="visually-hidden">Loading...</span>
            </div>`);
            var form_data = $("#reset_password_form").serialize();
            $.get(`{{ url('backend/referrals/reset_password') }}`, form_data, function(res) {
                // var res = JSON.parse(res);
                alert_toast(res.message ,res.status);
                if(res.status == "success") {
                    $("#offcanvasResetPassword .btn-close").trigger('click');
                }
            }).done(function() {
                $("#signup-btn").html(`Reset`);
            });
        });
        $(document).ready(function() {
            // Check if a state is already selected
            let selectedState = $('#state').val();
            if (selectedState) {
                // Trigger getDistricts with the preselected state value
                getDistricts(selectedState, '#district');
            }
        });

        function getDistricts(state_code, target_elme) {
            district = '';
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
    </script>
@endSection
