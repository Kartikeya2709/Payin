@extends('merchant.layout')

@section('title', 'Pay-in Transactions')

@section('body_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Pay-in Transactions</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('merchant.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Pay-in</li>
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
                            <p class="text-truncate font-size-14 mb-2">Total Transactions</p>
                            <h4 class="mb-2">{{ number_format($stats['total_transactions']) }}</h4>
                            <p class="text-muted mb-0">
                                <span class="text-success fw-bold font-size-12 me-2">
                                    <i class="ri-arrow-right-up-line me-1 align-middle"></i>
                                    {{ $stats['today_transactions'] }}
                                </span>
                                <span class="text-muted">Today</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-primary rounded-3">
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
                            <p class="text-truncate font-size-14 mb-2">Successful</p>
                            <h4 class="mb-2">{{ number_format($stats['successful_transactions']) }}</h4>
                            <p class="text-muted mb-0">
                                <span class="text-success fw-bold font-size-12 me-2">
                                    {{ $stats['total_transactions'] > 0 ? number_format(($stats['successful_transactions'] / $stats['total_transactions']) * 100, 1) : 0 }}%
                                </span>
                                <span class="text-muted">Success Rate</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-success rounded-3">
                                <i class="ri-check-double-line font-size-24"></i>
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
                            <p class="text-truncate font-size-14 mb-2">Total Amount</p>
                            <h4 class="mb-2">₹{{ number_format($stats['total_amount'], 2) }}</h4>
                            <p class="text-muted mb-0">
                                <span class="text-success fw-bold font-size-12 me-2">
                                    ₹{{ number_format($stats['today_amount'], 2) }}
                                </span>
                                <span class="text-muted">Today</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-info rounded-3">
                                <i class="ri-money-rupee-circle-line font-size-24"></i>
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
                            <p class="text-truncate font-size-14 mb-2">Pending</p>
                            <h4 class="mb-2">{{ number_format($stats['pending_transactions']) }}</h4>
                            <p class="text-muted mb-0">
                                <span class="text-danger fw-bold font-size-12 me-2">
                                    {{ $stats['failed_transactions'] }}
                                </span>
                                <span class="text-muted">Failed</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-light text-warning rounded-3">
                                <i class="ri-time-line font-size-24"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">Quick Actions</h5>
                        </div>
                        <div class="col-auto">
                            <div class="btn-group" role="group">
                                <!-- <a href="{{ route('merchant.payin.custom-page') }}" class="btn btn-outline-primary">
                                    <i class="ri-palette-line me-1"></i> Customize Page
                                </a> -->
                                <a href="{{ route('merchant.payin.export') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" 
                                   class="btn btn-outline-success">
                                    <i class="ri-file-excel-2-line me-1"></i> Export Data
                                </a>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#integrationModal">
                                    <i class="ri-code-s-slash-line me-1"></i> API Integration
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Filters</h4>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('merchant.payin.index') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="">All Status</option>
                                    <!-- <option value="INITIAL" {{ request('status') == 'INITIAL' ? 'selected' : '' }}>Initial</option> -->
                                    <option value="CREATED" {{ request('status') == 'CREATED' ? 'selected' : '' }}>CREATED</option>
                                    <option value="SUCCESS" {{ request('status') == 'SUCCESS' ? 'selected' : '' }}>SUCCESS</option>
                                    <option value="FAILED" {{ request('status') == 'FAILED' ? 'selected' : '' }}>FAILED</option>
                                    <option value="REVERSED" {{ request('status') == 'REVERSED' ? 'selected' : '' }}>REVERSED</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Amount Range</label>
                                <select name="amount_range" class="form-select">
                                    <option value="">All Amounts</option>
                                    <option value="0-100" {{ request('amount_range') == '0-100' ? 'selected' : '' }}>₹0 - ₹100</option>
                                    <option value="100-500" {{ request('amount_range') == '100-500' ? 'selected' : '' }}>₹100 - ₹500</option>
                                    <option value="500-1000" {{ request('amount_range') == '500-1000' ? 'selected' : '' }}>₹500 - ₹1,000</option>
                                    <option value="1000-5000" {{ request('amount_range') == '1000-5000' ? 'selected' : '' }}>₹1,000 - ₹5,000</option>
                                    <option value="5000+" {{ request('amount_range') == '5000+' ? 'selected' : '' }}>₹5,000+</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Date From</label>
                                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Date To</label>
                                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="card-title">Your Pay-in Transactions</h4>
                            <p class="card-title-desc">Monitor and manage your payment transactions</p>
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
                                    <th scope="col">Transaction</th>
                                    <th scope="col">Customer</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Gateway</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payins as $payin)
                                <tr>
                                    <td>
                                        <div>
                                            <h5 class="font-size-14 mb-1">{{ $payin->txn_id }}</h5>
                                            <p class="text-muted font-size-12 mb-0">Order: {{ $payin->merchant_transaction_id }}</p>
                                            @if($payin->merchant_transaction_id)
                                                <p class="text-muted font-size-12 mb-0">OrderID: {{ $payin->orderinfo ?? 'N/A'}}</p>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($payin->customer_name || $payin->customer_email || $payin->customer_phone)
                                            <div class="customer-details">
                                                @if($payin->customer_name)
                                                    <h5 class="font-size-14 mb-1">{{ $payin->customer_name }}</h5>
                                                @endif
                                                @if($payin->customer_email)
                                                    <p class="text-muted font-size-12 mb-0">
                                                        <i class="mdi mdi-email-outline me-1"></i>{{"Email:"}} {{ $payin->customer_email }}
                                                    </p>
                                                @endif
                                                @if($payin->customer_phone)
                                                    <p class="text-muted font-size-12 mb-0">
                                                        <i class="mdi mdi-phone-outline me-1"></i>{{"Phone:"}} {{ $payin->customer_phone }}
                                                    </p>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">No customer details</span>
                                        @endif
                                    </td>
                                    <td>
                                        <h5 class="font-size-14 mb-1">₹{{ number_format($payin->amount, 2) }}</h5>
                                        @if($payin->payer_name)
                                            <p class="text-muted font-size-12 mb-0">By: {{ $payin->payer_name }}</p>
                                        @endif
                                    </td>
                                    <td>
                                    @php
                                                $statusClass = 'secondary';
                                                if ($payin->status == 'SUCCESS') {
                                                    $statusClass = 'success';
                                                } elseif ($payin->status == 'FAILED') {
                                                    $statusClass = 'danger';
                                                } elseif ($payin->status == 'CREATED') {
                                                    $statusClass = 'info';
                                                }
                                            @endphp
                                        <span class="badge bg-{{ $statusClass }} text-white">
                                            {{ $payin->status }}
                                        </span>
                                        <!-- @switch($payin->status)
                                            @case('SUCCESS')
                                                <span class="badge badge-soft-success">Success</span>
                                                @break
                                            @case('FAILURE')
                                                <span class="badge badge-soft-danger">Failed</span>
                                                @break
                                            @case('PENDING')
                                                <span class="badge badge-soft-warning">Pending</span>
                                                @break
                                            @default
                                                <span class="badge badge-soft-secondary">{{ $payin->status }}</span>
                                        @endswitch -->
                                    </td>
                                    <td>
                                        <span class="badge  badge-primary-soft badge bg-dark text-white ">{{ $payin->payin_partner }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted">
                                            {{ $payin->transaction_date ? $payin->transaction_date->format('d M Y') : $payin->created_at->format('d M Y') }}
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            {{ $payin->transaction_date ? $payin->transaction_date->format('h:i A') : $payin->created_at->format('h:i A') }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <a href="#" class="dropdown-toggle card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="mdi mdi-dots-horizontal font-size-18"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item" href="{{ route('merchant.payin.show', $payin) }}">
                                                    <i class="ri-eye-line align-bottom me-2 text-muted"></i> View Details
                                                </a>
                                                <div class="dropdown-divider"></div>                   
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="ri-file-list-3-line font-size-48 d-block mb-3"></i>
                                            <h5>No Transactions Found</h5>
                                            <p>Start accepting payments to see transactions here</p>
                                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#integrationModal">
                                                Get Started
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($payins->hasPages())
                        <div class="row mt-4">
                            <div class="col">
                                {{ $payins->appends(request()->query())->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- API Integration Modal -->
<div class="modal fade" id="integrationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">API Integration Guide</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <h6>API Endpoint</h6>
                        <div class="bg-light p-3 rounded mb-3">
                            <code>POST {{ config('app.url') }}/api/payin/initiate</code>
                        </div>
                        
                        <h6>Headers</h6>
                        <div class="bg-light p-3 rounded mb-3">
                            <code>
                                Content-Type: application/json<br>
                                Authorization: Bearer YOUR_API_KEY
                            </code>
                        </div>
                        
                        <h6>Request Body</h6>
                        <div class="bg-light p-3 rounded mb-3">
                            <pre><code>{
    "amount": 100.00,
    "customer_name": "John Doe",
    "customer_email": "john@example.com",
    "customer_phone": "9876543210",
    "redirect_url": "https://yoursite.com/success",
    "webhook_url": "https://yoursite.com/webhook"
}</code></pre>
                        </div>
                        
                        <h6>Response</h6>
                        <div class="bg-light p-3 rounded mb-3">
                            <pre><code>{
    "success": true,
    "data": {
        "txn_id": "TXN123456789",
        "order_id": "ORDER123",
        "checkout_url": "{{ config('app.url') }}/payin/checkout/TXN123456789",
        "upi_link": "upi://pay?..."
    }
}</code></pre>
                        </div>
                        
                        <div class="alert alert-info">
                            <i class="ri-information-line me-2"></i>
                            <strong>Note:</strong> You can find your API keys in the API Settings section of your dashboard.
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" class="btn btn-primary">View API Documentation</a>
            </div>
        </div>
    </div>
</div>
@endsection
