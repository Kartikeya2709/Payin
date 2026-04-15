<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\MerchantLedger;
use App\Models\MerchantPayouts;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as MaatExcel;
use App\Helpers\EncryptionHelper;
use App\Models\PayoutPartners;
use App\Models\Referral;

class MerchantReport extends Controller
{
    public function walletLedger(Request $request)
    {
        $merchant = Auth::guard('merchant')->user();
        $search_key = $request->search_key;
        $min = $request->amount_from;
        $max = $request->amount_to;
        $from = $request->date_from;
        $to = $request->date_to;
        // Fetch data with conditions
        $data = MerchantLedger::select(
            'credit',
            'debit',
            'amount',
            'gst',
            'purpose',
            'total_amount',
            'running_balance',
            'created_at'
        )->where('merchant_id', $merchant->id)
            ->when($search_key, function ($query, $search_key) {
                return $query->where(function ($query) use ($search_key) {
                    $query->orWhere('amount', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('credit', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('debit', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('total_amount', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('running_balance', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('created_at', 'LIKE', '%' . $search_key . '%')
                        ->orWhere('purpose', 'LIKE', '%' . $search_key . '%');
                });
            })
            ->when($min, fn($query) => $query->where('amount', '>=', $min))
            ->when($max, fn($query) => $query->where('amount', '<=', $max))
            ->when($from, fn($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to, fn($query) => $query->whereDate('created_at', '<=', $to))
            ->get();
        // Add serial numbers to each row
        $data = $data->map(function ($item, $key) {
            return [
                'S.No' => $key + 1,
                'Withdrawal' => $item->credit,
                'Deposit' => $item->debit,
                'Amount' => $item->amount,
                'GST' => $item->gst,
                'Purpose' => $item->purpose,
                'Total Amount' => $item->total_amount,
                'Running Balance' => $item->running_balance,
                'Created At' => $item->created_at->format('Y-m-d H:i:s')
            ];
        });

        $fileName = 'wallet_ledger_report_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $callback = function () use ($data) {
            $fileHandle = fopen('php://output', 'w');

            // CSV Header row
            fputcsv($fileHandle, ['S.No', 'Withdrawal', 'Deposit', 'Amount', 'GST', 'Purpose', 'Total Amount', 'Running Balance', 'Created At']);

            // Write each data row to the CSV
            foreach ($data as $row) {
                fputcsv($fileHandle, $row);
            }

            fclose($fileHandle);
        };

        return response()->stream($callback, 200, $headers);
    }
    public function payouts(Request $request)
    {
        // Retrieve data from WalletLedger model
        $merchant = Auth::guard('merchant')->user();
        $search_key = $request->search_key;
        $merchant_where = EncryptionHelper::decrypt($request->get('merchant'));
        $mode = $request->mode;
        $status = $request->status;
        $beneficiary = $request->beneficiary;
        $beneficiary_phone = $request->beneficiary_phone;
        $min = $request->amount_from;
        $max = $request->amount_to;
        $from = $request->date_from;
        $to = $request->date_to;
        $data = MerchantPayouts::with('merchant')->where('merchant_id', $merchant->id)->when($search_key, function ($query, $search_key) {
            return $query->where(function ($query) use ($search_key) {
                return  $query->orWhere('merchant_reference_id', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('merchant_transaction_id', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('amount', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('bene_name', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('account_number', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('mode', 'LIKE', '%' . $search_key . '%')
                    ->orWhere('bene_phone_number', 'LIKE', '%' . $search_key . '%');
            });
        })->when($mode, fn($query) => $query->where('mode', '>=', $mode))
            ->when($status, fn($query) => $query->where('status', '>=', $status))
            ->when($beneficiary, fn($query) => $query->where('bene_name', '>=', $beneficiary))
            ->when($beneficiary_phone, fn($query) => $query->where('bene_phone_number', '>=', $beneficiary_phone))
            ->when($min, fn($query) => $query->where('amount', '>=', $min))
            ->when($max, fn($query) => $query->where('amount', '<=', $max))
            ->when($from, fn($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to, fn($query) => $query->whereDate('created_at', '<=', $to))->orderBy('id', 'DESC')
            ->get();

        // Define the file name
        $fileName = 'payouts_report_' . now()->format('Ymd_His') . '.xlsx';

        $headers =
            $data = $data->map(function ($item, $key) {

                return [
                    'S.No' => $key + 1,
                    'merchant_reference_id' => $item->merchant_reference_id,
                    'utr' => $item->utr,
                    'mode' => $item->mode,
                    'amount' => $item->amount,
                    'charge' => $item->total_commission,
                    'status' => $item->status,
                    'vpa' => $item->vpa,
                    'account_number' => $item->account_number,
                    'bank_name' => $item->bank_name,
                    'ifsc' => $item->ifsc,
                    'bene_name' => $item->bene_name,
                    'bene_phone_number' => $item->bene_phone_number,
                    'created_at' => $item->created_at->format('Y-m-d H:i:s')
                ];
            });

        $fileName = 'payouts_report_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $callback = function () use ($data) {
            $fileHandle = fopen('php://output', 'w');
            $headers = [
                'S.No',
                'Reference Id',
                'UTR',
                'Mode',
                'amount',
                'charge',
                'status',
                'VPA',
                'Account NUmber',
                'Bank Name',
                'IFSC',
                'Bene Name',
                'Bene Phone number',
                'Created At'
            ];

            fputcsv(
                $fileHandle,
                $headers
            );

            // Write each data row to the CSV
            foreach ($data as $row) {
                fputcsv($fileHandle, $row);
            }

            fclose($fileHandle);
        };
        return response()->stream($callback, 200, $headers);
    }
    public function payouts_a(Request $request)
    {
        $merchantId = EncryptionHelper::decrypt($request->get('merchant'));

        $searchKey = $request->input('search_key');
        $mode = $request->input('mode');
        $status = $request->input('status');
        $beneficiary = $request->input('beneficiary');
        $beneficiaryPhone = $request->input('beneficiary_phone');
        $minAmount = $request->input('amount_from');
        $maxAmount = $request->input('amount_to');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $payouts = MerchantPayouts::with('merchant')
            ->when($searchKey, function ($query, $searchKey) {
                $query->where(function ($q) use ($searchKey) {
                    $q->where('merchant_reference_id', 'LIKE', "%$searchKey%")
                        ->orWhere('merchant_transaction_id', 'LIKE', "%$searchKey%")
                        ->orWhere('amount', 'LIKE', "%$searchKey%")
                        ->orWhere('bene_name', 'LIKE', "%$searchKey%")
                        ->orWhere('account_number', 'LIKE', "%$searchKey%")
                        ->orWhere('mode', 'LIKE', "%$searchKey%")
                        ->orWhere('bene_phone_number', 'LIKE', "%$searchKey%");
                });
            })
            ->when($merchantId, fn($q) => $q->where('merchant_id', $merchantId))
            ->when($mode, fn($q) => $q->where('mode', $mode))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($beneficiary, fn($q) => $q->where('bene_name', 'LIKE', "%$beneficiary%"))
            ->when($beneficiaryPhone, fn($q) => $q->where('bene_phone_number', 'LIKE', "%$beneficiaryPhone%"))
            ->when($minAmount, fn($q) => $q->where('amount', '>=', $minAmount))
            ->when($maxAmount, fn($q) => $q->where('amount', '<=', $maxAmount))
            ->when($dateFrom, fn($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->orderByDesc('id')
            ->get();

        $mappedData = $payouts->map(function ($item, $index) {
            $payoutPartner = optional(PayoutPartners::find($item->payout_partner))->name ?? 'N/A';
            $referral = optional(Referral::find($item->referral_id))->name ?? 'N/A';

            return [
                'S.No' => $index + 1,
                'Payout Partner' => $payoutPartner,
                'Referral' => $referral,
                'Merchant' => $item->merchant->name ?? 'N/A',
                'Reference Id' => $item->merchant_reference_id,
                'UTR' => $item->utr,
                'Mode' => $item->mode,
                'Amount' => $item->amount,
                'Charge' => $item->total_commission,
                'Status' => $item->status,
                'VPA' => $item->vpa,
                'Account Number' => $item->account_number,
                'Bank Name' => $item->bank_name,
                'IFSC' => $item->ifsc,
                'Bene Name' => $item->bene_name,
                'Bene Phone Number' => $item->bene_phone_number,
                'Created At' => $item->created_at->format('Y-m-d H:i:s'),
            ];
        });

        $fileName = 'payouts_report_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
        ];

        $callback = function () use ($mappedData) {
            $output = fopen('php://output', 'w');

            // CSV headers
            fputcsv($output, array_keys($mappedData->first() ?? [
                'S.No',
                'Payout Partner',
                'Referral',
                'Merchant',
                'Reference Id',
                'UTR',
                'Mode',
                'Amount',
                'Charge',
                'Status',
                'VPA',
                'Account Number',
                'Bank Name',
                'IFSC',
                'Bene Name',
                'Bene Phone Number',
                'Created At'
            ]));

            foreach ($mappedData as $row) {
                fputcsv($output, $row);
            }

            fclose($output);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function walletLedger_a(Request $request)
    {
        $merchant = EncryptionHelper::decrypt($request->get('merchant'));

        $searchKey = $request->input('search_key');
        $minAmount = $request->input('amount_from');
        $maxAmount = $request->input('amount_to');
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $ledgerQuery = MerchantLedger::select(
            'credit',
            'debit',
            'amount',
            'gst',
            'purpose',
            'total_amount',
            'running_balance',
            'created_at'
        )->where('merchant_id', $merchant);

        if ($searchKey) {
            $ledgerQuery->where(function ($query) use ($searchKey) {
                $query->where('amount', 'LIKE', "%$searchKey%")
                    ->orWhere('credit', 'LIKE', "%$searchKey%")
                    ->orWhere('debit', 'LIKE', "%$searchKey%")
                    ->orWhere('total_amount', 'LIKE', "%$searchKey%")
                    ->orWhere('running_balance', 'LIKE', "%$searchKey%")
                    ->orWhere('created_at', 'LIKE', "%$searchKey%")
                    ->orWhere('purpose', 'LIKE', "%$searchKey%");
            });
        }

        if ($minAmount) {
            $ledgerQuery->where('amount', '>=', $minAmount);
        }

        if ($maxAmount) {
            $ledgerQuery->where('amount', '<=', $maxAmount);
        }

        if ($dateFrom) {
            $ledgerQuery->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $ledgerQuery->whereDate('created_at', '<=', $dateTo);
        }

        $ledgerData = $ledgerQuery->get();

        $formattedData = $ledgerData->map(function ($item, $index) {
            return [
                'S.No' => $index + 1,
                'Withdrawal' => $item->credit,
                'Deposit' => $item->debit,
                'Amount' => $item->amount,
                'GST' => $item->gst,
                'Purpose' => $item->purpose,
                'Total Amount' => $item->total_amount,
                'Running Balance' => $item->running_balance,
                'Created At' => $item->created_at->format('Y-m-d H:i:s'),
            ];
        });

        $fileName = 'wallet_ledger_report_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
        ];

        $callback = function () use ($formattedData) {
            $file = fopen('php://output', 'w');
            // CSV headers
            fputcsv($file, ['S.No', 'Withdrawal', 'Deposit', 'Amount', 'GST', 'Purpose', 'Total Amount', 'Running Balance', 'Created At']);
            // Data rows
            foreach ($formattedData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
