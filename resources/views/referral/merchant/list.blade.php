@extends('referral/layout')
@section('body_content')@if (session('success'))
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
    {{-- <div class="card-header border-bottom">
        <h5 class="card-title">Search Filter</h5>
        <div class="row py-3 gap-3 gap-md-0">
            <div class="col-md-4 user_role">
                <select id="UserRole" class="form-select text-capitalize">
                    <option value=""> Select Role </option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->code }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 user_status">
                <select id="FilterTransaction" class="form-select text-capitalize">
                    <option value=""> Select Status </option>
                    <option value="Pending" class="text-capitalize">Pending</option>
                    <option value="Active" class="text-capitalize">Active</option>
                    <option value="Inactive" class="text-capitalize">Inactive</option>
                </select>
            </div>
        </div>
    </div> --}}
    <div class="col-md-12 p-2">
        <div
            class="dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-end flex-md-row flex-column mb-3 mb-md-0">
            <div id="" class="m-1">
                <form id="filter-data-search-form" action="" method="get">
                    <label><input type="text" class="form-control" name="search_key"
                            value="{{ request()->get('search_key') }}" placeholder="Search.." aria-controls=""></label>
                </form>
            </div>
            @if (request()->has('search_key') && request()->get('search_key'))
                <button class="btn btn-danger m-1" tabindex="0"
                    onclick="window.location.href = '{{ url()->current() }}'" aria-controls="" type="button">
                    <i class="bx bx-x-circle"></i>
                </button>
            @endif
        </div>
    </div>
    <div class="card-datatable table-responsive">
        <table class="datatables-users table border-top dataTable no-footer dtr-column" id=""
            aria-describedby="">
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Merchant</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th class="text-center text-nowrap">Status</th>
                </tr>
            </thead>
            <tbody>
                @if ($merchants->isNotEmpty())
                    @php
                        $sno = ($merchants->currentPage() - 1) * $merchants->perPage() + 1;
                    @endphp
                    @foreach ($merchants as $merchant)
                        <tr class="even">
                            <td>{{$sno++}}</td>
                            <td>
                                <div class="d-flex justify-content-start align-items-center user-name">
                                    <div class="avatar-wrapper">
                                        <div class="avatar avatar-sm me-3">
                                            <span
                                                class="avatar-initial rounded-circle bg-label-danger">{{ $merchant->name[0] }}</span>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column"><span
                                                class="fw-medium">{{ $merchant->name }}</span><small
                                            class="text-muted">{{ $merchant->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="text-truncate d-flex align-items-center">{{ $merchant->phone }}</span>
                            </td>
                            <td><span class="fw-medium">{{ $merchant->email }}</span></td>
                            <td class="text-center text-nowrap">
                                @if ($merchant->status == 0)
                                    <span class="badge bg-label-secondary">Inactive</span>
                                @else
                                    <span class="badge bg-label-success">Active</span>
                                @endif
                                |
                                @if (!$merchant->approved_at)
                                    <span class="text-danger">Not Approved</span>
                                @else
                                    <span class="text-success">Approved</span>
                                @endif
                            </td
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td class="text-danger" colspan="99">No Record Found</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
<div class="col-md-12 p-2">
    {{ $merchants->appends(Request::all())->links() }}
</div>
<!-- Offcanvas to show QRs-->
<div class="offcanvas offcanvas-end" tabindex="-1" id="qrOffcanvas" aria-labelledby="qrOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 id="qrOffcanvasLabel">QR Codes</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div id="qrCodeContainer" class="text-center">
            <!-- QR Codes will be dynamically loaded here -->
        </div>
    </div>
</div>
@endSection
@section('script_content')
<script>
    function getQR(elem, mobile_number) {
        $.get("{{ url('referral/qrs') }}", {
            mobile: mobile_number
        }, function(data) {
            $('#qrCodeContainer').empty(); // Clear previous content
            // Append each QR code to the container
            data.forEach(function(qr) {
                var decodedQr = atob(qr);
                $('#qrCodeContainer').append('<div class="mb-3 border p-4">' + decodedQr + '</div>');
            });

            // Show the offcanvas
            var offcanvasElement = document.getElementById('qrOffcanvas');
            var offcanvas = new bootstrap.Offcanvas(offcanvasElement);
            offcanvas.show();
        });
    }
</script>
@endSection
