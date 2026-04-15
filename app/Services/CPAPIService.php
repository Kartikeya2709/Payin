<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CPAPIService
{
    private $mainUrl = 'https://uat-api.cipherpay.in/api/v3/payin/';
    private $encryptionService;

    public function __construct(CPAPIEncryptionService $encryptionService)
    {
        $this->encryptionService = $encryptionService;
    
    }

    public function query($request) {


        $method = $request['method'];
        $endpoint = $request['url'];
        $data = $request['data'];
        $additionaInfo = $request['additionaInfo'];
        $decodeResponse = $additionaInfo['decodeResponse'] ?? false;
        $logging = $additionaInfo['logging'] ?? false;

        $url = $this->mainUrl . $endpoint;

        $encrypted = $this->encryptionService->encryptData($data);
        $token = $this->encryptionService->getjwttoken();

        $requestBody = [
            'requestData' => $encrypted['requestData'],
        ];
        $auth = $encrypted['Auth'];
        $key = $encrypted['Key'];

        $secrets = $encrypted['secrets'];

        $response = Http::withHeaders([
            'Auth' => $auth,
            'Token' => $token,
            'Key' => $key,
            'content-type' => 'application/json',
            'cache-control' => 'no-cache',
            'User-Agent' => 'PostmanRuntime/7.29.2'
        ])->send($method, $url, [
            $method === 'GET' ? 'query' : 'json' => $requestBody
        ]);


        if ($response->successful()) {
            // Extract JSON data from a successful response
            $data = $response->json();

            $status = $data['status'] ?? null;
            $statusCode = $data['statusCode'] ?? null;
            $statusMessage = $data['message'] ?? null;

            if($status === false) {
                return [
                    'error' => $statusMessage, 
                    'status' => $statusCode, 
                    'success' => false, 
                ];
            }

            if($decodeResponse) {
                $data = $this->encryptionService->decryptData($data, $secrets);
            }

            return [
                'data' => $data,
                'success' => true,
                'status'=> $response->status()
            ];

        } else {
            // Handle the error
            $statusCode = $response->status();
            $errorBody = $response->body();  // Raw response body
            $errorMessage = $response->json('error') ?? 'An error occurred'; // Extract specific error message if available
            if($logging) {
                var_dump($errorBody);
            }
            return [
                'error' => $errorMessage, 
                'status' => $statusCode, 
                'success' => false, 
            ];
        }
    }


    // API services

    public function initiateCollect($data) {
        $request = [
            'method' => 'POST',
            'url' => 'initiate-collect',
            'data' => $data,
            'additionaInfo' => [
                'decodeResponse' => true,
                'logging' => true
            ]
        ];

        return $this->query($request);
    }


    public function statusEnquiry($data) {
        $request = [
            'method' => 'POST',
            'url' => 'status-enquiry',
            'data' => $data,
            'additionaInfo' => [
                'decodeResponse' => true,
                'logging' => true
            ]
        ];

        return $this->query($request);
    }

    public function dynamicQR($data) {
        $request = [
            'method' => 'POST',
            'url' => 'dynamic-qr',
            'data' => $data,
            'additionaInfo' => [
                'decodeResponse' => true,
                'logging' => true
            ]
        ];

        return $this->query($request);
    }

}