@extends('backend.layout.app')

@section('title', 'Refunded Transactions')


@push('script')
<script>
    $(document).ready(function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Copy UTR to clipboard
        $(document).on('click', '.copy-utr', function() {
            var utr = $(this).data('utr');
            var $temp = $("<input>");
            $("body").append($temp);
            $temp.val(utr).select();
            document.execCommand("copy");
            $temp.remove();
            
            // Show tooltip feedback
            var tooltip = new bootstrap.Tooltip(this, {
                title: 'Copied!',
                trigger: 'manual'
            });
            tooltip.show();
            
            var self = this;
            setTimeout(function() {
                tooltip.hide();
                $(self).attr('title', 'Copy UTR').tooltip('dispose');
            }, 1000);
        });

        // Check transaction status
        $(document).on('click', '.check-status', function(e) {
            e.preventDefault();
            var $btn = $(this);
            var transactionId = $btn.data('id');
            
            $btn.prop('disabled', true).html('<i class="ri-loader-4-line spin"></i>');
            
            // Add status check logic here if needed
        });
    });
</script>
<style>
    .spin {
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .badge {
        font-weight: 500;
    }
    .table th {
        white-space: nowrap;
    }
    .table td {
        vertical-align: middle;
    }
</style>
@endpush

@section('body_content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">

                <h4 class="card-title mb-0">Refunded Transactions</h4>
                <div class="total-refunded">
                    <span class="badge bg-primary p-2">
                        @php
                            $totalRefunded = $transactions->sum('amount');
                        @endphp
                        <i class="ri-refund-line me-1"></i>
                        Total Refunded : ₹{{ number_format($totalRefunded , 2) }}
                    </span>
                </div>
                <div class="total-refunded">
                    <span class="badge bg-primary p-2">
                        <i class="ri-wallet-3-line me-1"></i>
                        Total Wallet charges : ₹{{ number_format($totalWalletChargesAmount, 2) }}
                    </span>
                </div>
            </div>

            <div class="card-body">
                <!-- Search Form (without date range) -->
                <form method="GET" class="mb-4">
                    <div class="row g-3">
                        <div class="col-md-12 col-lg-12">
                            <div class="w-10 input-group">
                                <input type="text" name="search" class="form-control" 
                                    value="{{ request('search') }}" 
                                    placeholder="Search by Order ID/Reference" />
                            </div>
                        </div>


                                <div class="col-md-6 col-lg-6">
                                    <label class="form-label">Date From</label>
                                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                                </div>
                                <div class="col-md-6 col-lg-6">
                                    <label class="form-label">Date To</label>
                                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                                </div>
                              

                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="ri-search-line me-1"></i> Search
                            </button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover" id="transactionsTable">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Order Details</th>
                                <th>Gateway</th>
                                <th>Merchant</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr id="row-{{ $transaction->id }}" data-transaction-id="{{ $transaction->id }}">
                                    <td>{{ ($transactions->currentPage() - 1) * $transactions->perPage() + $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-medium">{{ $transaction->merchant_transaction_id ?? 'N/A' }}</span>
                                            <small class="text-muted">Order Id: {{ $transaction->orderInfo ?? 'N/A' }}</small>
                                               
                                          
                                            <small class="text-muted">Ref: {{ $transaction->merchant_reference_id ?? 'N/A' }}</small>
                                            @if($transaction->utr)
                                                <small class="text-muted">UTR: {{ $transaction->utr }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $transaction->gateway ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-medium">{{ $transaction->merchant->name ?? 'N/A' }}</span>
                                            @if($transaction->merchant)
                                                <small class="text-muted">{{ $transaction->merchant->email ?? '' }}</small>
                                                <small class="text-muted">ID: {{ $transaction->merchant->merchant_id ?? '' }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex flex-column">
                                            <span class="fw-medium">₹{{ number_format($transaction->amount, 2) }}</span>
                                            @if($transaction->payer_vpa)
                                                <small class="text-muted">{{ $transaction->payer_vpa }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success">
                                            <i class="ri-refund-line me-1"></i> Refunded
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <small class="text-muted">{{ $transaction->created_at->format('d M Y') }}</small>
                                            <small class="text-muted">{{ $transaction->updated_at->format('H:i:s') }}</small>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <i class="ri-information-line text-muted mb-2" style="font-size: 2rem;"></i>
                                            <span class="text-muted">No refunded transactions found</span>
                                            @if(request()->hasAny(['search', 'merchant_id']))
                                                <a href="{{ route('admin.payin.refunded') }}" class="btn btn-sm btn-outline-primary mt-2">
                                                    <i class="ri-refresh-line me-1"></i> Clear Filters
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    @if($transactions->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                Showing {{ $transactions->firstItem() ?? 0 }} to {{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() }} entries
                            </div>
                            <div>
                                {{ $transactions->appends(request()->except('page'))->links() }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script_content')
@endsection