@extends('backend.layout.app')

@section('title', 'Status Check')

@section('body_content')
<!-- Status Check Management - check-status API -->
<div class="row">
    <div class="col-12">
        <!-- Status Check Tool -->
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title">Status Check Tool</h4>
                <p class="card-title-desc">Check real-time status of orders using check-status API</p>
            </div>
            <div class="card-body">
                <form id="statusCheckForm" class="row g-3">
                    @csrf
                    <div class="col-md-4">
                        <label class="form-label">Order ID <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="order_id" id="orderIdInput" required>
                        <div class="form-text">Enter order ID to check status</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Check Type</label>
                        <select class="form-control" name="check_type">
                            <option value="order">Order Status</option>
                            <option value="transaction">Transaction Status</option>
                            <option value="payment">Payment Status</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-search-line me-1"></i> Check Status
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Status Check Results -->
        <div class="card mb-4" id="statusResultCard" style="display: none;">
            <div class="card-header">
                <h4 class="card-title">Status Check Result</h4>
            </div>
            <div class="card-body" id="statusResultBody">
                <!-- Results will be populated here -->
            </div>
        </div>

        <!-- Recent Status Checks -->
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Recent Status Checks</h4>
                        <p class="card-title-desc">History of status check requests</p>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-outline-primary" onclick="refreshStatusHistory()">
                            <i class="ri-refresh-line me-1"></i> Refresh
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-nowrap table-hover mb-0 data-table">
                        <thead class="table-light">
                            <tr>
                                <th>Order Details</th>
                                <th>Current Status</th>
                                <th>Last Check</th>
                                <th>Status History</th>
                                <th>Gateway Response</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                      
                            @forelse($statusChecks ?? [] as $check)
                            <tr>
                                <td>
                                    <div>
                                        <h5 class="font-size-14 mb-1 text-primary">{{ $check->order->order_info ?? 'N/A' }}</h5>
                                        <p class="text-muted font-size-12 mb-0">Order ID: {{ $check->order_id }}</p>
                                        @if($check->order && $check->order->merchant_order_id)
                                            <p class="text-muted font-size-12 mb-0">Merchant: {{ $check->order->merchant_order_id }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        @if($check->current_status == 'SUCCESS')
                                            <span class="badge badge-soft-success">Success</span>
                                        @elseif($check->current_status == 'FAILURE')
                                            <span class="badge badge-soft-danger">Failed</span>
                                        @elseif($check->current_status == 'PENDING')
                                            <span class="badge badge-soft-warning">Pending</span>
                                        @else
                                            <span class="badge badge-soft-secondary">{{ $check->current_status ?? 'Unknown' }}</span>
                                        @endif
                                        @if($check->status_code)
                                            <p class="text-muted font-size-12 mb-0">Code: {{ $check->status_code }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $check->updated_at->format('d M Y') }}</span>
                                    <br>
                                    <small class="text-muted">{{ $check->updated_at->format('h:i A') }}</small>
                                    <br>
                                    <small class="text-info">{{ $check->updated_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                    @if($check->status_history)
                                        <div class="status-timeline">
                                            @foreach(json_decode($check->status_history, true) as $history)
                                                <div class="timeline-item">
                                                    <small class="text-muted">{{ $history['timestamp'] ?? '' }}</small>
                                                    <br>
                                                    <span class="badge badge-soft-info font-size-10">{{ $history['status'] ?? '' }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($check->gateway_response)
                                        <div>
                                            @php $response = json_decode($check->gateway_response, true); @endphp
                                            @if(isset($response['message']))
                                                <p class="text-muted font-size-12 mb-0">{{ Str::limit($response['message'], 30) }}</p>
                                            @endif
                                            @if(isset($response['transaction_id']))
                                                <p class="text-muted font-size-12 mb-0">TXN: {{ $response['transaction_id'] }}</p>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <a href="#" class="dropdown-toggle card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="mdi mdi-dots-horizontal font-size-18"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a class="dropdown-item" href="#" onclick="recheckStatus('{{ $check->order_id }}')">
                                                <i class="ri-refresh-line align-bottom me-2 text-muted"></i> Recheck Status
                                            </a>
                                            <a class="dropdown-item" href="#" onclick="viewStatusDetails('{{ $check->id }}')">
                                                <i class="ri-eye-line align-bottom me-2 text-muted"></i> View Details
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#" onclick="exportStatusReport('{{ $check->order_id }}')">
                                                <i class="ri-download-line align-bottom me-2 text-muted"></i> Export Report
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="ri-search-line font-size-48"></i>
                                        <h5 class="mt-2">No status checks found</h5>
                                        <p>Use the status check tool above to check order status.</p>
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

<!-- Status Details Modal -->
<div class="modal fade" id="statusDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Status Check Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="statusDetailsBody">
                <!-- Details will be populated here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
// Handle status check form submission
$('#statusCheckForm').on('submit', function(e) {
    e.preventDefault();
    
    const orderId = $('#orderIdInput').val();
    const checkType = $('select[name="check_type"]').val();
    
    // Show loading state
    const submitBtn = $(this).find('button[type="submit"]');
    const originalText = submitBtn.html();
    submitBtn.html('<i class="ri-loader-2-line me-1"></i> Checking...').prop('disabled', true);
    
    $.ajax({
        url: '/api/payninja/payin/check-status',
        method: 'POST',
        data: {
            order_id: orderId,
            check_type: checkType,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            if (response.success) {
                displayStatusResult(response.data);
                toastr.success('Status checked successfully');
                
                // Refresh the table
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                toastr.error(response.message || 'Failed to check status');
            }
        },
        error: function(xhr) {
            const response = xhr.responseJSON;
            toastr.error(response?.message || 'Error occurred while checking status');
        },
        complete: function() {
            // Restore button state
            submitBtn.html(originalText).prop('disabled', false);
        }
    });
});

function displayStatusResult(data) {
    const resultCard = $('#statusResultCard');
    const resultBody = $('#statusResultBody');
    
    let statusBadge = '';
    if (data.status === 'SUCCESS') {
        statusBadge = '<span class="badge badge-soft-success">Success</span>';
    } else if (data.status === 'FAILURE') {
        statusBadge = '<span class="badge badge-soft-danger">Failed</span>';
    } else if (data.status === 'PENDING') {
        statusBadge = '<span class="badge badge-soft-warning">Pending</span>';
    } else {
        statusBadge = `<span class="badge badge-soft-secondary">${data.status || 'Unknown'}</span>`;
    }
    
    const resultHtml = `
        <div class="row">
            <div class="col-md-6">
                <h6>Order Information</h6>
                <table class="table table-sm">
                    <tr><td><strong>Order ID:</strong></td><td>${data.order_id || '-'}</td></tr>
                    <tr><td><strong>Order Info:</strong></td><td>${data.order_info || '-'}</td></tr>
                    <tr><td><strong>Amount:</strong></td><td>₹${data.amount || '0.00'}</td></tr>
                    <tr><td><strong>Currency:</strong></td><td>${data.currency || 'INR'}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Status Information</h6>
                <table class="table table-sm">
                    <tr><td><strong>Status:</strong></td><td>${statusBadge}</td></tr>
                    <tr><td><strong>Status Code:</strong></td><td>${data.status_code || '-'}</td></tr>
                    <tr><td><strong>Message:</strong></td><td>${data.message || '-'}</td></tr>
                    <tr><td><strong>Last Updated:</strong></td><td>${data.updated_at || '-'}</td></tr>
                </table>
            </div>
        </div>
        ${data.transaction_details ? `
        <hr>
        <h6>Transaction Details</h6>
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm">
                    <tr><td><strong>UTR:</strong></td><td>${data.transaction_details.utr || '-'}</td></tr>
                    <tr><td><strong>RRN:</strong></td><td>${data.transaction_details.rrn || '-'}</td></tr>
                    <tr><td><strong>VPA:</strong></td><td>${data.transaction_details.vpa || '-'}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm">
                    <tr><td><strong>Payment Mode:</strong></td><td>${data.transaction_details.payment_mode || '-'}</td></tr>
                    <tr><td><strong>Transaction Date:</strong></td><td>${data.transaction_details.transaction_date || '-'}</td></tr>
                    <tr><td><strong>Callback Received:</strong></td><td>${data.transaction_details.callback_received_at || 'No'}</td></tr>
                </table>
            </div>
        </div>
        ` : ''}
    `;
    
    resultBody.html(resultHtml);
    resultCard.show();
}

function recheckStatus(orderId) {
    $('#orderIdInput').val(orderId);
    $('#statusCheckForm').submit();
}

function viewStatusDetails(checkId) {
    // Load and display detailed status information
    $.ajax({
        url: `/backend/payin-management/status-check/${checkId}`,
        method: 'GET',
        success: function(response) {
            $('#statusDetailsBody').html(response);
            $('#statusDetailsModal').modal('show');
        },
        error: function() {
            toastr.error('Failed to load status details');
        }
    });
}

function exportStatusReport(orderId) {
    window.open(`/backend/payin-management/export-status/${orderId}`, '_blank');
}

function refreshStatusHistory() {
    location.reload();
}

// Auto-refresh every 30 seconds for pending orders
setInterval(function() {
    const pendingRows = $('.badge-soft-warning').closest('tr');
    if (pendingRows.length > 0) {
        console.log('Auto-refreshing pending orders...');
        // You can implement auto-refresh logic here
    }
}, 30000);
</script>

<style>
.status-timeline {
    max-height: 100px;
    overflow-y: auto;
}

.timeline-item {
    margin-bottom: 8px;
    padding-bottom: 8px;
    border-bottom: 1px solid #f0f0f0;
}

.timeline-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

#statusResultCard {
    border-left: 4px solid #007bff;
}
</style>
@endsection 
