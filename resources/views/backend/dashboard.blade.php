@extends('backend.layout.app')
@section('style_content')
    <style>
        #summay-tiles {
            user-select: none;
            cursor: grab;
            /* Disable text selection */
            -webkit-user-select: none;
            /* Safari */
            -ms-user-select: none;
            /* Internet Explorer/Edge */
        }

        #summay-tiles .ps__rail-x,
        #summay-tiles .ps__rail-y {
            opacity: 0 !important;
            /* Make the scrollbar invisible */
            display: none !important;
            pointer-events: none;
            /* Prevent interactions with the scrollbar */
        }

        #summay-tiles.active {
            cursor: grab;
        }

        .graph_btn {
            position: absolute;
            top: 28px;
            right: 25px;
            cursor: pointer;
        }

        .active_title {
            background-color: #E6DDFE;
            box-shadow: 0 0px 24px -7px #E6DDFE;
            border-radius: 8px;
        }

        .graph-loader {
            z-index: 9999;
            height: 100%;
            background-color: hsl(0deg 0% 99.19% / 75%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
@endSection
@section('body_content')
    <div class="row">
        <div class="col-lg-8 order-0">
            <div class="row">
                <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                    <label for="merchant" class="form-label">Merchant</label>
                    <select id="merchant" name="merchant" class="form-select">
                        <option value="">Select Merchant</option>
                        @php
                            $merchants = \App\Models\Merchant::get();
                        @endphp
                        @foreach ($merchants as $merchant)
                            <option value="{{ EncryptionHelper::encrypt($merchant->id) }}"
                                {{ EncryptionHelper::encrypt($merchant->id) == request()->get('merchant') ? 'selected' : '' }}>
                                {{ ucwords($merchant->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                    <label for="filterdate" class="form-label">Date</label>
                    <input type="date" id="flatpickr_oneMonth_range" name="filterdate"
                        class="form-control flatpickr_oneMonth_range" value="" placeholder="Date">
                </div>
                <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                    <label for="trans_status" class="form-label">Status</label>
                    <select id="trans_status" name="trans_status" class="form-select">
                        <option value="">All</option>
                        <!-- <option value="Pending">Pending</option> -->
                        <option value="CREATED">CREATED</option>
                        <option value="Success">SUCCESS</option>
                        <option value="Failed">FAILED</option>
                        <option value="Reversed">REVERSED</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="row position-relative">
        <div class="col-12 position-absolute graph-loader" id="loader1">
            <div class="spinner-grow" role="status">
                <span class="visually-hidden">Loading...</span>
            </div><span class="h4 px-2 m-0">Loading...</span>
        </div>
        <div class="col-12 order-1">
            <div class="d-flex" id="summay-tiles">
                <div class="d-inline-block p-0 pr-2 " style="width: 300px;min-width: 300px;margin-right: 7px;">
                    <div class="card active_title" style="min-height: 166px;">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <img src="{{asset('assets/img/icons/unicons/chart-success.png')}}" alt="Credit Card" class="rounded" />                            
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Total Volume</span>
                            <h3 class="card-title mb-2">&#8377; --</h3>
                        </div>
                    </div>
                </div>
                <div class="d-inline-block p-0 pr-2 " style="width: 300px;min-width: 300px;margin-right: 7px;">
                    <div class="card" style="min-height: 166px;">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <img src="{{asset('assets/img/icons/unicons/chart-success.png')}}" alt="chart success" class="rounded" />
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1">Total Transaction</span>
                            <h3 class="card-title text-nowrap mb-1">--</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-4 col-12 order-2">
            <div class="card" style="height: 472px;">
                <h5 class="card-header py-3" id="chartTitle"
                    style="font-size: x-large;font-weight: bold;text-align: center;">Hourly Chart</h5>
                <div class="px-4">
                    <div class="row">
                        <div class="col-sm-12">
                            <h5 class="m-0" id="date_wise_chart_for">Total Volume</h5>
                        </div>
                    </div>
                </div>
                <div id="totalRevenueChart" class="px-2"></div>
            </div>
        </div>
    </div>
    <div class="row position-relative mt-3">
        <div class="col-12 order-1">
            <div class="d-flex" id="summay-tiles2">
                <div class="d-inline-block p-0 pr-2 " style="width: 300px;min-width: 300px;margin-right: 7px;">
                    <div class="card" style="min-height: 166px;">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <img src="{{ asset('assets/img/icons/unicons/chart-success.png') }}" alt="Credit Card"
                                        class="rounded" />
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1"><span>Approved</span> / <span>Pending</span></span>
                            <h3 class="card-title mb-2">
                                {{ \App\Models\Merchant::where('status', 1)->whereNotNull('approved_at')->count() }} /
                                {{ \App\Models\Merchant::where('status', 0)->whereNull('approved_at')->count() }}</h3>
                        </div>
                        <div class="graph_btn">
                            Total Merchants
                        </div>
                    </div>
                </div>
                <div class="d-inline-block p-0 pr-2 " style="width: 300px;min-width: 300px;margin-right: 7px;">
                    <div class="card" style="min-height: 166px;">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <img src="{{ asset('assets/img/icons/unicons/chart-success.png') }}" alt="Credit Card"
                                        class="rounded" />
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1"><span>Total Balance</span></span>
                            <h3 class="card-title mb-2">&#8377; {{ \App\Models\Merchant::sum('balance') }}</h3>
                        </div>
                        <div class="graph_btn">
                            Merchant Wallet
                        </div>
                    </div>
                </div>
                <div class="d-inline-block p-0 pr-2 " style="width: 300px;min-width: 300px;margin-right: 7px;">
                    <div class="card" style="min-height: 166px;">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between">
                                <div class="avatar flex-shrink-0">
                                    <img src="{{ asset('assets/img/icons/unicons/chart-success.png') }}" alt="Credit Card"
                                        class="rounded" />
                                </div>
                            </div>
                            <span class="fw-semibold d-block mb-1"><span>Active</span> / <span>In-Active</span></span>
                            <h3 class="card-title mb-2">{{ \App\Models\Referral::where('status', 1)->count() }} /
                                {{ \App\Models\Referral::where('status', 0)->count() }}</h3>
                        </div>
                        <div class="graph_btn">
                            Total Referral
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8 mt-3 order-0">
        <div class="row">
            <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                <label for="merchant_w" class="form-label">Merchant</label>
                <select id="merchant_w" name="merchant" class="form-select">
                    <option value="">Select Merchant</option>
                    @php
                        $merchants = \App\Models\Merchant::get();
                    @endphp
                    @foreach ($merchants as $merchant)
                        <option value="{{ EncryptionHelper::encrypt($merchant->id) }}"
                            {{ EncryptionHelper::encrypt($merchant->id) == request()->get('merchant_w') ? 'selected' : '' }}>
                            {{ ucwords($merchant->name) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                <label for="flatpickr_wl" class="form-label">Date</label>
                <input type="date" id="flatpickr_wl" name="filterdate"
                    class="form-control flatpickr" value="" placeholder="Date">
            </div>
            <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                <label for="filterdate" class="form-label text-primary"><i class="menu-icon tf-icons bx bx-wallet"></i> Merchant Wallet Balance</label>
                <div  id="merchant_wallet" class="text-primary" style="font-size: 24px;font-weight: 900;font-family: monospace;">0.0</div>
            </div>
        </div>
    </div>
    <div class="row position-relative">
        <div class="col-12 position-absolute graph-loader" style="display: none" id="loader2">
            <div class="spinner-grow" role="status">
                <span class="visually-hidden">Loading...</span>
            </div><span class="h4 px-2 m-0">Loading...</span>
        </div>
        <div class="mt-4 col-12 order-2">
            <div class="card" style="height: 472px;">
                <div class="card-header py-3 text-center" id="chartTitle2"><div style="font-size: x-large;font-weight: bold;text-align: center;">Wallet Ledger</div><small>Lastest 15 entries</small></div>
                <div class="px-4">
                    <div class="row">
                        <div class="col-sm-12">
                            <h5 class="m-0" id="">Total Volume</h5>
                        </div>
                    </div>
                </div>
                <div id="welletChart" class="px-2"></div>
            </div>
        </div>
    </div>
@endSection
@section('script_content')
    <script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script>
        /**
         * Merchant Dashboard Analytics
         */


        let cardColor, headingColor, axisColor, shadeColor, borderColor;
        let totalRevenueChart = '';
        cardColor = config.colors.white;
        headingColor = config.colors.headingColor;
        axisColor = config.colors.axisColor;
        borderColor = config.colors.borderColor;
        // Total Revenue Report Chart - Bar Chart
        // --------------------------------------------------------------------
        const totalRevenueChartEl = document.querySelector('#totalRevenueChart');
        var totalRevenueChartOptions = {
            series: [{
                name: 'Volume',
                data: []
            }],
            chart: {
                height: 380,
                stacked: true,
                type: 'bar',
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '18px',
                    borderRadius: 2,
                    startingShape: 'rounded'
                }
            },
            colors: [config.colors.primary, config.colors.info],
            dataLabels: {
                enabled: false
            },
            legend: {
                show: true,
                horizontalAlign: 'left',
                position: 'top',
                markers: {
                    height: 8,
                    width: 8,
                    radius: 12,
                    offsetX: -3
                },
                labels: {
                    colors: axisColor
                },
                itemMargin: {
                    horizontal: 10
                }
            },
            grid: {
                borderColor: borderColor,
                padding: {
                    top: 0,
                    bottom: 0,
                    left: 20,
                    right: 20
                }
            },
            xaxis: {
                title: {
                    text: 'Date',
                },
                categories: [],
                labels: {
                    style: {
                        fontSize: '13px',
                        colors: axisColor
                    }
                },
                axisTicks: {
                    show: false
                },
                axisBorder: {
                    show: false
                }
            },
            yaxis: {
                title: {
                    text: '₹ ' + 'Total Volume',
                },
                labels: {
                    formatter: function(value) {
                        return '₹ ' + parseInt(value);
                    },
                    style: {
                        fontSize: '13px',
                        colors: axisColor
                    }
                },
                min: 0,
            },
            responsive: [{
                    breakpoint: 1700,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '32%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 1580,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '35%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 1440,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '42%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 1300,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '48%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 1200,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '40%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 1040,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 11,
                                columnWidth: '48%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 991,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '30%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 840,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '35%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 768,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '28%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 640,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '32%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 576,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '37%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 480,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '45%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 420,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '52%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 380,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '60%'
                            }
                        }
                    }
                }
            ],
            states: {
                hover: {
                    filter: {
                        type: 'none'
                    }
                },
                active: {
                    filter: {
                        type: 'none'
                    }
                }
            }
        };
        let getSummaryUrl = `{{ url('backend/getSummary') }}`;
        let getDateWiseChartUrl = `{{ url('backend/getDateWiseChartData') }}`;
        let getWalletLeder = `{{ url('backend/getWalletLeder') }}`;
        let merchant = '';
        let trans_date = '';
        let trans_status = '';
        let chart_for = 'total_volume';
        $(document).ready(function() {
            trans_date = $("#flatpickr_oneMonth_range").val();
            getSummary();
        });
        $("#merchant").change(function() {
            merchant = $(this).val();
            getSummary();
        });
        $("#flatpickr_oneMonth_range").change(function() {
            trans_date = $(this).val();
            getSummary();
        });
        $("#trans_status").change(function() {
            trans_status = $(this).val();
            getSummary();
        });

        function getSummary() {
            $("#loader1").show();
            $.get(getSummaryUrl, {
                'date': trans_date,
                'status': trans_status,
                'merchant': merchant
            }, function(res, staus) {
                $("#summay-tiles").html(res);
            });
            getChartData(chart_for);
        }

        function call_chart(elem, chart_for) {
            $("#summay-tiles .card").removeClass('active_title');
            $(elem).closest('.card').addClass('active_title');
            chart_for = chart_for;
            getChartData(chart_for);
        }

        function getChartData(type) {
            $.get(getDateWiseChartUrl, {
                'merchant': merchant,
                'date': trans_date,
                'type': type,
                'status': trans_status
            }, function(res, staus) {
                // console.log(totalRevenueChartOptions.series);
                $("#loader1").hide();
                setChart('Total Volume', res);
            });
        }

        function setChart(date_wise_chart_for, res) {
            $("#date_wise_chart_for").text(date_wise_chart_for);
            totalRevenueChartOptions.series = res.series;
            totalRevenueChartOptions.xaxis.categories = res.categories;
            $("#chartTitle").text(res.chartTitle);
            totalRevenueChartOptions.xaxis.title.text = res.xaxis_title;
            if (res.yaxis_type == 1) {

                totalRevenueChartOptions.yaxis = {
                    title: {
                        text: 'Total Volume (₹)', // Corrected title for clarity
                    },
                    labels: {
                        formatter: function(value) {
                            return '₹ ' + parseInt(value)
                                .toLocaleString(); // Format with commas for better readability
                        },
                        style: {
                            fontSize: '13px',
                            colors: axisColor
                        }
                    },
                    min: 0,
                };
            } else {
                totalRevenueChartOptions.yaxis = {
                    title: {
                        text: 'Total Volume', // Corrected title for clarity
                    },
                    labels: {
                        formatter: function(value) {
                            return parseInt(value).toLocaleString(); // Format with commas for better readability
                        },
                        style: {
                            fontSize: '13px',
                            colors: axisColor
                        }
                    },
                    min: 0,
                };
            }
            if (typeof totalRevenueChartEl !== undefined && totalRevenueChartEl !== null) {
                if (totalRevenueChart) {
                    totalRevenueChart.destroy();
                }
                totalRevenueChart = new ApexCharts(totalRevenueChartEl, totalRevenueChartOptions);
            }
            totalRevenueChart.render();
        }
        new PerfectScrollbar('#summay-tiles', {
            // wheelPropagation: true,
            swipeEasing: true,
            useBothWheelAxes: true,
            suppressScrollY: false,
            minScrollbarLength: 0,
            wheelSpeed: 2,
            wheelPropagation: true,
            minScrollbarLength: 20
        });
        const scrollContainer = document.getElementById('summay-tiles');

        let isDragging_tiles = false;
        let startX, scrollLeft;

        scrollContainer.addEventListener('mousedown', (e) => {
            isDragging_tiles = true;
            scrollContainer.classList.add('active');
            startX = e.pageX - scrollContainer.offsetLeft;
            scrollLeft = scrollContainer.scrollLeft;
        });

        scrollContainer.addEventListener('mouseleave', () => {
            isDragging_tiles = false;
            scrollContainer.classList.remove('active');
        });

        scrollContainer.addEventListener('mouseup', () => {
            isDragging_tiles = false;
            scrollContainer.classList.remove('active');
        });
        scrollContainer.addEventListener('mousemove', (e) => {
            if (!isDragging_tiles) {
                e.preventDefault();
                return false;
            }
            const x = e.pageX - scrollContainer.offsetLeft;
            const walk = (x - startX) * 2; // Adjust the multiplier for sensitivity
            scrollContainer.scrollLeft = scrollLeft - walk;
        });

        let merchant_w = '';
        let trans_date_w = '';
        let walletLederChart = '';
        const walletLederChartEl = document.querySelector('#welletChart');

        // $(document).ready(function() {
        //     trans_date_w = $("#flatpickr_oneMonth_range2").val();
        //     getWalletLedger();
        // });
        $("#merchant_w").change(function() {
            merchant_w = $(this).val();
            getWalletLedger();
        });
        $("#flatpickr_wl").change(function() {
            trans_date_w = $(this).val();
            getWalletLedger();
        });


       
        var walletLederChartElOptions = {
            series: [{
                name: 'Transcation Amount',
                data: []
            }],
            chart: {
                height: 380,
                type: 'line',
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '18px',
                    borderRadius: 2,
                    startingShape: 'rounded'
                }
            },
            colors: [config.colors.primary, config.colors.info],
            dataLabels: {
                enabled: false
            },
            legend: {
                show: true,
                horizontalAlign: 'left',
                position: 'top',
                markers: {
                    height: 8,
                    width: 8,
                    radius: 12,
                    offsetX: -3
                },
                labels: {
                    colors: axisColor
                },
                itemMargin: {
                    horizontal: 10
                }
            },
            grid: {
                borderColor: borderColor,
                padding: {
                    top: 0,
                    bottom: 0,
                    left: 20,
                    right: 20
                }
            },
            xaxis: {
                title: {
                    text: 'Date',
                },
                categories: [],
                labels: {
                    style: {
                        fontSize: '13px',
                        colors: axisColor
                    }
                },
                axisTicks: {
                    show: false
                },
                axisBorder: {
                    show: false
                }
            },
            yaxis: {
                title: {
                    text: '₹ ' + 'Total Volume',
                },
                labels: {
                    style: {
                        fontSize: '13px',
                        colors: axisColor
                    }
                },
                // min: 0,
            },
            responsive: [{
                    breakpoint: 1700,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '32%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 1580,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '35%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 1440,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '42%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 1300,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '48%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 1200,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '40%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 1040,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 11,
                                columnWidth: '48%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 991,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '30%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 840,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '35%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 768,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '28%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 640,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '32%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 576,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '37%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 480,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '45%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 420,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '52%'
                            }
                        }
                    }
                },
                {
                    breakpoint: 380,
                    options: {
                        plotOptions: {
                            bar: {
                                borderRadius: 10,
                                columnWidth: '60%'
                            }
                        }
                    }
                }
            ],
            states: {
                hover: {
                    filter: {
                        type: 'none'
                    }
                },
                active: {
                    filter: {
                        type: 'none'
                    }
                }
            }
        };
        function getWalletLedger() {
            if(merchant_w) {
                $("#loader2").show();
                $.get(getWalletLeder, {
                    'merchant': merchant_w,
                    'date': trans_date_w
                }, function(res, staus) {
                    $("#loader2").hide();
                    setWalletLedgerChart(res);
                });
            }
        }
        function setWalletLedgerChart(res) {
            $("#merchant_wallet").text(0.0);
            // $("#welletChart").text(date_wise_chart_for);
            walletLederChartElOptions.series = res.series;
            walletLederChartElOptions.xaxis.categories = res.categories;
            walletLederChartElOptions.xaxis.title.text = res.xaxis_title;
            walletLederChartElOptions.yaxis = {
                title: {
                    text: 'Total Volume (₹)', // Corrected title for clarity
                },
                labels: {
                    style: {
                        fontSize: '13px',
                        colors: axisColor
                    }
                },
            };
            $("#merchant_wallet").text(res.wallet_balace);
            if (typeof walletLederChartEl !== undefined && walletLederChartEl !== null) {
                if (walletLederChart) {
                    walletLederChart.destroy();
                }
                walletLederChart = new ApexCharts(walletLederChartEl, walletLederChartElOptions);
            }
            walletLederChart.render();
        }

        new PerfectScrollbar('#summay-tiles2', {
            // wheelPropagation: true,
            swipeEasing: true,
            useBothWheelAxes: true,
            suppressScrollY: false,
            minScrollbarLength: 0,
            wheelSpeed: 2,
            wheelPropagation: true,
            minScrollbarLength: 20
        });
        const scrollContainer2 = document.getElementById('summay-tiles2');

        let isDragging_tiles2 = false;
        let startX2, scrollLeft2;

        scrollContainer2.addEventListener('mousedown', (e) => {
            isDragging_tiles2 = true;
            scrollContainer2.classList.add('active');
            startX2 = e.pageX - scrollContainer2.offsetLeft;
            scrollLeft2 = scrollContainer2.scrollLeft2;
        });

        scrollContainer2.addEventListener('mouseleave', () => {
            isDragging_tiles2 = false;
            scrollContainer2.classList.remove('active');
        });

        scrollContainer2.addEventListener('mouseup', () => {
            isDragging_tiles2 = false;
            scrollContainer2.classList.remove('active');
        });
        scrollContainer2.addEventListener('mousemove', (e) => {
            if (!isDragging_tiles2) {
                e.preventDefault();
                return false;
            }
            const x = e.pageX - scrollContainer2.offsetLeft;
            const walk = (x - startX2) * 2; // Adjust the multiplier for sensitivity
            scrollContainer2.scrollLeft2 = scrollLeft2 - walk;
        });
    </script>
@endSection
