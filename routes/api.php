<?php

use App\Http\Controllers\Api\CallbackController;
use App\Http\Controllers\Api\TestController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth;
use App\Http\Controllers\Api\StaticQrController;
use App\Http\Controllers\Api\PayoutController;
use App\Http\Controllers\Api\WebhookController;
use App\Http\Controllers\PayninjaPayinController;
use App\Http\Controllers\PayinCallbackController;
use App\Http\Controllers\PayinController;
use App\Http\Controllers\Api\PayinApiController;





/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Test routes - only available in local environment
if (app()->environment('local')) {
    Route::prefix('test')->group(function () {
        // Get test data for VPA creation
        Route::get('/create-vpa', [\App\Http\Controllers\Api\StaticQrController::class, 'testCreateVPA']);
        
        // Process test VPA creation
        Route::post('/process-vpa-creation', [\App\Http\Controllers\Api\StaticQrController::class, 'processTestVPACreation']);
        
        // Enable test mode for MasterCurl
        Route::get('/enable-test-mode', function () {
            putenv('TEST_MODE=true');
            return response()->json(['test_mode' => true, 'message' => 'Test mode enabled']);
        });
        
        // Disable test mode
        Route::get('/disable-test-mode', function () {
            putenv('TEST_MODE=false');
            return response()->json(['test_mode' => false, 'message' => 'Test mode disabled']);
        });
    });
}

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('login', [Auth::class, 'login']);
Route::middleware('auth:sanctum')->get('logout', [Auth::class, 'logout']);

// creating /v1/ routes
Route::prefix('staticQr')->group(function () {
Route::post('/callback', [StaticQrController::class, 'CallBackResponse']);
});

// Pay-in webhook (external callback - no middleware)
// Route::post('payin/webhook', [\App\Http\Controllers\Api\PayinController::class, 'webhook']);
// Route::prefix('v1')->group(function () {
//     Route::middleware('merchant.callbacks')->group(function () {
//         Route::post('dynamic-qr/callback', action: [CallbackController::class, 'DynamicQrCallback']);
//     });

    // Route::get('test', [TestController::class, 'index']);
    // Route::middleware('merchant.gateway')->group(function () {
    //     Route::post('/createVpa', [StaticQrController::class, 'create']);
    //     Route::post('/createQR', [StaticQrController::class, 'createQR']);
    //     Route::post('/GetVpaAddress', [StaticQrController::class, 'GetVpaAddress']);
    //     Route::post('dynamic-qr/create', [TransactionController::class, 'createTransaction']);
    //     Route::post('dynamic-qr/status-check', [TransactionController::class, 'statusCheck']);
    // });
    // });

 // Pay-in API     
Route::prefix('payninja/payin')->group(function () {
    Route::post('/create-order', [PayninjaPayinController::class, 'createOrder']);
    Route::post('/create-upi-order', [PayninjaPayinController::class, 'createUpiOrder']);
    Route::post('/check-status', [PayninjaPayinController::class, 'checkStatus']);
    Route::post('/refund', [PayninjaPayinController::class, 'refund']);
});


// Pay-in callback
Route::prefix('payninja/payin')->group(function () {
    Route::post('/callback', [PayinCallbackController::class, 'handleCallback']);
    Route::get('/ordercallback', [PayinCallbackController::class, 'handle']);

});

// Checkout Routes - Now using PayninjaPayinController
Route::prefix('payninja/checkout')->name('payninja.checkout.')->group(function () {
    Route::get('/{orderToken}', [PayninjaPayinController::class, 'showCheckout'])->name('payment');
    Route::post('/generate-upi-qr', [PayninjaPayinController::class, 'generateUpiQr'])->name('generate.upi.qr');
    Route::post('/check-status', [PayninjaPayinController::class, 'checkPaymentStatus'])->name('check.status');
    Route::get('/success/{orderToken}', [PayninjaPayinController::class, 'paymentSuccess'])->name('success');
    Route::get('/failure/{orderToken}', [PayninjaPayinController::class, 'paymentFailure'])->name('failure');
    Route::post('/retry-payment', [PayninjaPayinController::class, 'retryPayment'])->name('retry.payment');
    Route::get('/error', [PayninjaPayinController::class, 'showError'])->name('error');
});



Route::prefix('payin')->group(function () {
    // Payment initiation endpoints
    Route::post('/initiate', [PayinApiController::class, 'initiate'])->middleware('merchant.gateway');
    Route::post('/initiate-upi', [PayinApiController::class, 'initiateUpi'])->middleware('merchant.gateway');
    Route::post('/status', [PayinApiController::class, 'checkStatus'])->middleware('merchant.gateway')->name('api.payin.status');
    Route::post('/refund', [PayinApiController::class, 'refund'])->middleware('merchant.gateway');
    
    Route::post('/webhook', [PayinApiController::class, 'handleWebhook']);
    Route::get('/redirect', [PayinApiController::class, 'handleRedirect'])->middleware('merchant.gateway');
});

// Payout API
        // Route::get('payout/test/{type?}', [PayoutController::class, 'test']);
        // Route::post('payout/fundTransfer', [PayoutController::class, 'fundTransaction']);
        
        // // Pay-in API
        // Route::post('payin/initiate', [\App\Http\Controllers\Api\PayinController::class, 'initiate']);
        // Route::post('payin/check-status', [\App\Http\Controllers\Api\PayinController::class, 'checkStatus']);
        // // Route::post('payout/vpaTranser', [PayoutController::class, 'fundTransaction']);
        // Route::post('payout/transactionStatus', [PayoutController::class, 'fundStatus']);
        // Route::get('account/balance', [PayoutController::class, 'getBalance']);

        // });
    
// });
