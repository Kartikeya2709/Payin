@extends('merchant.layout')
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
                        <a type="button" class="btn buttons-collection btn-label-secondary ladda-button-auto-close export-report" data-style="expand-right" href="{{url('merchant/report/payouts')}}">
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
                        <th>Customer</th>
                        <th>Transaction Details</th>
                        <th>Reference ID</th>
                        <th>UTR</th>
                        <th>Amount</th>
                        <th>Wallet Deducted</th>
                        <th>Status</th>
                        <th>Payment Mode</th>
                        <th>Created At</th>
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
                                <!-- <td>
                                    @php
                                        $requestData = json_decode($trans->request_body, true) ?? [];
                                        $customerDetails = $requestData['customerDetails'] ?? [];
                                        
                                        $firstName = $customerDetails['firstName'] ?? null;
                                        $lastName = $customerDetails['lastName'] ?? null;
                                        
                                        $name = null;
                                        if ($firstName || $lastName) {
                                            $name = trim(($firstName ?? '') . ' ' . ($lastName ?? ''));
                                        }
                                        
                                        $customerName = $name ?? ($requestData['customerName'] ?? null);
                                        $customerEmail = $customerDetails['chEmail'] ?? ($requestData['chEmail'] ?? null);
                                        $customerMobile = $customerDetails['chMobile'] ?? ($requestData['chMobile'] ?? null);
                                    @endphp
                                    
                                    @if($customerName)
                                        <div><span class="fw-medium d-block"><i class="bx bx-user text-muted"></i> {{ $customerName }}</span></div>
                                    @endif
                                    @if($customerMobile)
                                        <div><span class="fw-medium d-block"><i class="bx bx-phone text-muted"></i> {{ $customerMobile }}</span></div>
                                    @endif
                                    @if($customerEmail)
                                        <div><span class="fw-medium d-block"><i class="bx bx-envelope text-muted"></i> {{ $customerEmail }}</span></div>
                                    @endif
                                </td> -->


                                <td>                     
                                        @if($trans->order && $trans->order->customer_details)
                                            @php 
                                                $customerDetails = is_array($trans->order->customer_details) 
                                                    ? $trans->order->customer_details 
                                                    : json_decode($trans->order->customer_details, true);
                                            @endphp
                                            <div>
                                                @if(!empty($customerDetails['firstName']) || !empty($customerDetails['lastName']))
                                                    <h5 class="font-size-14 mb-1">
                                                        {{ trim(($customerDetails['firstName'] ?? '') . ' ' . ($customerDetails['lastName'] ?? '')) }}
                                                    </h5>
                                                @endif
                                                
                                                @if(!empty($customerDetails['email']))
                                                    <p class="text-muted font-size-12 mb-0">{{ $customerDetails['email'] }}</p>
                                                @endif
                                                
                                                @if(!empty($customerDetails['phone']))
                                                    <p class="text-muted font-size-12 mb-0">{{ $customerDetails['phone'] }}</p>
                                                @endif
                                                
                                                @if(!empty($customerDetails['chEmail']))
                                                    <p class="text-muted font-size-12 mb-0">{{ $customerDetails['chEmail'] }}</p>
                                                @endif
                                                
                                                @if(!empty($customerDetails['chMobile']))
                                                    <p class="text-muted font-size-12 mb-0">{{ $customerDetails['chMobile'] }}</p>
                                                @endif
                                            </div>
                                        @elseif($trans->payer_name)
                                            <div>
                                                <h5 class="font-size-14 mb-1">{{ $trans->payer_name }}</h5>
                                                @if($trans->payer_vpa)
                                                    <p class="text-muted font-size-12 mb-0">VPA: {{ $trans->payer_vpa }}</p>
                                                @endif
                                                @if($trans->payer_account_number)
                                                    <p class="text-muted font-size-12 mb-0">A/C: ••••{{ substr($trans->payer_account_number, -4) }}</p>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                <td class="text-nowrap">
                                    @if($trans->mode == "UPI") 
                                        <div><span class="fw-medium d-inline-block text-muted" style="width: 80px;">UPI ID</span>: <span class="fw-medium">{{$trans->payer_vpa ?? '--'}}</span></div>
                                    @else 
                                        <div><span class="fw-medium d-inline-block text-muted" style="width: 80px;">Account</span>: <span class="fw-medium">{{$trans->payer_account_number ?? '--'}}</span></div>
                                        <div><span class="fw-medium d-inline-block text-muted" style="width: 80px;">Account Type</span>: <span class="fw-medium">{{$trans->request_body->receiver_account_type ?? '--'}}</span></div>
                                        <div><span class="fw-medium d-inline-block text-muted" style="width: 80px;">IFSC</span>: <span class="fw-medium">{{$trans->payer_ifsc ?? '--'}}</span></div>
                                    @endif
                                </td>
                                <div>
                                <td><span class="fw-medium d-inline-block text-muted" >Order ID</span>: <span class="fw-medium" ><b>{{ $trans->merchant_transaction_id ?? '--' }}</b></span>
                               <span class="fw-medium d-inline-block text-muted">Transaction ID</span>: <span class="fw-medium"><b>{{$trans->orderinfo ?? '--'}}</b></span></div></td>
                                        
                                <td><span class="fw-medium">{{ $trans->utr ?? '--' }}</span></td>
                                <td><span class="fw-medium">₹{{ number_format($trans->amount , 2) }}</span></td>
                                <td><span class="fw-medium">₹{{ number_format($trans->creditAmount , 2) }}</span></td>
                                <td>
                                    @php
                                        $statusClass = [
                                            'success' => 'success',
                                            'failed' => 'danger',
                                            'pending' => 'warning',
                                            'processing' => 'primary',
                                            'reversed' => 'secondary'
                                        ][strtolower($trans->status)] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-label-{{ $statusClass }}">{{ ucfirst($trans->status) }}</span>
                                </td>
                                <td><span class="fw-medium text-uppercase">{{ $trans->mode ?? '--' }}</span></td>
                                <td>{{ $trans->created_at->format('d M Y, h:i A') }}</td>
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
@endSection
@section('script_content')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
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
    </script>
@endSection
