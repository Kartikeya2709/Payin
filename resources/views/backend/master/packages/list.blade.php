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
                @if(\App\Models\User::hasAccess('Package Add'))
                    <div class="dt-buttons btn-group flex-wrap m-1">
                        {{-- <button class="btn buttons-collection dropdown-toggle btn-label-secondary mx-3" tabindex="0" aria-controls="" type="button" aria-haspopup="dialog" aria-expanded="false"><span><i class="bx bx-export me-1"></i>Export</span></button> --}}
                        <button class="btn btn-secondary add-new btn-primary" tabindex="0" aria-controls="" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasAddPackage"><span><i
                                    class="bx bx-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Add New
                                    Package</span></span></button>
                    </div>
                @endif
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-users table border-top dataTable no-footer dtr-column" id=""
                aria-describedby="">
                <thead>
                    <tr>
                        <th>S.no</th>
                        <th>Package Name</th>
                        <th>Pay-in Gateway</th>
                        <th>Min Amount</th>
                        <th>Max Amount</th>
                        <th>Bank Rate</th>
                        <th>Company Rate</th>
                        <th>Client Rate</th>
                        <th>Payment Mode</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sno = ($packages->currentPage() - 1) * $packages->perPage() + 1;
                    @endphp
                    @if($packages->isNotEmpty())
                        @foreach ($packages as $package)
                            <tr class="even">
                                <td>{{ $sno++ }}</td>
                                <td>{{ $package->package_name }}</td>
                                <td>{{ $package->gateway ? $package->gateway->name : 'N/A' }}</td>
                                <td>{{ $package->minimum_amount }}</td>
                                <td>{{ $package->maximum_amount }}</td>
                                <td>{{ $package->bank_base_rate }}</td>
                                <td>{{ $package->company_base_rate }}</td>
                                <td>{{ $package->client_base_rate }}</td>
                                <td>{{ $package->payment_mode }}</td>
                                <td>
                                    <div class="d-inline-block text-nowrap">
                                        @if(\App\Models\User::hasAccess('Package Edit'))
                                            <button class="btn btn-sm btn-icon" onclick="getEditPackageForm({{$package->id}})" tabindex="0" aria-controls="" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEditUser"><i class="bx bx-edit"></i></button>
                                        @endif
                                        @if(\App\Models\User::hasAccess('Package Delete'))
                                            <a href="{{ url('backend/master/package/destroy', $package->id) }}" class="btn btn-sm btn-warning">Delete</a>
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
        {{ $packages->appends(Request::all())->links() }}
    </div>
    <!-- Merchant add form -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddPackage" aria-labelledby="offcanvasAddPackageLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasAddPackageLabel" class="offcanvas-title">Add Package</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            <form action="{{ url('backend/master/package/add') }}" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="addNewUserForm" novalidate="validate" method="post">
                @csrf
                <div class="mb-3">
                    <label for="for_gateway" class="form-label">Gateway <span class="text-danger">*</span></label>
                    <select name="for_gateway" id="for_gateway" class="form-select" required>
                        <option value="">Select Gateway</option>
                        @php
                            $gateways = \App\Models\PayinGateway::where('is_active', true)->get();
                        @endphp
                        @foreach($gateways as $gateway)
                            <option value="{{ $gateway->id }}">
                                {{ $gateway->name }} ({{ $gateway->code }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="package_name" class="form-label">Package Name</label>
                    <input type="text" name="package_name" id="package_name" class="form-control" value="" placeholder="Package Name" required>
                </div>
                <div class="mb-3">
                    <label for="minimum_amount" class="form-label">Minimum Amount</label>
                    <input type="number" step="0.01" name="minimum_amount" id="minimum_amount" class="form-control" value="" placeholder="Minimum Amount" required>
                </div>
                <div class="mb-3">
                    <label for="maximum_amount" class="form-label">Maximum Amount</label>
                    <input type="number" step="0.01" name="maximum_amount" id="maximum_amount" class="form-control" value="" placeholder="Maximum Amount" required>
                </div>
                <div class="mb-3">
                    <label for="bank_base_rate" class="form-label">Bank Base Rate</label>
                    <input type="number" step="0.01" name="bank_base_rate" id="bank_base_rate" class="form-control" value="" placeholder="Bank Base Rate" required>
                </div>
                <div class="mb-3">
                    <label for="company_base_rate" class="form-label">Company Base Rate</label>
                    <input type="number" step="0.01" name="company_base_rate" id="company_base_rate" class="form-control" value="" placeholder="Company Base Rate" required>
                </div>
                <div class="mb-3">
                    <label for="client_base_rate" class="form-label">Client Base Rate</label>
                    <input type="number" step="0.01" name="client_base_rate" id="client_base_rate" class="form-control" value="" placeholder="Client Base Rate"required>
                </div>
                <div class="mb-3">
                    <label for="payment_mode" class="form-label">Payment Mode</label>
                    <select name="payment_mode" id="payment_mode" class="form-select" required>
                        <option value="flat" {{ (isset($package) && $package->payment_mode == 'flat') ? 'selected' : '' }}>Flat</option>
                        <option value="percent" {{ (isset($package) && $package->payment_mode == 'percent') ? 'selected' : '' }}>Percent</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>
        </div>
    </div>
    <!-- Merchant edit form -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEditUser" aria-labelledby="offcanvasEditUserLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasEditUserLabel" class="offcanvas-title">Edit Package</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0" id="package_edit_form_area">
            <div class="spinner-border spinner-grow-sm text-default m-auto" role="status">
                <span class="visually-hidden"></span>
            </div> Loading...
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
        function getEditPackageForm(package_id) {
            $.get(`{{ url('backend/master/package/edit') }}/${package_id}`, function(res, status) {
                $("#package_edit_form_area").html(res);
            });
        }
    </script>
@endSection
