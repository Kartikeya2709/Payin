<!-- UPI Orders Management - create-upi-order API -->
<div class="row">
    <div class="col-12">
        <!-- Stats Cards for UPI Orders -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-1">
                                <p class="text-truncate font-size-14 mb-2">Total UPI Orders</p>
                                <h4 class="mb-2">{{ number_format($upiStats['total'] ?? 0) }}</h4>
                                <p class="text-muted mb-0">
                                    <span class="text-success fw-bold font-size-12 me-2">
                                        {{ $upiStats['today'] ?? 0 }}
                                    </span>
                                    <span class="text-muted">Today</span>
                                </p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-light text-primary rounded-3">
                                    <i class="ri-smartphone-line font-size-24"></i>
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
                                <p class="text-truncate font-size-14 mb-2">Successful UPI</p>
                                <h4 class="mb-2">{{ number_format($upiStats['successful'] ?? 0) }}</h4>
                                <p class="text-muted mb-0">
                                    <span class="text-success fw-bold font-size-12 me-2">
                                        {{ $upiStats['total'] > 0 ? number_format(($upiStats['successful'] / $upiStats['total']) * 100, 1) : 0 }}%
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
                                <p class="text-truncate font-size-14 mb-2">UPI Volume</p>
                                <h4 class="mb-2">₹{{ number_format($upiStats['total_amount'] ?? 0, 2) }}</h4>
                                <p class="text-muted mb-0">
                                    <span class="text-success fw-bold font-size-12 me-2">
                                        ₹{{ number_format($upiStats['today_amount'] ?? 0, 2) }}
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
                                <p class="text-truncate font-size-14 mb-2">Unique VPAs</p>
                                <h4 class="mb-2">{{ number_format($upiStats['unique_vpas'] ?? 0) }}</h4>
                                <p class="text-muted mb-0">
                                    <span class="text-info fw-bold font-size-12 me-2">
                                        {{ $upiStats['today_vpas'] ?? 0 }}
                                    </span>
                                    <span class="text-muted">Today</span>
                                </p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-light text-warning rounded-3">
                                    <i class="ri-user-line font-size-24"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- UPI Orders Table -->
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">UPI Order Management</h4>
                        <p class="card-title-desc">Monitor all UPI orders created via create-upi-order API</p>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUpiOrderModal">
                            <i class="ri-add-line align-bottom me-1"></i> Create UPI Order
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-nowrap table-hover mb-0 data-table">
                        <thead class="table-light">
                            <tr>
                                <th>Order Info</th>
                                <th>VPA Details</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Transaction Status</th>
                                <th>UTR/RRN</th>
                                <th>Payment Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($upiTransactions ?? [] as $transaction)
                            <tr>
                                <td>
                                    <div>
                                        <h5 class="font-size-14 mb-1 text-primary">{{ $transaction->order->order_info ?? 'N/A' }}</h5>
                                        <p class="text-muted font-size-12 mb-0">Order ID: {{ $transaction->order_id }}</p>
                                        @if($transaction->arthpay_order_id)
                                            <p class="text-muted font-size-12 mb-0">Arthpay: {{ Str::limit($transaction->arthpay_order_id, 15) }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($transaction->upi_deeplink)
                                        <div>
                                            <h5 class="font-size-14 mb-1">{{ $transaction->customer_mobile ?? 'N/A' }}</h5>
                                            <span class="badge badge-soft-info font-size-10">UPI</span>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <h5 class="font-size-14 mb-1">
                                            {{ $transaction->customer_first_name ?? '' }} {{ $transaction->customer_last_name ?? '' }}
                                        </h5>
                                        @if($transaction->customer_mobile)
                                            <p class="text-muted font-size-12 mb-0">{{ $transaction->customer_mobile }}</p>
                                        @endif
                                        @if($transaction->customer_email)
                                            <p class="text-muted font-size-12 mb-0">{{ $transaction->customer_email }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <h5 class="font-size-14 mb-1 text-success">₹{{ number_format($transaction->amount, 2) }}</h5>
                                    <p class="text-muted font-size-12 mb-0">{{ $transaction->currency ?? 'INR' }}</p>
                                </td>
                                <td>
                                    <div>
                                        @if($transaction->status_code == 200)
                                            <span class="badge badge-soft-success">Success</span>
                                        @elseif($transaction->status_code == 400)
                                            <span class="badge badge-soft-danger">Failed</span>
                                        @elseif($transaction->status_message == 'PENDING')
                                            <span class="badge badge-soft-warning">Pending</span>
                                        @else
                                            <span class="badge badge-soft-secondary">{{ $transaction->status_message ?? 'Unknown' }}</span>
                                        @endif
                                        @if($transaction->status_code)
                                            <p class="text-muted font-size-12 mb-0">Code: {{ $transaction->status_code }}</p>
                                        @endif
                                        @if($transaction->msg)
                                            <p class="text-muted font-size-12 mb-0">{{ $transaction->msg }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        @if($transaction->rrn)
                                            <h5 class="font-size-14 mb-1">{{ $transaction->rrn }}</h5>
                                            <small class="text-muted">RRN</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <span class="text-muted">
                                            {{ $transaction->created_at->format('d M Y') }}
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            {{ $transaction->created_at->format('h:i A') }}
                                        </small>
                                    </div>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <a href="#" class="dropdown-toggle card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="mdi mdi-dots-horizontal font-size-18"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a class="dropdown-item" href="#" onclick="viewTransactionDetails({{ $transaction->id }})">
                                                <i class="ri-eye-line align-bottom me-2 text-muted"></i> View Details
                                            </a>
                                            @if(in_array($transaction->status_message, ['PENDING', 'INITIATED']))
                                                <a class="dropdown-item" href="#" onclick="refreshStatus('{{ $transaction->merchant_order_id }}')">
                                                    <i class="ri-refresh-line align-bottom me-2 text-muted"></i> Check Status
                                                </a>
                                            @endif
                                            @if($transaction->status_code == 200 && $transaction->rrn)
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" href="#" onclick="processRefund('{{ $transaction->id }}')">
                                                    <i class="ri-refund-line align-bottom me-2 text-muted"></i> Process Refund
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="ri-smartphone-line font-size-48"></i>
                                        <h5 class="mt-2">No UPI orders found</h5>
                                        <p>No UPI orders have been created yet.</p>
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

<!-- Create UPI Order Modal -->
<div class="modal fade" id="createUpiOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="createUpiOrderForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Create New UPI Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Order Info <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="orderDetails[orderInfo]" required>
                                <div class="form-text">6-40 characters unique identifier</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Amount <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="orderDetails[amount]" step="0.01" min="1" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Currency</label>
                                <select class="form-control" name="orderDetails[currency]">
                                    <option value="INR">INR</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Payment Mode</label>
                                <select class="form-control" name="paymentMode">
                                    <option value="UPI">UPI</option>
                                    <option value="UPI_COLLECT">UPI Collect</option>
                                    <option value="UPI_INTENT">UPI Intent</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Redirection URL</label>
                                <input type="url" class="form-control" name="redirectionUrl">
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h6>Customer Details</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">First Name</label>
                                <input type="text" class="form-control" name="customerDetails[firstName]" maxlength="50">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="customerDetails[lastName]" maxlength="50">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Mobile <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="customerDetails[chMobile]" pattern="[0-9]{10}" required>
                                <div class="form-text">Required for UPI orders</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="customerDetails[chEmail]" maxlength="40">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create UPI Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function viewTransactionDetails(transactionId) {
    // Implementation for viewing transaction details
    window.open(`/backend/payin/show/${transactionId}`, '_blank');
}

// Handle create UPI order form submission
$('#createUpiOrderForm').on('submit', function(e) {
    e.preventDefault();
    
    $.ajax({
        url: '/api/payninja/payin/create-upi-order',
        method: 'POST',
        data: $(this).serialize(),
        success: function(response) {
            if (response.success) {
                toastr.success('UPI Order created successfully');
                $('#createUpiOrderModal').modal('hide');
                location.reload();
            } else {
                toastr.error(response.message || 'Failed to create UPI order');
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
                toastr.error('Error occurred while creating UPI order');
            }
        }
    });
});
</script>
