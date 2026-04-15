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
                <div class="col-md-5 col-lg-4 dt-action-buttons mb-3 mb-md-0">
                    <div id="" class="w-100 m-1 input-group">
                        {{-- <input type="text" class="form-control filter" name="search_key"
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
                        </div> --}}
                        <h5 class="d-inline-block">Total Earned Amount :  <span class="text-primary">{{$total_earning ?? 0.00}}</span></h5>
                    </div>
                </div>
                <div
                    class="d-md-flex align-items-center dt-layout-end col-md-auto ms-auto justify-content-md-between justify-content-center d-flex flex-wrap gap-2 mb-md-0 mb-4 mt-0">
                    <div class="dt-buttons flex-wrap">
                        <button type="button" class="btn buttons-collection btn-label-secondary" type="button"
                            data-bs-toggle="collapse" data-bs-target="#filters" aria-expanded="false"
                            aria-controls="collapseExample">
                            <i class="icon-base bx bx-filter-alt icon-xs"></i>
                            <span class="d-none d-sm-inline-block"> Filter</span>
                        </button>
                        {{-- <a type="button" class="btn buttons-collection btn-label-secondary ladda-button-auto-close export-report" data-style="expand-right" href="{{url('backend/report/merchants_payouts')}}">
                                <i class="icon-base bx bx-export icon-xs"></i>
                                <span class="d-none d-sm-inline-block"> Export Excel</span>
                        </a> --}}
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
                        <th>Merchant</th>
                        <th>Credit</th>
                        <th>Purpuse</th>
                        <th>At</th>
                    </tr>
                </thead>
                <tbody>
                @php
                    $sno = ($earning_on_payouts->currentPage() - 1) * $earning_on_payouts->perPage() + 1;
                @endphp
                    @if($earning_on_payouts->isNotEmpty())
                        @foreach ($earning_on_payouts as $earning)
                            <tr class="even">
                                <td>{{ $sno++ }}</td>
                                <td>{{ \App\Models\Merchant::find($earning->merchant_id)->name }}</td>
                                <td>{{ $earning->credit }}</td>
                                <td>{{ $earning->purpose }}</td>
                                <td>{{ $earning->created_at }}</td>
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
        {{ $earning_on_payouts->appends(Request::all())->links() }}
    </div>
@endSection
@section('script_content')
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
