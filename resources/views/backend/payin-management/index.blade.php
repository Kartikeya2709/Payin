@extends('backend.layout.app')

@section('title', 'Pay-in Management')

@section('body_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Pay-in Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Pay-in Management</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#orders" role="tab">
                                <span class="d-block d-sm-none"><i class="fas fa-shopping-cart"></i></span>
                                <span class="d-none d-sm-block">
                                    <i class="ri-shopping-cart-line align-middle me-1"></i> Orders
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#upi-orders" role="tab">
                                <span class="d-block d-sm-none"><i class="fas fa-mobile-alt"></i></span>
                                <span class="d-none d-sm-block">
                                    <i class="ri-smartphone-line align-middle me-1"></i> UPI Orders
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#status-check" role="tab">
                                <span class="d-block d-sm-none"><i class="fas fa-search"></i></span>
                                <span class="d-none d-sm-block">
                                    <i class="ri-search-line align-middle me-1"></i> Status Check
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#refunds" role="tab">
                                <span class="d-block d-sm-none"><i class="fas fa-undo"></i></span>
                                <span class="d-none d-sm-block">
                                    <i class="ri-refund-line align-middle me-1"></i> Refunds
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#callbacks" role="tab">
                                <span class="d-block d-sm-none"><i class="fas fa-bell"></i></span>
                                <span class="d-none d-sm-block">
                                    <i class="ri-notification-line align-middle me-1"></i> Callbacks
                                </span>
                            </a>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content p-3 text-muted">
                        <div class="tab-pane active" id="orders" role="tabpanel">
                            @include('backend.payin-management.orders')
                        </div>
                        <div class="tab-pane" id="upi-orders" role="tabpanel">
                            @include('backend.payin-management.upi-orders')
                        </div>
                        <div class="tab-pane" id="status-check" role="tabpanel">
                            @include('backend.payin-management.status-check')
                        </div>
                        <div class="tab-pane" id="refunds" role="tabpanel">
                            @include('backend.payin-management.refunds')
                        </div>
                        <div class="tab-pane" id="callbacks" role="tabpanel">
                            @include('backend.payin-management.callbacks')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Initialize DataTables for all tables
    $('.data-table').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[0, 'desc']],
        columnDefs: [
            { orderable: false, targets: -1 }
        ]
    });

    // Tab switching with URL hash
    if (window.location.hash) {
        $('.nav-tabs a[href="' + window.location.hash + '"]').tab('show');
    }
    
    $('.nav-tabs a').on('shown.bs.tab', function (e) {
        window.location.hash = e.target.hash;
    });
});

// Refresh status function
function refreshStatus(orderId) {
    // if (confirm('Check latest status for this order?')) {
    //     $.ajax({
    //         url: '/api/payninja/payin/check-status',
    //         method: 'POST',
    //         data: {
    //             order_id: orderId,
    //             _token: '{{ csrf_token() }}'
    //         },
    //         success: function(response) {
    //             if (response.success) {
    //                 toastr.success('Status updated successfully');
    //                 location.reload();
    //             } else {
    //                 toastr.error(response.message || 'Failed to update status');
    //             }
    //         },
    //         error: function() {
    //             toastr.error('Error occurred while checking status');
    //         }
    //     });
    // }
}

// Process refund function
function processRefund(transactionId) {
    const amount = prompt('Enter refund amount:');
    if (amount && parseFloat(amount) > 0) {
        $.ajax({
            url: '/api/payninja/payin/refund',
            method: 'POST',
            data: {
                transaction_id: transactionId,
                amount: amount,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    toastr.success('Refund processed successfully');
                    location.reload();
                } else {
                    toastr.error(response.message || 'Failed to process refund');
                }
            },
            error: function() {
                toastr.error('Error occurred while processing refund');
            }
        });
    }
}
</script>
@endsection
