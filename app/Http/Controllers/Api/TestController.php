<?php

namespace App\Http\Controllers\Api;

use App\Services\CPAPIEncryptionService;
use App\Services\CPAPIService;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TestController extends Controller
{


    protected $encryptionService;

    public function __construct(CPAPIService $encryptionService)
    {
        $this->encryptionService = $encryptionService;
    }

    public function index()
    {
        $data = [
            'receiver_vpa' => 'cpy.tecninja@fin',
            'amount' => '100',
            'remarks' => 'UPI Collect',
            'refid' => '1234567',
            'expiry' => '5',
            'type' => 'QR'
        ];

        // $data = [
        //     'sender_vpa' => '9999999999@fin',
        //     'sender_name' => 'Money sender',
        //     'sender_mobile' => '9999999999',
        //     'receiver_vpa' => 'cpy.tecninja@fin',
        //     'amount' => '100',
        //     'remarks' => 'UPI Collect',
        //     'refid' => '1234567',
        //     'expiry' => '5'
        // ];

        $response = $this->encryptionService->dynamicQR($data);
        // $response = $this->encryptionService->initiateCollect($data);
        return response()->json($response);
    }
}
