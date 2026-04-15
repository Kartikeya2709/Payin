@extends('merchant.layout')

@section('title', 'Pay-in Analytics')

@section('body_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Pay-in Analytics</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('merchant.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('merchant.payin.index') }}">Pay-in</a></li>
                        <li class="breadcrumb-item active">Analytics</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Date Range Filter -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('merchant.payin.analytics') }}">
                        <div class="row align-items-end">
                            <div class="col-md-3">
                                <label class="form-label">Date From</label>
                                <input type="date" name="date_from" class="form-control" 
                                       value="{{ request('date_from', now()->subDays(30)->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Date To</label>
                                <input type="date" name="date_to" class="form-control" 
                                       value="{{ request('date_to', now()->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Quick Select</label>
                                <select class="form-select" onchange="setDateRange(this.value)">
                                    <option value="">Custom Range</option>
                                    <option value="today">Today</option>
                                    <option value="yesterday">Yesterday</option>
                                    <option value="last7days">Last 7 Days</option>
                                    <option value="last30days">Last 30 Days</option>
                                    <option value="thismonth">This Month</option>
                                    <option value="lastmonth">Last Month</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">Apply Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Overview Stats -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card card-h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-1">
                            <span class="text-muted mb-3 lh-1 d-block text-truncate">Total Volume</span>
                            <h4 class="mb-3">
                                ₹{{ number_format($analytics['total_volume'], 2) }}
                            </h4>
                            <div class="text-nowrap">
                                <span class="badge badge-soft-{{ $analytics['volume_change'] >= 0 ? 'success' : 'danger' }} text-{{ $analytics['volume_change'] >= 0 ? 'success' : 'danger' }}">
                                    {{ $analytics['volume_change'] >= 0 ? '+' : '' }}{{ number_format($analytics['volume_change'], 1) }}%
                                </span>
                                <span class="ms-1 text-muted font-size-13">from previous period</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0 align-self-end">
                            <div id="mini-chart1" data-colors='["--bs-primary", "--bs-warning"]'></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-1">
                            <span class="text-muted mb-3 lh-1 d-block text-truncate">Total Transactions</span>
                            <h4 class="mb-3">
                                {{ number_format($analytics['total_transactions']) }}
                            </h4>
                            <div class="text-nowrap">
                                <span class="badge badge-soft-{{ $analytics['transaction_change'] >= 0 ? 'success' : 'danger' }} text-{{ $analytics['transaction_change'] >= 0 ? 'success' : 'danger' }}">
                                    {{ $analytics['transaction_change'] >= 0 ? '+' : '' }}{{ number_format($analytics['transaction_change'], 1) }}%
                                </span>
                                <span class="ms-1 text-muted font-size-13">from previous period</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0 align-self-end">
                            <div id="mini-chart2" data-colors='["--bs-primary", "--bs-warning"]'></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-1">
                            <span class="text-muted mb-3 lh-1 d-block text-truncate">Success Rate</span>
                            <h4 class="mb-3">
                                {{ number_format($analytics['success_rate'], 1) }}%
                            </h4>
                            <div class="text-nowrap">
                                <span class="badge badge-soft-{{ $analytics['success_rate_change'] >= 0 ? 'success' : 'danger' }} text-{{ $analytics['success_rate_change'] >= 0 ? 'success' : 'danger' }}">
                                    {{ $analytics['success_rate_change'] >= 0 ? '+' : '' }}{{ number_format($analytics['success_rate_change'], 1) }}%
                                </span>
                                <span class="ms-1 text-muted font-size-13">from previous period</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0 align-self-end">
                            <div id="mini-chart3" data-colors='["--bs-primary", "--bs-warning"]'></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-1">
                            <span class="text-muted mb-3 lh-1 d-block text-truncate">Average Amount</span>
                            <h4 class="mb-3">
                                ₹{{ number_format($analytics['average_amount'], 2) }}
                            </h4>
                            <div class="text-nowrap">
                                <span class="badge badge-soft-{{ $analytics['avg_amount_change'] >= 0 ? 'success' : 'danger' }} text-{{ $analytics['avg_amount_change'] >= 0 ? 'success' : 'danger' }}">
                                    {{ $analytics['avg_amount_change'] >= 0 ? '+' : '' }}{{ number_format($analytics['avg_amount_change'], 1) }}%
                                </span>
                                <span class="ms-1 text-muted font-size-13">from previous period</span>
                            </div>
                        </div>
                        <div class="flex-shrink-0 align-self-end">
                            <div id="mini-chart4" data-colors='["--bs-primary", "--bs-warning"]'></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Transaction Volume Chart -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Transaction Volume Trend</h4>
                </div>
                <div class="card-body">
                    <div id="volume-chart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
        </div>

        <!-- Status Distribution -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Status Distribution</h4>
                </div>
                <div class="card-body">
                    <div id="status-chart" class="apex-charts" dir="ltr"></div>
                    
                    <div class="mt-4">
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2">
                            <div class="d-flex">
                                <i class="mdi mdi-circle font-size-12 text-success mt-1 me-2"></i>
                                <div>
                                    <h5 class="font-size-14 mb-0">Success</h5>
                                    <p class="text-muted mb-0">{{ $analytics['successful_transactions'] }} transactions</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <h5 class="font-size-14 mb-0">₹{{ number_format($analytics['successful_volume'], 2) }}</h5>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mt-2">
                            <div class="d-flex">
                                <i class="mdi mdi-circle font-size-12 text-warning mt-1 me-2"></i>
                                <div>
                                    <h5 class="font-size-14 mb-0">Pending</h5>
                                    <p class="text-muted mb-0">{{ $analytics['pending_transactions'] }} transactions</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <h5 class="font-size-14 mb-0">₹{{ number_format($analytics['pending_volume'], 2) }}</h5>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div class="d-flex">
                                <i class="mdi mdi-circle font-size-12 text-danger mt-1 me-2"></i>
                                <div>
                                    <h5 class="font-size-14 mb-0">Failed</h5>
                                    <p class="text-muted mb-0">{{ $analytics['failed_transactions'] }} transactions</p>
                                </div>
                            </div>
                            <div class="text-end">
                                <h5 class="font-size-14 mb-0">₹{{ number_format($analytics['failed_volume'], 2) }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Gateway Performance -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Gateway Performance</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-nowrap table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Gateway</th>
                                    <th>Transactions</th>
                                    <th>Volume</th>
                                    <th>Success Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($analytics['gateway_performance'] as $gateway)
                                <tr>
                                    <td>
                                        <span class="badge badge-soft-info">{{ $gateway['name'] }}</span>
                                    </td>
                                    <td>{{ number_format($gateway['transactions']) }}</td>
                                    <td>₹{{ number_format($gateway['volume'], 2) }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-2">
                                                <div class="progress progress-sm">
                                                    <div class="progress-bar bg-{{ $gateway['success_rate'] >= 80 ? 'success' : ($gateway['success_rate'] >= 60 ? 'warning' : 'danger') }}" 
                                                         style="width: {{ $gateway['success_rate'] }}%"></div>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <span class="text-muted">{{ number_format($gateway['success_rate'], 1) }}%</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hourly Distribution -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Hourly Distribution</h4>
                </div>
                <div class="card-body">
                    <div id="hourly-chart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Customers -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Top Customers by Volume</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-nowrap table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Customer</th>
                                    <th>Transactions</th>
                                    <th>Total Volume</th>
                                    <th>Success Rate</th>
                                    <th>Last Transaction</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($analytics['top_customers'] as $customer)
                                <tr>
                                    <td>
                                        <div>
                                            <h5 class="font-size-14 mb-1">{{ $customer['name'] ?: 'Anonymous' }}</h5>
                                            @if($customer['email'])
                                                <p class="text-muted font-size-12 mb-0">{{ $customer['email'] }}</p>
                                            @endif
                                        </div>
                                    </td>
                                    <td>{{ number_format($customer['transactions']) }}</td>
                                    <td>₹{{ number_format($customer['volume'], 2) }}</td>
                                    <td>
                                        <span class="badge badge-soft-{{ $customer['success_rate'] >= 80 ? 'success' : ($customer['success_rate'] >= 60 ? 'warning' : 'danger') }}">
                                            {{ number_format($customer['success_rate'], 1) }}%
                                        </span>
                                    </td>
                                    <td>{{ $customer['last_transaction'] ? \Carbon\Carbon::parse($customer['last_transaction'])->diffForHumans() : 'N/A' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- ApexCharts -->
<script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>

<script>
// Volume Trend Chart
var volumeOptions = {
    series: [{
        name: 'Volume',
        data: @json(array_values($analytics['daily_volume']))
    }, {
        name: 'Transactions',
        data: @json(array_values($analytics['daily_transactions']))
    }],
    chart: {
        height: 350,
        type: 'area',
        toolbar: {
            show: false
        }
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        curve: 'smooth'
    },
    xaxis: {
        categories: @json(array_keys($analytics['daily_volume']))
    },
    yaxis: [{
        title: {
            text: 'Volume (₹)'
        }
    }, {
        opposite: true,
        title: {
            text: 'Transactions'
        }
    }],
    colors: ['#556ee6', '#34c38f']
};

var volumeChart = new ApexCharts(document.querySelector("#volume-chart"), volumeOptions);
volumeChart.render();

// Status Distribution Chart
var statusOptions = {
    series: [@json($analytics['successful_transactions']), @json($analytics['pending_transactions']), @json($analytics['failed_transactions'])],
    chart: {
        type: 'donut',
        height: 200
    },
    labels: ['Success', 'Pending', 'Failed'],
    colors: ['#34c38f', '#f1b44c', '#f46a6a'],
    legend: {
        show: false
    }
};

var statusChart = new ApexCharts(document.querySelector("#status-chart"), statusOptions);
statusChart.render();

// Hourly Distribution Chart
var hourlyOptions = {
    series: [{
        name: 'Transactions',
        data: @json(array_values($analytics['hourly_distribution']))
    }],
    chart: {
        height: 300,
        type: 'bar',
        toolbar: {
            show: false
        }
    },
    xaxis: {
        categories: @json(array_keys($analytics['hourly_distribution']))
    },
    colors: ['#556ee6']
};

var hourlyChart = new ApexCharts(document.querySelector("#hourly-chart"), hourlyOptions);
hourlyChart.render();

// Date Range Functions
function setDateRange(range) {
    const dateFrom = document.querySelector('input[name="date_from"]');
    const dateTo = document.querySelector('input[name="date_to"]');
    const today = new Date();
    
    switch(range) {
        case 'today':
            dateFrom.value = dateTo.value = today.toISOString().split('T')[0];
            break;
        case 'yesterday':
            const yesterday = new Date(today);
            yesterday.setDate(yesterday.getDate() - 1);
            dateFrom.value = dateTo.value = yesterday.toISOString().split('T')[0];
            break;
        case 'last7days':
            const week = new Date(today);
            week.setDate(week.getDate() - 7);
            dateFrom.value = week.toISOString().split('T')[0];
            dateTo.value = today.toISOString().split('T')[0];
            break;
        case 'last30days':
            const month = new Date(today);
            month.setDate(month.getDate() - 30);
            dateFrom.value = month.toISOString().split('T')[0];
            dateTo.value = today.toISOString().split('T')[0];
            break;
        case 'thismonth':
            dateFrom.value = new Date(today.getFullYear(), today.getMonth(), 1).toISOString().split('T')[0];
            dateTo.value = today.toISOString().split('T')[0];
            break;
        case 'lastmonth':
            const lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            const lastMonthEnd = new Date(today.getFullYear(), today.getMonth(), 0);
            dateFrom.value = lastMonth.toISOString().split('T')[0];
            dateTo.value = lastMonthEnd.toISOString().split('T')[0];
            break;
    }
}
</script>
@endsection
