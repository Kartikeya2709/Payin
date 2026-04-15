<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessMerchantCallbackJob;
use App\Services\CPAPIEncryptionService;
use Illuminate\Http\Request;
use Log;

class CallbackController extends Controller
{
    protected $encryptionService;

    public function __construct(CPAPIEncryptionService $encryptionService)
    {
        $this->encryptionService = $encryptionService;
    }
    public function DynamicQrCallback(Request $request)
    {

        $headerKey = $request->header('key');
        $requestData = $request->input('requestData');

        $pg_response = $this->encryptionService->consumeCallback($headerKey, $requestData);
        $data = $pg_response['param'];
        $event = $pg_response['event'];

        ProcessMerchantCallbackJob::dispatch($data, $event);

        return response()->json(['message' => 'Callback processed successfully', 'status' => true]);

    }

    public function testCallbackMerchant(Request $request) {

        Log::info('Test callback merchant called');
        return response()->json(['message' => 'Test callback merchant called', 'status' => true]);
    }
}
