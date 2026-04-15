<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Dompdf\Exception;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use App\Helpers\Response; // Import the custom response helper
use App\Models\Merchant;
use App\Models\MerchantLedger;
use App\Models\MerchantVpa;
use App\Models\StaticQr;
use App\Models\StaticQrTransactions;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\Exceptions\InvalidFormatException;



class StaticQrController extends Controller
// {
//     public function create(Request $request)
//     {
//         try {
//         $data = $request->all();
//         $response = new Response(); // Instantiate the custom response helper

//         // Define validation rules
//         $rules = [
//             'bank_id'                   => 'required|integer',
//             'settlementAccountNumber'    => 'required|string|max:20',
//             'settlementAccountIfsc'     => 'required|string|max:11',
//             'bankName'                  => 'required|string|max:100',
//             'businessName'              => 'required|string|max:255',
//             'mobileNumber'              => 'required|string|regex:/^(\+?\d{1,3}[- ]?)?\d{10}$/',
//             'mcccode'                  => 'required|string|max:4',
//             'settlementAccountName'     => 'required|string|max:100',
//             'emailId'                  => 'required|email|max:255',
//             'sellerIdentifier'          => 'required|string|max:50',
//             'city'                      => 'required|string|max:100',
//             'district'                  => 'required|string|max:100',
//             'stateCode'                 => 'required|string|max:2',
//             'pincode'                   => 'required|string|size:6',
//             'pan'                       => 'required|string|max:10',
//             'gstNumber'                 => 'required|string|max:15',
//             'latitude'                  => 'required|string|between:-90,90',
//             'longitude'                 => 'required|string|between:-180,180',
//             'addressLine1'              => 'required|string|max:255',
//             'addressLine2'              => 'nullable|string|max:255',
//             'websiteURL'                => 'nullable',
//             'ownershipType'             => 'required|string|in:PRIVATE,PROPRIETARY'

//         ];
//         $validator = Validator::make($data, $rules);
//         if ($validator->fails()) {
//             return $response->setStatusCode(HttpResponse::HTTP_BAD_REQUEST)
//                              ->setMessage('Entered wrong details')
//                              ->setErrors($validator->errors())
//                              ->sendApiResponse();
//         }
//         else
//         {
//        $merchant_id=$data['merchant_id'];
//        $merchant = Merchant::where('id', $merchant_id)
//             ->where('status', 1)
//             ->first();
//              //$walletBalance=$merchant->balance;
            
//             $walletBalance=$merchant->balance;
//             $vpaCreateChargeWithGst=$merchant->vpaCreateCharge + ($merchant->vpaCreateCharge * 18)/100;
//             $vpaMonthlyChargeWithGst=$merchant->vpaMonthlyCharge + ($merchant->vpaMonthlyCharge * 18)/100;
//             $totalChargeWithGst= $vpaCreateChargeWithGst + $vpaMonthlyChargeWithGst;
//           //echo $totalChargeWithGst;  
//     if($totalChargeWithGst > $walletBalance)
//     { 
            
//     $response->setStatusCode(Response::HTTP_NOT_ACCEPTABLE, true);
//     $response->setApiData([
//       'current_balance' => $walletBalance,
//       'required_amount' =>$totalChargeWithGst 
//     ]);
//     $response->setMessage('Insufficient wallet balance!');
//     return $response->sendApiResponse();
//   }else
//   {
// $DataForm=array("apiId"=> "20241",
//   "bank_id"=>(int) $data['bank_id'],
//   "settlementAccountNumber"=>$data['settlementAccountNumber'],
//   "settlementAccountIfsc"=>$data['settlementAccountIfsc'],
//   "bankName"=>$data['bankName'],
//   "businessName"=>$data['businessName'],
//   "mobileNumber"=>$data['mobileNumber'],
//   "mcccode"=>$data['mcccode'],
//   "settlementAccountName"=>$data['settlementAccountName'],
//   "emailId"=>$data['emailId'],
//   "sellerIdentifier"=>$data['sellerIdentifier'],
//   "city"=>$data['city'],
//   "district"=>$data['district'],
//   "stateCode"=>$data['stateCode'],
//   "pincode"=>$data['pincode'],
//   "pan"=>$data['pan'],
//   "gstNumber"=>$data['gstNumber'],
//   "latitude"=>$data['latitude'],
//   "longitude"=>$data['longitude'],
//   "addressLine1"=>$data['addressLine1'],
//   "addressLine2"=>$data['addressLine2'],
//   "websiteURL"=>$data['websiteURL'],
//   "ownershipType"=>$data['ownershipType'],
//   "dOB" =>$data['dOB'],
//   "dOI" =>$data['dOI'],
//   "cin" =>$data['cin']);
// $jsonData= json_encode($DataForm,true);
//  $responseData=$this->MasterCurl($jsonData);
//  $dataValue = json_decode($responseData, true);      
//  if ($dataValue['status'] && $dataValue['status_code'] === 200) {
//     // Process the successful VPA creation
//     $message = $dataValue['message'];
//     $sellerId = $dataValue['details']['selleridentifier'];
//     $accountNumber = $dataValue['details']['ecollectaccountnumber'];
//     $partnerreferencenumber = $dataValue['details']['partnerreferencenumber'];
//     $yphubusername = $dataValue['details']['yphubusername'];
//     $merchantID = $dataValue['details']['merchantID'];
//           $updateBalance=$walletBalance-$totalChargeWithGst;
//           $balanceUpdate=DB::update('update merchants set balance=? where id = ?',[$updateBalance,$merchant_id]);
          
//            //VPA created charged
//            $CreateBalance=$walletBalance-$vpaCreateChargeWithGst;
//            $vpaCreate = new MerchantLedger();      
//            $vpaCreate->merchant_id = $merchant_id;
//            $vpaCreate->credit = $merchant->vpaCreateCharge;
//            $vpaCreate->amount = $merchant->vpaCreateCharge;
//            $vpaCreate->gst = ($merchant->vpaCreateCharge*18)/100;
//            $vpaCreate->purpose = 'VPA created charged';
//            $vpaCreate->total_amount = $vpaCreateChargeWithGst;
//            $vpaCreate->running_balance = $CreateBalance;
//            $vpaCreate->save();

//            //VPA monthly charged
//            $vpaMonthly = new MerchantLedger();      
//            $vpaMonthly->merchant_id = $merchant_id;
//            $vpaMonthly->credit = $merchant->vpaMonthlyCharge;
//            $vpaMonthly->amount = $merchant->vpaMonthlyCharge;
//            $vpaMonthly->gst = ($merchant->vpaMonthlyCharge*18)/100;
//            $vpaMonthly->purpose = 'VPA monthly charged';
//            $vpaMonthly->total_amount = $vpaMonthlyChargeWithGst;
//            $vpaMonthly->running_balance = $updateBalance;
//            $vpaMonthly->save();
           
//          //Vpa Create
        
//         if (!empty($data['dOI'])) {
//           $dOI=Carbon::createFromFormat('d/m/Y', $data['dOI'])->format('Y-m-d');
//         }
//         else
//         {
//           $dOI='1970-01-01';
//         }
//         if (!empty($data['dOB'])) {
//           $dOB=Carbon::createFromFormat('d/m/Y', $data['dOB'])->format('Y-m-d');
//        }
//        else
//        {
//         $dOB='1970-01-01'; 
//        }
//           $application = new MerchantVpa();
//           $application->merchant_id = $merchant_id;
//           $application->bank_id=(int) $data['bank_id'];
//           $application->settlementAccountNumber=$data['settlementAccountNumber'];
//           $application->settlementAccountIfsc=$data['settlementAccountIfsc'];
//           $application->bankName=$data['bankName'];
//           $application->businessName=$data['businessName'];
//           $application->mobileNumber=$data['mobileNumber'];
//           $application->mcccode=$data['mcccode'];
//           $application->settlementAccountName=$data['settlementAccountName'];
//           $application->emailId=$data['emailId'];
//           $application->sellerIdentifier=$data['sellerIdentifier'];
//           $application->city=$data['city'];
//           $application->district=$data['district'];
//           $application->stateCode=$data['stateCode'];
//           $application->pincode=$data['pincode'];
//           $application->pan=$data['pan'];
//           $application->gstNumber=$data['gstNumber'];
//           $application->latitude=$data['latitude'];
//           $application->longitude=$data['longitude'];
//           $application->addressLine1=$data['addressLine1'];
//           $application->addressLine2=$data['addressLine2'];
//           $application->websiteURL=$data['websiteURL'];
//           $application->ownershipType=$data['ownershipType'];
//           $application->dOI =$dOI;
//           $application->cin =$data['cin'];
//           $application->dOB =$dOB;
//           $application->partnerReferenceNumber =$partnerreferencenumber;
//           $application->yphubUsername =$yphubusername;
//           $application->merchantID =$merchantID;
//          // $application->responsePayload =$dataValue;
//           $application->save();
//     $response->setStatusCode(Response::HTTP_OK, true);
//     $response->setApiData([
//       'sellerId' => $sellerId,
//       'accountNumber' => $accountNumber,
//       'partnerreferencenumber' => $partnerreferencenumber,
//       'yphubusername' => $yphubusername,
//       'merchantID' => $merchantID,
//     ]);
//     $response->setMessage('VPA created successfully!');
//     return $response->sendApiResponse();
  
// } else {
//     // Handle the error
//     return $responseData;
// }      
// }      
//         }
//     } catch (\Exception $ex) {
//         $response->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR, Response::STATUS_FAILURE);
//         $response->setApiData([
//           'error' => $ex,
//         ]);
//         $response->setMessage('error in backend1');
//         return $response->sendApiResponse();
//       }
//     }

{
public function create(Request $request)
{
    // Initialize logging
    \Log::info('VPA Creation Request Started', [
        'ip' => $request->ip(),
        'user_agent' => $request->userAgent(),
        'input' => $request->except(['password', 'token']) // Exclude sensitive data
    ]);

    $response = new Response();
    $data = $request->all();

    try {
        // Define validation rules
        $rules = [
            'bank_id' => 'required|integer',
            'settlementAccountNumber' => 'required|string|max:20',
            // ... rest of the validation rules ...
        ];

        \Log::debug('Validating request data', ['data' => array_keys($data)]);
        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            \Log::warning('Validation failed', ['errors' => $validator->errors()->all()]);
            return $response->setStatusCode(HttpResponse::HTTP_BAD_REQUEST)
                         ->setMessage('Entered wrong details')
                         ->setErrors($validator->errors())
                         ->sendApiResponse();
        }

        \Log::debug('Fetching merchant details', ['merchant_id' => $data['merchant_id']]);
        $merchant = Merchant::where('id', $data['merchant_id'])
            ->where('status', 1)
            ->first();

        if (!$merchant) {
            \Log::error('Merchant not found or inactive', ['merchant_id' => $data['merchant_id']]);
            return $response->setStatusCode(Response::HTTP_NOT_FOUND)
                         ->setMessage('Merchant not found or inactive')
                         ->sendApiResponse();
        }

        $walletBalance = $merchant->balance;
        $vpaCreateChargeWithGst = $merchant->vpaCreateCharge * 1.18; // 18% GST
        $vpaMonthlyChargeWithGst = $merchant->vpaMonthlyCharge * 1.18; // 18% GST
        $totalChargeWithGst = $vpaCreateChargeWithGst + $vpaMonthlyChargeWithGst;

        \Log::debug('Balance check', [
            'current_balance' => $walletBalance,
            'required_amount' => $totalChargeWithGst
        ]);

        if ($totalChargeWithGst > $walletBalance) {
            \Log::warning('Insufficient balance', [
                'current_balance' => $walletBalance,
                'required_amount' => $totalChargeWithGst
            ]);
            // ... rest of the insufficient balance handling ...
        }

        // Prepare API request data
        $apiRequestData = [
            'apiId' => "20241",
            'bank_id' => (int)$data['bank_id'],
            // ... rest of the API data ...
        ];

        // Log the full API request with masked sensitive data
        $loggableRequest = $apiRequestData;
        if (isset($loggableRequest['settlementAccountNumber'])) {
            $loggableRequest['settlementAccountNumber'] = substr($loggableRequest['settlementAccountNumber'], -4).'****';
        }
        if (isset($loggableRequest['pan'])) {
            $loggableRequest['pan'] = '******' . substr($loggableRequest['pan'], -4);
        }
        
        \Log::info('Sending VPA creation API request', [
            'endpoint' => 'VPA_CREATE_ENDPOINT', // Replace with actual endpoint
            'request_data' => $loggableRequest,
            'merchant_id' => $data['merchant_id']
        ]);

        $jsonData = json_encode($apiRequestData, true);
        
        // Log the raw JSON being sent
        \Log::debug('Raw API request JSON', ['json' => $jsonData]);
        
        // Make the API call
        $startTime = microtime(true);
        $apiResponse = $this->MasterCurl($jsonData);
        $responseTime = round((microtime(true) - $startTime) * 1000, 2); // in ms
        
        // Log raw response and timing
        \Log::debug('Raw API response', [
            'response' => $apiResponse,
            'response_time_ms' => $responseTime
        ]);
        
        $apiResponseData = json_decode($apiResponse, true);
        
        // Log decoded response
        if (json_last_error() !== JSON_ERROR_NONE) {
            \Log::error('Failed to decode API response', [
                'error' => json_last_error_msg(),
                'raw_response' => $apiResponse
            ]);
        } else {
            \Log::info('Received VPA creation API response', [
                'status' => $apiResponseData['status'] ?? null,
                'status_code' => $apiResponseData['status_code'] ?? null,
                'message' => $apiResponseData['message'] ?? null,
                'merchant_id' => $data['merchant_id'],
                'response_time_ms' => $responseTime
            ]);
        }

        if (!empty($apiResponseData['status']) && isset($apiResponseData['status_code']) && $apiResponseData['status_code'] === 200) {
            // Process successful response
            $updateBalance = $walletBalance - $totalChargeWithGst;
            
            \Log::info('Updating merchant balance', [
                'merchant_id' => $data['merchant_id'],
                'old_balance' => $walletBalance,
                'new_balance' => $updateBalance
            ]);

            // ... rest of the success handling ...

            \Log::info('VPA created successfully', [
                'merchant_id' => $data['merchant_id'],
                'seller_identifier' => $apiResponseData['details']['selleridentifier'] ?? null
            ]);

            return $response->setStatusCode(Response::HTTP_OK, true)
                         ->setApiData([/* response data */])
                         ->setMessage('VPA created successfully!')
                         ->sendApiResponse();
        } else {
            \Log::error('VPA creation failed', [
                'merchant_id' => $data['merchant_id'],
                'api_response' => $apiResponseData
            ]);
            return $response->setStatusCode(Response::HTTP_BAD_REQUEST)
                         ->setMessage($apiResponseData['message'] ?? 'Failed to create VPA')
                         ->setErrors($apiResponseData['errors'] ?? [])
                         ->sendApiResponse();
        }

    } catch (\Exception $ex) {
        \Log::error('VPA creation error', [
            'message' => $ex->getMessage(),
            'file' => $ex->getFile(),
            'line' => $ex->getLine(),
            'trace' => $ex->getTraceAsString()
        ]);

        return $response->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR, Response::STATUS_FAILURE)
                     ->setMessage('An error occurred while processing your request')
                     ->sendApiResponse();
    }
}
    public function createQR(Request $request)
    {
        
        try {
            $data = $request->all();
    
            $response = new Response(); // Instantiate the custom response helper
    
        $rules = [
            'bankId'                 => 'required|integer',
            'mobile'                  => 'required|string|regex:/^(\+?\d{1,3}[- ]?)?\d{10}$/',
            'subVPA'                  => 'required|string',
            'txnReferance'            => 'required|string|min:10',
            'txnNote'                 => 'required',
            
        ];
        $validator = Validator::make($data, $rules);
        if ($validator->fails()) {
            return $response->setStatusCode(HttpResponse::HTTP_BAD_REQUEST)
                             ->setMessage('Entered wrong details')
                             ->setErrors($validator->errors())
                             ->sendApiResponse();
        }
        else
        {
 $DataForm=array("apiId"=> "20249",
  "bankId"=>(int) $data['bankId'],
  "subVPA"=>$data['subVPA'],
  "txnReferance"=>$data['txnReferance'],
  "txnNote"=>$data['txnNote'],
"mobile"=>$data['mobile']);
$jsonData= json_encode($DataForm,true);
$responseData=$this->MasterCurl($jsonData);
$dataValue = json_decode($responseData, true);      
 if ($dataValue['status'] && $dataValue['status_code'] === 200) {
    // Process the successful VPA creation
    $payeeVPA = $dataValue['details']['payeeVPA'];
    $merchantId = $dataValue['details']['merchantId'];
    $UPIRefID = $dataValue['details']['UPIRefID'];
    $txnNote = $dataValue['details']['txnNote'];
    $intent_url = $dataValue['details']['intent_url'];
    $updatedIntentUrl = str_replace("PaySprint", "PayNinja", $intent_url);
           $staticQr = new StaticQr();      
           $staticQr->merchant_id = $data['merchant_id'];
           $staticQr->bankId = $data['bankId'];
           $staticQr->subVPA = $payeeVPA;
           $staticQr->txnReferance = $UPIRefID;
           $staticQr->txnNote = $txnNote;
           $staticQr->mobile = $data['mobile'];
           $staticQr->intent_url = $updatedIntentUrl;
           $staticQr->save();
           
    $response->setStatusCode(Response::HTTP_OK, true);
    $response->setApiData([
      'payeeVPA' => $payeeVPA,
      'merchantId' => $merchantId,
      'UPIRefID' => $UPIRefID,
      'txnNote' => $txnNote,
      'intent_url' => $updatedIntentUrl,
    ]);
    $response->setMessage('QR Generated Successfully!');
    return $response->sendApiResponse();
  
 }
 else
 {
 return $responseData; 
  }
}
    } catch (\Exception $ex) {
        $response->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR, Response::STATUS_FAILURE);
        $response->setApiData([
          'error' => $ex,
        ]);
        $response->setMessage('error in backend2');
        return $response->sendApiResponse();
      }
    }
    public function GetVpaAddress(Request $request)
    {
      try {
        $data = $request->all();
        $response = new Response(); 
    $rules = [        
        'mobileNumber' => 'required|string|regex:/^(\+?\d{1,3}[- ]?)?\d{10}$/',
       ];
    $validator = Validator::make($data, $rules);
    if ($validator->fails()) {
        return $response->setStatusCode(HttpResponse::HTTP_BAD_REQUEST)
                         ->setMessage('Entered wrong details')
                         ->setErrors($validator->errors())
                         ->sendApiResponse();
    }
    else
    {
$DataForm=array("apiId"=> "20246",
"bankId"=>(int)2,
"mobileNumber"=>$data['mobileNumber']);
$jsonData= json_encode($DataForm,true);
$responseData=$this->MasterCurl($jsonData);
return $responseData;
}
} catch (\Exception $ex) {
    $response->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR, Response::STATUS_FAILURE);
    $response->setApiData([
      'error' => $ex,
    ]);
    $response->setMessage('error in backend3');
    return $response->sendApiResponse();
  }
}
    public function CallBackResponse(Request $request)
    {
        try {
            $response = new Response();
            $encdata = request()->input('encdata');
            $action='decrypt';
            $key='84f8020f8006de247b808f7645478606';
            $iv='0b88ad32f2ae6a9a';
            $responseData=$this->encrypt_decrypt($action,$encdata, $key,$iv);
            $dataArray = json_decode($responseData, true);
            $payeeVPA = $dataArray['param']['payeeVPA'];
            $vpamerchant_id = MerchantVpa::where('yphubUsername', $payeeVPA)->value('merchant_id');
            $merchant = Merchant::where('id', $vpamerchant_id)->select('qrTransactionCharge','balance')->first();
            $qrTransactionCharge=$merchant->qrTransactionCharge;
            $walletBalance=$merchant->balance;
            $qrTransactionChargeWithGst=$qrTransactionCharge +($qrTransactionCharge * 18/100);
            //VPA created charged
            $CreateBalance=$walletBalance-$qrTransactionChargeWithGst;
            $vpaCreate = new MerchantLedger();      
            $vpaCreate->merchant_id = $vpamerchant_id;
            $vpaCreate->credit = $qrTransactionCharge;
            $vpaCreate->amount = $qrTransactionCharge;
            $vpaCreate->gst = ($qrTransactionCharge*18)/100;
            $vpaCreate->purpose = 'Transactions charged';
            $vpaCreate->total_amount = $qrTransactionChargeWithGst;
            $vpaCreate->running_balance = $CreateBalance;
            if($dataArray['param']['gatewayResponseStatus']=='SUCCESS')
            {
            $vpaCreate->save();
            }
 
            //echo $responseData; exit;
            $staticqrtransactions = new StaticQrTransactions();      
            $staticqrtransactions->merchant_id = $vpamerchant_id;
            $staticqrtransactions->event = $dataArray['param']['event'];
            $staticqrtransactions->gatewayResponseStatus = $dataArray['param']['gatewayResponseStatus'];
            $staticqrtransactions->amount = $dataArray['param']['amount'];
            $staticqrtransactions->gatewayReferenceId = $dataArray['param']['gatewayReferenceId'];
            $staticqrtransactions->payeeVPA = $dataArray['param']['payeeVPA'];
            $staticqrtransactions->gatewayResponseCode = $dataArray['param']['gatewayResponseCode'];
            $staticqrtransactions->payerVPA = $dataArray['param']['payerVPA'];
            $staticqrtransactions->type = $dataArray['param']['type'];
            $staticqrtransactions->transactionTimestamp = $dataArray['param']['transactionTimestamp'];
            $staticqrtransactions->gatewayTransactionId = $dataArray['param']['gatewayTransactionId'];
            $staticqrtransactions->yppReferenceNumber = $dataArray['param']['yppReferenceNumber'];
            $staticqrtransactions->payerName = $dataArray['param']['payerName'];
            $staticqrtransactions->merchantRequestId = $dataArray['param']['merchantRequestId'];
            $staticqrtransactions->gatewayResponseMessage = $dataArray['param']['gatewayResponseMessage'];
            $staticqrtransactions->CustomerName = $dataArray['param']['CustomerName'];
            $staticqrtransactions->CustomerMobileNo = $dataArray['param']['CustomerMobileNo'];
            $staticqrtransactions->txnNote = $dataArray['param']['txnNote'];
            $staticqrtransactions->message = $dataArray['param']['message'];
            $staticqrtransactions->trStatus = $dataArray['param']['trStatus'];
            $staticqrtransactions->responsecode = $dataArray['param']['responsecode'];
            //$staticqrtransactions->event_param = $dataArray['param']['event_param'];
            $staticqrtransactions->txnReferance = $dataArray['param']['txnReferance'];            
            $staticqrtransactions->save();
            
           // print_r($staticqrtransactions);
    } catch (\Exception $ex) {

        $response->setStatusCode(Response::HTTP_INTERNAL_SERVER_ERROR, Response::STATUS_FAILURE);
        $response->setApiData([
          'error' => $ex,
        ]);
        $response->setMessage('error in backend4');
        return $response->sendApiResponse();
      }

    }
    /**
     * Test function to simulate VPA creation
     * Access via: /api/test/create-vpa
     */
    public function testCreateVPA()
    {
        $testData = [
            'bank_id' => 1,
            'settlementAccountNumber' => '1234567890',
            'settlementAccountIfsc' => 'HDFC0000001',
            'bankName' => 'HDFC Bank',
            'businessName' => 'Test Business',
            'mobileNumber' => '9876543210',
            'mcccode' => '9311',
            'settlementAccountName' => 'Test Account',
            'emailId' => 'test@example.com',
            'sellerIdentifier' => 'TEST' . time(),
            'city' => 'Mumbai',
            'district' => 'Mumbai',
            'stateCode' => 'MH',
            'pincode' => '400001',
            'pan' => 'ABCDE1234F',
            'gstNumber' => '27ABCDE1234F1Z5',
            'latitude' => '19.0760',
            'longitude' => '72.8777',
            'addressLine1' => '123 Test Street',
            'addressLine2' => 'Test Area',
            'websiteURL' => 'https://test.com',
            'ownershipType' => 'PROPRIETARY',
            'dOB' => '01/01/1990',
            'dOI' => '01/01/2020',
            'cin' => 'U00000MH2020PTC000000',
            'merchant_id' => 1
        ];

        // Store the test data in session for the next request
        session(['test_vpa_data' => $testData]);
        
        return response()->json([
            'test_mode' => true,
            'message' => 'Use this endpoint with POST to test VPA creation',
            'test_data' => $testData,
            'test_endpoint' => url('/api/test/process-vpa-creation')
        ]);
    }

    /**
     * Process test VPA creation
     */
    public function processTestVPACreation(Request $request)
    {
        try {
            $testData = session('test_vpa_data', []);
            
            if (empty($testData)) {
                throw new \Exception('Test data not found. Please call /api/test/create-vpa first');
            }
            
            // Simulate API response
            $response = [
                'status' => true,
                'status_code' => 200,
                'message' => 'VPA created successfully',
                'details' => [
                    'selleridentifier' => 'SELLER' . time(),
                    'ecollectaccountnumber' => 'ACC' . mt_rand(100000, 999999),
                    'partnerreferencenumber' => 'REF' . mt_rand(1000, 9999),
                    'yphubusername' => 'USER' . mt_rand(1000, 9999),
                    'merchantID' => 'MERCH' . mt_rand(10000, 99999)
                ]
            ];
            
            // Log the test response
            \Log::info('Test VPA Creation Response', $response);
            
            return response()->json($response);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'status_code' => 500,
                'message' => 'Test Error: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    /**
     * MasterCurl function with test mode support
     */
    public function MasterCurl($jsonData)
    {
        // Check if we're in test mode
        if (config('app.env') === 'local' && env('TEST_MODE', false)) {
            $response = $this->processTestVPACreation(new Request());
            return $response->getContent();
        }
        
        // Regular API call
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://uat.sprintnxt.in/services/api/v2/UPIService/UPI',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>$jsonData,
          CURLOPT_HTTPHEADER => array(
            'Client-id: U1BSX05YVF91YXRfOTc3YThmYmJiY2VmNjU4Nw==',
            'Token: +rCaNJ1y4xxwO4ZhDZRhASaeZZFQ1a+nU4TGRYocDIohc0iBYqbO8q4ELHVs0xlxnVEsiA9t1GyWjN/rlsIzdw/lxfjNY1+PznW3k2FtdBsvC9uxi8Us/Z/xoUcvyCWGz8jd1c7KHHDBrIJRgoFXJZ7QH8fZsoKujB89IC1/0xQ55S0m5A2naIFnSKxUgIX6',
            'accept:  application/json',
            'content-type:  application/json',
            'Cookie: AWSALBTG=Zo6JSiEn/ukwYq0CsEcgJAstiZxGvT3I/w+xZNDbtTm7EbShciKfBnahBThT9tGu9yoBRrYdGMMIZSrCkaCa6hI4z0HnhEB87iTQSVbrPfC9xu2KlKTqv5eFaTG4s5zkwyFRyq+Gm1j1BAeR7GM5qXqZBy3BhvZ2Y8kRVmW4qirK; AWSALBTGCORS=Zo6JSiEn/ukwYq0CsEcgJAstiZxGvT3I/w+xZNDbtTm7EbShciKfBnahBThT9tGu9yoBRrYdGMMIZSrCkaCa6hI4z0HnhEB87iTQSVbrPfC9xu2KlKTqv5eFaTG4s5zkwyFRyq+Gm1j1BAeR7GM5qXqZBy3BhvZ2Y8kRVmW4qirK'
          ),
        ]);
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        return $response;
    }

    function encrypt_decrypt($action,$string, $key,$iv)
    {	
    $output = false;
    $encrypt_method = "AES-256-CBC";
    if ($action == 'encrypt') {
        $output = openssl_encrypt($string, $encrypt_method, $key,OPENSSL_RAW_DATA, $iv);
        $output = base64_encode($output);
    } elseif ($action == 'decrypt') {
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key,OPENSSL_RAW_DATA, $iv);
    }
    return $output;
   }

}
