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
    <div class="card">
        <div class="col-md-12 py-4">
            <div class="m-3 my-0 d-md-flex justify-content-between flex-wrap align-items-center">
                {{-- <div class="col-md-5 col-lg-4 dt-action-buttons mb-3 mb-md-0">
                    <div id="" class="w-100 m-1 input-group">
                        <input type="text" class="form-control filter" name="search_key"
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
                                    onclick="window.location.href = '{{ url()->current() }}'"
                                    aria-controls="" type="button" data-style="contract" data-size="xs">
                                    <i class="bx bx-x-circle"></i>
                                </span>
                            @endif
                        </div>
                    </div>
                </div> --}}
                <div
                    class="d-md-flex align-items-center dt-layout-end col-md-auto ms-auto justify-content-md-between justify-content-center d-flex flex-wrap gap-2 mb-md-0 mb-4 mt-0">
                    <div class="dt-buttons flex-wrap">
                        <button type="button" class="btn buttons-collection btn-label-secondary" type="button"
                            data-bs-toggle="collapse" data-bs-target="#filters" aria-expanded="false"
                            aria-controls="collapseExample">
                            <i class="icon-base bx bx-filter-alt icon-xs"></i>
                            <span class="d-none d-sm-inline-block"> Filter</span>
                        </button>
                        <a type="button" class="btn buttons-collection btn-label-secondary ladda-button-auto-close export-report" data-style="expand-right" href="{{url('backend/report/merchants_payouts')}}">
                                <i class="icon-base bx bx-export icon-xs"></i>
                                <span class="d-none d-sm-inline-block"> Export Excel</span>
                        </a>
                    </div>
                </div>
            </div>
            <div id="filters" class="collapse position-absolute w-100">
                <div class="card card-body m-3 bg-light">
                    <div class="row">
                        <div class="mb-3 col-md-2">
                            <label for="merchant" class="form-label">Merchant</label>
                            <select id="merchant" class="form-select filter" name="merchant" >
                                <option value="">Select Merchant</option>
                                @foreach($merchants as $merchant)
                                    <option value="{{EncryptionHelper::encrypt($merchant->id)}}" {{ EncryptionHelper::encrypt($merchant->id) == request()->get('merchant') ? 'selected' : ''  }}>{{ ucwords($merchant->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 col-md-2">
                            <label for="reference_id" class="form-label">Reference Id</label>
                            <input id="reference_id" class="form-control filter" name="reference_id" value="{{ request()->get('reference_id') }}" type="text" placeholder="Reference Id">
                        </div>
                        <div class="mb-3 col-md-2">
                            <label for="utr" class="form-label">UTR</label>
                            <input id="utr" class="form-control filter" name="utr" value="{{ request()->get('utr') }}" type="text" placeholder="UTR">
                        </div>
                        <div class="mb-3 col-md-2">
                            <label for="mode" class="form-label">Mode</label>
                            <select id="mode" class="form-select filter" name="mode" >
                                <option value="">Select Mode</option>
                                <option>NEFT</option>
                                <option>RTGS</option>
                                <option>UPI</option>
                            </select>
                        </div>
                        <div class="mb-3 col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" class="form-select filter" name="status" >
                                <option value="">All</option>
                                <option value="Pending">Pending</option>
                                <option value="Processing">Processing</option>
                                <option value="Success">Success</option>
                                <option value="Failed">Failed</option>
                                <option value="Reversed">Reversed</option>
                            </select>
                        </div>
                        <div class="mb-3 col-md-3">
                            <label for="beneficiary" class="form-label">Beneficiary Name</label>
                            <input id="beneficiary" class="form-control filter" name="beneficiary" value="{{ request()->get('beneficiary') }}" type="text" placeholder="Beneficiary Name">
                        </div>
                        <div class="mb-3 col-md-2">
                            <label for="beneficiary_phone" class="form-label">Beneficiary Phone</label>
                            <input id="beneficiary_phone" class="form-control filter" name="beneficiary_phone" value="{{ request()->get('beneficiary_phone') }}" type="text" placeholder="Beneficiary Phone">
                        </div>
                        <div class="mb-3 col-md-2">
                            <label for="amount_from" class="form-label">Amount From</label>
                            <input id="amount_from" class="form-control filter" name="amount_from" value="{{ request()->get('amount_from') }}" type="text" placeholder="Amount From">
                        </div>
                        <div class="mb-3 col-md-2">
                            <label for="amount_to" class="form-label">Amount To</label>
                            <input id="amount_to" class="form-control filter" name="amount_to" value="{{ request()->get('amount_to') }}" type="text" placeholder="Amount To">
                        </div>
                        <div class="mb-3 col-md-2">
                            <label for="date_from" class="form-label">Date From</label>
                            <input id="date_from" class="form-control flatpickr_blank filter" name="date_from" value="{{ request()->get('date_from') }}" type="text" placeholder="Date From">
                        </div>
                        <div class="mb-3 col-md-2">
                            <label for="date_to" class="form-label">Date To</label>
                            <input id="date_to" class="form-control flatpickr_blank filter" name="date_to" value="{{ request()->get('date_to') }}" type="text" placeholder="Date To">
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <button class="btn btn-primary" onclick="filter_data()">Apply</button>
                            <span type="button" class="btn btn-danger" onclick="window.location.href = '{{ url()->current() }}'">Clear</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-users table border-top dataTable no-footer dtr-column" id=""
                aria-describedby="">
                <thead>
                    <tr>
                        <th>S.No.</th>
                        <th>Referral</th>
                        <th class="text-nowrap">Payout Partner</th>
                        <th>Merchant</th>
                        <th>Beneficiary</th>
                        <th>Transfer At</th>
                        <th>Reference Id</th>
                        <th>UTR</th>
                        <th>Amount</th>
                        <th class="text-end text-nowrap">Charge<br><small>(including GST)</small></th>
                        <th class="text-center">Status</th>
                        <th>MODE</th>
                        <th class="text-center text-nowrap">Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sno = ($merchants_Trans->currentPage() - 1) * $merchants_Trans->perPage() + 1;
                    @endphp
                    @if($merchants_Trans->isNotEmpty())
                        @foreach ($merchants_Trans as $trans)
                            <tr class="even">
                                <td>{{$sno++}}</td>
                                <td class="text-nowrap">@php $referral = \App\Models\Referral::find($trans->referral_id);  @endphp {{ $referral ? $referral->name : '--' }}</td>
                                <td class="text-nowrap">@php $payout_partner = \App\Models\PayoutPartners::find($trans->payout_partner);  @endphp {{ $payout_partner ? $payout_partner->name : '--' }}</td>
                                <td class="text-nowrap">{{$trans->merchant_name}}</td>
                                <td class="text-nowrap">
                                    <div><span class="fw-medium d-block"><i class="bx bx-user text-muted"></i> {{$trans->bene_name}}</span></div>
                                    <div><span class="fw-medium d-block"> <i class="bx bx-phone text-muted"></i> {{$trans->bene_phone_number}}</span></div>
                                </td>
                                <td class="text-nowrap">
                                    @if($trans->mode == "UPI") 
                                        <span class="fw-medium d-inline-block" style="width: 50px;">UPI</span>-<span class="fw-medium d-inline-block">{{$trans->vpa}}</span>
                                    @else 
                                        <div><span class="fw-medium d-inline-block text-muted" style="width: 50px;">AC</span>- <span class="fw-medium d-inline-block">{{$trans->account_number}}</span></div>
                                        <div><span class="fw-medium d-inline-block text-muted" style="width: 50px;">BANK</span>- <span class="fw-medium d-inline-block">{{$trans->bank_name}}</span></div>
                                        <div><span class="fw-medium d-inline-block text-muted" style="width: 50px;">IFSC</span>- <span class="fw-medium d-inline-block">{{$trans->ifsc}}</span></div>
                                    @endif
                                </td>
                                <td><span class="fw-medium">{{ $trans->merchant_reference_id }}</td>
                                <td><span class="fw-medium">{{ $trans->utr ?? '--' }}</span></td>
                                
                                <td><span class="fw-medium">{{ $trans->amount }}</span></td>
                                <td class="text-end text-nowrap">
                                    <span class="fw-medium {{$trans->return_status ? 'text-decoration-line-through text-danger' : ''}}">
                                        {{ $trans->total_commission ?? '--'}}
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    @if($trans->status == "pending")
                                        <span class="badge bg-label-secondary">Pending</span>
                                        <span class="btn btn-link error_show"><a href="{{ url('backend/payout/status_check/'.$trans->id) }}" onclick="bx_spin(this)"><i class="bx bx-refresh"></i></a></span>
                                    @elseif($trans->status == 'processing') 
                                        <span class="badge bg-label-primary">Processing</span>
                                        <span class="btn btn-link error_show"><a href="{{ url('backend/payout/status_check/'.$trans->id) }}" onclick="bx_spin(this)"><i class="bx bx-refresh"></i></a></span>
                                    @elseif($trans->status == 'success') 
                                        <span class="badge bg-label-success">Success</span> <span class="px-3 text-success"><i class="bx bx-badge-check"></i></span>
                                    @elseif($trans->status == 'failed') 
                                        <span class="badge bg-label-danger">Failed</span> <span class="btn btn-link error_show text-danger view-error-btn" 
                                        data-bs-toggle="offcanvas"
                                        data-bs-target="#errorOffcanvas"
                                        data-error="{!! $trans->error !!}"><i class="bx bx-show"></i></span>
                                    @elseif($trans->status == 'reversed') 
                                        <span class="badge bg-label-warning">Reversed</span> <span class="px-3"><i class="bx bx-recycle"></i></span>
                                    @else
                                        --
                                    @endif
                                </td>
                                <td><span class="fw-medium">{{ $trans->mode }}</span></td>
                                <td class="text-center text-nowrap"><span class="fw-medium">{{ $trans->created_at }}</span></td>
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
        {{ $merchants_Trans->appends(Request::all())->links() }}
    </div>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="errorOffcanvas">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Payout Error Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <div id="errorMessage" class="alert alert-danger">
                No error message found.
            </div>
        </div>
    </div>
@endSection
@section('script_content')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('#errorOffcanvas').on('show.bs.offcanvas', function (event) {
                var button = $(event.relatedTarget); // Button that triggered the Offcanvas
                var error = button.data('error'); // Get the error message
                $('#errorMessage').text(error || 'No error message found.');
            });
        });
    </script>
    <script>
        function filter_data() {
            var newForm = $('<form>', {
                method: 'GET'
            });
            // Dynamically select all form-related elements
            $('.filter').each(function () {
                var $el = $(this); // Current element
                var name = $el.attr('name'); // Element's name attribute
                var value = '';
                if (!name) return;
                // Handle different element types
                if ($el.is(':checkbox')) {
                    // Append only if the checkbox is checked
                    if ($el.is(':checked')) {
                        value = $el.val();
                        if (!value) return;
                        newForm.append($('<input>', {
                            type: 'hidden',
                            name: name,
                            value: value
                        }));
                    }
                } else if ($el.is(':radio')) {
                    // Append only the selected radio button
                    if ($el.is(':checked')) {
                        value = $el.val();
                        if (!value) return;
                        newForm.append($('<input>', {
                            type: 'hidden',
                            name: name,
                            value: value
                        }));
                    }
                } else if ($el.is('select')) {
                    // Append the selected value from the dropdown
                    value = $el.find(':selected').val();
                    if (!value) return;
                    newForm.append($('<input>', {
                        type: 'hidden',
                        name: name,
                        value: value
                    }));
                } else {
                    // For text, textarea, and other input types
                    value = $el.val();
                    if (!value) return;
                    newForm.append($('<input>', {
                        type: 'hidden',
                        name: name,
                        value: value
                    }));
                }
            });

            // Append the form to the body and submit it
            $('body').append(newForm);
            newForm.submit();
        }
        $(".export-report").click(function(e) {
            e.preventDefault();
            var url = $(this).attr('href');

            // Decode `&amp;` back to `&`
            url = url.replace(/&amp;/g, '&');

            // Append the current query string dynamically from PHP
            url += `?{!! http_build_query(request()->query()) !!}`;

            // Redirect to the constructed URL
            location.href = url;
        });
        function bx_spin(element) {
            var el = $(element);
            if (el.find('.bx').hasClass('bx-spin')) {
                el.find('.bx').removeClass('bx-spin');
            } else {
                el.find('.bx').addClass('bx-spin');
            }
        }
    </script>
@endSection
