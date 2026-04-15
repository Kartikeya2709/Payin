<?php

namespace App\Helpers;

use App\Models\Merchant as MerchantModel;
use App\Models\MerchantPayouts;
use Illuminate\Support\Arr;

class RazorPayXHelper
{
    public static function handle($data)
    {
        $instance = new self();
        $merchant_reference_id = $data['merchant_reference_id'];
        $account_number = Setting::get('Rpay_acc_no');
        $url = Setting::get('Rpay_url');
        $key = Setting::get('Rpay_api_key');
        $secret_key = Setting::get('Rpay_secret_key');
        $mode = $data['mode'];
        $bene_name = $data['bene_name'];
        $idempotencyKey = $data['idempotencyKey'];

        $header = [
            'X-Payout-Idempotency: ' . $idempotencyKey,
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode("$key:$secret_key") // Replace with actual key:secret
        ];
        $postData = [
            "account_number" => $account_number,
            "amount" => $data['amount'] * 100,
            "currency" => "INR",
            "mode" => $mode,
            "purpose" => "payout",
            "fund_account" => [
                "account_type" => $data['account_type'],
                "contact" => [
                    "name" => $bene_name,
                    "email" => "",
                    "contact" => "",
                    "type" => "",
                    "reference_id" => "",
                    "notes" => [
                        "notes_key_1" => "",
                        "notes_key_2" => "",
                    ],
                ],
            ],
            "queue_if_low_balance" => false,
            "reference_id" => "",
            "narration" => "",
            "notes" => [
                "notes_key_1" => "",
                "notes_key_2" => "",
            ],
        ];

        if ($data['account_type'] == 'bank_account') {
            $postData['fund_account']['bank_account'] = [
                "name" => $bene_name,
                "ifsc" => $data['ifsc'],
                "account_number" => $data['ben_account_number'],
            ];
        } elseif ($data['account_type'] == 'vpa') {
            $postData['fund_account']['vpa'] = [
                "address" => $data['vpa_address']
            ];
        }
        $api_request_parameters = json_encode($postData);
        MerchantPayouts::where('merchant_reference_id', $merchant_reference_id)->update(['payout_partner' => 1, 'request_body' => json_encode(['postData' => $api_request_parameters, 'header' => $header])]);
        $response = $instance->sendCurlPost($url, $header, $api_request_parameters, 'POST');
        $error = Arr::get($response, 'error', Arr::get($response, 'response.error.description', null));
        MerchantPayouts::where('merchant_reference_id', $merchant_reference_id)->update(['response_body' => json_encode(Arr::get($response, null)), 'error' => $error]);
        $status = $error ? 'failed' : null;
        $return_response = [
            'success' => Arr::get($response, 'success', false),
            'response' => [
                'fund_account_id' => Arr::get($response, 'response.fund_account_id'),
                'reference_id' => Arr::get($response, 'response.reference_id'),
                'transaction_id' => Arr::get($response, 'response.id'),
                'status' => $status ? $status : Arr::get($response, 'response.status', 'pending'),
                'error' => $error
            ]
        ];
        return $return_response;
    }
    public static function CheckFundStatus($transaction)
    {
        $url = Setting::get('Rpay_url');
        $key = Setting::get('Rpay_api_key');
        $secret_key = Setting::get('Rpay_secret_key');
        
        $url = $url . "/" . $transaction->transaction_id;
        $header = [
            'Content-Type: application/json',
            'Authorization: Basic ' . base64_encode("$key:$secret_key") // Replace with actual key:secret
        ];
        $helper = new self();
        $response = $helper->sendCurlPost($url, $header, null, 'GET');
        $api_result = @$response['response'];
        $error = Arr::get($response, 'error', Arr::get($api_result, 'error.description', null));
        if(!Arr::get($api_result, 'status', null)) {
            $error = $api_result['message'];
        }
        $return_response = [
            'success' => Arr::get($response, 'success', false),
            'response' => [
                'status' => !$error ? Arr::get($api_result, 'status', 'pending') : 'failed',
                'utr' => Arr::get($api_result, 'utr', null),
                'error' => $error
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
            CURLOPT_HEADER => true,
            CURLOPT_TIMEOUT => 0,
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
