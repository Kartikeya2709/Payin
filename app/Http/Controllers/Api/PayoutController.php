<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Dompdf\Exception;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use App\Helpers\Response; // Import the custom response helper
use App\Helpers\EncryptionHelper;
use App\Helpers\PayoutChannel;
use App\Helpers\UuidHelper;
use App\Jobs\LedgerJob;
use App\Jobs\PayoutHandler;
use App\Models\Merchant;
use App\Models\MerchantApiKey;
use App\Models\MerchantLedger;
use App\Models\MerchantPackage;
use App\Models\MerchantPayouts;
use App\Models\MerchantsAssignedBank;
use Illuminate\Support\Facades\DB;
use Exception as GlobalException;
use Illuminate\Support\Facades\Log;
use stdClass;
use App\Events\Payouts;
use Illuminate\Support\Arr;

class PayoutController extends Controller
{
  public function test(Request $request, $account_type = 'bank_account')
  {
    $response = new Response();
    try {
      $key  = $request->input('key');
      $iv  = $request->input('iv');
      // $key = 'w3qtMVIMlOWJq7d7ZXcmxks3X5IrPalylQjXEvPNXwFJcfjz45msBxmc3Kaqulbi';
      // $iv = '0b88ad32f2ae6a9a';
      if ($account_type == 'vpa') {
        $rules = [
          'ben_name' => 'required|min:2|max:100',
          'ben_vpa_address' => 'required|string|min:3|max:100',
          'ben_phone_number' => 'required|min:5|max:20',
          'amount' => 'required|regex:/^\d+(\.\d{1,9})?$/',
          'merchant_reference_id' => 'required|min:3|max:100|alpha_dash:ascii',
          'transfer_type' => 'required|in:UPI'
        ];
      } else {
        $rules = [
          'ben_name' => 'required|min:2|max:100',
          'ben_account_number' => 'required|string|min:10|max:20',
          'ben_ifsc' => 'required|min:2|max:100',
          'ben_phone_number' => 'required|min:5|max:20',
          'ben_bank_name' => 'required|min:2|max:100',
          'amount' => 'required|regex:/^\d+(\.\d{1,9})?$/',
          'merchant_reference_id' => 'required|min:3|max:100|alpha_dash:ascii',
          'transfer_type' => 'required|in:IMPS,NEFT,UPI'
        ];
      }
      $rules['key'] = 'required';
      $rules['iv'] = 'required';
      $rules['narration'] = 'required|max:255';
      $message = [
        'merchant_reference_id.unique' => 'The reference id has already been taken'
      ];
      $validator = Validator::make($request->input(), $rules, $message);
      if ($validator->fails()) {
        return $response->setStatusCode(HttpResponse::HTTP_BAD_REQUEST)
          ->setMessage('Validation error, please check errors paramter')
          ->setErrors($validator->errors()->all())
          ->sendApiResponse();
      }

      $encdata = [
        "ben_name" => $request->input('ben_name'), //"Gaurav Kumar",
        "ben_phone_number" => $request->input('ben_phone_number'), //"9876543210",
        "amount" => $request->input('amount'), //"100",
        "merchant_reference_id" => $request->input('merchant_reference_id'), //"test123",
        "transfer_type" => $request->input('transfer_type'), //"UPI",
        "narration" => $request->input('narration')
      ];
      if ($account_type == "vpa") {
        $encdata["ben_vpa_address"] = $request->input('ben_vpa_address'); //"gauravkumar@exampleupi";
      } else {
        $encdata["ben_account_number"] = $request->input('ben_account_number'); //"1121431121541121";
        $encdata["ben_ifsc"] = $request->input('ben_ifsc'); //"HDFC0001234";
        $encdata["ben_bank_name"] = $request->input('ben_bank_name'); //"hdfc";
      }
      $signature = hash('sha256', implode("-", $encdata) . $key);
      $encdata['signature'] = $signature;
      $encdata = json_encode($encdata);
      return $response->setStatusCode(HttpResponse::HTTP_OK)->setMessage("payout encryted body")->setApiData(EncryptionHelper::encrypt_decrypt('encrypt', $encdata, $key, $iv))->sendApiResponse();
    } catch (\Exception $e) {
      return $response->setStatusCode(HttpResponse::HTTP_BAD_REQUEST)
        ->setMessage("Failed")
        ->setErrors($e->getMessage())
        ->sendApiResponse();
    }
  }

  public function fundTransaction(Request $request)
  {
    $response = new Response(); // Instantiate the custom response helper
    try {
      $validator = Validator::make($request->all(), [
        'encdata' => 'required',
        'iv' => 'required',
      ]);
      if ($validator->fails()) {
        return $response->setStatusCode(HttpResponse::HTTP_BAD_REQUEST)
          ->setMessage('Validation error, please check errors paramter')
          ->setErrors($validator->errors()->all())
          ->sendApiResponse();
      }
      $encdata = request()->input('encdata');
      $iv = request()->input('iv');
      $secret_key = $request->secret_key;
      $encryption_response = EncryptionHelper::encrypt_decrypt('decrypt', $encdata, $secret_key, $iv);
      $dataArray = json_decode($encryption_response, true);
      if (!$dataArray) {
        throw new \Exception("Failed to process, your requested is not valid");
      }
      if ($dataArray['transfer_type'] == 'UPI') {
        $rules = [
          'ben_name' => 'required|min:2|max:100',
          'ben_vpa_address' => 'required|string|min:3|max:100',
          'ben_phone_number' => 'required|min:5|max:20',
          'amount' => 'required|numeric|regex:/^(?!0+(?:\.0+)?$)\d+(\.\d{1,2})?$/',
          'merchant_reference_id' => 'required|min:3|max:100|alpha_dash:ascii|unique:merchant_payouts,merchant_reference_id',
          'transfer_type' => 'required|in:UPI',
          'narration' => 'required|max:255',
          'signature' => 'required|min:2|max:100'
        ];
      } else {
        $rules = [
          'ben_name' => 'required|min:2|max:100',
          'ben_account_number' => 'required|string|min:10|max:20',
          'ben_ifsc' => 'required|min:2|max:100',
          'ben_phone_number' => 'required|min:5|max:20',
          'ben_bank_name' => 'required|min:2|max:100',
          'amount' => 'required|numeric|regex:/^(?!0+(?:\.0+)?$)\d+(\.\d{1,2})?$/',
          'merchant_reference_id' => 'required|min:3|max:100|alpha_dash:ascii|unique:merchant_payouts,merchant_reference_id',
          'transfer_type' => 'required|in:IMPS,NEFT',
          'narration' => 'required|max:255',
          'signature' => 'required|min:2|max:100'
        ];
      }
      $message = [
        'merchant_reference_id.unique' => 'The reference id has already been taken'
      ];
      $validator = Validator::make($dataArray, $rules, $message);
      if ($validator->fails()) {
        return $response->setStatusCode(HttpResponse::HTTP_BAD_REQUEST)
          ->setMessage('Validation error, please check errors paramter')
          ->setErrors($validator->errors()->all())
          ->sendApiResponse();
      } else {

        // package check
        $return = $this->validatePackageAmount($request->merchant_id, $dataArray['amount']);
        if (!$return->status) {
          if ($return->error) {
            return $response->setStatusCode(HttpResponse::HTTP_NOT_ACCEPTABLE)
              ->setMessage($return->error)
              ->sendApiResponse();
          }
          return $response->setStatusCode(HttpResponse::HTTP_NOT_ACCEPTABLE)
            ->setMessage('You requested amount exceeds the amount limit!')
            ->setApiData([
              'max_limit' => $return->limit,
              'requested_amount' => (float)$dataArray['amount']
            ])
            ->sendApiResponse();
        }
        // Balance check

        $applicable_charges = $this->applicable_charges($request->merchant_id, $dataArray['amount']);
        $balance = Merchant::balance($request->merchant_id);

        if ($applicable_charges->required_amount > $balance) {
          return $response->setStatusCode(HttpResponse::HTTP_NOT_ACCEPTABLE)
            ->setMessage('Insufficient wallet balance!')
            ->setErrors($validator->errors()->all())
            ->setApiData([
              'current_balance' => $balance,
              'required_amount' => $applicable_charges->required_amount
            ])->sendApiResponse();
        }



        // signature match
        $signature = $dataArray['signature'];
        unset($dataArray['signature']);
        $signature_temp = hash('sha256', implode("-", $dataArray) . $secret_key);
        if ($signature_temp !== $signature) {
          return $response->setStatusCode(HttpResponse::HTTP_BAD_REQUEST)
            ->setMessage('Validation error, Failed to validated signature')
            ->setErrors($validator->errors()->all())
            ->sendApiResponse();
        }
        // check payout partner 
        $merchant = Merchant::find($request->merchant_id);
        if (!$merchant->payout_partner && !$merchant->payout_partner_approved_by) {
          return $response->setStatusCode(HttpResponse::HTTP_BAD_REQUEST)
            ->setMessage('Validation error, Payout not defined yet, Please connect to admin')
            ->setErrors($validator->errors()->all())
            ->sendApiResponse();
        }
        try {
          DB::beginTransaction();
          $create_data = [
            'merchant_id' => $request->merchant_id,
            'referral_id' => $merchant->referral_id,
            'merchant_reference_id' => $dataArray['merchant_reference_id'],
            'bene_name' => $dataArray['ben_name'],
            'bene_phone_number' => $dataArray['ben_phone_number'],
            'mode' => $dataArray['transfer_type'],
            'amount' => $dataArray['amount'],
            'status' => 'pending',
            'narration' => $dataArray['narration'],
            'ip' => $request->merchant_ip,
            'total_amount' => $applicable_charges->required_amount,
            'total_commission' => $applicable_charges->total_charged_amount,
            'referral_commission' => $applicable_charges->referral_commission,
            'gst_amount' => $applicable_charges->charged_gst_amount,
          ];
          if ($dataArray['transfer_type'] == 'UPI') {
            $create_data['vpa'] = $dataArray['ben_vpa_address'];
            $dataArray['account_type'] = 'vpa';
          } else {
            $dataArray['account_type'] = 'bank_account';
            $create_data['bank_name'] = $dataArray['ben_bank_name'];
            $create_data['ifsc'] = $dataArray['ben_ifsc'];
            $create_data['account_number'] = $dataArray['ben_account_number'];
          }

          $merchantPayout = MerchantPayouts::create($create_data);

          $uuid = UuidHelper::generateUuidV4();
          $payout_data = array(
            'merchant_id' => $request->merchant_id,
            'merchant_reference_id' => $dataArray['merchant_reference_id'],
            'bene_name' => $dataArray['ben_name'],
            'bene_phone_number' => $dataArray['ben_phone_number'],
            'mode' => $dataArray['transfer_type'],
            'amount' => $dataArray['amount'],
            'idempotencyKey' => $uuid,
            'account_type' => $dataArray['account_type']
          );
          if ($dataArray['transfer_type'] == 'UPI') {
            $payout_data['vpa_address'] = $dataArray['ben_vpa_address'];
          } else {
            $payout_data['bank_name'] = $dataArray['ben_bank_name'];
            $payout_data['ifsc'] = $dataArray['ben_ifsc'];
            $payout_data['ben_account_number'] = $dataArray['ben_account_number'];
          }

          $ledger_data = [
            'merchant_id' => $request->merchant_id,
            'amount' => $applicable_charges->required_amount,
            'purpose' => 'Fund Transfer',
            'ref_id' => $merchantPayout->id,
            'ref_type' => 'PAYOUT'
          ];
          LedgerJob::dispatch('CREDIT', $ledger_data);
          PayoutHandler::dispatch($merchantPayout->id, $payout_data);
          // code to deduct amount from wallet
          Merchant::Wallet($request->merchant_id)->deduct($applicable_charges->required_amount);
          DB::commit();

          // $payout_data = new stdClass();
          // $payout_data->id = $merchantPayout->id;
          // $payout_data->user_id = $request->merchant_id;
          // $payout_data->amount = $dataArray['amount'];
          // $payout_data->reference_id = $dataArray['merchant_reference_id'];
          // event(new Payouts($payout_data));


          // return $merchantPayout->amount;
          return $response->setStatusCode(HttpResponse::HTTP_OK)
            ->setApiData([
              'merchant_reference_id' => $dataArray['merchant_reference_id'],
              'amount' => (float)number_format($merchantPayout->amount, 2, ".", ""),
              'status' => $merchantPayout->status,
              'mode' => $merchantPayout->mode,
              'utr' => $merchantPayout->utr,
              'narration' => $merchantPayout->narration
            ])
            ->setMessage("Fund transfer request accepted")->sendApiResponse();
        } catch (\Exception $e) {
          return $response->setStatusCode(HttpResponse::HTTP_EXPECTATION_FAILED)
            ->setMessage("Failed")
            ->setErrors($e->getMessage())
            ->sendApiResponse();
        }
      }
    } catch (GlobalException $e) {
      return $response->setStatusCode(HttpResponse::HTTP_EXPECTATION_FAILED)
        ->setMessage("Failed")
        ->setErrors($e->getMessage())
        ->sendApiResponse();
    }
  }
  public function fundStatus(Request $request)
  {
    $response = new Response(); // Instantiate the custom response helper
    try {
      $validator = Validator::make($request->all(), [
        'merchant_reference_id' => 'required',
      ]);
      if ($validator->fails()) {
        return $response->setStatusCode(HttpResponse::HTTP_BAD_REQUEST)
          ->setMessage('Validation error, please check errors paramter')
          ->setErrors($validator->errors()->all())
          ->sendApiResponse();
      }
      $merchant_reference_id = request()->input('merchant_reference_id');
      $transaction = MerchantPayouts::where('merchant_reference_id', $merchant_reference_id)->first();
      if (!$transaction) {
        return $response->setStatusCode(HttpResponse::HTTP_NOT_FOUND)
          ->setMessage("Failed")
          ->setErrors([
            "code" => "NOT_FOUND_ERROR",
            "description" => "The id provided does not exist",
            "source" => "business",
            "reason" => "input_validation_failed"
          ])
          ->sendApiResponse();
      } elseif ($transaction->utr || !$transaction->transaction_id) {
        return $response->setStatusCode(HttpResponse::HTTP_OK)
          ->setMessage("Payout request status fetched successfully")
          ->setErrors($transaction->error)
          ->setApiData([
            'merchant_reference_id' => $transaction->merchant_reference_id,
            'amount' => (float)number_format($transaction->amount, 2, ".", ""),
            'status' => $transaction->status,
            'mode' => $transaction->mode,
            'utr' => $transaction->utr,
            'status_details' => null
          ])->sendApiResponse();
      }
      $api_response = PayoutChannel::getPayoutStatus($transaction->payout_partner, $transaction);
      if ($api_response['success']) {
        $transaction->status = self::findTransStatus($api_response['response']['status']);
        if (in_array($transaction->status, ['failed', 'reversed']) && !$transaction->return_status) {
          try {
            DB::beginTransaction();
            $retrun_amount = MerchantLedger::where('ref_id', $transaction->id)->where('ref_type', 'PAYOUT')->first();
            // return amount
            Merchant::Wallet($transaction->merchant_id)->add($retrun_amount->total_amount);
            $ledger_data = [
              'merchant_id' => $transaction->merchant_id,
              'amount' => $retrun_amount->total_amount,
              'purpose' => 'Fund Transfer Charge Return',
              'ref_id' => $transaction->id,
              'ref_type' => 'RETURN_ON_PAYOUT_FAILED'
            ];
            LedgerJob::dispatch('DEBIT', $ledger_data);
            $transaction->update(['return_status' => 1]);
            DB::commit();
          } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
          }
        }
        if ($transaction->status == "success") {
          $transaction->utr = $api_response['response']['utr'];
        }
        $transaction->save();
        return $response->setStatusCode(HttpResponse::HTTP_OK)
          ->setMessage("Payout request status fetched successfully")
          ->setApiData([
            'merchant_reference_id' => $transaction->merchant_reference_id,
            'amount' => (float)number_format($transaction->amount, 2, ".", ""),
            'status' => $transaction->status,
            'mode' => $transaction->mode,
            'utr' => $transaction->utr
          ])->sendApiResponse();
      } else {
        Log::error('PayoutController::fundStatus', [$api_response['response']['error']]);
        return $response->setStatusCode(HttpResponse::HTTP_OK)
          ->setMessage("Failed")
          ->setErrors($api_response['response']['error'])
          ->sendApiResponse();
      }
    } catch (\Exception $e) {
      return $response->setStatusCode(HttpResponse::HTTP_EXPECTATION_FAILED)
        ->setMessage("Failed")
        ->setErrors($e->getMessage())
        ->sendApiResponse();
    }
  }
  public function status_check(Request $request, $id)
  {
    try {
      $transaction = MerchantPayouts::find($id);
      if (!$transaction) {
        throw new \Exception("The id provided does not exist");
      }
      $api_response = PayoutChannel::getPayoutStatus($transaction->payout_partner, $transaction);
      $error = Arr::get($api_response, 'response.error', null);
      if ($api_response['success'] && !$error) {
        $transaction->status = self::findTransStatus(strtolower($api_response['response']['status']));
        if (in_array($transaction->status, ['failed', 'reversed']) && !$transaction->return_status) {
          try {
            DB::beginTransaction();
            $retrun_amount = MerchantLedger::where('ref_id', $transaction->id)->where('ref_type', 'PAYOUT')->first();
            // return amount
            Merchant::Wallet($transaction->merchant_id)->add($retrun_amount->total_amount);
            $ledger_data = [
              'merchant_id' => $transaction->merchant_id,
              'amount' => $retrun_amount->total_amount,
              'purpose' => 'Fund Transfer Charge Return',
              'ref_id' => $transaction->id,
              'ref_type' => 'RETURN_ON_PAYOUT_FAILED'
            ];
            LedgerJob::dispatch('DEBIT', $ledger_data);
            $transaction->update(['return_status' => 1]);
            DB::commit();
          } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception($e->getMessage());
          }
        }
        if ($transaction->status == "success") {
          $transaction->utr = $api_response['response']['utr'];
        }
        $transaction->save();
        return back();
      } else {
        throw new \Exception($error);
      }
    } catch (\Exception $e) {
      return back()->with('error', $e->getMessage());
    }
  }
  public function applicable_charges($merchant_id, $requested_amount)
  {
    $applicable_charge_slab = MerchantPackage::where('merchant_id', $merchant_id)
      ->where(function ($query) use ($requested_amount) {
        return $query->where('minimum_amount', '<=', $requested_amount)->orWhereNull('minimum_amount')->orWhere('minimum_amount', '');
      })->where(function ($query) use ($requested_amount) {
        return $query->where('maximum_amount', '>=', $requested_amount)->orWhereNull('maximum_amount')->orWhere('maximum_amount', '');
      })->where('status', 1)->orderBy('maximum_amount', 'DESC')->first();
    if (!$applicable_charge_slab) {
      $applicable_charge_slab = MerchantPackage::where('merchant_id', $merchant_id)->where('maximum_amount', '<=', $requested_amount)->where('status', 1)->orderBy('maximum_amount', 'DESC')->first();
    }
    $return = (object) [
      'required_amount' => 0,
      'referral_commission' => 0,
      'charged_gst_amount' => 0,
      'total_charged_amount' => 0,
    ];
    if ($applicable_charge_slab) {
      $client_base_rate = $applicable_charge_slab->client_base_rate;
      $company_base_rate = $applicable_charge_slab->company_base_rate;

      if ($applicable_charge_slab->payment_mode === 'flat') {
        $return->required_amount = $client_base_rate;
        $return->referral_commission = $client_base_rate - $company_base_rate;
      } else {
        $return->required_amount = ($requested_amount * $client_base_rate) / 100;
        $return->referral_commission = ($requested_amount * ($client_base_rate - $company_base_rate)) / 100;
      }
    }
    $return->charged_gst_amount = $return->required_amount * 0.18;
    $return->total_charged_amount = $return->required_amount + $return->charged_gst_amount;
    $return->required_amount = $return->total_charged_amount + $requested_amount;
    return $return;
  }
  public function validatePackageAmount($merchant_id, $requested_amount)
  {
    $return = new stdClass();
    $return->status = true;
    $return->error = null;
    $max_slab = MerchantPackage::where('merchant_id', $merchant_id)->where('status', 1)->orderBy('maximum_amount', 'DESC')->first();
    if (!$max_slab) {
      $return->status = false;
      $return->error = "Package not found, Please contect to admin";
    } elseif ($max_slab && $max_slab->maximum_amount < (float)$requested_amount) {
      $return->status = false;
      $return->limit = $max_slab->maximum_amount;
    }
    return $return;
  }
  public function getBalance(Request $request)
  {
    $response = new Response(); // Instantiate the custom response helper
    try {
      $merchant = Merchant::find($request->merchant_id);
      $balance = $merchant->balance;
      return $response->setStatusCode(HttpResponse::HTTP_OK)
        ->setMessage("Balnace fetched successfully")
        ->setApiData([
          'balance' => $balance ? $balance : 0.00,
        ])->sendApiResponse();
    } catch (\Exception $e) {
      return $response->setStatusCode(HttpResponse::HTTP_BAD_REQUEST)
        ->setMessage("Failed")
        ->setErrors($e->getMessage())
        ->sendApiResponse();
    }
  }
  public static function findTransStatus($status)
  {
    switch ($status) {
      case 'pending':
      case 'queued':
        return "pending";
      case 'processing':
      case 'initiated':
        return "processing";
      case 'reversed':
        return "reversed";
      case 'processed':
      case 'success':  
        return "success";
      case 'rejected':
      case 'failed':
      case 'cancelled':
        return "failed";
    }
  }
}
