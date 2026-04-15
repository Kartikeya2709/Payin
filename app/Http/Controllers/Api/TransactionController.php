<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Transaction;
use App\Services\CPAPIService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TransactionController extends Controller
{


    protected $encryptionService;

    public function __construct(CPAPIService $encryptionService)
    {
        $this->encryptionService = $encryptionService;
    }


    public function createTransaction(StoreTransactionRequest $request) {
        // use the StoreTransactionRequest to validate the request
        
        $merchantId = $request->input('merchant_id');
        $validatedData = $request->validated();

        // steps
        // validate that the ref_id is unique for the merchant

        // check the ref_id
        $hasRefId = Transaction::where('merchant_id', $merchantId)
            ->where('merchant_ref_id', $validatedData['ref_id'])
            ->exists();

        if ($hasRefId) {
            return response()->json(['message' => 'Duplicate reference ID. Reference ID must be unique for each transaction.'], 400);
        }

        // create uuid for the utr
        $utr = \Str::uuid();

        $ref_id = 'PN_' . $merchantId . '_' . $validatedData['ref_id'];
        $merchant_ref_id = $validatedData['ref_id'];

        $transaction = Transaction::create(
            [
                'merchant_id' => $merchantId,
                'amount' => $validatedData['amount'],
                'ref_id' => $ref_id,
                'merchant_ref_id' => $merchant_ref_id,
                'status' => 'pending',
                'utr' => $utr,
                'expiry_in_minutes' => $validatedData['expiry'] ?? 5,
                'remarks' => $validatedData['remarks'] ?? null,
                'udf1' => $validatedData['udf1'] ?? null,
                'udf2' => $validatedData['udf2'] ?? null,
                'udf3' => $validatedData['udf3'] ?? null,
                'udf4' => $validatedData['udf4'] ?? null,
                'udf5' => $validatedData['udf5'] ?? null,
            ]
        );

        $data = [
            'receiver_vpa' => 'cpy.tecninja@fin',
            'amount' => $transaction->amount,
            'remarks' => $transaction->remarks,
            'refid' => $transaction->ref_id,
            'expiry' => $transaction->expiry_in_minutes,
            'type' => 'QR'
        ];

        // call api to dynamic qr
        $response = $this->encryptionService->dynamicQR($data);
        // $response = [
        //     'data' => [
        //         'qr' => 'https://www.qrstuff.com/images/default_qrcode.png'
        //     ]
        // ];

        if(!isset($response['error'])) {
            $qr = $response['data']['qr'];
            // update the transaction with qr
            $transaction->qr = $qr;
            $transaction->status = 'success';
            $transaction->save();
        } else {
            // update the transaction with error
            $transaction->status = 'failed';
            $transaction->save();
        }
        
        // lets return the response

        return response()->json([
            'message' => 'Transaction created', 
            'status' => true,
            'data' => [
                'refid' => $transaction->merchant_ref_id,
                'txnid' => $transaction->id,
                'amount' => number_format($transaction->amount, 2),
                'status' => $transaction->status,
                'qr' => $transaction->qr,
                'expiry' => $transaction->expiry_in_minutes,
                'utr' => $transaction->utr, // Can be empty or set based on UTR generation
                'msg' => 'Transaction initiated successfully'
            ]
        ], 201);
    }

    public function statusCheck(Request $request) {

        var_dump($request->input('merchant_id'));

        $merchantId = $request->input('merchant_id');
        $refId = $request->input('ref_id');

        $transaction = Transaction::where('merchant_id', $merchantId)
            ->where('merchant_ref_id', $refId)
            ->first();

        if (!$transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        return response()->json([
            'message' => 'Transaction Details',
            'status' => true,
            'data' => [
                'refid' => $transaction->merchant_ref_id,
                'txnid' => $transaction->id,
                'amount' => number_format($transaction->amount, 2),
                'status' => $transaction->status,
                'utr' => $transaction->utr,
                'qr' => $transaction->qr,
                'expires_at' => $transaction->created_at->addMinutes($transaction->expiry_in_minutes)->format('Y-m-d H:i:s'),
                'msg' => 'Transaction details fetched successfully'
            ]
        ]);
    }
}
