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
                    <button class="btn btn-danger m-1" tabindex="0" onclick="window.location.href = '{{ url('backend/master/company_types') }}'" aria-controls="" type="button">
                        <i class="bx bx-x-circle"></i>
                    </button>
                @endif
                @if(\App\Models\User::hasAccess('Company Type Add'))
                    <div class="dt-buttons btn-group flex-wrap m-1">
                        {{-- <button class="btn buttons-collection dropdown-toggle btn-label-secondary mx-3" tabindex="0" aria-controls="" type="button" aria-haspopup="dialog" aria-expanded="false"><span><i class="bx bx-export me-1"></i>Export</span></button> --}}
                        <button class="btn btn-secondary add-new btn-primary" tabindex="0" aria-controls="" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasAdd"><span><i
                                    class="bx bx-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Add New
                                    Company Type</span></span></button>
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
                        <th>Company Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @php
                    $sno = ($company_types->currentPage() - 1) * $company_types->perPage() + 1;
                @endphp
                    @if($company_types->isNotEmpty())
                        @foreach ($company_types as $company_type)
                            <tr class="even">
                                <td>{{ $sno++ }}</td>
                                <td>{{ $company_type->company_type }}</td>
                                <td>
                                    @if($company_type->status == 0)
                                        <span class="badge bg-label-secondary">Inactive</span>
                                    @else
                                        <span class="badge bg-label-success">Active</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-inline-block text-nowrap">
                                        @if(\App\Models\User::hasAccess('Company Type Edit'))
                                            <button class="btn btn-sm btn-icon" onclick="getEditCompanyForm({{$company_type->id}})" tabindex="0" aria-controls="" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEditUser"><i class="bx bx-edit"></i></button>
                                        @endif
                                        @if(\App\Models\User::hasAccess('Company Type Delete'))
                                            <a href="{{ url('backend/master/document/destroy', $company->id) }}" class="btn btn-sm btn-warning">Delete</a>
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
        {{ $company_types->appends(Request::all())->links() }}
    </div>
    <!-- Merchant add form -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAdd" aria-labelledby="offcanvasAddLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasAddLabel" class="offcanvas-title">Add Company</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            <form action="{{ url('backend/master/company_type/add') }}" class="add-new-user pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="addForm" novalidate="validate" method="post">
                @csrf
                <div class="mb-3">
                    <label for="company_type" class="form-label">Company Type</label>
                    <input type="text" name="company_type" id="company_type" class="form-control" value="{{ old('company_type') }}" placeholder="Compnay Type" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                    <option value="1">Active</option>
                        <option value="0">In-Active</option>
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
            <h5 id="offcanvasEditUserLabel" class="offcanvas-title">Edit Comapny</h5>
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
        function filter_data() {
            if (event.key === "Enter") {
                document.getElementById('filter-data-search-form').submit();
            }
        }
        function getEditCompanyForm(company_id) {
            $.get(`{{ url('backend/master/company_type/edit') }}/${company_id}`, function(res, status) {
                $("#edit_form_area").html(res);
            });
        }
    </script>
@endSection
