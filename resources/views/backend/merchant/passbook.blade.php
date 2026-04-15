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
                                tabindex="0" onclick="filter_data()" aria-controls="" type="button"
                                data-style="contract" data-size="xs">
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
                <div class="col-md-5 col-lg-4 dt-action-buttons mb-3 mb-md-0">
                    {{-- <label for="merchant" class="form-label">Merchant</label> --}}
                    <select id="merchant" class="form-select filter" name="merchant" >
                        <option value="">Select Merchant</option>
                        @foreach($merchants as $merchant)
                            <option value="{{EncryptionHelper::encrypt($merchant->id)}}" {{ EncryptionHelper::encrypt($merchant->id) == request()->get('merchant') ? 'selected' : ''  }}>{{ ucwords($merchant->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div
                    class="d-md-flex align-items-center dt-layout-end col-md-auto ms-auto justify-content-md-between justify-content-center d-flex flex-wrap gap-2 mb-md-0 mb-4 mt-0">
                    <div class="dt-buttons flex-wrap">
                        {{-- <button class="btn add-new btn-primary" tabindex="0" aria-controls="DataTables_Table_0"
                            type="button"><span><i class="icon-base bx bx-plus me-0 me-sm-1 icon-xs"></i><span
                                    class="d-none d-sm-inline-block">Add Product</span></span></button> --}}
                        {{-- <div class="btn-group">
                            <button type="button" class="btn buttons-collection btn-label-secondary dropdown-toggle" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="icon-base bx bx-export icon-xs"></i>
                                <span class="d-none d-sm-inline-block">Export</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" style="">
                                <li><a class="dropdown-item" href="javascript:void(0);">Excel</a></li>
                                <li><a class="dropdown-item" href="javascript:void(0);">Another action</a></li>
                                <li><a class="dropdown-item" href="javascript:void(0);">Something else here</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="javascript:void(0);">Separated link</a></li>
                            </ul>
                        </div> --}}
                        <button type="button" class="btn buttons-collection btn-label-secondary" type="button"
                            data-bs-toggle="collapse" data-bs-target="#filters" aria-expanded="false"
                            aria-controls="collapseExample">
                            <i class="icon-base bx bx-filter-alt icon-xs"></i>
                            <span class="d-none d-sm-inline-block"> Filter</span>
                        </button>
                        <a type="button" class="btn buttons-collection btn-label-secondary ladda-button-auto-close export-report"
                            data-style="expand-right" href="{{ url('backend/report/merchants_wallet_ledger') }}">
                            <i class="icon-base bx bx-export icon-xs"></i>
                            <span class="d-none d-sm-inline-block"> Export Excel</span>
                        </a>
                    </div>
                </div>
            </div>
            <div id="filters" class="collapse position-absolute w-100">
                <div class="card card-body m-3 bg-light">
                    <div class="row">
                        {{-- <div class="mb-3 col-md-2">
                            <label for="merchant" class="form-label">Merchant</label>
                            <select id="merchant" class="form-select filter" name="merchant" >
                                <option value="">Select Merchant</option>
                                @foreach($merchants as $merchant)
                                    <option value="{{EncryptionHelper::encrypt($merchant->id)}}" {{ EncryptionHelper::encrypt($merchant->id) == request()->get('merchant') ? 'selected' : ''  }}>{{ ucwords($merchant->name) }}</option>
                                @endforeach
                            </select>
                        </div> --}}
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
                        <th>S.no.</th>
                        <th>Purpose</th>
                        <th>Withdrawal</th>
                        <th>Deposit</th>
                        {{-- <th>GST</th>
                        <th>Total</th> --}}
                        <th>Balance</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @php $sno = ($trans->currentPage() - 1) * $trans->perPage() + 1; @endphp
                    @if ($trans->isNotEmpty())
                        @foreach ($trans as $row)
                            <tr class="even">
                                <td>{{ $sno++ }}</td>
                                <td>{{ $row->purpose }}</td>
                                <td>{{ $row->credit && $row->credit != 0 ? $row->credit : '--' }}</td>
                                <td>{{ $row->debit && $row->debit != 0 ? $row->debit : '--' }}</td>
                                {{-- <td>{{ $row->gst && $row->gst != 0 ?  $row->gst : '--'  }}</td>
                                <td>{{ $row->total_amount }}</td> --}}
                                <td>{{ $row->running_balance }}</td>
                                <td class="text-nowrap">{{ $row->created_at }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            @if(!request()->get('merchant'))
                                <td class="text-warning" colspan="99">Please Select Merchant</td>
                            @else
                                <td class="text-danger" colspan="99">No Record Found</td>
                            @endif
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-12 p-2">
        {{ $trans->appends(Request::all())->links() }}
    </div>
@endSection
@section('script_content')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script>
        $('select[name="merchant"]').change(function() {
            filter_data();
        });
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
