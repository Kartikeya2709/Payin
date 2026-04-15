@extends('backend.layout.app')

@section('title', 'Pay-in Gateways')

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

    <div class="row g-4 mb-4">
        <div class="col-sm-4 col-xl-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span>Total Gateways</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2">{{ $stats['total_gateways'] }}</h4>
                            </div>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-success">
                                <i class="bx bx-sitemap bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4 col-xl-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span>Active Gateways</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2">{{ $stats['active_gateways'] }}</h4>
                            </div>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-warning">
                                <i class="bx bx-check-circle bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-4 col-xl-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="content-left">
                            <span>Inactive Gateways</span>
                            <div class="d-flex align-items-end mt-2">
                                <h4 class="mb-0 me-2">{{ $stats['inactive_gateways'] }}</h4>
                            </div>
                        </div>
                        <div class="avatar">
                            <span class="avatar-initial rounded bg-label-info">
                                <i class="bx bx-block bx-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="col-md-12 p-2">
            <div class="dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-end flex-md-row flex-column mb-3 mb-md-0">
                {{-- <div id="" class="m-1">
                    <form id="filter-data-search-form" action="" method="get">
                        <label><input type="text" class="form-control" name="search_key" value="{{ request()->get('search_key') }}" placeholder="Search.." aria-controls=""></label>
                    </form>
                </div>
                @if(request()->has('search_key') && request()->get('search_key'))
                    <button class="btn btn-danger m-1" tabindex="0" onclick="window.location.href = '{{ url('backend/merchants/lists') }}'" aria-controls="" type="button">
                        <i class="bx bx-x-circle"></i>
                    </button>
                @endif
                @if(\App\Models\User::hasAccess('Merchant Add'))
                    <div class="dt-buttons btn-group flex-wrap m-1">
                        <button class="btn buttons-collection dropdown-toggle btn-label-secondary mx-3" tabindex="0" aria-controls="" type="button" aria-haspopup="dialog" aria-expanded="false"><span><i class="bx bx-export me-1"></i>Export</span></button>
                        <button class="btn btn-secondary add-new btn-primary" tabindex="0" aria-controls="" type="button"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvasAddGateway"><span><i
                                    class="bx bx-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Add New
                                    Merchant</span></span></button>
                        <!-- <a href="{{ url('backend/merchants/add') }}" class="btn add-new btn-primary" type="button">
                            <i class="bx bx-plus me-0 me-sm-1"></i> Add New Merchant -->
                        </a>
                    </div>
                @endif --}}
                <div class="dt-buttons btn-group flex-wrap m-1">
                    <button class="btn btn-secondary add-new btn-primary" tabindex="0" aria-controls="" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#offcanvasAddGateway"><span><i
                                class="bx bx-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Add New
                                Gateway</span></span></button>
                </div>
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-users table border-top dataTable no-footer dtr-column" id=""
                aria-describedby="">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Code</th>
                        <th>API Endpoint</th>
                        <th class="text-center">Active | Inactive</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gateways as $gateway)
                        <tr>
                            <td>
                                <strong>{{ $gateway->name }}</strong>
                            </td>
                            <td><code>{{ $gateway->code }}</code></td>
                            <td>
                                <small class="text-muted">{{ Str::limit($gateway->api_endpoint, 30) }}</small>
                            </td>
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-block">
                                    <input class="form-check-input active-inactive-switch" type="checkbox" data-action-url="{{ url('backend/payin-gateways/'.$gateway->id.'/'.($gateway->is_active ? 0 : 1).'/toggle-status') }}" @if($gateway->is_active) checked @endif>
                                    <label class="form-check-label" for="flexSwitchCheckChecked"></label>
                                </div>
                            </td>
                            <td>
                                <div class="d-inline-block text-nowrap">
                                    <a class="btn btn-sm btn-icon edit-gateway" data-value="{{ $gateway->id }}" href="javascript:void(0)"><i class="bx bx-edit"></i></a>                                   
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-credit-card fa-3x mb-3"></i>
                                    <p>No payment gateways found.</p>
                                    <button class="btn btn-secondary add-new btn-primary" tabindex="0" aria-controls="" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasAddGateway">
                                        <span>
                                            <i class="bx bx-plus me-0 me-sm-1"></i>
                                            <span class="d-none d-sm-inline-block">Add Your First Gateway</span>
                                        </span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddGateway" aria-labelledby="offcanvasAddGatewayLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasAddGatewayLabel" class="offcanvas-title">Add Pay-in Gateway</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            <form action="{{ route('backend.payin.gateways.store') }}" class="add-new-gateway pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="addNewGatewayForm" novalidate="validate" method="post">
                @csrf
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="add-gateway-name">Gateway Name</label>
                    <input type="text" class="form-control @if(!old('_method')) @error('name') is-invalid @enderror @endif" id="add-gateway-name" placeholder="Enter Gateway Name" name="name" aria-label="Enter Gateway Name" required value="{{ !old('_method') ? old('name') : '' }}">
                    @if(!old('_method'))
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="add-gateway-code">Gateway Code</label>
                    <input type="number" class="form-control @if(!old('_method')) @error('code') is-invalid @enderror @endif" id="add-gateway-code" placeholder="Enter Gateway Code" name="code" aria-label="Enter Gateway Code" required value="{{ !old('_method') ? old('code') : '' }}">
                    <small class="text-muted">Unique numeric identifier for the gateway</small>
                    @if(!old('_method'))
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="add-gateway-endpoint">API Endpoint</label>
                    <input type="url" class="form-control @if(!old('_method')) @error('api_endpoint') is-invalid @enderror @endif" id="add-gateway-endpoint" placeholder="https://api.example.com/v1" name="api_endpoint" aria-label="Enter API Endpoint" required value="{{ !old('_method') ? old('api_endpoint') : '' }}">
                    @if(!old('_method'))
                        @error('api_endpoint')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                {{-- <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="add-gateway-config">Additional Configuration</label>
                    <textarea class="form-control" id="add-gateway-config" name="config" rows="3" placeholder='{"mode": "sandbox", "version": "v1"}'></textarea>
                    <small class="text-muted">JSON format configuration (optional)</small>
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div> --}}
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input @if(!old('_method')) @error('is_active') is-invalid @enderror @endif" type="checkbox" id="add-gateway-active" name="is_active" {{ !old('_method') ? (old('is_active') ? 'checked' : '') : '' }}>
                        <label class="form-check-label" for="add-gateway-active">Active | InActive</label>
                        @if(!old('_method'))
                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Add Gateway</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>
        </div>
    </div>

    <!-- Edit Gateway Offcanvas -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEditGateway" aria-labelledby="offcanvasEditGatewayLabel" aria-modal="true" role="dialog">
        <div class="offcanvas-header">
            <h5 id="offcanvasEditGatewayLabel" class="offcanvas-title">Edit Pay-in Gateway</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            <form action="" class="edit-new-gateway pt-0 fv-plugins-bootstrap5 fv-plugins-framework" id="editNewGatewayForm" novalidate="validate" method="post">
                @csrf
                @method('PUT')
                <input type="hidden" name="gateway_id" id="edit-gateway-id" value="{{ old('_method') ===  'PUT' ? old('gateway_id') : '' }}">
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="edit-gateway-name">Gateway Name</label>
                    <input type="text" class="form-control @if(old('_method') ===  'PUT') @error('name') is-invalid @enderror @endif" id="edit-gateway-name" placeholder="Enter Gateway Name" name="name" value="{{ old('_method') ===  'PUT' ? old('name') : '' }}" aria-label="Enter Gateway Name" required>
                    @if(old('_method') ===  'PUT')
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="edit-gateway-code">Gateway Code</label>
                    <input type="number" class="form-control @if(old('_method') ===  'PUT') @error('code') is-invalid @enderror @endif" id="edit-gateway-code" placeholder="Enter Gateway Code" name="code" value="{{ old('_method') ===  'PUT' ? old('code') : '' }}" aria-label="Enter Gateway Code" required>
                    <small class="text-muted">Unique numeric identifier for the gateway</small>
                    @if(old('_method') ===  'PUT')
                        @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="edit-gateway-endpoint">API Endpoint</label>
                    <input type="url" class="form-control @if(old('_method') ===  'PUT') @error('api_endpoint') is-invalid @enderror @endif" id="edit-gateway-endpoint" placeholder="https://api.example.com/v1" name="api_endpoint" value="{{ old('_method') ===  'PUT' ? old('api_endpoint') : '' }}" aria-label="Enter API Endpoint" required>
                    @if(old('_method') ===  'PUT')    
                        @error('api_endpoint')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    @endif
                </div>
                {{-- <div class="mb-3 fv-plugins-icon-container">
                    <label class="form-label" for="edit-gateway-config">Additional Configuration</label>
                    <textarea class="form-control" id="edit-gateway-config" name="config" rows="3" placeholder='{"mode": "sandbox", "version": "v1"}'></textarea>
                    <small class="text-muted">JSON format configuration (optional)</small>
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                    </div>
                </div> --}}
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input @if(old('_method') ===  'PUT') @error('is_active') is-invalid @enderror @endif" type="checkbox" id="edit-gateway-active" name="is_active" {{ old('_method') ===  'PUT' ? (old('is_active') ? 'checked' : '' ) : '' }}>
                        <label class="form-check-label" for="edit-gateway-active">Active | InActive</label>
                        @if(old('_method') ===  'PUT')    
                            @error('is_active')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>
                </div>
                <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit ladda-button" data-style="expand-right">Update Gateway</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            </form>
        </div>
    </div>

    <!-- View Gateway Modal -->
    <div class="modal fade" id="viewGatewayModal" tabindex="-1" role="dialog" aria-labelledby="viewGatewayModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewGatewayModalLabel">Gateway Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Name:</label>
                                <p id="view-name" class="form-control-plaintext"></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Code:</label>
                                <p id="view-code" class="form-control-plaintext"><code></code></p>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">API Endpoint:</label>
                        <p id="view-endpoint" class="form-control-plaintext text-break"></p>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Client ID:</label>
                                <p id="view-client-id" class="form-control-plaintext"><code></code></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Client Secret:</label>
                                <p id="view-client-secret" class="form-control-plaintext">
                                    <code class="text-muted"></code>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Minimum Amount:</label>
                                <p id="view-min-amount" class="form-control-plaintext"></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Maximum Amount:</label>
                                <p id="view-max-amount" class="form-control-plaintext"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @section('script_content')

        <script>

            $(document).ready(function() {
                // Check for validation errors and show appropriate offcanvas
                @if($errors->any())
                    @if(old('_method') === 'PUT')
                        // For edit form errors
                        const gatewayId = "{{ old('gateway_id') }}";
                        if (gatewayId) {
                            $('#editNewGatewayForm').attr('action', '{{ route('backend.payin.gateways.update', ':id') }}'.replace(':id', gatewayId));
                            $('#offcanvasEditGateway').offcanvas('show');
                        }
                    @else
                        // For add form errors
                        $('#offcanvasAddGateway').offcanvas('show');
                    @endif
                @endif
                $('.edit-gateway').click(function() {
                    var button = $(this);                    
                    const gatewayId = $(this).data('value');
                    
                    // Clear all validation states and messages
                    $('#editNewGatewayForm input').removeClass('is-invalid');
                    $('#editNewGatewayForm .invalid-feedback').remove();
                    
                    $('#edit-gateway-id').val(gatewayId);
                    $('#editNewGatewayForm').attr('action', '{{ route('backend.payin.gateways.update', ':id') }}'.replace(':id', gatewayId));
                    $('#editNewGatewayForm')[0].reset();
                    $.ajax({
                        url: `/backend/payin-gateways/${gatewayId}/edit`,
                        method: 'GET',
                        beforeSend: function() {
                            button.prop('disabled', true).html('<i class="bx bx-loader bx-spin"></i>');
                        },
                        success: function(response) {
                            console.log(response);
                            if (response.success) {
                                // Clear any old validation data and populate with fresh data
                                $('#edit-gateway-name').val(response.gateway.name);
                                $('#edit-gateway-code').val(response.gateway.code);
                                $('#edit-gateway-endpoint').val(response.gateway.api_endpoint);
                                $('#edit-gateway-active').prop('checked', response.gateway.is_active);

                                // Show the offcanvas form
                                $('#offcanvasEditGateway').offcanvas('show');
                            } else {
                                showAlert('danger', response.message);
                            }
                            button.prop('disabled', false).html('<i class="bx bx-edit"></i>');
                        },
                        error: function(xhr) {
                            const message = xhr.responseJSON?.message || 'Failed to fetch gateway data';
                            showAlert('danger', message);
                        }
                    });
                });

                $('.active-inactive-switch').change(function() {
                    window.location.href = $(this).data('action-url');
                });

                // View Gateway Details
                $('.view-gateway-btn').click(function() {
                    const data = $(this).data();

                    $('#view-name').text(data.name);
                    $('#view-code code').text(data.code);
                    $('#view-endpoint').text(data.endpoint);
                    $('#view-client-id code').text(data.clientId);
                    $('#view-client-secret code').text(data.clientSecret);
                    $('#view-min-amount').text('₹' + parseFloat(data.minAmount).toLocaleString('en-IN', {
                        minimumFractionDigits: 2
                    }));
                    $('#view-max-amount').text('₹' + parseFloat(data.maxAmount).toLocaleString('en-IN', {
                        minimumFractionDigits: 2
                    }));

                    $('#viewGatewayModal').modal('show');
                });
            });
        </script>
    @endsection
@endsection
