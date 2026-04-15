@extends('merchant.layout')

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
                        <li class="breadcrumb-item"><a href="{{ route('merchant.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('merchant.payin.index') }}">Pay-in</a></li>
                        <li class="breadcrumb-item active">{{ $payin->txn_id }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Transaction Details -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title mb-0">Transaction Information</h4>
                        <div class="ms-auto">
                            @switch($payin->status)
                                @case('SUCCESS')
                                    <span class="badge badge-soft-success fs-6">
                                        <i class="ri-check-double-line me-1"></i>Success
                                    </span>
                                    @break
                                @case('FAILURE')
                                    <span class="badge badge-soft-danger fs-6">
                                        <i class="ri-close-circle-line me-1"></i>Failed
                                    </span>
                                    @break
                                @case('PENDING')
                                    <span class="badge badge-soft-warning fs-6">
                                        <i class="ri-time-line me-1"></i>Pending
                                    </span>
                                    @break
                                @default
                                    <span class="badge badge-soft-secondary fs-6">{{ $payin->status }}</span>
                            @endswitch
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Transaction ID</label>
                                <div class="fw-semibold">{{ $payin->txn_id }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Order ID</label>
                                <div class="fw-semibold">{{ $payin->order_id }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Amount</label>
                                <div class="fw-semibold fs-5 text-primary">₹{{ number_format($payin->amount, 2) }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Gateway</label>
                                <div class="fw-semibold">
                                    <span class="badge badge-soft-info">{{ $payin->gateway_name }}</span>
                                </div>
                            </div>
                        </div>
                        @if($payin->utr)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">UTR Number</label>
                                <div class="fw-semibold">{{ $payin->utr }}</div>
                            </div>
                        </div>
                        @endif
                        @if($payin->payer_name)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Payer Name</label>
                                <div class="fw-semibold">{{ $payin->payer_name }}</div>
                            </div>
                        </div>
                        @endif
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Created Date</label>
                                <div class="fw-semibold">{{ $payin->created_at->format('d M Y, h:i A') }}</div>
                            </div>
                        </div>
                        @if($payin->transaction_date)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">Transaction Date</label>
                                <div class="fw-semibold">{{ $payin->transaction_date->format('d M Y, h:i A') }}</div>
                            </div>
                        </div>
                        @endif
                    </div>

                    @if($payin->failure_reason)
                    <div class="alert alert-danger">
                        <h6 class="alert-heading">Failure Reason</h6>
                        <p class="mb-0">{{ $payin->failure_reason }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Customer Information -->
            @if($payin->customer_name || $payin->customer_email || $payin->customer_phone)
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Customer Information</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($payin->customer_name)
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label text-muted">Name</label>
                                <div class="fw-semibold">{{ $payin->customer_name }}</div>
                            </div>
                        </div>
                        @endif
                        @if($payin->customer_email)
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label text-muted">Email</label>
                                <div class="fw-semibold">{{ $payin->customer_email }}</div>
                            </div>
                        </div>
                        @endif
                        @if($payin->customer_phone)
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label text-muted">Phone</label>
                                <div class="fw-semibold">{{ $payin->customer_phone }}</div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <!-- Callback Information -->
            @if($payin->callbacks && $payin->callbacks->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Callback History</h4>
                    <p class="card-title-desc">Webhook callbacks received for this transaction</p>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-nowrap table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Received At</th>
                                    <th>Status</th>
                                    <th>Response</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payin->callbacks as $callback)
                                <tr>
                                    <td>{{ $callback->created_at->format('d M Y, h:i A') }}</td>
                                    <td>
                                        <span class="badge badge-soft-{{ $callback->status == 'SUCCESS' ? 'success' : ($callback->status == 'FAILURE' ? 'danger' : 'warning') }}">
                                            {{ $callback->status }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($callback->merchant_response)
                                            <span class="badge badge-soft-success">Sent</span>
                                        @else
                                            <span class="badge badge-soft-warning">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary" 
                                                onclick="viewCallback({{ $callback->id }})">
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Actions Sidebar -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Quick Actions</h4>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($payin->status === 'PENDING')
                        <button type="button" class="btn btn-primary" onclick="checkStatus()">
                            <i class="ri-refresh-line me-1"></i> Check Status
                        </button>
                        @endif
                        
                        <a href="{{ route('payin.checkout', ['txn_id' => $payin->txn_id]) }}" 
                           target="_blank" class="btn btn-outline-primary">
                            <i class="ri-external-link-line me-1"></i> View Checkout Page
                        </a>
                        
                        @if($payin->status === 'SUCCESS')
                        <a href="{{ route('payin.success', $payin) }}" 
                           target="_blank" class="btn btn-outline-success">
                            <i class="ri-check-double-line me-1"></i> View Success Page
                        </a>
                        @endif
                        
                        @if($payin->status === 'FAILURE')
                        <a href="{{ route('payin.failure', $payin) }}" 
                           target="_blank" class="btn btn-outline-danger">
                            <i class="ri-close-circle-line me-1"></i> View Failure Page
                        </a>
                        @endif
                        
                        <button type="button" class="btn btn-outline-secondary" onclick="downloadReceipt()">
                            <i class="ri-download-line me-1"></i> Download Receipt
                        </button>
                    </div>
                </div>
            </div>

            <!-- Transaction Timeline -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Transaction Timeline</h4>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Transaction Created</h6>
                                <p class="timeline-text">{{ $payin->created_at->format('d M Y, h:i A') }}</p>
                            </div>
                        </div>
                        
                        @if($payin->upi_link)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">UPI Link Generated</h6>
                                <p class="timeline-text">Payment link created</p>
                            </div>
                        </div>
                        @endif
                        
                        @if($payin->transaction_date)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-{{ $payin->status === 'SUCCESS' ? 'success' : 'danger' }}"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Payment {{ $payin->status === 'SUCCESS' ? 'Completed' : 'Failed' }}</h6>
                                <p class="timeline-text">{{ $payin->transaction_date->format('d M Y, h:i A') }}</p>
                                @if($payin->utr)
                                    <small class="text-muted">UTR: {{ $payin->utr }}</small>
                                @endif
                            </div>
                        </div>
                        @endif
                        
                        @if($payin->callbacks && $payin->callbacks->count() > 0)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Webhook Received</h6>
                                <p class="timeline-text">{{ $payin->callbacks->first()->created_at->format('d M Y, h:i A') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Technical Details -->
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Technical Details</h4>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label text-muted">Gateway Order ID</label>
                            <div class="fw-semibold">{{ $payin->gateway_order_id ?? 'N/A' }}</div>
                        </div>
                        @if($payin->upi_link)
                        <div class="col-12">
                            <label class="form-label text-muted">UPI Link</label>
                            <div class="input-group">
                                <input type="text" class="form-control" value="{{ $payin->upi_link }}" readonly>
                                <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard('{{ $payin->upi_link }}')">
                                    <i class="ri-file-copy-line"></i>
                                </button>
                            </div>
                        </div>
                        @endif
                        @if($payin->redirect_url)
                        <div class="col-12">
                            <label class="form-label text-muted">Redirect URL</label>
                            <div class="fw-semibold">{{ $payin->redirect_url }}</div>
                        </div>
                        @endif
                        @if($payin->webhook_url)
                        <div class="col-12">
                            <label class="form-label text-muted">Webhook URL</label>
                            <div class="fw-semibold">{{ $payin->webhook_url }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Callback Details Modal -->
<div class="modal fade" id="callbackModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Callback Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="callbackContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function checkStatus() {
    const btn = event.target;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="ri-loader-4-line me-1 spinner-border spinner-border-sm"></i> Checking...';
    btn.disabled = true;
    
    fetch(`/api/payin/check-status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': 'Bearer {{ auth()->guard("merchant")->user()->api_key }}',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            txn_id: '{{ $payin->txn_id }}'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Failed to check status: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to check status');
    })
    .finally(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
}

function viewCallback(callbackId) {
    fetch(`/merchant/payin/callback/${callbackId}`)
    .then(response => response.json())
    .then(data => {
        document.getElementById('callbackContent').innerHTML = `
            <div class="row">
                <div class="col-12">
                    <h6>Gateway Response</h6>
                    <pre class="bg-light p-3 rounded"><code>${JSON.stringify(data.gateway_response, null, 2)}</code></pre>
                </div>
                ${data.merchant_response ? `
                <div class="col-12 mt-3">
                    <h6>Merchant Response</h6>
                    <pre class="bg-light p-3 rounded"><code>${JSON.stringify(data.merchant_response, null, 2)}</code></pre>
                </div>
                ` : ''}
            </div>
        `;
        new bootstrap.Modal(document.getElementById('callbackModal')).show();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to load callback details');
    });
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        // Show success feedback
        const btn = event.target.closest('button');
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="ri-check-line"></i>';
        btn.classList.add('btn-success');
        btn.classList.remove('btn-outline-secondary');
        
        setTimeout(() => {
            btn.innerHTML = originalHTML;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-secondary');
        }, 2000);
    });
}

function downloadReceipt() {
    window.open(`/merchant/payin/{{ $payin->id }}/receipt`, '_blank');
}
</script>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 10px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -25px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #dee2e6;
}

.timeline-content {
    padding-left: 10px;
}

.timeline-title {
    margin-bottom: 5px;
    font-weight: 600;
}

.timeline-text {
    margin-bottom: 0;
    color: #6c757d;
    font-size: 0.875rem;
}
</style>
@endsection
