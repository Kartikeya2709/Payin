<!-- Orders Management - create-order API -->
<div class="row">
    <div class="col-12">
        <!-- Stats Cards for Orders -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-1">
                                <p class="text-truncate font-size-14 mb-2">Total Orders</p>
                                <h4 class="mb-2">{{ number_format($orderStats['total'] ?? 0) }}</h4>
                                <p class="text-muted mb-0">
                                    <span class="text-success fw-bold font-size-12 me-2">
                                        {{ $orderStats['today'] ?? 0 }}
                                    </span>
                                    <span class="text-muted">Today</span>
                                </p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-light text-primary rounded-3">
                                    <i class="ri-shopping-cart-line font-size-24"></i>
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
                                <p class="text-truncate font-size-14 mb-2">Successful Orders</p>
                                <h4 class="mb-2">{{ number_format($orderStats['successful'] ?? 0) }}</h4>
                                <p class="text-muted mb-0">
                                    <span class="text-success fw-bold font-size-12 me-2">
                                        {{ $orderStats['total'] > 0 ? number_format(($orderStats['successful'] / $orderStats['total']) * 100, 1) : 0 }}%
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
                                <h4 class="mb-2">₹{{ number_format($orderStats['total_amount'] ?? 0, 2) }}</h4>
                                <p class="text-muted mb-0">
                                    <span class="text-success fw-bold font-size-12 me-2">
                                        ₹{{ number_format($orderStats['today_amount'] ?? 0, 2) }}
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
                                <p class="text-truncate font-size-14 mb-2">Pending Orders</p>
                                <h4 class="mb-2">{{ number_format($orderStats['pending'] ?? 0) }}</h4>
                                <p class="text-muted mb-0">
                                    <span class="text-warning fw-bold font-size-12 me-2">
                                        {{ $orderStats['total'] > 0 ? number_format(($orderStats['pending'] / $orderStats['total']) * 100, 1) : 0 }}%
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

        <!-- Orders Table -->
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h4 class="card-title">Order Management</h4>
                        <p class="card-title-desc">Monitor all orders created via create-order API</p>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createOrderModal">
                            <i class="ri-add-line align-bottom me-1"></i> Create Order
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
                                <th>Merchant</th>
                                <th>Customer Details</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment Mode</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders ?? [] as $order)
                            <tr>
                                <td>
                                    <div>
                                        <h5 class="font-size-14 mb-1 text-primary">{{ $order->order_info }}</h5>
                                        <p class="text-muted font-size-12 mb-0">ID: {{ $order->id }}</p>
                                        @if($order->merchant_order_id)
                                            <p class="text-muted font-size-12 mb-0">Merchant: {{ $order->merchant_order_id }}</p>
                                        @endif
                                        @if($order->arthpay_order_id)
                                            <p class="text-muted font-size-12 mb-0">Arthpay: {{ Str::limit($order->arthpay_order_id, 15) }}</p>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($order->merchant)
                                        <div>
                                            <h5 class="font-size-14 mb-1">{{ $order->merchant->business_name ?? $order->merchant->name }}</h5>
                                            <p class="text-muted font-size-12 mb-0">{{ $order->merchant->email }}</p>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($order->customer_details)
                                        @php $customer = $order->customer_details; @endphp
                                        <div>
                                            @if(isset($customer['firstName']) || isset($customer['lastName']))
                                                <h5 class="font-size-14 mb-1">{{ ($customer['firstName'] ?? '') . ' ' . ($customer['lastName'] ?? '') }}</h5>
                                            @endif
                                            @if(isset($customer['chEmail']))
                                                <p class="text-muted font-size-12 mb-0">{{ $customer['chEmail'] }}</p>
                                            @endif
                                            @if(isset($customer['chMobile']))
                                                <p class="text-muted font-size-12 mb-0">{{ $customer['chMobile'] }}</p>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <h5 class="font-size-14 mb-1 text-success">₹{{ number_format($order->amount, 2) }}</h5>
                                    <p class="text-muted font-size-12 mb-0">{{ $order->currency }}</p>
                                </td>
                                <td>
                                    @switch($order->status)
                                        @case('COMPLETED')
                                        @case('SUCCESS')
                                            <span class="badge badge-soft-success">Success</span>
                                            @break
                                        @case('FAILED')
                                        @case('FAILURE')
                                            <span class="badge badge-soft-danger">Failed</span>
                                            @break
                                        @case('PENDING')
                                        @case('INITIATED')
                                            <span class="badge badge-soft-warning">Pending</span>
                                            @break
                                        @default
                                            <span class="badge badge-soft-secondary">{{ $order->status }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    @if($order->payment_mode)
                                        <span class="badge badge-soft-info">{{ $order->payment_mode }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted">{{ $order->created_at->format('d M Y') }}</span>
                                    <br>
                                    <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <a href="#" class="dropdown-toggle card-drop" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="mdi mdi-dots-horizontal font-size-18"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a class="dropdown-item" href="#" onclick="viewOrderDetails({{ $order->id }})">
                                                <i class="ri-eye-line align-bottom me-2 text-muted"></i> View Details
                                            </a>
                                            @if(in_array($order->status, ['PENDING', 'INITIATED']))
                                                <a class="dropdown-item" href="#" onclick="refreshStatus('{{ $order->id }}')">
                                                    <i class="ri-refresh-line align-bottom me-2 text-muted"></i> Check Status
                                                </a>
                                            @endif
                                            @if($order->redirection_url)
                                                <div class="dropdown-divider"></div>
                                                <a class="dropdown-item" href="{{ $order->redirection_url }}" target="_blank">
                                                    <i class="ri-external-link-line align-bottom me-2 text-muted"></i> View Redirect URL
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
                                        <i class="ri-shopping-cart-line font-size-48"></i>
                                        <h5 class="mt-2">No orders found</h5>
                                        <p>No orders have been created yet.</p>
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

<!-- Create Order Modal -->
<div class="modal fade" id="createOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="createOrderForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Create New Order</h5>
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
                                <label class="form-label">Mobile</label>
                                <input type="text" class="form-control" name="customerDetails[chMobile]" pattern="[0-9]{10}">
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
                    <button type="submit" class="btn btn-primary">Create Order</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function viewOrderDetails(orderId) {
    // Implementation for viewing order details
    window.open(`/backend/payin/${orderId}`, '_blank');
}

// Handle create order form submission
$('#createOrderForm').on('submit', function(e) {
    e.preventDefault();
    
    $.ajax({
        url: '/api/payninja/payin/create-order',
        method: 'POST',
        data: $(this).serialize(),
        success: function(response) {
            if (response.success) {
                toastr.success('Order created successfully');
                $('#createOrderModal').modal('hide');
                location.reload();
            } else {
                toastr.error(response.message || 'Failed to create order');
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
                toastr.error('Error occurred while creating order');
            }
        }
    });
});
</script>
