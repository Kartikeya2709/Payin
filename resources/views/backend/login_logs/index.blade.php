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
                    <button class="btn btn-danger m-1" tabindex="0" onclick="window.location.href = '{{ url()->current() }}'" aria-controls="" type="button">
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
                        <th>S.no.</th>
                        <th>User</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>IP Address</th>
                        <th>User Agent</th>
                        <th class="text-center">Login Time</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $sno = ($logs->currentPage() - 1) * $logs->perPage() + 1;
                    @endphp
                    @forelse ($logs as $log)
                    <tr>
                        <td>{{ $sno++ }}</td>
                        <td class="text-nowrap">{{ ucwords($log->user->name ?? 'N/A') }}</td>
                        <td class="">{{ $log->mobile ?? 'N/A' }}</td>
                        <td class="">{{ $log->email ?? 'N/A' }}</td>
                        <td class="">{{ $log->ip_address ?? 'N/A' }}</td>
                        <td class="">{{ $log->user_agent ?? 'N/A' }}</td>   
                        <td class="text-nowrap">{{ $log->logged_in_at }}</td>
                    </tr>
                    @empty
                    <tr>
                        <tr><td class="text-danger" colspan="99">No Record Found</td></tr>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-12 p-2">
        {{ $logs->appends(Request::all())->links() }}
    </div>
@endSection
@section('script_content')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script>
        function filter_data() {
            if (event.key === "Enter") {
                document.getElementById('filter-data-search-form').submit();
            }
        }
    </script>
@endSection
