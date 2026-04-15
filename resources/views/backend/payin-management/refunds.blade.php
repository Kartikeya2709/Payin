<!-- Refunds Management - refund API -->
<div class="row">
    <div class="col-12">
        <!-- Refund Stats Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-1">
                                <p class="text-truncate font-size-14 mb-2">Total Refunds</p>
                                <h4 class="mb-2">{{ number_format($refundStats['total'] ?? 0) }}</h4>
                                <p class="text-muted mb-0">
                                    <span class="text-success fw-bold font-size-12 me-2">
                                        {{ $refundStats['today'] ?? 0 }}
                                    </span>
                                    <span class="text-muted">Today</span>
                                </p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-light text-primary rounded-3">
                                    <i class="ri-refund-line font-size-24"></i>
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
                                <p class="text-truncate font-size-14 mb-2">Successful Refunds</p>
                                <h4 class="mb-2">{{ number_format($refundStats['successful'] ?? 0) }}</h4>
                                <p class="text-muted mb-0">
                                    <span class="text-success fw-bold font-size-12 me-2">
                                        {{ $refundStats['total'] > 0 ? number_format(($refundStats['successful'] / $refundStats['total']) * 100, 1) : 0 }}%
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
                                <p class="text-truncate font-size-14 mb-2">Refund Amount</p>
                                <h4 class="mb-2">₹{{ number_format($refundStats['total_amount'] ?? 0, 2) }}</h4>
                                <p class="text-muted mb-0">
                                    <span class="text-success fw-bold font-size-12 me-2">
                                        ₹{{ number_format($refundStats['today_amount'] ?? 0, 2) }}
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
                                <p class="text-truncate font-size-14 mb-2">Pending Refunds</p>
                                <h4 class="mb-2">{{ number_format($refundStats['pending'] ?? 0) }}</h4>
                                <p class="text-muted mb-0">
                                    <span class="text-warning fw-bold font-size-12 me-2">
                                        {{ $refundStats['total'] > 0 ? number_format(($refundStats['pending'] / $refundStats['total']) * 100, 1) : 0 }}%
                                    </span>
                                    <span class="text-muted">Pending Rate</span>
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

        <!-- Process Refund Tool -->
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title">Process Refund</h4>
                <p class="card-title-desc">Process refunds using refund API</p>
            </div>
            <div class="card-body">
                <form id="processRefundForm" class="row g-3">
                    @csrf
                    <div class="col-md-3">
                        <label class="form-label">Transaction ID <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="transaction_id" required>
                        <div class="form-text">Original transaction ID</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Refund Amount <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="refund_amount" step="0.01" min="0.01" required>
                        <div class="form-text">Amount to refund</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Refund Reason</label>
                        <select class="form-control" name="refund_reason">
                            <option value="customer_request">Customer Request</option>
                            <option value="duplicate_payment">Duplicate Payment</option>
                            <option value="service_not_provided">Service Not Provided</option>
                            <option value="technical_issue">Technical Issue</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger">
                                <i class="ri-refund-line me-1"></i> Process Refund
                            </button>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Refund Notes</label>
                        <textarea class="form-control" name="refund_notes" rows="2" placeholder="Additional notes for the refund..."></textarea>
                    </div>
                </form>
            </div>
        </div>

        <!-- Refunds Table -->
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Refund Management</h4>
                        <p class="card-title-desc">Monitor all refund requests and their status</p>
                    </div>
                    <div class="col-auto">
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-primary" onclick="exportRefunds()">
                                <i class="ri-download-line me-1"></i> Export
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="refreshRefunds()">
                                <i class="ri-refresh-line me-1"></i> Refresh
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-nowrap table-hover mb-0 data-table">
                        <thead class="table-light">
                            <tr>
                                <th>Refund Details</th>
                                <th>Original Transaction</th>
                                <th>Customer</th>
                                <th>Refund Amount</th>
                                <th>Status</th>
                                <th>Reason</th>
                                <th>Processed Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($refunds ?? [] as $refund)
                            <tr>
                                <td>
                                    <div>
                                        <h5 class="font-size-14 mb-1 text-primary">{{ $refund->refund_id }}</h5>
                                        <p class="text-muted font-size-12 mb-0">ID: {{ $refund->id }}</p>
                                        @if($refund->gateway_refund_id)
                                            <p class="text-muted font-size-12 mb-0">Gateway: {{ $refund->gateway_refund_id }}</p>
                                        @endif
                                        @if($refund->reference_number)
                                            <p class="text-muted font-size-12 mb-0">Ref: {{ $refund->reference_number }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($refund->transaction)
                                        <div>
                                            <h5 class="font-size-14 mb-1">{{ $refund->transaction->order->order_info ?? 'N/A' }}</h5>
                                            <p class="text-muted font-size-12 mb-0">TXN: {{ $refund->transaction_id }}</p>
                                            @if($refund->transaction->utr)
                                                <p class="text-muted font-size-12 mb-0">UTR: {{ $refund->transaction->utr }}</p>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($refund->transaction && $refund->transaction->customer_name)
                                        <div>
                                            <h5 class="font-size-14 mb-1">{{ $refund->transaction->customer_name }}</h5>
                                        </div>
                                    @elseif($refund->transaction && $refund->transaction->order && $refund->transaction->order->customer_details)
                                        @php $customer = $refund->transaction->order->customer_details; @endphp
                                        <div>
                                            @if(isset($customer['firstName']) || isset($customer['lastName']))
                                                <h5 class="font-size-14 mb-1">{{ ($customer['firstName'] ?? '') . ' ' . ($customer['lastName'] ?? '') }}</h5>
                                            @endif
                                            @if(isset($customer['chEmail']))
                                                <p class="text-muted font-size-12 mb-0">{{ $customer['chEmail'] }}</p>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <h5 class="font-size-14 mb-1 text-danger">₹{{ number_format($refund->refund_amount, 2) }}</h5>
                                    @if($refund->transaction)
                                        <p class="text-muted font-size-12 mb-0">
                                            of ₹{{ number_format($refund->transaction->amount, 2) }}
                                        </p>
                                        <small class="text-muted">
                                            ({{ number_format(($refund->refund_amount / $refund->transaction->amount) * 100, 1) }}%)
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        @switch($refund->status)
                                            @case('SUCCESS')
                                            @case('COMPLETED')
                                                <span class="badge badge-soft-success">Success</span>
                                                @break
                                            @case('FAILED')
                                            @case('FAILURE')
                                                <span class="badge badge-soft-danger">Failed</span>
                                                @break
                                            @case('PENDING')
                                            @case('PROCESSING')
                                                <span class="badge badge-soft-warning">Processing</span>
                                                @break
                                            @case('INITIATED')
                                                <span class="badge badge-soft-info">Initiated</span>
                                                @break
                                            @default
                                                <span class="badge badge-soft-secondary">{{ $refund->status }}</span>
                                        @endswitch
                                        @if($refund->status_code)
                                            <p class="text-muted font-size-12 mb-0">Code: {{ $refund->status_code }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($refund->refund_reason)
                                        <span class="badge badge-soft-info">{{ ucwords(str_replace('_', ' ', $refund->refund_reason)) }}</span>
                                        @if($refund->refund_notes)
                                            <p class="text-muted font-size-12 mb-0 mt-1">{{ Str::limit($refund->refund_notes, 50) }}</p>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <span class="text-muted">{{ $refund->created_at->format('d M Y') }}</span>
                                        <br>
                                        <small class="text-muted">{{ $refund->created_at->format('h:i A') }}</small>
                                        @if($refund->processed_at)
                                            <br>
                                            <small class="text-success">
                                                <i class="ri-check-line"></i> {{ $refund->processed_at->format('h:i A') }}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <a href="#" class="dropdown-toggle card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="mdi mdi-dots-horizontal font-size-18"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a class="dropdown-item" href="#" onclick="viewRefundDetails('{{ $refund->id }}')">
                                                <i class="ri-eye-line align-bottom me-2 text-muted"></i> View Details
                                            </a>
                                            @if(in_array($refund->status, ['PENDING', 'PROCESSING', 'INITIATED']))
                                                <a class="dropdown-item" href="#" onclick="checkRefundStatus('{{ $refund->id }}')">
                                                    <i class="ri-refresh-line align-bottom me-2 text-muted"></i> Check Status
                                                </a>
                                            @endif
                                            @if($refund->status == 'FAILED')
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" href="#" onclick="retryRefund('{{ $refund->id }}')">
                                                    <i class="ri-restart-line align-bottom me-2 text-muted"></i> Retry Refund
                                                </a>
                                            @endif
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#" onclick="downloadRefundReceipt('{{ $refund->id }}')">
                                                <i class="ri-download-line align-bottom me-2 text-muted"></i> Download Receipt
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="ri-refund-line font-size-48"></i>
                                        <h5 class="mt-2">No refunds found</h5>
                                        <p>No refund requests have been processed yet.</p>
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

<!-- Refund Details Modal -->
<div class="modal fade" id="refundDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Refund Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="refundDetailsBody">
                <!-- Details will be populated here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
// Handle process refund form submission
$('#processRefundForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = $(this).serialize();
    const submitBtn = $(this).find('button[type="submit"]');
    const originalText = submitBtn.html();
    
    // Confirm refund processing
    if (!confirm('Are you sure you want to process this refund? This action cannot be undone.')) {
        return;
    }
    
    // Show loading state
    submitBtn.html('<i class="ri-loader-2-line me-1"></i> Processing...').prop('disabled', true);
    
    $.ajax({
        url: '/api/payninja/payin/refund',
        method: 'POST',
        data: formData,
        success: function(response) {
            if (response.success) {
                toastr.success('Refund processed successfully');
                $('#processRefundForm')[0].reset();
                
                // Refresh the table
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                toastr.error(response.message || 'Failed to process refund');
            }
        },
        error: function(xhr) {
            const response = xhr.responseJSON;
            if (response && response.errors) {
                Object.values(response.errors).forEach(function(errors) {
                    errors.forEach(function(error) {
                        toastr.error(error);
                    });
                });
            } else {
                toastr.error(response?.message || 'Error occurred while processing refund');
            }
        },
        complete: function() {
            // Restore button state
            submitBtn.html(originalText).prop('disabled', false);
        }
    });
});

function viewRefundDetails(refundId) {
    $.ajax({
        url: `/backend/payin-management/refund/${refundId}`,
        method: 'GET',
        success: function(response) {
            $('#refundDetailsBody').html(response);
            $('#refundDetailsModal').modal('show');
        },
        error: function() {
            toastr.error('Failed to load refund details');
        }
    });
}

function checkRefundStatus(refundId) {
    $.ajax({
        url: `/backend/payin-management/refund/${refundId}/status`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                toastr.success('Refund status updated');
                location.reload();
            } else {
                toastr.error(response.message || 'Failed to check refund status');
            }
        },
        error: function() {
            toastr.error('Error occurred while checking refund status');
        }
    });
}

function retryRefund(refundId) {
    if (confirm('Retry this failed refund?')) {
        $.ajax({
            url: `/backend/payin-management/refund/${refundId}/retry`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success('Refund retry initiated');
                    location.reload();
                } else {
                    toastr.error(response.message || 'Failed to retry refund');
                }
            },
            error: function() {
                toastr.error('Error occurred while retrying refund');
            }
        });
    }
}

function downloadRefundReceipt(refundId) {
    window.open(`/backend/payin-management/refund/${refundId}/receipt`, '_blank');
}

function exportRefunds() {
    window.open('/backend/payin-management/refunds/export', '_blank');
}

function refreshRefunds() {
    location.reload();
}

// Auto-populate transaction ID when clicking from other tabs
if (window.location.hash === '#refunds' && localStorage.getItem('selectedTransactionId')) {
    $('input[name="transaction_id"]').val(localStorage.getItem('selectedTransactionId'));
    localStorage.removeItem('selectedTransactionId');
}
</script>
