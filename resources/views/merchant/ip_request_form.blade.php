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
    <div class="col-md-12 p-4">
        <div class="row">
            <form id="IPForm" enctype="multipart/form-data" action="{{ url('merchant/ip_request') }}" method="POST">
                <div class="row">
                    @csrf
                    <input type="hidden" name="action" value="add"/>
                    <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                        <label for="ip_address" class="form-label">IP Address</label>
                        <input type="text" id="ip_address" name="ip_address" class="form-control" value="" placeholder="IP Address">
                    </div>
                    <div class="mb-3 col-12">
                        <button type="submit" class="btn btn-primary me-3 ladda-button" data-style="expand-right">Add IP Address</button>
                        <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                    </div>
                </div>
            </form>
            <hr class="my-4">
            <table class="table table-bordered" id="documentsTable">
                <thead>
                    <tr>
                        <th>IP Address</th>
                        <th>Status</th>
                        {{-- <th>Add By</th> --}}
                        <th>Added AT</th>
                        {{-- <th>Approved By</th> --}}
                        <th>Approved AT</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($merchant_ips as $ip) 
                        <tr>
                            <td>{{$ip->ip_address}}</td>
                            <td>
                                @if($ip->is_active == 0)
                                    <span class="text-warning">Pending</span>
                                @elseif($ip->is_active == 1)
                                    <span class="text-success">Active</span>
                                @else
                                    <span class="text-danger">Rejected</span>
                                @endif
                            </td>
                            {{-- <td>{{$ip->added_by ? App\Models\User::find($ip->added_by)->name  : "By Merchant Self"}}</td> --}}
                            <td>{{$ip->created_at}}</td>
                            {{-- <td>@if($ip->approved_at) {{$ip->approved_by ? App\Models\User::find($ip->approved_by)->name  : "By Merchant Self"}} @else -- @endif</td> --}}
                            <td>{{$ip->approved_at ? $ip->approved_at : "--"}}</td>
                            <td>
                                @if($ip->is_active == 2)
                                    <span class="text-danger">Rejected</span>
                                @elseif($ip->is_active == 0)
                                    <button class="btn btn-sm btn-icon" onclick="getEditForm({{$ip->id}})" tabindex="0" aria-controls="" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEdit"><i class="bx bx-edit"></i></button>
                                    <form class="d-inline-block" action="{{ url('merchant/ip_request') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="ip_id" value="{{$ip->id}}">
                                        <input type="hidden" name="action" value="delete_ip"/>
                                        <button class="btn btn-danger btn-sm delete-row ladda-button" data-style="expand-right">Delete</button>
                                    </form>
                                @else 
                                    --
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="no-data-found"><td colspan="99" class="text-danger">Document not found</td></tr>
                    @endforelse
                    <!-- Rows will be dynamically added here -->
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- Merchant edit form -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEdit" aria-labelledby="offcanvasEditLabel" aria-modal="true" role="dialog">
    <div class="offcanvas-header">
        <h5 id="offcanvasEditLabel" class="offcanvas-title">Edit IP</h5>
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
    function getEditForm(ip_id) {
        $.get(`{{ url('merchant/ip_request') }}`, {'action' : 'edit_form', 'ip_id': ip_id}, function(res, status) {
            $("#edit_form_area").html(res);
        });
    }
</script>
@endSection