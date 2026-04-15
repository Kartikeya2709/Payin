@extends('merchant.layout')

@section('title', 'Pay-in Gateways')

@section('body_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Pay-in Gateways</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('merchant.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('merchant.payin.index') }}">Pay-in</a></li>
                        <li class="breadcrumb-item active">Gateways</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-1">
                            <p class="text-truncate font-size-14 mb-2">Available Gateways</p>
                            <h4 class="mb-2">{{ $stats['total_gateways'] }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-primary rounded-3">
                                <i class="ri-bank-line font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-1">
                            <p class="text-truncate font-size-14 mb-2">Active Gateways</p>
                            <h4 class="mb-2">{{ $stats['active_gateways'] }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-success rounded-3">
                                <i class="ri-check-line font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-1">
                            <p class="text-truncate font-size-14 mb-2">Your Transactions</p>
                            <h4 class="mb-2">{{ number_format($stats['merchant_transactions']) }}</h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-info rounded-3">
                                <i class="ri-file-list-3-line font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <div class="flex-1">
                            <p class="text-truncate font-size-14 mb-2">Success Rate</p>
                            <h4 class="mb-2">
                                @if($stats['merchant_transactions'] > 0)
                                    {{ number_format(($stats['successful_transactions'] / $stats['merchant_transactions']) * 100, 1) }}%
                                @else
                                    0%
                                @endif
                            </h4>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-warning rounded-3">
                                <i class="ri-trophy-line font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Default Gateway Info -->
    @if($stats['default_gateway'])
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info d-flex align-items-center" role="alert">
                <i class="ri-information-line me-2"></i>
                <div>
                    <strong>Default Gateway:</strong> {{ $stats['default_gateway']->name }} 
                    <span class="badge bg-primary ms-2">{{ $stats['default_gateway']->code }}</span>
                    - This gateway will be used for your payment transactions by default.
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Gateways List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Available Payment Gateways</h4>
                            <p class="card-title-desc">These are the payment gateways available for your transactions</p>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-nowrap table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Gateway</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Default</th>
                                    <th scope="col">Limits</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($gateways as $gateway)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-xs me-3">
                                                <span class="avatar-title rounded-circle bg-{{ $gateway->is_active ? 'success' : 'secondary' }} text-white">
                                                    <i class="ri-bank-line"></i>
                                                </span>
                                            </div>
                                            <div>
                                                <h5 class="font-size-14 mb-1">{{ $gateway->name }}</h5>
                                                <p class="text-muted font-size-12 mb-0">{{ $gateway->code }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-soft-info">Payment</span>
                                    </td>
                                    <td>
                                        @if($gateway->is_active)
                                            <span class="badge badge-soft-success">Active</span>
                                        @else
                                            <span class="badge badge-soft-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($gateway->is_default)
                                            <span class="badge badge-soft-primary">
                                                <i class="ri-star-fill me-1"></i>Default
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            Min: ₹{{ number_format($gateway->min_amount, 2) }}<br>
                                            Max: ₹{{ number_format($gateway->max_amount, 2) }}
                                        </small>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-info" onclick="viewGatewayDetails({{ $gateway->id }})">
                                            <i class="ri-eye-line"></i> View Details
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="ri-bank-line font-size-48 text-muted mb-3"></i>
                                            <h5>No Gateways Available</h5>
                                            <p>There are no payment gateways configured yet. Please contact support.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Gateway Details Modal -->
<div class="modal fade" id="gatewayDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Gateway Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="gatewayDetailsContent">
                <!-- Content will be loaded via AJAX -->
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function viewGatewayDetails(gatewayId) {
    const modal = new bootstrap.Modal(document.getElementById('gatewayDetailsModal'));
    const contentDiv = document.getElementById('gatewayDetailsContent');
    
    // Show loading spinner
    contentDiv.innerHTML = `
        <div class="text-center">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    
    modal.show();
    
    // Fetch gateway details
    fetch(`{{ url('merchant/payin/gateways') }}/${gatewayId}/details`)
        .then(response => response.json())
        .then(data => {
            const gateway = data.gateway;
            const stats = data.stats;
            
            contentDiv.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="mb-3">Gateway Information</h6>
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td><strong>Name:</strong></td>
                                <td>${gateway.name}</td>
                            </tr>
                            <tr>
                                <td><strong>Code:</strong></td>
                                <td><span class="badge bg-info">${gateway.code}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    ${gateway.is_active ? 
                                        '<span class="badge bg-success">Active</span>' : 
                                        '<span class="badge bg-secondary">Inactive</span>'
                                    }
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Default:</strong></td>
                                <td>
                                    ${gateway.is_default ? 
                                        '<span class="badge bg-primary"><i class="ri-star-fill me-1"></i>Yes</span>' : 
                                        '<span class="text-muted">No</span>'
                                    }
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Min Amount:</strong></td>
                                <td>₹${parseFloat(gateway.min_amount).toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
                            </tr>
                            <tr>
                                <td><strong>Max Amount:</strong></td>
                                <td>₹${parseFloat(gateway.max_amount).toLocaleString('en-IN', {minimumFractionDigits: 2})}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="mb-3">Your Transaction Stats</h6>
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <h4 class="mb-1 text-primary">${stats.total_transactions}</h4>
                                        <p class="text-muted mb-0 font-size-12">Total</p>
                                    </div>
                                    <div class="col-4">
                                        <h4 class="mb-1 text-success">${stats.successful_transactions}</h4>
                                        <p class="text-muted mb-0 font-size-12">Success</p>
                                    </div>
                                    <div class="col-4">
                                        <h4 class="mb-1 text-info">₹${parseFloat(stats.total_amount || 0).toLocaleString('en-IN')}</h4>
                                        <p class="text-muted mb-0 font-size-12">Amount</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        ${stats.total_transactions > 0 ? `
                            <div class="mt-3">
                                <small class="text-muted">
                                    Success Rate: <strong>${((stats.successful_transactions / stats.total_transactions) * 100).toFixed(1)}%</strong>
                                </small>
                            </div>
                        ` : `
                            <div class="mt-3">
                                <small class="text-muted">No transactions yet with this gateway</small>
                            </div>
                        `}
                    </div>
                </div>
            `;
        })
        .catch(error => {
            console.error('Error:', error);
            contentDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="ri-error-warning-line me-2"></i>
                    Failed to load gateway details. Please try again.
                </div>
            `;
        });
}
</script>
@endsection
