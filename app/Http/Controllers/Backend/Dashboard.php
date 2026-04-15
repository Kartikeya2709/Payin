<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\MerchantPayin;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Helpers\EncryptionHelper;
use App\Models\Merchant;
use App\Models\MerchantLedger;

class Dashboard extends Controller
{
    public function getSummary(Request $request)
    {
        $merchant_id = EncryptionHelper::decrypt($request->get('merchant'));
        $renderHtml = '';
        $dateAt = Carbon::now();
        $dateFrom = '';
        $dateTo = '';
        if ($request->get('status')) {
            $status = $request->get('status');
        }
        if ($request->get('date')) {
            $filter_date = str_replace(" ", "", trim($request->get('date')));
            $trans_date_data = explode("to", $filter_date);
            $dateFrom = $trans_date_data[0];
            $dateTo = @$trans_date_data[1];
            if (!$dateTo) {
                $dateAt = $request->get('date');
            }
        }
        if ($dateTo) {
            $totalTransactions = MerchantPayin::whereDate('created_at', '>=', $dateFrom)->whereDate('created_at', '<=', $dateTo)->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))->count();
            $sumTransactions = MerchantPayin::whereDate('created_at', '>=', $dateFrom)->whereDate('created_at', '<=', $dateTo)->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))->sum('amount');
        } else {
            $totalTransactions = MerchantPayin::whereDate('created_at', $dateAt)->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))->count();
            $sumTransactions = MerchantPayin::whereDate('created_at', $dateAt)->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))->sum('amount');
        }

        $renderHtml .= '<div class="d-inline-block p-0 pr-2 " style="width: 300px;min-width: 300px;margin-right: 7px;">
                <div class="card active_title" style="min-height: 166px;">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <img src="' . asset('assets/img/icons/unicons/chart-success.png') . '" alt="Credit Card" class="rounded" />                            
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Total Volume</span>
                        <h3 class="card-title mb-2">&#8377; ' . $sumTransactions . '</h3>
                        <div class="graph_btn" role="button">
                            <button class="btn btn-link  px-2 py-1" onclick="call_chart(this, \'total_volume\')"> <i class="menu-icon tf-icons bx bx-line-chart"></i> View Graph</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-inline-block p-0 pr-2 " style="width: 300px;min-width: 300px;margin-right: 7px;">
                <div class="card" style="min-height: 166px;">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-start justify-content-between">
                            <div class="avatar flex-shrink-0">
                                <img src="' . asset('assets/img/icons/unicons/chart-success.png') . '" alt="chart success" class="rounded" />
                            </div>
                        </div>
                        <span class="fw-semibold d-block mb-1">Total Transaction</span>
                        <h3 class="card-title text-nowrap mb-1">' . $totalTransactions . '</h3>
                        <div class="graph_btn" role="button">
                            <button class="btn btn-link  px-2 py-1" onclick="call_chart(this, \'total_transaction\')"> <i class="menu-icon tf-icons bx bx-line-chart"></i> View Graph</button>
                        </div>
                    </div>
                </div>
            </div>';
        if ($request->status) {
            // if ($request->status == "Success") {
            $status = strtolower($request->status);
            if ($dateTo) {
                $totalStatusTransactions = MerchantPayin::whereDate('created_at', '>=', $dateFrom)->whereDate('created_at', '<=', $dateTo)->where('status', $status)->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))->count();
                $sumStatusTransactions = MerchantPayin::whereDate('created_at', '>=', $dateFrom)->whereDate('created_at', '<=', $dateTo)->where('status', $status)->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))->sum('amount');
            } else {
                $totalStatusTransactions = MerchantPayin::whereDate('created_at', $dateAt)->where('status', $status)->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))->count();
                $sumStatusTransactions = MerchantPayin::whereDate('created_at', $dateAt)->where('status', $status)->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))->sum('amount');
            }
            $renderHtml .= '<div class="d-inline-block p-0 pr-2 " style="width: 300px;min-width: 300px;margin-right: 7px;">
                        <div class="card" style="min-height: 166px;">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="' . asset('assets/img/icons/unicons/paypal.png') . '" alt="Credit Card"
                                            class="rounded" />
                                    </div>
                                </div>
                                <span class="d-block mb-1">' . $request->status . ' Volume</span>
                                <h3 class="card-title text-nowrap mb-2">&#8377; ' . $sumStatusTransactions . '</h3>
                                <div class="graph_btn" role="button">
                                    <button class="btn btn-link  px-2 py-1" onclick="call_chart(this, \'' . $status . '_total_volume\')"> <i class="menu-icon tf-icons bx bx-line-chart"></i> View Graph</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-inline-block p-0 pr-2 " style="width: 300px;min-width: 300px;margin-right: 7px;">
                        <div class="card" style="min-height: 166px;">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="' . asset('assets/img/icons/unicons/cc-primary.png') . '" alt="Credit Card"
                                            class="rounded" />
                                    </div>
                                </div>
                                <span class="fw-semibold d-block mb-1">Total ' . $request->status . ' Transactions</span>
                                <h3 class="card-title mb-2">' . $totalStatusTransactions . '</h3>
                                <div class="graph_btn" role="button">
                                    <button class="btn btn-link  px-2 py-1" onclick="call_chart(this, \'' . $status . '_total_transaction\')"> <i class="menu-icon tf-icons bx bx-line-chart"></i> View Graph</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-inline-block " style="width: 300px;min-width: 300px;margin-right: 7px;">
                        <div class="card" style="min-height: 166px;">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between">
                                    <div class="avatar flex-shrink-0">
                                        <img src="' . asset('assets/img/icons/unicons/cc-primary.png') . '" alt="Credit Card"
                                            class="rounded" />
                                    </div>
                                </div>
                                <span class="fw-semibold d-block mb-1">' . $request->status . ' Ratio</span>
                                <h3 class="card-title mb-2">' . ($totalTransactions ? number_format(($totalStatusTransactions / $totalTransactions * 100), 2) : 0) . ' %</h3>
                            </div>
                        </div>
                    </div>';
        }
        return $renderHtml;
    }
    public function getDateWiseChartData(Request $request)
    {
        $merchant_id = EncryptionHelper::decrypt($request->get('merchant'));
        $dateAt = Carbon::now();
        $dateFrom = '';
        $dateTo = '';
        $chartTitle = 'Hourly Chart';
        $yaxis_type = '1';
        $xaxis_title = "Date (" . $dateAt->format('Y-m-d') . ")";
        $categories = [];
        $seriesData = [];
        $status = '';

        if ($request->get('date')) {
            $filter_date = str_replace(" ", "", trim($request->get('date')));
            $trans_date_data = explode("to", $filter_date);
            $dateFrom = $trans_date_data[0];
            $dateTo = @$trans_date_data[1];
            $chartTitle = 'Date Wise Chart';
            $xaxis_title = "Year (" . Carbon::parse($dateFrom)->year . ")";
            if ($dateTo && Carbon::parse($dateFrom)->year !== Carbon::parse($dateTo)->year) {
                $xaxis_title = "Year (" . Carbon::parse($dateFrom)->year . " - " . Carbon::parse($dateTo)->year . ")";
            }
            if (!$dateTo) {
                $chartTitle = 'Hourly Chart';
                $dateAt = $request->get('date');
                $xaxis_title = "Date (" . Carbon::parse($dateAt)->format('Y-m-d') . ")";
            }
        }

        if (!$dateTo) {
            for ($i = 0; $i < 24; $i++) {
                // Format the hour as two digits (01, 02, ..., 24)
                $formattedHour = str_pad($i, 2, '0', STR_PAD_LEFT) . ':00'; // Use $i directly for 0-based hours
                $categories[] = $formattedHour;
            }
        } else {
            $categories = $this->create_date_string($dateFrom, $dateTo, 'M-d');
        }
        if (
            $request->get('type') == "total_volume"
            || $request->get('type') == "success_total_volume"
            || $request->get('type') == "pending_total_volume"
            || $request->get('type') == "failed_total_volume"
            || $request->get('type') == "reversed_total_volume"
            || $request->get('type') == "processing_total_volume"
        ) {
            $status = str_replace("totalvolume", "", str_replace("_", "", $request->get('type')));
            if ($dateTo) {
                $payouts = MerchantPayin::whereDate('created_at', '>=', $dateFrom)->whereDate('created_at', '<=', $dateTo)->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))->selectRaw('DATE_FORMAT(created_at,  "%b-%d") as date, SUM(amount) as total')
                    ->groupBy('date');
                if ($status) {
                    $payouts = $payouts->where('status', $status);
                }

                $payouts = $payouts->pluck('total', 'date');
                // Prepare the data for the chart
                foreach ($categories as $categorie) {
                    $seriesData[] = $payouts->get($categorie, 0);
                }
            } else {
                $payouts = MerchantPayin::whereDate('created_at', $dateAt)
                    ->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))
                    ->selectRaw('HOUR(created_at) as hour, SUM(amount) as total')
                    ->groupBy('hour');
                if ($status) {
                    $payouts = $payouts->where('status', $status);
                }

                $payouts = $payouts->pluck('total', 'hour');
                // Prepare the data for the chart
                // Loop through all 24 hours to ensure we have data for each hour
                for ($i = 0; $i < 24; $i++) {
                    // Use 0 if no data exists for the hour, otherwise use the total
                    $seriesData[] = $payouts->get($i, 0);
                }
            }
        } elseif (
            $request->get('type') == "total_transaction"
            || $request->get('type') == "success_total_transaction"
            || $request->get('type') == "pending_total_transaction"
            || $request->get('type') == "failed_total_transaction"
            || $request->get('type') == "reversed_total_transaction"
            || $request->get('type') == "processing_total_transaction"

        ) {
            $status = str_replace("totaltransaction", "", str_replace("_", "", $request->get('type')));
            $yaxis_type = '2';
            if ($dateTo) {
                $payouts = MerchantPayouts::whereDate('created_at', '>=', $dateFrom)->whereDate('created_at', '<=', $dateTo)->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))->selectRaw('DATE_FORMAT(created_at,  "%b-%d") as date, count(*) as total')
                    ->groupBy('date');
                if ($status) {
                    $payouts = $payouts->where('status', $status);
                }
                $payouts = $payouts->pluck('total', 'date');
                // Prepare the data for the chart
                foreach ($categories as $categorie) {
                    $seriesData[] = $payouts->get($categorie, 0);
                }
            } else {
                $payouts = MerchantPayouts::whereDate('created_at', $dateAt)
                    ->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))
                    ->selectRaw('HOUR(created_at) as hour, count(*) as total')
                    ->groupBy('hour');
                if ($status) {
                    $payouts = $payouts->where('status', $status);
                }

                $payouts = $payouts->pluck('total', 'hour');
                // Prepare the data for the chart
                // Loop through all 24 hours to ensure we have data for each hour
                for ($i = 0; $i < 24; $i++) {
                    // Use 0 if no data exists for the hour, otherwise use the total
                    $seriesData[] = $payouts->get($i, 0);
                }
            }
        }
        $chartData = [
            'categories' => $categories,
            'series' => [
                [
                    'name' => 'Volume',
                    'data' => $seriesData,
                ]
            ],
            'yaxis_type' =>  $yaxis_type,
            'xaxis_title' => $xaxis_title,
            'chartTitle' => $chartTitle
        ];
        return $chartData;
    }
    public function create_date_string($from_date, $to_date, $date_format)
    {
        // Validate and sanitize input dates
        $from_date = Carbon::createFromFormat('Y-m-d', $from_date);
        $to_date = Carbon::createFromFormat('Y-m-d', $to_date);

        if (!$from_date || !$to_date) {
            return "Invalid date format. Please use '$date_format'";
        }

        // Create an array to store the dates
        $dates = [];

        // Iterate through the date range
        $current_date = $from_date->copy();
        while ($current_date <= $to_date) {
            $dates[] = $current_date->format($date_format);
            $current_date->addDay();
        }

        // Return the comma-separated string
        return $dates;
    }
    public function getWalletLeder(Request $request) {
        $merchant_id = EncryptionHelper::decrypt($request->get('merchant'));
        $dateAt = Carbon::now();
        $filter_date = $dateAt->format('Y-m-d');
        $xaxis_title = "Time : (" . $dateAt->format('Y-m-d') . ")";
        $categories = [];
        $seriesData = [];
        $balance = [];

        if ($request->get('date')) {
            $filter_date = $request->get('date');
        }
        $payouts = MerchantLedger::whereDate('created_at', $filter_date)
                ->when($merchant_id, fn($query) => $query->where('merchant_id', $merchant_id))->limit(15)->get();
        $i = 0;
        foreach ($payouts as $index => $payout) {
            $seriesData[] = ($payout->ref_type == "RETURN_ON_PAYOUT_FAILED" || $payout->ref_type == "TOPUP") ? $payout->total_amount : -$payout->total_amount;
            $balance[] = $payout->running_balance;
            $categories[] = ++$i;
        }
        $chartData = [
            'categories' => $categories,
            'series' => [
                [
                    'name' => 'Transcation Amount',
                    'data' => $seriesData,
                ],
                [
                    'name' => 'Balance',
                    'data' => $balance
                ]
            ],
            'yaxis_title' =>  "Total Volume (₹)",
            'xaxis_title' => $xaxis_title,
            'wallet_balace' => Merchant::find($merchant_id)->balance,
        ];
        return $chartData;
    }
}
