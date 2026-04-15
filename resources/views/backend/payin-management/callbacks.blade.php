<!-- Callbacks Management - callback API -->
<div class="row">
    <div class="col-12">
        <!-- Callback Stats Cards -->
        <div class="row mb-4" id="callbackStatsContainer">
            <!-- Stats will be loaded here via AJAX -->
            <div class="col-12 text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Loading statistics...</p>
            </div>
        </div>

        <!-- Test Callback Tool -->
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title">Test Callback</h4>
                <p class="card-title-desc">Test callback endpoint with sample data</p>
            </div>
            <div class="card-body">
                <form id="testCallbackForm" class="row g-3">
                    @csrf
                    <div class="col-md-4">
                        <label class="form-label">Transaction ID <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="transaction_id" required>
                        <div class="form-text">Transaction ID to test callback for</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Callback Type</label>
                        <select class="form-control" name="callback_type">
                            <option value="payment_success">Payment Success</option>
                            <option value="payment_failure">Payment Failure</option>
                            <option value="payment_pending">Payment Pending</option>
                            <option value="refund_success">Refund Success</option>
                            <option value="refund_failure">Refund Failure</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-send-plane-line me-1"></i> Send Test Callback
                            </button>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Custom Payload (JSON)</label>
                        <textarea class="form-control" name="custom_payload" rows="3" placeholder='{"custom_field": "custom_value"}'></textarea>
                        <div class="form-text">Optional: Add custom fields to the callback payload</div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Callbacks Table -->
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Callback Management</h4>
                        <p class="card-title-desc">Monitor all callback requests and responses</p>
                    </div>
                    <div class="col-auto">
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-primary" onclick="exportCallbacks()">
                                <i class="ri-download-line me-1"></i> Export
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="refreshCallbacks()">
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
                                <th>Callback Details</th>
                                <th>Transaction Info</th>
                                <th>Callback Data</th>
                                <th>Response Status</th>
                                <th>Response Time</th>
                                <th>Retry Count</th>
                                <th>Received Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($callbacks ?? [] as $callback)
                            <tr>
                                <td>
                                    <div>
                                        <h5 class="font-size-14 mb-1 text-primary">{{ $callback->callback_id ?? 'CB-' . $callback->id }}</h5>
                                        <p class="text-muted font-size-12 mb-0">Type: {{ $callback->callback_type ?? 'payment' }}</p>
                                        @if($callback->source_ip)
                                            <p class="text-muted font-size-12 mb-0">IP: {{ $callback->source_ip }}</p>
                                        @endif
                                        @if($callback->user_agent)
                                            <p class="text-muted font-size-12 mb-0">{{ Str::limit($callback->user_agent, 20) }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($callback->transaction)
                                        <div>
                                            <h5 class="font-size-14 mb-1">{{ $callback->transaction->order->order_info ?? 'N/A' }}</h5>
                                            <p class="text-muted font-size-12 mb-0">TXN: {{ $callback->transaction_id }}</p>
                                            @if($callback->transaction->utr)
                                                <p class="text-muted font-size-12 mb-0">UTR: {{ $callback->transaction->utr }}</p>
                                            @endif
                                            @if($callback->transaction->amount)
                                                <p class="text-muted font-size-12 mb-0">₹{{ number_format($callback->transaction->amount, 2) }}</p>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($callback->callback_data)
                                        @php $data = json_decode($callback->callback_data, true); @endphp
                                        <div>
                                            @if(isset($data['status']))
                                                <span class="badge badge-soft-info font-size-10">{{ $data['status'] }}</span>
                                            @endif
                                            @if(isset($data['amount']))
                                                <p class="text-muted font-size-12 mb-0">Amount: ₹{{ $data['amount'] }}</p>
                                            @endif
                                            @if(isset($data['payment_mode']))
                                                <p class="text-muted font-size-12 mb-0">Mode: {{ $data['payment_mode'] }}</p>
                                            @endif
                                            @if(isset($data['utr']))
                                                <p class="text-muted font-size-12 mb-0">UTR: {{ $data['utr'] }}</p>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        @if($callback->response_status == 200)
                                            <span class="badge badge-soft-success">Success</span>
                                        @elseif($callback->response_status >= 400 && $callback->response_status < 500)
                                            <span class="badge badge-soft-warning">Client Error</span>
                                        @elseif($callback->response_status >= 500)
                                            <span class="badge badge-soft-danger">Server Error</span>
                                        @elseif($callback->response_status)
                                            <span class="badge badge-soft-info">{{ $callback->response_status }}</span>
                                        @else
                                            <span class="badge badge-soft-secondary">Pending</span>
                                        @endif
                                        @if($callback->response_status)
                                            <p class="text-muted font-size-12 mb-0">{{ $callback->response_status }}</p>
                                        @endif
                                        @if($callback->error_message)
                                            <p class="text-danger font-size-12 mb-0">{{ Str::limit($callback->error_message, 30) }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($callback->response_time)
                                        <div>
                                            <h5 class="font-size-14 mb-1">{{ number_format($callback->response_time) }}ms</h5>
                                            @if($callback->response_time > 5000)
                                                <small class="text-danger">Slow</small>
                                            @elseif($callback->response_time > 2000)
                                                <small class="text-warning">Moderate</small>
                                            @else
                                                <small class="text-success">Fast</small>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <h5 class="font-size-14 mb-1">{{ $callback->retry_count ?? 0 }}</h5>
                                        @if($callback->max_retries)
                                            <small class="text-muted">of {{ $callback->max_retries }}</small>
                                        @endif
                                        @if($callback->next_retry_at && $callback->retry_count < ($callback->max_retries ?? 3))
                                            <br>
                                            <small class="text-info">Next: {{ $callback->next_retry_at->format('h:i A') }}</small>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <span class="text-muted">{{ $callback->created_at->format('d M Y') }}</span>
                                        <br>
                                        <small class="text-muted">{{ $callback->created_at->format('h:i A') }}</small>
                                        @if($callback->processed_at)
                                            <br>
                                            <small class="text-success">
                                                <i class="ri-check-line"></i> {{ $callback->processed_at->format('h:i A') }}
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
                                            <a class="dropdown-item" href="#" onclick="viewCallbackDetails('{{ $callback->id }}')">
                                                <i class="ri-eye-line align-bottom me-2 text-muted"></i> View Details
                                            </a>
                                            @if($callback->response_status != 200)
                                                <a class="dropdown-item" href="#" onclick="retryCallback('{{ $callback->id }}')">
                                                    <i class="ri-restart-line align-bottom me-2 text-muted"></i> Retry Callback
                                                </a>
                                            @endif
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#" onclick="viewCallbackPayload('{{ $callback->id }}')">
                                                <i class="ri-code-line align-bottom me-2 text-muted"></i> View Payload
                                            </a>
                                            <a class="dropdown-item" href="#" onclick="viewCallbackResponse('{{ $callback->id }}')">
                                                <i class="ri-file-text-line align-bottom me-2 text-muted"></i> View Response
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="ri-notification-line font-size-48"></i>
                                        <h5 class="mt-2">No callbacks found</h5>
                                        <p>No callback requests have been received yet.</p>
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

<!-- Callback Details Modal -->
<div class="modal fade" id="callbackDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Callback Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="callbackDetailsBody">
                <!-- Details will be populated here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Callback Payload Modal -->
<div class="modal fade" id="callbackPayloadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Callback Payload</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <pre id="callbackPayloadContent" class="bg-light p-3 rounded"></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="copyPayload()">
                    <i class="ri-file-copy-line me-1"></i> Copy
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Handle test callback form submission
$('#testCallbackForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = $(this).serialize();
    const submitBtn = $(this).find('button[type="submit"]');
    const originalText = submitBtn.html();
    
    // Show loading state
    submitBtn.html('<i class="ri-loader-2-line me-1"></i> Sending...').prop('disabled', true);
    
    $.ajax({
        url: '/api/payninja/payin/callback',
        method: 'POST',
        data: formData,
        success: function(response) {
            if (response.success) {
                toastr.success('Test callback sent successfully');
                $('#testCallbackForm')[0].reset();
                
                // Refresh the table
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                toastr.error(response.message || 'Failed to send test callback');
            }
        },
        error: function(xhr) {
            const response = xhr.responseJSON;
            toastr.error(response?.message || 'Error occurred while sending test callback');
        },
        complete: function() {
            // Restore button state
            submitBtn.html(originalText).prop('disabled', false);
        }
    });
});

function viewCallbackDetails(callbackId) {
    $.ajax({
        url: `/backend/payin-management/callback/${callbackId}`,
        method: 'GET',
        success: function(response) {
            $('#callbackDetailsBody').html(response);
            $('#callbackDetailsModal').modal('show');
        },
        error: function() {
            toastr.error('Failed to load callback details');
        }
    });
}

function retryCallback(callbackId) {
    if (confirm('Retry this callback?')) {
        $.ajax({
            url: `/backend/payin-management/callback/${callbackId}/retry`,
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success('Callback retry initiated');
                    location.reload();
                } else {
                    toastr.error(response.message || 'Failed to retry callback');
                }
            },
            error: function() {
                toastr.error('Error occurred while retrying callback');
            }
        });
    }
}

function viewCallbackPayload(callbackId) {
    $.ajax({
        url: `/backend/payin-management/callback/${callbackId}/payload`,
        method: 'GET',
        success: function(response) {
            $('#callbackPayloadContent').text(JSON.stringify(response.payload, null, 2));
            $('#callbackPayloadModal').modal('show');
        },
        error: function() {
            toastr.error('Failed to load callback payload');
        }
    });
}

function viewCallbackResponse(callbackId) {
    $.ajax({
        url: `/backend/payin-management/callback/${callbackId}/response`,
        method: 'GET',
        success: function(response) {
            $('#callbackPayloadContent').text(JSON.stringify(response.response, null, 2));
            $('#callbackPayloadModal').modal('show');
        },
        error: function() {
            toastr.error('Failed to load callback response');
        }
    });
}

function copyPayload() {
    const content = document.getElementById('callbackPayloadContent').textContent;
    navigator.clipboard.writeText(content).then(function() {
        toastr.success('Payload copied to clipboard');
    });
}

function exportCallbacks() {
    window.open('/backend/payin-management/callbacks/export', '_blank');
}

function refreshCallbacks() {
    location.reload();
}

// Load callback statistics
// function loadCallbackStats() {
//     $.ajax({
//         url: '{{ route("backend.payin.management.callbacks.stats") }}',
//         method: 'GET',
//         success: function(response) {
//             if (response.success) {
//                 const stats = response.stats;
//                 const successRate = stats.total > 0 ? (stats.successful / stats.total * 100).toFixed(1) : 0;
//                 const failureRate = stats.total > 0 ? (stats.failed / stats.total * 100).toFixed(1) : 0;
                
//                 $('#callbackStatsContainer').html(`
//                     <div class="col-xl-3 col-md-6 mb-3">
//                         <div class="card h-100">
//                             <div class="card-body">
//                                 <div class="d-flex">
//                                     <div class="flex-1">
//                                         <p class="text-truncate font-size-14 mb-2">Total Callbacks</p>
//                                         <h4 class="mb-2">${stats.total.toLocaleString()}</h4>
//                                         <p class="text-muted mb-0">
//                                             <span class="text-success fw-bold font-size-12 me-2">
//                                                 ${stats.today.toLocaleString()}
//                                             </span>
//                                             <span class="text-muted">Today</span>
//                                         </p>
//                                     </div>
//                                     <div class="avatar-sm">
//                                         <span class="avatar-title bg-light text-primary rounded-3">
//                                             <i class="ri-notification-line font-size-24"></i>
//                                         </span>
//                                     </div>
//                                 </div>
//                             </div>
//                         </div>
//                     </div>
                    
//                     <div class="col-xl-3 col-md-6 mb-3">
//                         <div class="card h-100">
//                             <div class="card-body">
//                                 <div class="d-flex">
//                                     <div class="flex-1">
//                                         <p class="text-truncate font-size-14 mb-2">Successful Callbacks</p>
//                                         <h4 class="mb-2 text-success">${stats.successful.toLocaleString()}</h4>
//                                         <p class="text-muted mb-0">
//                                             <span class="text-success fw-bold font-size-12 me-2">
//                                                 ${successRate}%
//                                             </span>
//                                             <span class="text-muted">Success Rate</span>
//                                         </p>
//                                     </div>
//                                     <div class="avatar-sm">
//                                         <span class="avatar-title bg-light text-success rounded-3">
//                                             <i class="ri-check-double-line font-size-24"></i>
//                                         </span>
//                                     </div>
//                                 </div>
//                             </div>
//                         </div>
//                     </div>
                    
//                     <div class="col-xl-3 col-md-6 mb-3">
//                         <div class="card h-100">
//                             <div class="card-body">
//                                 <div class="d-flex">
//                                     <div class="flex-1">
//                                         <p class="text-truncate font-size-14 mb-2">Failed Callbacks</p>
//                                         <h4 class="mb-2 text-danger">${stats.failed.toLocaleString()}</h4>
//                                         <p class="text-muted mb-0">
//                                             <span class="text-danger fw-bold font-size-12 me-2">
//                                                 ${failureRate}%
//                                             </span>
//                                             <span class="text-muted">Failure Rate</span>
//                                         </p>
//                                     </div>
//                                     <div class="avatar-sm">
//                                         <span class="avatar-title bg-light text-danger rounded-3">
//                                             <i class="ri-close-line font-size-24"></i>
//                                         </span>
//                                     </div>
//                                 </div>
//                             </div>
//                         </div>
//                     </div>
                    
//                     <div class="col-xl-3 col-md-6 mb-3">
//                         <div class="card h-100">
//                             <div class="card-body">
//                                 <div class="d-flex">
//                                     <div class="flex-1">
//                                         <p class="text-truncate font-size-14 mb-2">Avg. Response Time</p>
//                                         <h4 class="mb-2">${stats.avg_response_time || 0} <small class="text-muted font-size-12">ms</small></h4>
//                                         <p class="text-muted mb-0">
//                                             <span class="text-info fw-bold font-size-12 me-2">
//                                                 ${stats.today_avg_response || 0} ms
//                                             </span>
//                                             <span class="text-muted">Today's Avg</span>
//                                         </p>
//                                     </div>
//                                     <div class="avatar-sm">
//                                         <span class="avatar-title bg-light text-info rounded-3">
//                                             <i class="ri-timer-line font-size-24"></i>
//                                         </span>
//                                     </div>
//                                 </div>
//                             </div>
//                         </div>
//                     </div>
//                 `);
                
//                 // Initialize tooltips
//                 $('[data-bs-toggle="tooltip"]').tooltip();
//             }
//         },
//         error: function(xhr, status, error) {
//             console.error('Error loading callback stats:', error);
//             $('#callbackStatsContainer').html(`
//                 <div class="col-12">
//                     <div class="alert alert-danger mb-0">
//                         <i class="ri-alert-line me-2"></i>
//                         Failed to load callback statistics. 
//                         <a href="javascript:void(0);" onclick="loadCallbackStats()" class="alert-link">Try again</a>
//                     </div>
//                 </div>
//             `);
//         }
//     });
// }

// Callback stats loading has been disabled
// Uncomment below to enable auto-refresh
// loadCallbackStats();
// setInterval(loadCallbackStats, 30000);

// Real-time callback status updates using WebSocket (if available)
if (typeof io !== 'undefined') {
    const socket = io();
    socket.on('callback-update', function(data) {
        // Update the specific row in real-time
        console.log('Callback update received:', data);
        // Implementation for real-time updates
    });
}
</script>

<style>
.status-timeline {
    max-height: 80px;
    overflow-y: auto;
}

.timeline-item {
    margin-bottom: 5px;
    padding-bottom: 5px;
    border-bottom: 1px solid #f0f0f0;
}

.timeline-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

#callbackPayloadContent {
    max-height: 400px;
    overflow-y: auto;
    font-family: 'Courier New', monospace;
    font-size: 12px;
}

.data-table td {
    vertical-align: middle;
}
</style>
