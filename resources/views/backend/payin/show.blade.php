@extends('backend.layout.app')

@section('title', 'Pay-in Transaction Details')

@section('body_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Transaction Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('backend.payin.index') }}">Pay-in Transactions</a></li>
                        <li class="breadcrumb-item active">Transaction #{{ $transaction->id }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaction Overview -->
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title mb-0">Transaction Overview</h4>
                        <div class="ms-auto">
                            @php
                                $statusColor = match($transaction->status_code) {
                                    'SUCCESS' => 'success',
                                    'FAILURE' => 'danger',
                                    'PENDING' => 'warning',
                                    'INITIATED' => 'info',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge badge-soft-{{ $statusColor }} fs-12">{{ $transaction->status_code }}</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="fw-medium text-muted">Transaction ID:</td>
                                            <td class="text-end">{{ $transaction->id }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">PayIn Partner:</td>
                                            <td class="text-end">{{ $transaction->payin_partner }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">PayIn Code:</td>
                                            <td class="text-end">{{ $transaction-> apicode }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">Order ID:</td>
                                            <td class="text-end">{{ $transaction->merchant_transaction_id }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">ArthPay Order ID:</td>
                                            <td class="text-end">{{ $transaction->merchant_reference_id ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">Amount:</td>
                                            <td class="text-end">
                                                <span class="fw-semibold">₹{{ number_format($transaction->amount, 2) }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">Convenience Fee:</td>
                                            <td class="text-end">₹{{ number_format($transaction->convenience_fee ?? 0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">Payment Mode:</td>
                                            <td class="text-end">{{ $transaction->mode ?? 'N/A' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="fw-medium text-muted">Status:</td>
                                            <td class="text-end">
                                                @php
                                                    $statusClass = 'secondary';
                                                    if ($transaction->status == 'SUCCESS') {
                                                        $statusClass = 'success';
                                                    } elseif ($transaction->status == 'FAILED') {
                                                        $statusClass = 'danger';
                                                    } elseif ($transaction->status == 'PENDING') {
                                                        $statusClass = 'warning';
                                                    } elseif ($transaction->status == 'CREATED') {
                                                        $statusClass = 'info';
                                                    }
                                                @endphp
                                                <span class="badge bg-{{ $statusClass }} text-white">
                                                    {{ $transaction->status }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">UTR:</td>
                                            <td class="text-end">{{ $transaction->utr ?? 'N/A' }}</td>
                                        </tr>
                                        @php
                                            $requestBody = is_string($transaction->request_body) 
                                                ? json_decode($transaction->request_body, true) 
                                                : (array) $transaction->request_body;
                                            $requestBody = $requestBody ?: [];
                                        @endphp
                                        <tr>
                                            <td class="fw-medium text-muted">RRN:</td>
                                            <td class="text-end">
                                                {{ $transaction->rrn ?? ($requestBody['rrn'] ?? 'N/A') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">VPA:</td>
                                            <td class="text-end">
                                                {{ $transaction->payer_vpa ?? ($requestBody['vpa'] ?? ($requestBody['payer_vpa'] ?? 'N/A')) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">Transaction Date:</td>
                                            <td class="text-end">
                                                {{ $transaction->transaction_date ?? ($requestBody['transactionDate'] ?? 'N/A') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">Created At:</td>
                                            <td class="text-end">{{ $transaction->created_at->format('d M Y, h:i A') }}</td>
                                        </tr>
                                        @if(!empty($requestBody))
                                        <tr>
                                            <td colspan="2" class="p-0">
                                                <div class="mt-3">
                                                    <button class="btn btn-sm btn-outline-secondary w-100" type="button" data-bs-toggle="collapse" data-bs-target="#requestBodyData" aria-expanded="false">
                                                        <i class="ri-code-s-slash-line align-middle"></i> View Raw Request Data
                                                    </button>
                                                    <div class="collapse mt-2" id="requestBodyData">
                                                        <div class="card card-body">
                                                            <pre class="mb-0"><code>{{ json_encode($requestBody, JSON_PRETTY_PRINT) }}</code></pre>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer & Payer Details -->
          
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Customer & Payer Details</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <h6 class="fw-semibold mb-3">Customer Information</h6>
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <tbody>
                                        @php
                                            $customerDetails = [];
                                            if ($transaction->order && $transaction->order->customer_details) {
                                                $customerDetails = is_string($transaction->order->customer_details) 
                                                    ? json_decode($transaction->order->customer_details, true) 
                                                    : (array)$transaction->order->customer_details;
                                            }
                                        @endphp
                                        <tr>
                                            <td class="fw-medium text-muted">Customer Name:</td>
                                            <td class="text-end">
                                                @if(!empty($customerDetails['firstName']) || !empty($customerDetails['lastName']))
                                                    {{ trim(($customerDetails['firstName'] ?? '') . ' ' . ($customerDetails['lastName'] ?? '')) }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">Email:</td>
                                            <td class="text-end">
                                                {{ $customerDetails['email'] ?? ($customerDetails['chEmail'] ?? 'N/A') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">Mobile:</td>
                                            <td class="text-end">
                                                {{ $customerDetails['phone'] ?? ($customerDetails['chMobile'] ?? 'N/A') }}
                                            </td>
                                        </tr>
                                        @if(!empty($customerDetails['address']))
                                        <tr>
                                            <td class="fw-medium text-muted">Address:</td>
                                            <td class="text-end">
                                                {{ $customerDetails['address'] }}
                                                @if(!empty($customerDetails['city']))
                                                    , {{ $customerDetails['city'] }}
                                                @endif
                                                @if(!empty($customerDetails['state']))
                                                    , {{ $customerDetails['state'] }}
                                                @endif
                                                @if(!empty($customerDetails['country']))
                                                    , {{ $customerDetails['country'] }}
                                                @endif
                                                @if(!empty($customerDetails['pinCode']))
                                                    - {{ $customerDetails['pinCode'] }}
                                                @endif
                                            </td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <h6 class="fw-semibold mb-3">Payer Account Details</h6>
                            <div class="table-responsive">
                                <table class="table table-borderless mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="fw-medium text-muted">Account Number:</td>
                                            <td class="text-end">
                                               {{ $transaction->payer_account_number ?? 'N/A' }}

                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">Account Type:</td>
                                            <td class="text-end">{{ $transaction->payerAccType ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">IFSC Code:</td>
                                            <td class="text-end">{{ $transaction->payer_ifsc ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-medium text-muted">Callback Received:</td>
                                            <td class="text-end">
                                                {{ $transaction->callback_received_at ? $transaction->callback_received_at->format('d M Y, h:i A') : 'N/A' }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transaction Timeline -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Transaction Timeline</h4>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($timeline as $event)
                            <div class="timeline-item">
                                <div class="timeline-marker">
                                    <div class="timeline-marker-icon bg-{{ $event['color'] }}">
                                        <i class="{{ $event['icon'] }}"></i>
                                    </div>
                                </div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">{{ $event['title'] }}</h6>
                                    <p class="timeline-description">{{ $event['description'] }}</p>
                                    <small class="text-muted">{{ $event['time']->format('d M Y, h:i A') }}</small>
                                    @if(isset($event['data']))
                                        <div class="mt-2">
                                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-{{ $loop->index }}" aria-expanded="false">
                                                View Details
                                            </button>
                                            <div class="collapse mt-2" id="collapse-{{ $loop->index }}">
                                                <div class="card card-body">
                                                    <pre class="mb-0"><code>{{ json_encode($event['data'], JSON_PRETTY_PRINT) }}</code></pre>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-xl-4">
            <!-- Merchant Information -->
            @if($transaction->order && $transaction->order->merchant)
            
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Merchant Information</h4>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="avatar-lg mx-auto mb-3">
                            <div class="avatar-title bg-soft-primary text-primary rounded-circle fs-20">
                                {{ strtoupper(substr($transaction->order->merchant->name ?? 'M', 0, 1)) }}
                            </div>
                        </div>
                        <h5 class="mb-1">{{ $transaction->order->merchant->customPage->business_name ?? $transaction->order->merchant->name }}</h5>
                        <p class="text-muted mb-0">{{ $transaction->order->merchant->email }}</p>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-borderless table-sm mb-0">
                            <tbody>
                                <tr>
                                    <td class="fw-medium text-muted">Merchant ID:</td>
                                    <td class="text-end">{{ $transaction->order->merchant->id }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Status:</td>
                                    <td class="text-end">
                                        <span class="badge badge-soft-{{ $transaction->order->merchant->status == 1 ? 'success' : 'danger' }}">
                                            {{ $transaction->order->merchant->status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Joined:</td>
                                    <td class="text-end">{{ $transaction->order->merchant->created_at->format('d M Y') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Order Information -->
            @if($transaction->order)
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Order Information</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless table-sm mb-0">
                            <tbody>
                                <tr>
                                    <td class="fw-medium text-muted">Order ID:</td>
                                    <td class="text-end">{{ $transaction->order->id }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Merchant Order ID:</td>
                                    <td class="text-end">{{ $transaction->order->merchant_order_id ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Order Amount:</td>
                                    <td class="text-end">₹{{ number_format($transaction->order->amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Order Status:</td>
                                    <td class="text-end">
                                        <span class="badge badge-soft-info">{{ $transaction->order->status ?? 'N/A' }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium text-muted">Created:</td>
                                    <td class="text-end">{{ $transaction->order->created_at->format('d M Y, h:i A') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    @if($transaction->order->order_info)
                        <div class="mt-3">
                            <h6 class="fw-semibold mb-2">Order Details</h6>
                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#order-details" aria-expanded="false">
                                View Raw Data
                            </button>
                            <div class="collapse mt-2" id="order-details">
                                <div class="card card-body">
                                    <pre class="mb-0"><code>{{ json_encode(json_decode($transaction->order), JSON_PRETTY_PRINT) }}</code></pre>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Callbacks -->
            @if($callbacks->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Gateway Callbacks ({{ $callbacks->count() }})</h4>
                </div>
                <div class="card-body">
                    @foreach($callbacks as $callback)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">Callback #{{ $callback->id }}</h6>
                                <small class="text-muted">{{ $callback->created_at->format('d M Y, h:i A') }}</small>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#callback-{{ $callback->id }}" aria-expanded="false">
                                View Callback Data
                            </button>
                            <div class="collapse mt-2" id="callback-{{ $callback->id }}">
                                <div class="card card-body">
                                    <pre class="mb-0"><code>{{ json_encode($callback->toArray(), JSON_PRETTY_PRINT) }}</code></pre>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Refunds -->
            @if($transaction->refunds && $transaction->refunds->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Refunds ({{ $transaction->refunds->count() }})</h4>
                </div>
                <div class="card-body">
                    @foreach($transaction->refunds as $refund)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0">₹{{ number_format($refund->amount, 2) }}</h6>
                                @php
                                    $statusClass = 'secondary';
                                    if ($refund->status == 'SUCCESS') {
                                        $statusClass = 'success';
                                    } elseif ($refund->status == 'FAILED') {
                                        $statusClass = 'danger';
                                    } elseif ($refund->status == 'PENDING') {
                                        $statusClass = 'warning';
                                    } elseif ($refund->status == 'CREATED') {
                                        $statusClass = 'info';
                                    }
                                @endphp
                                <span class="badge bg-{{ $statusClass }} text-white">
                                    {{ $refund->status }}
                                </span>
                            </div>
                            <p class="text-muted mb-2">{{ $refund->created_at->format('d M Y, h:i A') }}</p>
                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#refund-{{ $refund->id }}" aria-expanded="false">
                                View Details
                            </button>
                            <div class="collapse mt-2" id="refund-{{ $refund->id }}">
                                <div class="card card-body">
                                    <pre class="mb-0"><code>{{ json_encode($refund->toArray(), JSON_PRETTY_PRINT) }}</code></pre>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Quick Actions</h4>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('backend.payin.index') }}" class="btn btn-outline-secondary">
                            <i class="ri-arrow-left-line me-1"></i> Back to Transactions
                        </a>
                        @if($transaction->status_code == 'SUCCESS')
                            <button class="btn btn-outline-warning" onclick="initiateRefund({{ $transaction->id }})">
                                <i class="ri-refund-line me-1"></i> Initiate Refund
                            </button>
                        @endif
                        <button class="btn btn-outline-info" onclick="window.print()">
                            <i class="ri-printer-line me-1"></i> Print Details
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
}

.timeline-marker-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 12px;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #dee2e6;
}

.timeline-title {
    margin-bottom: 5px;
    font-weight: 600;
}

.timeline-description {
    margin-bottom: 5px;
    color: #6c757d;
}

@media print {
    .card {
        box-shadow: none !important;
        border: 1px solid #dee2e6 !important;
    }
    
    .btn, .collapse {
        display: none !important;
    }
}
</style>
@endsection

@section('scripts')
<script>
function initiateRefund(transactionId) {
    if (confirm('Are you sure you want to initiate a refund for this transaction?')) {
        // Implement refund logic here
        alert('Refund functionality would be implemented here');
    }
}
</script>
@endsection
