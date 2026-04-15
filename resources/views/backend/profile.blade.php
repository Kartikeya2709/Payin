@extends('backend.layout.app')
@section('style_content')
    <style>
        .code-container {
            padding: 20px;
            border-radius: 3px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            background-color: #f3f3f3;
            white-space: pre-wrap;
        }

        .json-key {
            color: #d63384;
            font-weight: bold;
        }

        .json-string {
            color: #007bff;
        }

        .json-number {
            color: #28a745;
        }

        .json-null {
            color: #6c757d;
            font-style: italic;
        }

        .php-key {
            color: #d63384;
            font-weight: bold;
        }

        .php-string {
            color: #007bff;
        }

        .php-number {
            color: #28a745;
        }

        .php-null {
            color: #6c757d;
            font-style: italic;
        }

        .keyword {
            color: #007bff;
            /* Blue for keywords */
        }

        .variable {
            color: #e83e8c;
            /* Pink for variables */
        }

        .function {
            color: #28a745;
            /* Green for function names */
        }

        .operator {
            color: #dc3545;
            /* Red for operators */
        }

        .comment {
            color: #6c757d;
            font-style: italic;
        }
    </style>
@endSection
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
    <div class="row">
        <div class="col-md-12">
            <div class="nav-align-top mb-4">
                <ul class="nav nav-pills flex-column flex-md-row mb-6" role="tablist">
                    <li class="nav-item"><a class="nav-link {{ $tab == 'tab1' ? 'active' : '' }}" data-bs-toggle="tab"
                            data-bs-target="#tab1" type="button" role="tab" aria-controls="Personal Information"
                            aria-selected="true"><i class="bx bx-user me-1_5"></i> Personal Information</a></li>
                </ul>
                </ul>
            </div>
            <div class="tab-content p-0">
                <div class="tab-pane fade {{ $tab == 'tab1' ? 'show active' : '' }}" id="tab1" role="tabpanel">
                    {{-- <div class="card mt-6">
                        <div class="card-body">
                            <div class="d-flex align-items-start align-items-sm-center gap-6 pb-4 border-bottom">
                                <img src="../assets/img/avatars/1.png" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded"
                                    id="uploadedAvatar">
                                <div class="button-wrapper m-3">
                                    <label for="upload" class="btn btn-primary me-3 mb-4" tabindex="0">
                                        <span class="d-none d-sm-block">Upload new photo</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        <input type="file" id="upload" class="account-file-input" hidden=""
                                            accept="image/png, image/jpeg">
                                    </label>
                                    <button type="button" class="btn btn-outline-secondary account-image-reset mb-4">
                                        <i class="bx bx-reset d-block d-sm-none"></i>
                                        <span class="d-none d-sm-block">Reset</span>
                                    </button>

                                    <div>Allowed JPG, GIF or PNG. Max size of 800K</div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <div class="card mb-3">
                        <div class="card-body col-md-12 p-4">
                            <form id="formAccountSettings" method="POST" enctype="multipart/form-data"
                                action="{{ url('backend/user/update_personal_info') }}">
                                <div class="g-6">
                                    @csrf
                                    <div class="mb-3 col-sm-12 col-md-7 col-lg-5">
                                        <label for="name" class="form-label">Full Name</label>
                                        <input type="text" id="name" name="name" class="form-control"
                                            value="{{ $profile_details->name }}" required>
                                    </div>
                                    <div class="mb-3 col-sm-6 col-md-5 col-lg-3">
                                        <label for="phone" class="form-label">Mobile</label>
                                        <input type="tel" id="phone" name="phone" class="form-control"
                                            value="{{ $profile_details->mobile }}" required>
                                    </div>
                                    <div class="mb-3 col-sm-6 col-md-6 col-lg-4">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" id="email" name="email" class="form-control"
                                            value="{{ $profile_details->email }}" required>
                                    </div>
                                </div>
                                <div class="mt-6">
                                    <button type="submit" class="btn btn-primary me-3 ladda-button"
                                        data-style="expand-right">Save changes</button>
                                    <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="card mb-3">
                        <h5 class="card-header">Password Reset</h5>
                        <div class="card-body">
                            <form id="formasswordReset" action="{{ url('backend/user/password_reset') }}" method="POST">
                                @csrf
                                <div class="mb-3 ol-sm-6 col-md-5 col-lg-3 form-password-toggle">
                                    <label for="signup_password" class="form-label">Password</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="signup_password" class="form-control" name="password"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                            aria-describedby="password" value="{{ old('password') }}" />
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                </div>
                                <div class="mb-3 ol-sm-6 col-md-5 col-lg-3 form-password-toggle">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                    <div class="input-group input-group-merge">
                                        <input type="password" id="confirmPassword" class="form-control"
                                            name="password_confirmation"
                                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                                            aria-describedby="password" />
                                        <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                    </div>
                                </div>
                                <div class="mb-3 form-check my-8 ms-2">
                                    <input class="form-check-input" type="checkbox" name="confirmation"
                                        id="confirmation">
                                    <label class="form-check-label" for="confirmation">I confirm pssword reset</label>
                                </div>
                                <button type="submit" class="btn btn-warning  ladda-button"
                                    data-style="expand-right">Reset Password</button>
                            </form>
                        </div>
                    </div>
                    {{-- <div class="card mb-3">
                        <h5 class="card-header">Delete Account</h5>
                        <div class="card-body">
                            <div class="mb-6 col-12 mb-0">
                                <div class="alert alert-warning">
                                    <h5 class="alert-heading mb-1">Are you sure you want to delete your account?</h5>
                                    <p class="mb-0">Once you delete your account, there is no going back. Please be certain.</p>
                                </div>
                            </div>
                            <form id="formAccountDeactivation">
                                <div class="form-check my-8 ms-2">
                                    <input class="form-check-input" type="checkbox" name="accountActivation"
                                        id="accountActivation">
                                    <label class="form-check-label" for="accountActivation">I confirm my account
                                        deactivation</label>
                                </div>
                                <button type="submit" class="btn btn-danger deactivate-account" disabled="">Deactivate
                                    Account</button>
                            </form>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </div>
@endSection
@section('script_content')
    <script>
        function getEditForm(ip_id) {
            $.get(`{{ url('merchant/ip_request') }}`, {
                'action': 'edit_form',
                'ip_id': ip_id
            }, function(res, status) {
                $("#edit_form_area").html(res);
            });
        }
    </script>
@endSection
