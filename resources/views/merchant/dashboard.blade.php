@extends('merchant/layout')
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
        <div class="col-lg-8 mb-4 order-0">
            <div class="row">
                <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                    <label for="filterdate" class="form-label">Date</label>
                    <input type="date" id="flatpickr_oneMonth_range" name="filterdate"
                        class="form-control flatpickr_oneMonth_range" value="" placeholder="Date">
                </div>
                <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                    <label for="trans_status" class="form-label">Status</label>
                    <select id="trans_status" name="trans_status" class="form-select">
                        <option value="">All</option>
                        <option value="CREATED">CREATED</option>
                        <!-- <option value="Processing">Processing</option> -->
                        <option value="Success">Success</option>
                        <option value="Failed">Failed</option>
                        <option value="Reversed">Reversed</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="row position-relative">
        <div class="col-12 position-absolute graph-loader">
            <div class="spinner-grow" role="status">
                <span class="visually-hidden">Loading...</span>
            </div><span class="h4 px-2 m-0">Loading...</span>
        </div>
        <div class="col-12 order-1">
            <div class="d-flex" id="summay-tiles">

            </div>
        </div>
        <div class="mt-4 col-12 order-2 mb-4">
            <div class="card" style="height: 550px;">
                <h5 class="card-header m-0 me-2 mb-2" id="chartTitle">Hourly Chart</h5>
                <div class="px-4">
                    <div class="row">
                        <div class="mb-3 col-sm-12">
                            <h5 id="date_wise_chart_for">Total Volume</h5>
                        </div>
                    </div>
                </div>
                <div id="totalRevenueChart" class="px-2 mt-3"></div>
            </div>
        </div>
        {{-- <div class="mt-4 col-12 col-md-6 order-2 mb-4">
            <div class="card" style="height: 465px;">
                <h5 class="card-header m-0 me-2 pb-3">Hourly Chart</h5>
                <div class="px-4">
                    <div class="row">
                        <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" id="date" name="date" class="form-control flatpickr" value=""
                                placeholder="Date">
                        </div>
                        <div class="mb-3 col-sm-6 col-md-4 col-lg-4">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="">All</option>
                                <option value="initiated">Initiated</option>
                                <option value="CREATED">CREATED</option>
                                <option value="Failed">Failed</option>
                                <option value="Success">Success</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div id="totalRevenueChart2" class="px-2"></div>
            </div>
        </div> --}}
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
        let getSummaryUrl = `{{ url('merchant/getSummary') }}`;
        let getDateWiseChartUrl = `{{ url('merchant/getDateWiseChartData') }}`;
        let trans_date = '';
        let trans_status = '';
        let chart_for = 'total_volume';
        $(document).ready(function() {
            trans_date = $("#flatpickr_oneMonth_range").val();
            getSummary(trans_date, trans_status);
        });
        $("#flatpickr_oneMonth_range").change(function() {
            trans_date = $(this).val();
            trans_status = $("#trans_status").val();
            getSummary(trans_date, trans_status);
        });
        $("#trans_status").change(function() {
            trans_date = $("#flatpickr_oneMonth_range").val();
            trans_status = $(this).val();
            getSummary(trans_date, trans_status);
        });

        function getSummary(date, status) {
            $(".graph-loader").show();
            $.get(getSummaryUrl, {
                'date': date,
                'status': status
            }, function(res, staus) {
                $("#summay-tiles").html(res);
            });
            getChartData(date, chart_for);
        }
        function call_chart(elem, chart_for) {
            $("#summay-tiles .card").removeClass('active_title');
            $(elem).closest('.card').addClass('active_title');
            chart_for = chart_for;
            getChartData(trans_date, chart_for);
        }
        function getChartData(trans_date, type) {
            $.get(getDateWiseChartUrl, {
                'date': trans_date,
                'type': type,
                'status' : trans_status
            }, function(res, staus) {
                // console.log(totalRevenueChartOptions.series);
                $(".graph-loader").hide();
                setChart('Total Volume', res);
            });
        }
        function setChart(date_wise_chart_for, res) {
            $("#date_wise_chart_for").text(date_wise_chart_for);
            totalRevenueChartOptions.series = res.series;
                totalRevenueChartOptions.xaxis.categories = res.categories;
                $("#chartTitle").text(res.chartTitle);
                totalRevenueChartOptions.xaxis.title.text = res.xaxis_title;
                if(res.yaxis_type == 1) {
                    
                    totalRevenueChartOptions.yaxis = {
                        title: {
                            text: 'Total Volume (₹)', // Corrected title for clarity
                        },
                        labels: {
                            formatter: function(value) {
                                return '₹ ' + parseInt(value).toLocaleString(); // Format with commas for better readability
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
                    if(totalRevenueChart) {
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
    </script>
@endSection
