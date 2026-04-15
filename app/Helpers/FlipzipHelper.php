<?php

namespace App\Helpers;

use App\Models\Merchant as MerchantModel;
use App\Models\MerchantPayouts;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class FlipzipHelper
{
    public static function handle($data)
    {

        $instance = new self();
        $url = Setting::get('flipzik_url') . "/api/v1/payout/process";
        $access_key = Setting::get('flipzik_key');
        $secret = Setting::get('flipzik_secret_key');
        $merchant_reference_id = $data['merchant_reference_id'];
        if (strtoupper($data['mode']) == 'NEFT') {
            $payment_type = 1;
        } elseif (strtoupper($data['mode']) == 'UPI') {
            $payment_type = 2;
        } elseif (strtoupper($data['mode']) == 'IMPS') {
            $payment_type = 3;
        } elseif (strtoupper($data['mode']) == 'RTGS') {
            $payment_type = 4;
        }

        $fields = array(
            'address'              => "NA",
            'payment_type'         => $payment_type,
            'amount'               => $data['amount']*100,
            'email'                => "abc@gmail.com",
            'name'                 => $data['bene_name'],
            'mobile_number'        => "9999999999",
            'account_number'       => $data['ben_account_number'],
            'ifsc_code'            => $data['ifsc'],
            'merchant_order_id'    => $merchant_reference_id
        );
        $recorddata = json_encode($fields);
        $x_timestamp  = floor(microtime(true) * 1000);
        $path = "/api/v1/payout/process";
        $signature = EncryptionHelper::calculate_hmac($secret, $x_timestamp, $recorddata, $path, '', 'POST');

        $header_data = array(
            "Content-Type: application/json",
            "User-Agent: NeoForte",
            "access_key:" . $access_key,
            "signature:" . $signature,
            "X-Timestamp:" . $x_timestamp,
        );
        MerchantPayouts::where('merchant_reference_id', $merchant_reference_id)->update(['payout_partner' => 2, 'request_body' => json_encode(['postData' => $recorddata, 'header' => $header_data])]);
        $response = $instance->sendCurlPost($url, $header_data, $recorddata, 'POST');
        $api_result = @$response['response'];
        $status = (bool)Arr::get($api_result, 'success', false);
        $error = Arr::get($response, 'error', Arr::get($api_result, 'error', null));
        $error =  $error ?? Arr::get($api_result, 'message.merchant_order_id.0', Arr::get($api_result, 'detail', Arr::get($api_result, 'error', Arr::get($api_result, 'message', null))));
        MerchantPayouts::where('merchant_reference_id', $merchant_reference_id)->update(['response_body' => json_encode(Arr::get($response, null)), 'error' => $error]);
        $transaction_id = Arr::get($api_result, 'data.id');
        if($status && $transaction_id) {
            $return_response = [
                'success' => Arr::get($response, 'success', false),
                'response' => [
                    'fund_account_id' => null,
                    'reference_id' => Arr::get($api_result, 'data.bank_reference_id'),
                    'transaction_id' => $transaction_id,
                    'status' => !$error ? strtolower(Arr::get($api_result, 'data.master_status', 'pending')) : 'failed',
                    'error' => $error
                ]
            ];
        } else {
            $return_response = [
                'success' => Arr::get($response, 'success', false),
                'response' => [
                    'fund_account_id' => null,
                    'reference_id' => null,
                    'transaction_id' => null,
                    'status' => 'failed',
                    'error' => $error
                ]
            ];
        }
        return $return_response;
    }
    public static function CheckFundStatus($transaction)
    {
        $url = Setting::get('flipzik_url') . "/api/v1/payout";
        $access_key = Setting::get('flipzik_key');
        $secret_key = Setting::get('flipzik_secret_key');

        $url = $url . "/" . $transaction->transaction_id;
        $x_timestamp  = floor(microtime(true) * 1000);
        $path = "/api/v1/payout/" . $transaction->transaction_id;
        // $path = '';
        $signature = EncryptionHelper::calculate_hmac($secret_key, $x_timestamp, '', $path, '', 'GET');
        $header_data = array(
            "Content-Type: application/json",
            "User-Agent: NeoForte",
            "access_key:" . $access_key,
            "signature:" . $signature,
            "X-Timestamp:" . $x_timestamp,
        );
        $instance = new self();
        $response = $instance->sendCurlPost($url, $header_data, '', 'GET');
        $api_result = @$response['response'];
        $error = Arr::get($response, 'error', Arr::get($api_result, 'error', null));
        $error =  $error ?? Arr::get($api_result, 'detail', Arr::get($api_result, 'error', null));
        $return_response = [
            'success' => Arr::get($response, 'success', false),
            'response' => [
                'status' => !Arr::get($response, 'error') ? Arr::get($api_result, 'status', 'pending') : 'failed',
                'utr' => Arr::get($api_result, 'bank_reference_id', null),
                'error' => Arr::get($response, 'error', $error),
            ]
        ];
        return $return_response;
    }
    public function sendCurlPost($url, $header, $api_request_parameters, $method)
    {
        $curl = curl_init();
        $req = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_HEADER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_POSTFIELDS => $api_request_parameters,
            CURLOPT_HTTPHEADER => $header,
        );
        curl_setopt_array($curl, $req);
        $response = curl_exec($curl);
    
        curl_close($curl);
        if (curl_errno($curl)) {
            return [
                'success' => false,
                'error' => "cURL Error: " . curl_error($curl)
            ];
        }
        $header_size = curl_getinfo($curl, CURLINFO_HEADER_SIZE);
        $header = substr($response, 0, $header_size);
        $body = substr($response, $header_size);
        // Check content type from headers
        if (preg_match('/Content-Type:\s*application\/json/i', $header)) {
            // Decode JSON response
            $regex = "/{'error': ''IP not whitelisted\"}/i";
            if(preg_match($regex, $body)) {
                $body = str_replace("{'error': ''IP not whitelisted\"}", '{"error": "IP not whitelisted"}', $body);
            }
            return [
                'success' => true,
                'response' => json_decode($body, true)
            ];
        } else {
            return [
                'success' => false,
                'error' => $body
            ];
        }
    }
}
