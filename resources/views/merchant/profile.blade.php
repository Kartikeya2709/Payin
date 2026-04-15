@extends('merchant.layout')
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
            color: #007bff; /* Blue for keywords */
        }
        .variable {
            color: #e83e8c; /* Pink for variables */
        }
        .function {
            color: #28a745; /* Green for function names */
        }
        .operator {
            color: #dc3545; /* Red for operators */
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
                    <li class="nav-item"><a class="nav-link {{ $tab == 'tab2' ? 'active' : '' }}" data-bs-toggle="tab"
                            data-bs-target="#tab2" type="button" role="tab" aria-controls="API KEY"
                            aria-selected="true"><i class="bx bx-key me-1_5"></i> API KEY</a></li>
                    <li class="nav-item"><a class="nav-link {{ $tab == 'tab3' ? 'active' : '' }}" data-bs-toggle="tab"
                            data-bs-target="#tab3" type="button" role="tab" aria-controls="Webhook"
                            aria-selected="true"><i class="bx bx-cog me-1_5"></i> Webhook Configuration</a></li>
                    <li class="nav-item"><a class="nav-link {{ $tab == 'tab4' ? 'active' : '' }}" data-bs-toggle="tab"
                            data-bs-target="#tab4" type="button" role="tab" aria-controls="API Document"
                            aria-selected="true"><i class="bx bx-file me-1_5"></i> API Document</a></li>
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
                                action="{{ url('merchant/update_personal_info') }}">
                                <div class="g-6">
                                    @csrf
                                    <div class="mb-3 col-sm-12 col-md-7 col-lg-5">
                                        <label for="name" class="form-label">Full Name</label>
                                        <input type="text" id="name" name="name" class="form-control"
                                            value="{{ $merchant_details->name }}" required>
                                    </div>
                                    <div class="mb-3 col-sm-6 col-md-5 col-lg-3">
                                        <label for="phone" class="form-label">Mobile</label>
                                        <input type="tel" id="phone" name="phone" class="form-control"
                                            value="{{ $merchant_details->phone }}" required>
                                    </div>
                                    <div class="mb-3 col-sm-6 col-md-6 col-lg-4">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" id="email" name="email" class="form-control"
                                            value="{{ $merchant_details->email }}" required>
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
                            <form id="formasswordReset" action="{{ url('merchant/password_reset') }}" method="POST">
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
                <div class="tab-pane fade {{ $tab == 'tab2' ? 'show active' : '' }}" id="tab2" role="tabpanel">
                    <div class="card mb-3">
                        <div class="card-body col-md-12 p-4">
                            <form id="APIForm" enctype="multipart/form-data"
                                action="{{ url('merchant/merchant_api_key_generate') }}" method="POST">
                                <div class="row">
                                    @csrf
                                    <input type="hidden" name="api_id"
                                        value="{{ $api_credentials ? $api_credentials->id : '' }}" />
                                    <div class="mb-3 col-12">
                                        <button type="submit" class="btn btn-primary me-3 ladda-button"
                                            data-style="expand-right">{{ $api_credentials ? 'Regenerate' : 'Generate' }}
                                            Key</button>
                                    </div>
                                </div>
                            </form>
                            <hr class="my-4">
                            <div class="row">
                                <div class="mb-3 col-12">
                                    <span class="d-inline-block" style="width: 100px;">API KEY </span> : <span
                                        class="text-primary px-2 py-1">{{ $api_credentials ? $api_credentials->api_key : 'NA' }}</span>
                                </div>
                                <div class="mb-3 col-12">
                                    <span class="d-inline-block" style="width: 100px;">SECRET KEY </span> : <span
                                        class="text-primary px-2 py-1">{{ $api_credentials ? $api_credentials->secret_key : 'NA' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade {{ $tab == 'tab3' ? 'show active' : '' }}" id="tab3" role="tabpanel">
                    <div class="card mb-3">
                        <div class="card-body col-md-12 p-4">
                            <form id="webhook_Form" enctype="multipart/form-data"
                                action="{{ url('merchant/webhook_config') }}" method="POST">
                                <div class="row">
                                    @csrf
                                    <input type="hidden" name="webhook_id"
                                        value="{{ $webhook ? $webhook->id : '' }}" />
                                    <div class="mb-3 col-sm-12 col-md-7 col-lg-5">
                                        <label for="webhook_url" class="form-label">Webhook URL</label>
                                        <input type="text" id="webhook_url" name="webhook_url" class="form-control"
                                            value="{{ $webhook ? $webhook->webhook_url : '' }}" required>
                                    </div>
                                    <div class="mb-3 col-sm-12 col-md-7 col-lg-5">
                                        <label for="webhook_url" class="form-label">Website</label>
                                        <input type="text" id="webhook_url" name="webhook_url" class="form-control"
                                            value="{{ $webhook ? $webhook->webhook_url : '' }}" required>
                                    </div>
                                    <!-- <div class="mb-3 col-sm-6 col-md-5 col-lg-5">
                                        <label for="secret_key" class="form-label">Secret Key</label>
                                        <input type="tel" id="secret_key" name="secret_key" class="form-control"
                                            value="{{ $webhook ? $webhook->secret_key : '' }}" required>
                                    </div> -->
                                    @if ($webhook)
                                        <div class="mb-3 col-sm-6 col-md-5 col-lg-2">
                                            <label for="" class="form-label">Status</label>
                                            <div class="mt-2">
                                                @if ($webhook->approved_at && $webhook->status)
                                                    <span class="text-success py-2">Approved</span>
                                                @else
                                                    <span class="text-danger py-2">Not Approve</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </form>
                            <div class="row">
                                <div class="mb-3 col-12">
                                    @if ($webhook)
                                        <form class="d-inline-block" id="delete_webhook" enctype="multipart/form-data"
                                            action="{{ url('merchant/webhook_delete/' . $webhook->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-danger delete_action_btn ladda-button"
                                                form="delete_webhook" data-style="expand-right">Delete</button>
                                        </form>
                                    @endif
                                    <button type="submit" class="btn btn-primary ladda-button" form="webhook_Form"
                                        data-style="expand-right">{{ $webhook ? 'Update' : 'Save' }}</button>
                                    <button type="reset" class="btn btn-outline-secondary"
                                        form="webhook_Form">Cancel</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="tab-pane fade {{ $tab == 'tab4' ? 'show active' : '' }}" id="tab4" role="tabpanel">
                    <div class="card mb-3">
                        <div class="card-body col-md-12 p-4">
                            <h4 class="text-dark">Fund Transfer API Documentation</h4>
                            @if(env('APP_ENV') === "production") 
                                <p><u class="bg-info text-white p-2">Base Url: https://api-staging.neoforte.org</u></p>
                            @else
                                <p><u class="bg-info text-white p-2">Base Url: https://api.neoforte.org</u></p> 
                            @endif
                            <p>
                            <h5 class="text-dark">1. Fund Transfer</h5>
                            <div class="m-3">
                                <p>
                                    This API facilitates secure fund transfers by accepting encrypted data and associated
                                    keys for processing.
                                </p>
                                <p class="text-primary">Endpoint</p>
                                <p>POST: {base_url}/api/v1/payout/fundTransfer</p> 

                                <p class="text-primary">Supported Payout Modes</p>
                                <p>
                                    <ul>
                                        <li>IMPS, NEFT, UPI</li>
                                    </ul>
                                </p>
                                <p class="text-primary">Fund transfer status are as :</p>
                                <p>
                                    <ul>
                                        <li>pending</li>
                                        <li>failed</li>
                                        <li>processing</li>
                                        <li>success</li>
                                        <li>reversed</li>
                                    </ul>
                                </p>
                                <p class="text-primary">Header</p>
                                <p>
                                <ol type="i">
                                    <li><b>api-Key</b> : (string, required)
                                        <ul>
                                            <li>Description: The API key required for authentication.</li>
                                            <li>Example: D0P7q5xaDuNxTRkkyvKY3MkJWAp8axDa5H</li>
                                        </ul>
                                    </li>
                                    <li><b>Content-Type</b> (string, required)
                                        <ul>
                                            <li>Description: Specifies the format of the data being sent.</li>
                                            <li>Value: application/json</li>
                                        </ul>
                                    </li>
                                </ol>
                                </p>
                                <p class="text-primary">Request Body</p>
                                <p>The request body must be sent in JSON format and include the following fields:</p>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm">
                                        <tr>
                                            <th>Field</th>
                                            <th>Type</th>
                                            <th>Required</th>
                                            <th>Description</th>
                                        </tr>
                                        <tr>
                                            <td>encdata</td>
                                            <td>string</td>
                                            <td>Yes</td>
                                            <td>The encrypted data containing transfer details.</td>
                                        </tr>
                                        <tr>
                                            <td>key</td>
                                            <td>string</td>
                                            <td>Yes</td>
                                            <td>The encryption key used to decrypt the encdata payload.</td>
                                        </tr>
                                        <tr>
                                            <td>Iv</td>
                                            <td>string</td>
                                            <td>Yes</td>
                                            <td>The initialization vector used for the decryption process.</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="code-container my-2">
                                    <pre>
    {
        <span class="json-key">"encdata"</span>: <span class="json-string">"8RNI8Be5DdXDxrvAUawo5/L7yGp9ExFaqYqkAFPobEoQiVwQFfgjRJub56FYi6R7R80LELibA
        UHd5Im19pTWhGRHpG0SDwyDB/XCaHrcbBNK46AlwJ4g6YZdgI+pUCyBVZG14eTNe+upU+m0+7A8Pb
        lCfpqc8EJdwKp9HHOnxJAqb1Bhw/ET2Iag1dNVood7mW2ei7Fx3HldU9fTcu66LDWm1b7Et/FhRAM1/
        YXZ7T2CWyvmVIGe35CFg/F59hKvz9DaJsCvwbN7g71IfF1ijQwmfhYDrtEjX4U2HJGmlWVY4FM+j2mTS3
        2goUwwUo2FAiBtUCSpuUU/xXTzipsplyZ3G1zP1DmR7c1RTIZ7axeDAaOoGCyt/CORUerZQcOa3RC1FK
        z+X2u6gdhBHho/s727qVqqZx9DrQyNSJcZXSPVCVz8sj7InAjhf00ZVzZm"</span>,
        <span class="json-key">"iv"</span>: <span class="json-string">"0b88ad32f2ae6a9a"</span>
    }
</pre>
                                    </p>
                                </div>
                                <p class="text-primary">Response</p>
                                <p>The API will return a response indicating the status of the fund transfer.</p>
                                <div class="px-2">
                                    <p class="text-primary">On Success</p>
                                    <ul>
                                        <li><b>Status Code</b> : 200 OK</li>
                                        <li><b>Content-Type</b> : application/json</li>
                                        <li><b>Body</b>: 
                                            <div class="code-container my-2">
                                                <pre>
    {
    <span class="json-key">"status"</span>: <span class="json-string">"success"</span>,
    <span class="json-key">"message"</span>: <span class="json-string">"Fund transfer request accepted"</span>,
    <span class="json-key">"data"</span>: {
        <span class="json-key">"merchant_reference_id"</span>: <span class="json-string">"test12353633"</span>,
        <span class="json-key">"amount"</span>: <span class="json-number">1000</span>,
        <span class="json-key">"currency"</span>: <span class="json-string">"INR"</span>,
        <span class="json-key">"status"</span>: <span class="json-string">"processing"</span>,
        <span class="json-key">"purpose"</span>: <span class="json-string">"payout"</span>,
        <span class="json-key">"mode"</span>: <span class="json-string">"NEFT"</span>,
        <span class="json-key">"utr"</span>: <span class="json-null">null</span>,
        <span class="json-key">"narration"</span>: <span class="json-string">"PAYKIO Fund Transfer"</span>
    },
    <span class="json-key">"errors"</span>: <span class="json-null">null</span>
    }
</pre>
                                            </div>
                                        </li>
                                    </ul>
                                    <p class="text-primary">On Error</p>
                                    <ul>
                                        <li><b>Status Code</b> : 400|401|500</li>
                                        <li><b>Content-Type</b> : application/json</li>
                                        <li><b>Body</b>: 
                                            <div class="code-container my-2">
                                                <pre>
    {
    <span class="json-key">"status"</span>: <span class="json-string">"error"</span>,
    <span class="json-key">"message"</span>: <span class="json-string">"Failed to validate secret key."</span>,
    <span class="json-key">"data"</span>: <span class="json-null">null</span>,
    <span class="json-key">"errors"</span>: <span class="json-null">null</span>
    }
</pre>
                                            </div>
                                        </li>
                                    </ul>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm">
                                            <tr>
                                                <th>Status Code</th>
                                                <th>Description</th>
                                            </tr>
                                            <tr>
                                                <td>400</td>
                                                <td>Bad Request (invalid input)</td>
                                            </tr>
                                            <tr>
                                                <td>401</td>
                                                <td>Unauthorized (invalid API key)</td>
                                            </tr>
                                            <tr>
                                                <td>500</td>
                                                <td>Internal Server Error</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <p class="text-primary mt-3">Sample Data</p>
                                <div class="px-2">
                                    <h6><u>mode : UPI</u></h6>
                                    <div class="code-container my-2">
<pre>
    $encdata = [
        <span class="php-key">"ben_name"</span> => <span class="php-string">"Gaurav Kumar"</span>,
        <span class="php-key">"ben_phone_number"</span> => <span class="php-string">"9876543210"</span>,
        <span class="php-key">"ben_vpa_address"</span> => <span class="php-string">"gauravkumar@exampleupi"</span>,
        <span class="php-key">"amount"</span> => <span class="php-string">"100"</span>,
        <span class="php-key">"merchant_reference_id"</span> => <span class="php-string">"test123"</span>,
        <span class="php-key">"transfer_type"</span> => <span class="php-string">"UPI"</span>,
        <span class="php-key">"apicode"</span> => <span class="php-number">810</span>,
        <span class="php-key">"narration"</span>: <span class="php-string">"PAYKIO Fund Transfer"</span>
        <span class="php-key">"signature"</span> => <span class="php-null">null</span>,
    ];
</pre>
                                    </div>
                                    <h6><u>Other Modes (e.g., IMPS)</u></h6>
                                    <div class="code-container my-2">
<pre>
    $encdata = [
        <span class="php-key">"ben_name"</span> => <span class="php-string">"Gaurav Kumar"</span>,
        <span class="php-key">"ben_phone_number"</span> => <span class="php-string">"9876543210"</span>,
        <span class="php-key">"ben_account_number"</span> => <span class="php-string">"1121431121541121"</span>,
        <span class="php-key">"ben_ifsc"</span> => <span class="php-string">"HDFC0001234"</span>,
        <span class="php-key">"ben_bank_name"</span> => <span class="php-string">"hdfc"</span>,
        <span class="php-key">"amount"</span> => <span class="php-string">"100"</span>,
        <span class="php-key">"merchant_reference_id"</span> => <span class="php-string">"test123"</span>,
        <span class="php-key">"transfer_type"</span> => <span class="php-string">"IMPS"</span>,
        <span class="php-key">"apicode"</span> => <span class="php-number">810</span>,
        <span class="php-key">"narration"</span>: <span class="php-string">"PAYKIO Fund Transfer"</span>
        <span class="php-key">"signature"</span> => <span class="php-placeholder">null</span>,
    ];
</pre>
                                    </div><p class="mt-4 mb-2">
                                <b>Note : </b> <p>secrete_key = ND5i76W5j3cWxEwUvpTaJmyn6KEisL6BJOBYf251DGzV6ec3ODxC9PXkUWyRr97y </p>
                                    <p>$signature = <span class="php-function">hash</span>(<span class="php-string">'sha256'</span>, <span class="php-string">'{ben_name}-{ben_phone_number}-{ben_account_number}{ben_ifsc}-{ben_bank_name}-{amount}-{merchant_reference_id}-{transfer_type}-{apicode}-{narration}</span>{secrete_key}');</p>
                                    <p>$signature = <span class="php-function">hash</span>(<span class="php-string">'sha256'</span>, <span class="php-string">'Gaurav Kumar-9876543210-1121431121541121-HDFC0001234-hdfc-100-test123-IMPS-810-PAYKIO Fund Transfer</span>ND5i76W5j3cWxEwUvpTaJmyn6KEisL6BJOBYf251DGzV6ec3ODxC9PXkUWyRr97y');</p>
                                </p>
                                </div>
                            </div>
                            <h5 class="text-dark">2. Fund Transfer Check Status</h5>
                            <div class="m-3">
                                <p class="text-primary">Endpoint</p>
                                    <p>POST: {base_url}/api/v1/payout/transactionStatus</p>
                                    <p class="text-primary">Header</p>
                                    <p>
                                    <ol type="i">
                                        <li><b>api-Key</b> : (string, required)
                                            <ul>
                                                <li>Description: The API key required for authentication.</li>
                                                <li>Example: D0P7q5xaDuNxTRkkyvKY3MkJWAp8axDa5H</li>
                                            </ul>
                                        </li>
                                        <li><b>Content-Type</b> (string, required)
                                            <ul>
                                                <li>Description: Specifies the format of the data being sent.</li>
                                                <li>Value: application/json</li>
                                            </ul>
                                        </li>
                                    </ol>
                                    </p>
                                    <p class="text-primary">Request Body</p>
                                    <div class="code-container my-2">
                                        <pre>
    {
        <span class="json-key">"merchant_reference_id"</span>: <span class="json-string">"test123"</span>
    }
</pre>
                                        </p>
                                    </div>
                                    <p class="text-primary">Response</p>
                                    <div class="px-2">
                                        <p class="text-primary">On Success</p>
                                        <ul>
                                            <li><b>Status Code</b> : 200 OK</li>
                                            <li><b>Content-Type</b> : application/json</li>
                                            <li><b>Body</b>: 
                                                <div class="code-container my-2">
                                                    <pre>
    {
    <span class="json-key">"status"</span>: <span class="json-string">"success"</span>,
    <span class="json-key">"message"</span>: <span class="json-string">"Payout request status fetched successfully"</span>,
    <span class="json-key">"data"</span>: {
        <span class="json-key">"merchant_reference_id"</span>: <span class="json-string">"test12353633"</span>,
        <span class="json-key">"amount"</span>: <span class="json-number">1000</span>,
        <span class="json-key">"status"</span>: <span class="json-string">"processing"</span>,
        <span class="json-key">"mode"</span>: <span class="json-string">"NEFT"</span>,
        <span class="json-key">"utr"</span>: <span class="json-null">null</span>
    },
    <span class="json-key">"errors"</span>: <span class="json-null">null</span>
    }
</pre>
                                                </div>
                                            </li>
                                        </ul>
                                        <p class="text-primary">On Error</p>
                                        <ul>
                                            <li><b>Status Code</b> : 400|401|500</li>
                                            <li><b>Content-Type</b> : application/json</li>
                                            <li><b>Body</b>: 
                                                <div class="code-container my-2">
                                                    <pre>
    {
        <span class="json-key">"status"</span>: <span class="json-string">"error"</span>,
        <span class="json-key">"message"</span>: <span class="json-string">"Failed"</span>,
        <span class="json-key">"data"</span>: <span class="json-null">null</span>,
        <span class="json-key">"errors"</span>: {
            <span class="json-key">"code"</span>: <span class="json-string">"BAD_REQUEST_ERROR"</span>,
            <span class="json-key">"description"</span>: <span class="json-string">"The id provided does not exist"</span>,
            <span class="json-key">"source"</span>: <span class="json-string">"business"</span>,
            <span class="json-key">"step"</span>: <span class="json-null">null</span>,
            <span class="json-key">"reason"</span>: <span class="json-string">"input_validation_failed"</span>,
            <span class="json-key">"metadata"</span>: <span class="json-array">[]</span>
        }
    }
</pre>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </p>
                            </div>
                            <h5 class="text-dark">3. Fund Transfer Webhook</h5>
                            <div class="m-3">
                                <p class="text-primary">Response</p>
                                <div class="px-2">
                                    <div class="code-container my-2">
                                        <pre>
    {
        <span class="json-key">"data"</span>: <span class="json-string">"sHwbE6boBdx1A4uho7gspUY96m5dq2QcYsgfDZAic4brcL9I1s9T5ED4BrDRa5OKCf/sIDCg6QpNPgdaEyshUOhbz0WvKqYF2IoXETvvRaPJVL00bZduKaAtriBQHoDY"</span>,
        <span class="json-key">"iv"</span>: <span class="json-string">"Me1oBAA9N0wfFBDV"</span>
    }
</pre>
                                    </div>
                                </div>
                                <p class="text-primary mt-3">Sample Data</p>
                                <div class="px-2">
                                    <div class="code-container">
                                        <pre>
    {
        <span class="json-key">"data"</span>: {
            <span class="json-key">"merchant_reference_id"</span>: <span class="json-string">"test1235353"</span>,
            <span class="json-key">"utr"</span>: <span class="json-null">null</span>,
            <span class="json-key">"amount"</span>: <span class="json-number">100</span>,
            <span class="json-key">"status"</span>: <span class="json-string">"pending"</span>
        },
        <span class="json-key">"iv"</span>: <span class="json-string">"pdy4Z8nBUQ5iaNaz"</span>
    }
                                        </pre>
                                    </div>
                                </div>
                            </div> 
                            <h5 class="text-dark">4. Balance Check</h5>
                            <div class="m-3">
                                <p class="text-primary">Endpoint</p>
                                    <p>GET: {base_url}/api/v1/account/balance</p>
                                    <p class="text-primary">Header</p>
                                    <p>
                                    <ol type="i">
                                        <li><b>api-Key</b> : (string, required)
                                            <ul>
                                                <li>Description: The API key required for authentication.</li>
                                                <li>Example: D0P7q5xaDuNxTRkkyvKY3MkJWAp8axDa5H</li>
                                            </ul>
                                        </li>
                                        <li><b>Content-Type</b> (string, required)
                                            <ul>
                                                <li>Description: Specifies the format of the data being sent.</li>
                                                <li>Value: application/json</li>
                                            </ul>
                                        </li>
                                    </ol>
                                    </p>
                                    <p class="text-primary">Response</p>
                                    <div class="px-2">
                                        <p class="text-primary">On Success</p>
                                        <ul>
                                            <li><b>Status Code</b> : 200 OK</li>
                                            <li><b>Content-Type</b> : application/json</li>
                                            <li><b>Body</b>: 
                                                <div class="code-container my-2">
                                                    <pre>
    {
    <span class="json-key">"status"</span>: <span class="json-string">"success"</span>,
    <span class="json-key">"message"</span>: <span class="json-string">"Balnace fetched successfully"</span>,
    <span class="json-key">"data"</span>: {
        <span class="json-key">"balance"</span>: <span class="json-number">3720.51</span>,
    },
    <span class="json-key">"errors"</span>: <span class="json-null">null</span>
    }
</pre>
                                                </div>
                                            </li>
                                        </ul>
                                        <p class="text-primary">On Error</p>
                                        <ul>
                                            <li><b>Status Code</b> : 400|401|500</li>
                                            <li><b>Content-Type</b> : application/json</li>
                                            <li><b>Body</b>: 
                                                <div class="code-container my-2">
                                                    <pre>
    {
        <span class="json-key">"status"</span>: <span class="json-string">"error"</span>,
        <span class="json-key">"message"</span>: <span class="json-string">"Failed"</span>,
        <span class="json-key">"data"</span>: <span class="json-null">null</span>,
        <span class="json-key">"errors"</span>: <span class="json-string">[
            "Sorry!, we could not process your request. Failed to find credential to serve you."
        ]</span>
    }
</pre>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </p>
                            </div>

                            <h5 class="text-dark">How It Works</h5>
                            <ol>
                                <li><strong>Encryption:</strong>
                                    <ul>
                                        <li>Uses the <code>openssl_encrypt</code> function with the AES-256-CBC encryption method.</li>
                                        <li>The input string is encrypted using a provided key and initialization vector (<code>iv</code>).</li>
                                        <li>The resulting raw binary output is encoded using Base64 for safe transport.</li>
                                    </ul>
                                </li>
                                <li><strong>Decryption:</strong>
                                    <ul>
                                        <li>Reverses the process by decoding the Base64 string.</li>
                                        <li>Uses the <code>openssl_decrypt</code> function with the same encryption method, key, and <code>iv</code>.</li>
                                    </ul>
                                </li>
                                <li><strong>Input Parameters:</strong>
                                    <ul>
                                        <li><code>$action</code>: <code>encrypt</code> or <code>decrypt</code> to specify the desired operation.</li>
                                        <li><code>$string</code>: The plaintext (for encryption) or Base64-encoded ciphertext (for decryption).</li>
                                        <li><code>$key</code>: The encryption key.</li>
                                        <li><code>$iv</code>: The initialization vector.</li>
                                    </ul>
                                </li>
                                <li><strong>Return Value:</strong>
                                    <ul>
                                        <li>Encrypted Base64 string or decrypted plaintext.</li>
                                    </ul>
                                </li>
                            </ol>
                            <div class="code-container">
                                <span class="keyword">public</span> <span class="keyword">static</span> <span class="keyword">function</span> <span class="function">encrypt_decrypt</span>(<span class="variable">$action</span>, <span class="variable">$string</span>, <span class="variable">$key</span>, <span class="variable">$iv</span>)
                                {
                                    <span class="variable">$output</span> = <span class="keyword">false</span>;
                                    <span class="variable">$encrypt_method</span> = <span class="keyword">"AES-256-CBC"</span>;

                                    <span class="keyword">if</span> (<span class="variable">$action</span> == <span class="keyword">'encrypt'</span>) {
                                        <span class="variable">$output</span> = <span class="keyword">openssl_encrypt</span>(<span class="variable">$string</span>, <span class="variable">$encrypt_method</span>, <span class="variable">$key</span>, <span class="keyword">OPENSSL_RAW_DATA</span>, <span class="variable">$iv</span>);
                                        <span class="variable">$output</span> = <span class="keyword">base64_encode</span>(<span class="variable">$output</span>);
                                    } <span class="keyword">elseif</span> (<span class="variable">$action</span> == <span class="keyword">'decrypt'</span>) {
                                        <span class="variable">$output</span> = <span class="keyword">openssl_decrypt</span>(<span class="keyword">base64_decode</span>(<span class="variable">$string</span>), <span class="variable">$encrypt_method</span>, <span class="variable">$key</span>, <span class="keyword">OPENSSL_RAW_DATA</span>, <span class="variable">$iv</span>);
                                    }
                                    <span class="keyword">return</span> <span class="variable">$output</span>;
                                }
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Merchant edit form -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEdit" aria-labelledby="offcanvasEditLabel"
            aria-modal="true" role="dialog">
            <div class="offcanvas-header">
                <h5 id="offcanvasEditLabel" class="offcanvas-title">Edit IP</h5>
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
