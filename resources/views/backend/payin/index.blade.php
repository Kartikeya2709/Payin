@extends('backend.layout.app')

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
                        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Pay-in Transactions</li>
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
                            <p class="text-truncate font-size-24 mb-2">Total Transactions</p>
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
                            <h4 class="mb-2">₹{{ number_format($stats['total_amount_today'], 2) }}</h4>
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
                                <span class="text-warning fw-bold font-size-12 me-2">
                                    <i class="ri-time-line align-middle"></i>
                                </span>
                                <span class="text-muted">Awaiting processing</span>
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

    <!-- Filters -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Filters</h4>
                    <div class="d-flex align-items-center">
                        @if(request()->hasAny(['status', 'merchant_id', 'date_from', 'date_to']))
                            <a href="{{ route('backend.payin.index') }}" class="btn btn-sm btn-outline-secondary me-2">
                                <i class="ri-refresh-line"></i> Reset Filters
                            </a>
                        @endif
                        <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                            <i class="ri-filter-line"></i> Toggle Filters
                        </button>
                    </div>
                </div>
                <div class="collapse show" id="filterCollapse">
                    <div class="card-body">
                        <form method="GET" action="{{ route('backend.payin.index') }}">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="">All Status</option>
                                        <option value="CREATED" {{ request('status') == 'CREATED' ? 'selected' : '' }}>CREATED</option>
                                        <option value="SUCCESS" {{ request('status') == 'SUCCESS' ? 'selected' : '' }}>SUCCESS</option>
                                        <option value="FAILED" {{ request('status') == 'FAILED'  ? 'selected' : '' }}>FAILED</option>
                                        <option value="FAILURE" {{ request('status') == 'FAILURE'  ? 'selected' : '' }}>FAILURE (UPI)</option>
                                        <option value="REVERSED" {{ request('status') == 'REVERSED' ? 'selected' : '' }}>REVERSED</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Merchant</label>
                                    <select name="merchant_id" class="form-select">
                                        <option value="">All Merchants</option>
                                        @foreach($merchants as $merchant)
                                            <option value="{{ $merchant->id }}" {{ request('merchant_id') == $merchant->id ? 'selected' : '' }}>
                                                {{ $merchant->business_name }}
                                            </option>
                                        @endforeach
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
                                        <button type="submit" class="btn btn-primary">
                                            <i class="ri-search-line"></i> Apply
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Stats Cards -->
                <div class="card-body border-top">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 bg-dark">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-soft-primary rounded me-3">
                                        <span class="avatar-title text-primary font-size-18 rounded">
                                            <i class="ri-exchange-line"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">{{ number_format($stats['total_transactions']) }}</h5>
                                        <p class="text-muted mb-0">Total Transactions</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 bg-dark">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-soft-success rounded me-3">
                                        <span class="avatar-title text-white font-size-18 rounded">
                                            <i class="ri-check-double-line"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h5 class="mb-1" style="color: #28a745;">{{ number_format($stats['successful_transactions']) }}</h5>
                                        <p class="text-muted mb-0">
                                            Successful 
                                            <span class="badge bg-soft-success text-success ms-1">{{ $stats['success_rate'] }}%</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 bg-dark">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-soft-danger rounded me-3">
                                        <span class="avatar-title text-danger font-size-18 rounded">
                                            <i class="ri-close-line"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h5 class="mb-1" style="color: #dc3545;">{{ number_format($stats['failed_transactions']) }}</h5>
                                        <p class="text-muted mb-0">
                                            Failed 
                                            <span class="badge bg-soft-danger text-danger ms-1">{{ $stats['failure_rate'] }}%</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 bg-dark">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-soft-info rounded me-3">
                                        <span class="avatar-title text-info font-size-18 rounded">
                                            <i class="ri-time-line"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <h5 class="mb-2" style="color: #17a2b8;">{{ number_format($stats['created_transactions']) }}</h5>
                                        <p class="text-muted mb-0">Created <span class="badge bg-soft-info text-info ms-1">{{ $stats['created_rate'] }}%</span></p>                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
                            <h4 class="card-title">Pay-in Transactions</h4>
                            <p class="card-title-desc">Monitor all Pay-in transactions across merchants</p>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('backend.payin.export') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}" 
                               class="btn btn-success">
                                <i class="ri-file-excel-2-line align-bottom me-1"></i> Export CSV
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-nowrap table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">S.No</th>
                                    <th scope="col">Order Details</th>
                                    <th scope="col">Merchant</th>
                                    <th scope="col">Customer</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Payment Gateway</th>
                                    <!-- <th scope="col">Payer Details</th> -->
                                    <th scope="col">Check Status</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Time</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div>
                                            <p class="font-size-12 mb-0">Order ID: <b>{{ $transaction->merchant_transaction_id ?? 'N/A' }}</b></p>
                                            <p class="font-size-12 mb-0">Transaction ID: <b>{{ $transaction->orderinfo ?? 'N/A' }}</b></p>
                                        </div>
                                    </td>
                                    <td>
                                        @if($transaction->merchant)
                                            <div>
                                                <h5 class="font-size-14 mb-1">{{ $transaction->merchant->business_name ?? $transaction->merchant->name ?? 'N/A' }}</h5>
                                                <p class="text-muted font-size-12 mb-0">{{ $transaction->merchant->email ?? 'N/A' }}</p>
                                                <p class="text-muted font-size-12 mb-0">ID: {{ $transaction->merchant_id }}</p>
                                            </div>
                                        @else
                                            <div>
                                                <h5 class="font-size-14 mb-1 text-muted">No Merchant</h5>
                                                <p class="text-muted font-size-12 mb-0">N/A</p>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                       
                                        @if($transaction->order && $transaction->order->customer_details)
                                            @php 
                                                $customerDetails = is_array($transaction->order->customer_details) 
                                                    ? $transaction->order->customer_details 
                                                    : json_decode($transaction->order->customer_details, true);
                                            @endphp
                                            <div>
                                                @if(!empty($customerDetails['firstName']) || !empty($customerDetails['lastName']))
                                                    <h5 class="font-size-14 mb-1">
                                                        {{ trim(($customerDetails['firstName'] ?? '') . ' ' . ($customerDetails['lastName'] ?? '')) }}
                                                    </h5>
                                                @endif
                                                
                                                @if(!empty($customerDetails['email']))
                                                    <p class="text-muted font-size-12 mb-0">{{ $customerDetails['email'] }}</p>
                                                @endif
                                                
                                                @if(!empty($customerDetails['phone']))
                                                    <p class="text-muted font-size-12 mb-0">{{ $customerDetails['phone'] }}</p>
                                                @endif
                                                
                                                @if(!empty($customerDetails['chEmail']))
                                                    <p class="text-muted font-size-12 mb-0">{{ $customerDetails['chEmail'] }}</p>
                                                @endif
                                                
                                                @if(!empty($customerDetails['chMobile']))
                                                    <p class="text-muted font-size-12 mb-0">{{ $customerDetails['chMobile'] }}</p>
                                                @endif
                                            </div>
                                        @elseif($transaction->payer_name)
                                            <div>
                                                <h5 class="font-size-14 mb-1">{{ $transaction->payer_name }}</h5>
                                                @if($transaction->payer_vpa)
                                                    <p class="text-muted font-size-12 mb-0">VPA: {{ $transaction->payer_vpa }}</p>
                                                @endif
                                                @if($transaction->payer_account_number)
                                                    <p class="text-muted font-size-12 mb-0">A/C: ••••{{ substr($transaction->payer_account_number, -4) }}</p>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <h5 class="font-size-14 mb-1 text-success">₹{{ number_format($transaction->amount, 2) }}</h5>
                                        @if($transaction->convenience_fee && $transaction->convenience_fee > 0)
                                            <p class="text-muted font-size-12 mb-0">Fee: ₹{{ number_format($transaction->convenience_fee, 2) }}</p>
                                        @endif
                                        @if($transaction->payment_mode)
                                            <span class="badge badge-soft-info font-size-10">{{ $transaction->payment_mode }}</span>
                                        @endif
                                        @if($transaction->vpa)
                                            <p class="text-muted font-size-12 mb-0">VPA: {{ $transaction->vpa }}</p>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            @php
                                                $statusClass = 'secondary';
                                                if ($transaction->status == 'SUCCESS') {
                                                    $statusClass = 'success';
                                                } elseif ($transaction->status == 'FAILED') {
                                                    $statusClass = 'danger';
                                                } elseif ($transaction->status == 'CREATED') {
                                                    $statusClass = 'info';
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $statusClass }} text-white">
                                                {{ $transaction->status ?? 'UNKNOWN' }}
                                            </span>
                                            @if($transaction->status_code)
                                                <p class="text-muted font-size-12 mb-0">Code: {{ $transaction->status_code }}</p>
                                            @endif
                                            @if($transaction->payment_mode)
                                                <p class="text-muted font-size-12 mb-0">Mode: {{ $transaction->payment_mode }}</p>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                    <button type="button" class="btn btn-dark"> {{ $transaction->payin_partner }}</button>
                                    </td>
                                    <td>
                                        @if($transaction->merchant)
                                        <!-- <div class="card-body"> -->
                                            <!-- <div class="row mb-1"> -->
                                                <!-- <div class="col-md-6"> -->
                                                    <div class="input-group">
                                                        @php
                                                            $merchant = $transaction->merchant;
                                                        @endphp
                                                        <button type="button" class="checkStatusBtn btn btn-dark"
                                                            data-id="{{ $transaction->id }}"
                                                            data-order-id="{{ $transaction->merchant_reference_id }}"
                                                            data-merchant-id="{{ $merchant->id ?? '' }}"
                                                            data-gateway="{{ $transaction->apicode }}"
                                                        >
                                                        <i class="bx bx-refresh bx-sm"></i>
                                                            <!-- <i class="bx bx-refresh bx-sm"></i> Check Status -->
                                                        </button>
                                                    </div>
                                                <!-- </div> -->
                                            <!-- </div>
                                        </div> -->
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <span class="text-muted font-size-12"><b>
                                                {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y') : $transaction->created_at->format('d M Y') }}
                                            </b></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                        <small class="text-muted font-size-20"><b>
                                                {{ $transaction->transaction_date ? $transaction->transaction_date->format('h:i:s A') : $transaction->created_at->format('h:i:s A') }}
                                            </b></small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <a href="#" class="dropdown-toggle card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="mdi mdi-dots-horizontal font-size-18"></i>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item" href="{{ route('backend.payin.show', $transaction->id) }}">
                                                    <i class="ri-eye-line align-bottom me-2 text-muted"></i> View Details
                                                </a>

                                                @if(in_array($transaction->status_msg, ['PENDING', 'INITIATED']))
                                                    <a class="dropdown-item" href="#" onclick="checkStatus('{{ $transaction->txn_id ?? $transaction->id }}')">
                                                        <i class="ri-refresh-line align-bottom me-2 text-muted"></i> Check Status
                                                    </a>
                                                @endif

                                                @if($transaction->txn_id)
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item" href="{{ route('payin.checkout', ['txn_id' => $transaction->txn_id]) }}" target="_blank">
                                                        <i class="ri-external-link-line align-bottom me-2 text-muted"></i> View Checkout
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <!-- @if($transaction->utr)
                                                <h5 class="font-size-14 mb-1">UTR: {{ $transaction->utr }}</h5>
                                            @endif -->
                                            <!-- @if($transaction->rrn)
                                                <p class="text-muted font-size-12 mb-0">RRN: {{ $transaction->rrn }}</p>
                                            @endif
                                            @if($transaction->arthpay_order_id)
                                                <p class="text-muted font-size-12 mb-0">Arthpay: {{ Str::limit($transaction->arthpay_order_id, 15) }}</p>
                                            @endif -->
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <!-- @if($transaction->payer_acc_no)
                                                <h5 class="font-size-14 mb-1">{{ Str::mask($transaction->payer_acc_no, '*', 4, -4) }}</h5>
                                            @endif -->
                                            <!-- @if($transaction->payer_ifsc)
                                                <p class="text-muted font-size-12 mb-0">IFSC: {{ $transaction->payer_ifsc }}</p>
                                            @endif -->
                                            <!-- @if($transaction->payer_acc_type)
                                                <p class="text-muted font-size-12 mb-0">Type: {{ $transaction->payer_acc_type }}</p>
                                            @endif -->
                                        </div>
                                    </td>
                                    
                                    
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="ri-file-list-3-line font-size-48 d-block mb-3"></i>
                                            <h5>No Transactions Found</h5>
                                            <p>No Pay-in transactions match your criteria</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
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
</div>
@endsection
@section('script_content')
<script>
    $(document).ready(function() {    
        // Handle check status button click in table
        $('.checkStatusBtn').on('click', function() {
            const button = $(this);
            const transactionId = button.data('id');
            const orderId = button.data('order-id');
            const gateway = button.data('gateway');
            const merchantId = button.data('merchant-id');

            console.log('Check Status parameters', transactionId, orderId, gateway, merchantId);

            checkStatus(transactionId, orderId, gateway, merchantId, button);
        });
        
        // Function to handle status check
        function checkStatus(transactionId, orderId, gateway, merchantId, button) {
            // Make AJAX request to check status
            console.log('Checking status for:', { orderId, transactionId, gateway , merchantId});
            // Show loading state
            const originalBtnText = button.html();
            // const button = transactionId ? $(`[data-id="${transactionId}"] .check-status`) : $('#checkStatusBtn');
            
            $.ajax({
                url: '{{ route("backend.payin.check-status") }}',
                method: 'POST',
                data: {
                    order_id: orderId,
                    gateway: gateway,  // Default to 'arthpay' if not specified
                    merchant_id: merchantId,  // Include merchant ID in the request
                    _token: '{{ csrf_token() }}'
                },
                beforeSend: function() {
                    // Show loading state
                    button.prop('disabled', true).html('<i class="ri-loader-4-line spin"></i> Checking...');
                },
                success: function(response) {
                    // Check if response is successful
                    if (response.success) {
                        const responseData = response.obj || response;
                        const rawResponse = response.raw_response;
                        const statusClass = rawResponse.msg == 'SUCCESS' ? 'success' : (rawResponse.msg == 'PENDING' ? 'warning' : 'danger');
                        console.log('Status Check Data:', { responseData, rawResponse, statusClass });

                        var modal = `
                            <div class="modal fade" id="statusResponseModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-${rawResponse.obj ? 'lg' : 'sm'}">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Transaction Status</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Modal content stays the same -->
                                            <div class="row mb-3">
                                                <div class="col-12">
                                                    <div class="alert text-${statusClass} mb-0">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <i class="ri-checkbox-circle-fill me-2"></i>
                                                                <strong>Status:</strong>
                                                                <span class="ms-2">
                                                                    ${rawResponse.msg || 'N/A'}
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <span class="badge bg-${statusClass}">
                                                                    Status Code: ${rawResponse.statusCode || 'N/A'}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>`;
                        if(rawResponse.obj !== null){    
                            console.log('Transaction Details:', rawResponse.obj);                        
                            modal +=        `<div class="card">
                                                <div class="card-header">
                                                    <h6 class="card-title mb-0">Transaction Details</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-bordered">
                                                            <tbody>
                                                                <tr>
                                                                    <th style="width: 40%;">Order ID</th>
                                                                    <td>${rawResponse.obj.merchant_transaction_id || 'N/A'}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th style="width: 40%;">Transaction ID</th>
                                                                    <td>${rawResponse.obj.orderId || 'N/A'}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Payment Mode</th>
                                                                    <td>${rawResponse.obj.paymentMode || 'N/A'}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Amount</th>
                                                                    <td>₹${parseFloat(rawResponse.obj.amount).toFixed(2)}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Convenience Fee</th>
                                                                    <td>₹${parseFloat(rawResponse.obj.convenienceFee || 0).toFixed(2)}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Payment Status</th>
                                                                    <td>${rawResponse.obj.msg || 'N/A'}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>VPA</th>
                                                                    <td>${rawResponse.obj.vpa || 'N/A'}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>UTR</th>
                                                                    <td>${rawResponse.obj.utr || 'N/A'}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>RRN</th>
                                                                    <td>${rawResponse.obj.rrn || 'N/A'}</td>
                                                                </tr>
                                                                <tr>
                                                                    <th>Customer Name</th>
                                                                    <td>${rawResponse.obj.customerName || 'N/A'}</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>`;
                        }
                        modal +=`   </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                <i class="ri-close-line"></i> Close
                                            </button>
                                            ${rawResponse.obj ? `
                                            <button type="button" class="btn btn-primary copy-utr" data-utr="${rawResponse.obj.utr}">
                                                <i class="ri-file-copy-line"></i> Copy UTR
                                            </button>` : ''}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;

                        $('#statusResponseModal').remove();
                        $('body').append(modal);
                        const statusModal = new bootstrap.Modal(document.getElementById('statusResponseModal'));
                        statusModal.show();
                    } else {
                        showToast('error', 'Error', response.obj?.msg || response.message || 'Failed to update status');
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'Error checking status. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    showToast('error', 'Error', errorMessage);
                },
                complete: function() {
                    // Reset button state
                    button.prop('disabled', false).html(originalBtnText);
                }
            });
        }
        
        // Helper function to show toast messages
        function showToast(type, title, message) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
            
            Toast.fire({
                icon: type,
                title: title,
                text: message
            });
        }

        $(document).on('click', '.copy-utr', function() {
            const utr = $(this).data('utr');
            navigator.clipboard.writeText(utr).then(() => {
                showToast('success', 'Copied!', 'UTR has been copied to clipboard.');
            }).catch(err => {
                showToast('error', 'Copy Failed', 'Failed to copy UTR.');
            });
        })
    });
</script>
@endsection
