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
                    <button class="btn btn-danger m-1" tabindex="0" onclick="window.location.href = '{{ url('backend/master/setting/slags') }}'" aria-controls="" type="button">
                        <i class="bx bx-x-circle"></i>
                    </button>
                @endif
                @if(\App\Models\User::hasAccess('Slag Add'))
                    <div class="dt-buttons btn-group flex-wrap m-1">
                        {{-- <button class="btn buttons-collection dropdown-toggle btn-label-secondary mx-3" tabindex="0" aria-controls="" type="button" aria-haspopup="dialog" aria-expanded="false"><span><i class="bx bx-export me-1"></i>Export</span></button> --}}
                        <button class="btn btn-secondary add-new btn-primary" tabindex="0" aria-controls="" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasAdd"><span><i
                                    class="bx bx-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Add New
                                    Slag</span></span></button>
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
                        <th>Name</th>
                        <th>Slag</th>
                        <th>Icon</th>
                        <th>Parent</th>
                        <th>Is Visible</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @php
                    $sno = ($slags->currentPage() - 1) * $slags->perPage() + 1;
                @endphp
                    @if($slags->isNotEmpty())
                        @foreach ($slags as $slag)
                            <tr class="even">
                                <td>{{ $sno++ }}</td>
                                <td>{{ $slag->name }}</td>
                                <td>{{ $slag->slag }}</td>
                                <td>{{ $slag->icon }}</td>
                                <td>@if($slag->parent_id) {{ \Illuminate\Support\Facades\DB::table('role_permission')->where('id', $slag->parent_id)->first()->name}} @else -- @endif</td>
                                <td>@if($slag->is_visible) Visible @else Not Visible @endif</td>
                                <td>{{ $slag->sort_order }}</td>
                                <td>
                                    <div class="d-inline-block text-nowrap">
                                        @if(\App\Models\User::hasAccess('Slag Edit'))
                                            <button class="btn btn-sm btn-icon" onclick="getEditForm({{$slag->id}})" tabindex="0" aria-controls="" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEditUser"><i class="bx bx-edit"></i></button>
                                        @endif
                                        @if(\App\Models\User::hasAccess('Slag Delete'))
                                            <a href="{{ url('backend/master/setting/slag/destroy', $slag->id) }}" class="btn btn-sm btn-danger delete_action_btn">Delete</a>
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
        {{ $slags->appends(Request::all())->links() }}
    </div>
    <!-- Merchant add form -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAdd" aria-labelledby="offcanvasAddLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasAddLabel" class="offcanvas-title">Add Slag</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            <form action="{{ url('backend/master/setting/slag/add') }}" class="pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="addForm" novalidate="validate" method="post">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Name" required>
                </div>
                <div class="mb-3">
                    <label for="slag" class="form-label">Slag</label>
                    <input type="text" name="slag" id="slag" class="form-control" value="{{ old('slag') }}" placeholder="Slag" required>
                </div>
                <div class="mb-3">
                    <label for="icon" class="form-label">Icon</label>
                    <input type="text" name="icon" id="icon" class="form-control" value="{{ old('icon') }}" placeholder="Icon" required>
                </div>
                <div class="mb-3">
                    <label for="parent" class="form-label">Parent</label>
                    <select name="parent" id="parent" class="form-select">
                    <option value="">Select Parent</option>
                        @foreach($slag_list as $list)
                            <option value="{{ $list->id }}">{{$list->name}} ({{$list->slag}})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="is_visible" class="form-label">Is Visible</label>
                    <select name="is_visible" id="is_visible" class="form-select" required>
                        <option value="1">Visible</option>
                        <option value="0">Not Visible</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="sort_order" class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" id="sort_order" class="form-control" value="{{ old('sort_order') }}" placeholder="Sort Order" required>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>
        </div>
    </div>
    <!-- Merchant edit form -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEditUser" aria-labelledby="offcanvasEditUserLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasEditUserLabel" class="offcanvas-title">Edit Slag</h5>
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
        function getEditForm(slag_id) {
            $.get(`{{ url('backend/master/setting/slag/edit') }}/${slag_id}`, function(res, status) {
                $("#edit_form_area").html(res);
            });
        }
    </script>
@endSection
