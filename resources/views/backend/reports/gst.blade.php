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
                        <h5 class="d-inline-block">Total GST Amount :  <span class="text-primary">{{$total_gst ?? 0.00}}</span></h5>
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
                        <th class="text-nowrap">Party Name</th>
                        <th class="text-nowrap">Party Address</th>
                        <th class="text-nowrap">Taxable Value</th>
                        <th>CGST</th>
                        <th>SGST</th>
                        <th>IGST</th>
                        <th class="text-nowrap">Total Tax Amount</th>
                        <th class="text-nowrap">Invoice Amount</th>
                        <th class="text-nowrap">Reference ID</th>
                        <th >At</th>
                    </tr>
                </thead>
                <tbody>
                @php
                    $sno = ($gst_rows->currentPage() - 1) * $gst_rows->perPage() + 1;
                @endphp
                    @if($gst_rows->isNotEmpty())
                        @foreach ($gst_rows as $gst)
                            @php
                                $merchantBusinessDetail = \App\Models\MerchantBusinessDetail::where('merchant_id',$gst->merchant_id)->first();
                                $merchant = \App\Models\Merchant::find($gst->merchant_id); 
                                $trans_amount = \App\Models\MerchantPayouts::find($gst->ref_id)->amount ?? 0;
                                $charged_amount_with_gst = $gst->total_amount - $trans_amount;
                                $charged_amount = $charged_amount_with_gst / (1 + 18/100);
                                $cgst = "--";
                                $sgst = "--";
                                $igst = "--";
                                if(substr($merchantBusinessDetail->gst_number,0,2) === "07") {
                                    $cgst = number_format($gst->gst / 2, 3,".", "");
                                    $sgst = number_format($gst->gst / 2, 3,".", "");
                                } else {
                                    $igst = number_format($gst->gst, 3,".", "");
                                }
                            @endphp
                            <tr class="even">
                                <td>{{ $sno++ }}</td>
                                <td class="text-nowrap">{!! $merchant ? "<b>".$merchant->name."</b>" : '<span class="text-danger">--</span>' !!}</td>
                                <td class="text-nowrap">{!! $merchantBusinessDetail ? $merchantBusinessDetail->office_address : '<span class="text-danger">--</span>' !!}</td>
                                <td>{{ $charged_amount_with_gst - $gst->gst }}</td>
                                <td>{{$cgst }}</td>
                                <td>{{$sgst }}</td>
                                <td>{{$igst }}</td>
                                <td>{{$gst->gst}}</td>
                                <td>{{$charged_amount_with_gst}}</td>
                                <td>@php $payout = \App\Models\MerchantPayouts::find($gst->ref_id);  @endphp {!! $payout ? "<b>#".$payout->merchant_reference_id."</b>" : '<span class="text-danger">--</span>' !!}</td>
                                <td class="text-nowrap">{{ $gst->created_at }}</td>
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
        {{ $gst_rows->appends(Request::all())->links() }}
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
