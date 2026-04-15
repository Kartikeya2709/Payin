<?php

use App\Http\Controllers\Api\PayoutController;
use App\Http\Controllers\Backend\Merchant;
use App\Http\Controllers\Backend\Referral;
use App\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserAuth;
use App\Http\Controllers\Backend\Users;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Backend\Master;
use App\Http\Controllers\Backend\Setting;
use App\Http\Controllers\Common;
use App\Http\Controllers\Report\MerchantReport;
use App\Http\Controllers\Backend\Dashboard;
use App\Http\Controllers\Backend\LoginLogController;
use App\Http\Controllers\Backend\Reports;
use App\Http\Controllers\Backend\Notification;
use App\Http\Controllers\Backend\LogViewerController;
use App\Http\Controllers\Backend\TableViewerController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('auth-login', function () {
    if(Auth::check()) {
        return redirect('backend');
    }
    return view('auth-login');
});
Route::get("/", function() {
    return redirect('auth-login');
});
Route::post('authenticate', [UserAuth::class, 'authenticate']);
Route::get('logout', [UserAuth::class, 'logout']);
Route::get('auth-forgot', function () {
    return view('auth-forgot');
});
Route::match(['get', 'post'],'auth-reset', [UserAuth::class, 'authReset']);
Route::post('auth-reset-process', [UserAuth::class, 'authResetProcess']);
Route::get('send_otp', [UserAuth::class, 'sendOTP']);
Route::match(['get', 'post'],'validateLogin', [UserAuth::class, 'validateLogin']);
Route::match(['get', 'post'], 'validateAuth', [UserAuth::class, 'validateAuth']);

Route::middleware(['auth'])->group(function() {
    Route::prefix('backend')->group(function () {
        Route::get('/', function () {
            return view('backend.dashboard');
        })->name('backend.dashboard')->middleware('checkAccess');       
        Route::prefix('report')->group(function() {
            Route::get('merchants_payouts', [MerchantReport::class, 'payouts_a'])->middleware('checkAccess');
            Route::get('merchants_wallet_ledger', [MerchantReport::class, 'walletLedger_a'])->middleware('checkAccess');
            Route::get('earningOnPayouts', [Reports::class, 'earningOnPayouts'])->middleware('checkAccess');
            Route::get('gst', [Reports::class, 'gst'])->middleware('checkAccess');
        });
        Route::get('getSummary', [Dashboard::class, 'getSummary']);
        Route::get('getDateWiseChartData', [Dashboard::class, 'getDateWiseChartData']);
        Route::get('getWalletLeder', [Dashboard::class, 'getWalletLeder']);
        Route::get('getMerchantSummary', [Dashboard::class, 'getMerchantSummary']);
        Route::prefix('user')->group(function () {
            Route::get('list', [Users::class, 'index'])->middleware('checkAccess');
            Route::post('add', [Users::class, 'add_user'])->middleware('checkAccess');
            Route::get('editForm/{id}', [Users::class, 'getEditUserForm']);
            Route::post('edit', [Users::class, 'edit_user'])->middleware('checkAccess');
            Route::get('approve/{id}', [Users::class, 'approve_user'])->middleware('checkAccess');
            Route::get('delete/{id}', [Users::class, 'delete_user'])->middleware('checkAccess');
            Route::get('roles', [Users::class, 'roles'])->middleware('checkAccess');
        });
        Route::prefix('role')->group(function() {
            Route::post('add', [Users::class, 'add_role'])->middleware('checkAccess');
            Route::post('edit', [Users::class, 'edit_role'])->middleware('checkAccess');
        });

        // merchants routes -> add, edit, list
        Route::prefix('merchants')->group(function() {
            Route::get('lists', [Merchant::class, 'index'])->middleware('checkAccess');
            Route::post('add', [Merchant::class, 'add_merchant'])->middleware('checkAccess');
            Route::match(['get', 'post'], 'edit/{id}', [Merchant::class, 'edit_merchant'])->middleware('checkAccess');
            Route::get('approve/{id}', [Merchant::class, 'approve'])->middleware('checkAccess');
            Route::get('view/{id}', [Merchant::class, 'view_merchant'])->middleware('checkAccess');
            Route::get('topup_request_list',  [Merchant::class, 'topup_request_list'])->middleware('checkAccess');
            Route::post('topup_request_add',  [Merchant::class, 'topup_request_add'])->middleware('checkAccess');
            Route::match(['get', 'post'], 'topup_request_edit/{id}',  [Merchant::class, 'topup_request_edit'])->middleware('checkAccess');
            Route::match(['get', 'post'], 'topup_request_edit/{id}',  [Merchant::class, 'topup_request_edit'])->middleware('checkAccess');
            Route::get('topup_request_approve/{id}', [Merchant::class, 'topup_request_approve'])->middleware('checkAccess');
            Route::get('topup_request_reject/{id}', [Merchant::class, 'topup_request_reject'])->middleware('checkAccess');
            Route::get('change_state/{id}/{state}', [Merchant::class, 'change_state'])->middleware('checkAccess');
            Route::get('change_wallet_status/{id}/{status}', [Merchant::class, 'change_wallet_status']);
            Route::get('payouts',  [Merchant::class, 'getTrans'])->middleware('checkAccess');
            Route::get('passbook',  [Merchant::class, 'passbook'])->middleware('checkAccess');
            Route::get('reverse_wallet',  [Merchant::class, 'reverse_wallet'])->middleware('checkAccess');
            Route::post('reverse_wallet_store',  [Merchant::class, 'reverse_wallet_store'])->middleware('checkAccess');
            Route::get('reverse_wallet_approve/{id}',  [Merchant::class, 'reverse_wallet_approve'])->middleware('checkAccess');
            Route::get('reverse_wallet_cancel/{id}',  [Merchant::class, 'reverse_wallet_cancel'])->middleware('checkAccess');
        });
        Route::prefix('referral')->group(function() {
            Route::get('lists', [Referral::class, 'index'])->middleware('checkAccess');
            Route::post('add', [Referral::class, 'add_referral'])->middleware('checkAccess');
            Route::get('edit/{id}', [Referral::class, 'getEditMerchantForm'])->middleware('checkAccess');
            Route::post('edit', [Referral::class, 'edit_referral'])->middleware('checkAccess');
            Route::get('reset_password',[Referral::class, 'reset_password'])->middleware('checkAccess');
        });
        Route::prefix('master')->group(function() {
            Route::get('package', [Master::class, 'package'])->middleware('checkAccess');
            Route::post('package/add', [Master::class, 'add_package'])->middleware('checkAccess');
            Route::get('package/edit/{id}', [Master::class, 'getEditPackageForm'])->middleware('checkAccess');
            Route::post('package/edit', [Master::class, 'edit_package'])->middleware('checkAccess');
            Route::get('documents', [Master::class, 'documents'])->middleware('checkAccess');
            Route::post('document/add', [Master::class, 'add_document'])->middleware('checkAccess');
            Route::get('document/edit/{id}', [Master::class, 'getEditDocumentForm'])->middleware('checkAccess');
            Route::post('document/edit', [Master::class, 'edit_document'])->middleware('checkAccess');
            Route::get('company_types', [Master::class, 'company_types'])->middleware('checkAccess');
            Route::post('company_type/add', [Master::class, 'add_company_type'])->middleware('checkAccess');
            Route::get('company_type/edit/{id}', [Master::class, 'getEditCompanyTypeForm'])->middleware('checkAccess');
            Route::post('company_type/edit', [Master::class, 'edit_company_type'])->middleware('checkAccess');
            Route::get('banks', [Master::class, 'banks'])->middleware('checkAccess');
            Route::post('bank/add', [Master::class, 'add_bank'])->middleware('checkAccess');
            Route::get('bank/edit/{id}', [Master::class, 'getEditBankForm'])->middleware('checkAccess');
            Route::post('bank/edit', [Master::class, 'edit_bank'])->middleware('checkAccess');
            Route::get('payout_partners', [Master::class, 'payout_partners'])->middleware('checkAccess');
            Route::post('payout_partner/add', [Master::class, 'add_payout_partner'])->middleware('checkAccess');
            Route::match(['get', 'post'], 'payout_partner/edit/{id}', [Master::class, 'edit_payout_partner'])->middleware('checkAccess');
            Route::get('setting/slags', [Setting::class, 'slags'])->middleware('checkAccess');
            Route::post('setting/slag/add', [Setting::class, 'add_slag'])->middleware('checkAccess');
            Route::match(['get', 'post'],'setting/slag/edit/{id}', [Setting::class, 'edit_slag'])->middleware('checkAccess');
            Route::get('setting/slag/destroy/{id}', [Setting::class, 'destroy_slag'])->middleware('checkAccess');
        });
        Route::get('user/profile',  [Users::class, 'profile']);
        Route::post('user/update_personal_info', [Users::class, 'update_personal_info']);
        Route::post('user/password_reset', [Users::class, 'password_reset']);
        Route::get('notifications', [Notification::class, 'index']);
        Route::get('notification/access', [Notification::class, 'notification_access']);
        Route::post('notification/access/save', [Notification::class, 'notification_access_save']);
        Route::get('login/logs', [LoginLogController::class, 'index']);
        Route::get('payout/status_check/{id}',  [PayoutController::class, 'status_check']);
        Route::get('table-viewer', [TableViewerController::class, 'index'])->name('table.viewer')->middleware('checkAccess');
        Route::post('fetch-table-data', [TableViewerController::class, 'fetchData'])->name('fetch.table.data')->middleware('checkAccess');
        Route::get('logs', [LogViewerController::class, 'index'])->name('logs.index')->middleware('checkAccess');
        Route::get('logs/view', [LogViewerController::class, 'view'])->name('logs.view')->middleware('checkAccess');
        
        // Pay-in Management Routes
        Route::prefix('payin')->name('backend.payin.')->group(function() {
            Route::get('/', [\App\Http\Controllers\Backend\PayinController::class, 'index'])->name('index')->middleware('checkAccess');
            Route::get('/list', [\App\Http\Controllers\Backend\PayinController::class, 'index'])->name('list')->middleware('checkAccess');
            Route::get('/{payin}', [\App\Http\Controllers\Backend\PayinController::class, 'show'])->name('show')->middleware('checkAccess');
            Route::get('/export/csv', [\App\Http\Controllers\Backend\PayinController::class, 'export'])->name('export')->middleware('checkAccess');
            Route::get('/analytics/data', [\App\Http\Controllers\Backend\PayinController::class, 'analytics'])->name('analytics')->middleware('checkAccess');
        });
        
        // Pay-in Gateway Management Routes
        Route::prefix('payin-gateways')->name('backend.payin.gateways.')->group(function() {
            Route::get('/', [\App\Http\Controllers\Backend\PayinGatewayController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Backend\PayinGatewayController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Backend\PayinGatewayController::class, 'store'])->name('store');
            Route::get('/{gateway}/edit', [\App\Http\Controllers\Backend\PayinGatewayController::class, 'edit'])->name('edit');
            Route::put('/{gateway}', [\App\Http\Controllers\Backend\PayinGatewayController::class, 'update'])->name('update');
            Route::post('/{gateway}/set-default', [\App\Http\Controllers\Backend\PayinGatewayController::class, 'setDefault'])->name('set-default');
            Route::get('/{gateway}/{status}/toggle-status', [\App\Http\Controllers\Backend\PayinGatewayController::class, 'toggleStatus'])->name('toggle-status');
            Route::delete('/{gateway}', [\App\Http\Controllers\Backend\PayinGatewayController::class, 'destroy'])->name('destroy');
        });    
        
        Route::get('/backend/payin/gateways/{id}/test', [PayinGatewayController::class, 'testGatewayApi'])->name('backend.payin.gateways.test');
        // Pay-in Management Routes
        Route::prefix('payin-management')->name('backend.payin.management.')->group(function() {
            Route::get('/', [\App\Http\Controllers\Backend\PayinManagementController::class, 'index'])->name('index')->middleware('checkAccess');
            
            // Order management
            Route::get('/orders/{id}', [\App\Http\Controllers\Backend\PayinManagementController::class, 'showOrder'])->name('orders.show')->middleware('checkAccess');
            
            // Transaction management
            Route::get('/transactions/{id}', [\App\Http\Controllers\Backend\PayinManagementController::class, 'showTransaction'])->name('transactions.show')->middleware('checkAccess');
            
            // Refund management
            Route::get('/refund/{id}', [\App\Http\Controllers\Backend\PayinManagementController::class, 'showRefund'])->name('refunds.show')->middleware('checkAccess');
            Route::post('/refund/{id}/status', [\App\Http\Controllers\Backend\PayinManagementController::class, 'checkRefundStatus'])->name('refunds.status')->middleware('checkAccess');
            Route::post('/refund/{id}/retry', [\App\Http\Controllers\Backend\PayinManagementController::class, 'retryRefund'])->name('refunds.retry')->middleware('checkAccess');
            Route::get('/refund/{id}/receipt', [\App\Http\Controllers\Backend\PayinManagementController::class, 'downloadRefundReceipt'])->name('refunds.receipt')->middleware('checkAccess');
            Route::get('/refunds/export', [\App\Http\Controllers\Backend\PayinManagementController::class, 'exportRefunds'])->name('refunds.export')->middleware('checkAccess');
            
            // Callback management
            Route::get('/callback/{id}', [\App\Http\Controllers\Backend\PayinManagementController::class, 'showCallback'])->name('callbacks.show')->middleware('checkAccess');
            Route::post('/callback/{id}/retry', [\App\Http\Controllers\Backend\PayinManagementController::class, 'retryCallback'])->name('callbacks.retry')->middleware('checkAccess');
            Route::get('/callback/{id}/payload', [\App\Http\Controllers\Backend\PayinManagementController::class, 'getCallbackPayload'])->name('callbacks.payload')->middleware('checkAccess');
            Route::get('/callback/{id}/response', [\App\Http\Controllers\Backend\PayinManagementController::class, 'getCallbackResponse'])->name('callbacks.response')->middleware('checkAccess');
            Route::get('/callbacks/export', [\App\Http\Controllers\Backend\PayinManagementController::class, 'exportCallbacks'])->name('callbacks.export')->middleware('checkAccess');
            // Disabled callback stats endpoint
            Route::get('/callbacks/stats', [\App\Http\Controllers\Backend\PayinManagementController::class, 'getCallbackStatsAjax'])->name('callbacks.stats')->middleware('checkAccess');
            
            // Status check management
            Route::get('/status-check/{id}', [\App\Http\Controllers\Backend\PayinManagementController::class, 'showStatusCheck'])->name('status.show')->middleware('checkAccess');
            Route::get('/export-status/{orderId}', [\App\Http\Controllers\Backend\PayinManagementController::class, 'exportStatusReport'])->name('status.export')->middleware('checkAccess');
        });
    });
    Route::get('districts/{state_code}', [Common::class, 'districts']);
    Route::get('states', [Common::class, 'states']);
    Route::get('notification/read/{id?}', [Common::class, 'notification_read']);
});

  // Payin routes
  Route::get('payin/refunded', [\App\Http\Controllers\Backend\PayinController::class, 'statusChecker'])
  ->name('admin.payin.refunded');
  
  Route::get('payin/{id}', [\App\Http\Controllers\Backend\PayinController::class, 'show'])
  ->name('backend.payin.show');
  Route::post('check-status', [\App\Http\Controllers\Backend\PayinController::class, 'checkStatus'])
  ->name('backend.payin.check-status');

  // Payin Status Checker
  Route::prefix('backend/payin')->name('backend.payin.')->group(function() {
    Route::get('status/checker', [\App\Http\Controllers\Backend\PayinController::class, 'statusChecker'])
        ->name('status.checker');
   
});


// Pay-in Checkout Routes (Public Access)
Route::prefix('payin')->name('payin.')->group(function() {
    Route::get('/checkout/{txn_id}', [\App\Http\Controllers\PayinCheckoutController::class, 'checkout'])->name('checkout');
    Route::get('/status/{txn_id}', [\App\Http\Controllers\PayinCheckoutController::class, 'checkStatus'])->name('status');
    Route::get('/success/{payin}', [\App\Http\Controllers\PayinCheckoutController::class, 'showSuccess'])->name('success');
    Route::get('/failure/{payin}', [\App\Http\Controllers\PayinCheckoutController::class, 'showFailure'])->name('failure');
    Route::any('/redirect/{txn_id}', [\App\Http\Controllers\PayinCheckoutController::class, 'handleRedirect'])->name('redirect');
});

// Merchant Pay-in Routes
Route::prefix('merchant')->middleware('auth:merchant')->name('merchant.')->group(function() {
    Route::prefix('payin')->name('payin.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Merchant\PayinController::class, 'index'])->name('index');
        Route::get('/export', [\App\Http\Controllers\Merchant\PayinController::class, 'export'])->name('export');
        
        // Static routes should come before parameterized routes
        Route::get('/checkout', [\App\Http\Controllers\Merchant\PayinController::class, 'checkout'])->name('checkout');
        Route::get('/settings', [\App\Http\Controllers\Merchant\PayinController::class, 'settings'])->name('settings');
        Route::post('/settings', [\App\Http\Controllers\Merchant\PayinController::class, 'updateSettings'])->name('settings.update');
        Route::get('/custom-page', [\App\Http\Controllers\Merchant\PayinController::class, 'customPage'])->name('custom-page');
        Route::post('/custom-page', [\App\Http\Controllers\Merchant\PayinController::class, 'updateCustomPage'])->name('custom-page.update');
        
        // Gateway management routes for merchants
        Route::get('/gateways', [\App\Http\Controllers\Merchant\PayinController::class, 'gateways'])->name('gateways');
        Route::get('/gateways/{gateway}/details', [\App\Http\Controllers\Merchant\PayinController::class, 'gatewayDetails'])->name('gateways.details');
        
        // Merchant Payin Analytics
        Route::get('/analytics', [\App\Http\Controllers\Merchant\PayinController::class, 'analytics'])->name('analytics');
        
        // Parameterized routes should come last
        Route::get('/{payin}', [\App\Http\Controllers\Merchant\PayinController::class, 'show'])->name('show');
    });
});
