<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PayinPermissionsSeeder extends Seeder
{
    public function run(): void
    {

        $permissions = [
            [
                'id' => 1,
                'name' => 'Dashboard',
                'slag' => 'backend',
                'icon' => 'bx-home-circle',
                'parent_id' => null,
                'is_visible' => 1,
                'sort_order' => 0,
                'deleted_at' => null,
            ],
            [
                'id' => 2,
                'name' => 'Users',
                'slag' => 'Users',
                'icon' => 'bx-user',
                'parent_id' => null,
                'is_visible' => 1,
                'sort_order' => 0,
                'deleted_at' => null,
            ],
            [
                'id' => 3,
                'name' => 'Lists',
                'slag' => 'backend/user/list',
                'icon' => null,
                'parent_id' => 2,
                'is_visible' => 1,
                'sort_order' => 0,
                'deleted_at' => null,
            ],
            [
                'id' => 4,
                'name' => 'Role Permissions',
                'slag' => 'backend/user/roles',
                'icon' => null,
                'parent_id' => 2,
                'is_visible' => 1,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 5,
                'name' => 'User Add',
                'slag' => 'backend/user/add',
                'icon' => null,
                'parent_id' => 3,
                'is_visible' => 0,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 6,
                'name' => 'User Edit',
                'slag' => 'backend/user/edit',
                'icon' => null,
                'parent_id' => 3,
                'is_visible' => 0,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 7,
                'name' => 'User delete',
                'slag' => 'backend/user/delete/{id}',
                'icon' => null,
                'parent_id' => 3,
                'is_visible' => 0,
                'sort_order' => 3,
                'deleted_at' => null,
            ],
            [
                'id' => 8,
                'name' => 'User approve',
                'slag' => 'backend/user/approve/{id}',
                'icon' => null,
                'parent_id' => 3,
                'is_visible' => 0,
                'sort_order' => 4,
                'deleted_at' => null,
            ],
            [
                'id' => 9,
                'name' => 'Role Add',
                'slag' => 'backend/role/add',
                'icon' => null,
                'parent_id' => 4,
                'is_visible' => 0,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 10,
                'name' => 'Role Edit',
                'slag' => 'backend/role/edit',
                'icon' => null,
                'parent_id' => 4,
                'is_visible' => 0,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 11,
                'name' => 'Merchant',
                'slag' => 'Merchant',
                'icon' => 'bx-user',
                'parent_id' => null,
                'is_visible' => 1,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 12,
                'name' => 'Referral',
                'slag' => 'backend/referral/lists',
                'icon' => 'bx-user',
                'parent_id' => null,
                'is_visible' => 1,
                'sort_order' => 0,
                'deleted_at' => null,
            ],
            [
                'id' => 14,
                'name' => 'Referral Add',
                'slag' => 'backend/referral/add',
                'icon' => null,
                'parent_id' => 12,
                'is_visible' => 0,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 15,
                'name' => 'Referral Edit',
                'slag' => 'backend/referral/edit',
                'icon' => null,
                'parent_id' => 12,
                'is_visible' => 0,
                'sort_order' => 3,
                'deleted_at' => null,
            ],
            [
                'id' => 16,
                'name' => 'Master',
                'slag' => 'Master',
                'icon' => 'bx-cog',
                'parent_id' => null,
                'is_visible' => 1,
                'sort_order' => 0,
                'deleted_at' => null,
            ],
            [
                'id' => 17,
                'name' => 'Package',
                'slag' => 'backend/master/package',
                'icon' => null,
                'parent_id' => 16,
                'is_visible' => 1,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 18,
                'name' => 'Documents',
                'slag' => 'backend/master/documents',
                'icon' => null,
                'parent_id' => 16,
                'is_visible' => 1,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 19,
                'name' => 'Company Type',
                'slag' => 'backend/master/company_types',
                'icon' => null,
                'parent_id' => 16,
                'is_visible' => 1,
                'sort_order' => 3,
                'deleted_at' => null,
            ],
            [
                'id' => 20,
                'name' => 'Bank',
                'slag' => 'backend/master/banks',
                'icon' => null,
                'parent_id' => 16,
                'is_visible' => 1,
                'sort_order' => 4,
                'deleted_at' => null,
            ],
            [
                'id' => 21,
                'name' => 'Package Add',
                'slag' => 'backend/master/package/add',
                'icon' => null,
                'parent_id' => 17,
                'is_visible' => 0,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 22,
                'name' => 'Package Edit',
                'slag' => 'backend/master/package/edit',
                'icon' => null,
                'parent_id' => 17,
                'is_visible' => 0,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 23,
                'name' => 'Document Add',
                'slag' => 'backend/master/document/add',
                'icon' => null,
                'parent_id' => 18,
                'is_visible' => 0,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 24,
                'name' => 'Document Edit',
                'slag' => 'backend/master/document/edit',
                'icon' => null,
                'parent_id' => 18,
                'is_visible' => 0,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 25,
                'name' => 'Company Type Add ',
                'slag' => 'backend/master/company_type/add',
                'icon' => null,
                'parent_id' => 19,
                'is_visible' => 0,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 26,
                'name' => 'Company Type Edit',
                'slag' => 'backend/master/company_type/edit',
                'icon' => null,
                'parent_id' => 19,
                'is_visible' => 0,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 27,
                'name' => 'Bank Add',
                'slag' => 'backend/master/bank/add',
                'icon' => null,
                'parent_id' => 20,
                'is_visible' => 0,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 28,
                'name' => 'Bank Edit',
                'slag' => 'backend/master/bank/edit',
                'icon' => null,
                'parent_id' => 20,
                'is_visible' => 0,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 29,
                'name' => 'Merchant Add',
                'slag' => 'backend/merchants/add',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 30,
                'name' => 'Merchant Edit',
                'slag' => 'backend/merchants/edit/{id}',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 31,
                'name' => 'Merchant Approve',
                'slag' => 'backend/merchants/approve/{id}',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 3,
                'deleted_at' => null,
            ],
            [
                'id' => 32,
                'name' => 'Merchant View',
                'slag' => 'backend/merchants/view/{id}',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 4,
                'deleted_at' => null,
            ],
            [
                'id' => 33,
                'name' => 'Topup Request',
                'slag' => 'backend/merchants/topup_request_list',
                'icon' => null,
                'parent_id' => 11,
                'is_visible' => 1,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 34,
                'name' => 'Lists',
                'slag' => 'backend/merchants/lists',
                'icon' => null,
                'parent_id' => 11,
                'is_visible' => 1,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 35,
                'name' => 'Topup Request Approve',
                'slag' => 'backend/merchants/topup_request_approve/{id}',
                'icon' => null,
                'parent_id' => 33,
                'is_visible' => 0,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 36,
                'name' => 'Topup Request Add',
                'slag' => 'backend/merchants/topup_request_add',
                'icon' => null,
                'parent_id' => 33,
                'is_visible' => 0,
                'sort_order' => 3,
                'deleted_at' => null,
            ],
            [
                'id' => 37,
                'name' => 'Topup Request Edit',
                'slag' => 'backend/merchants/topup_request_edit/{id}',
                'icon' => null,
                'parent_id' => 33,
                'is_visible' => 0,
                'sort_order' => 4,
                'deleted_at' => null,
            ],
            [
                'id' => 38,
                'name' => 'Topup Request Reject',
                'slag' => 'backend/merchants/topup_request_reject/{id}',
                'icon' => null,
                'parent_id' => 33,
                'is_visible' => 0,
                'sort_order' => 5,
                'deleted_at' => null,
            ],
            [
                'id' => 39,
                'name' => 'Merchant Active|Inative',
                'slag' => 'backend/merchants/change_state/{id}/{state}',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 5,
                'deleted_at' => null,
            ],
            [
                'id' => 40,
                'name' => 'Slag',
                'slag' => 'backend/master/setting/slags',
                'icon' => null,
                'parent_id' => 16,
                'is_visible' => 1,
                'sort_order' => 6,
                'deleted_at' => null,
            ],
            [
                'id' => 41,
                'name' => 'Slag Add',
                'slag' => 'backend/master/setting/slag/add',
                'icon' => null,
                'parent_id' => 40,
                'is_visible' => 0,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 42,
                'name' => 'Slag Edit',
                'slag' => 'backend/master/setting/slag/edit/{id}',
                'icon' => null,
                'parent_id' => 40,
                'is_visible' => 0,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 43,
                'name' => 'Slag Delete',
                'slag' => 'backend/master/setting/slag/destroy/{id}',
                'icon' => null,
                'parent_id' => 40,
                'is_visible' => 0,
                'sort_order' => 3,
                'deleted_at' => null,
            ],
            [
                'id' => 44,
                'name' => 'Payout Partners',
                'slag' => 'backend/master/payout_partners',
                'icon' => 'bx:store',
                'parent_id' => 16,
                'is_visible' => 1,
                'sort_order' => 5,
                'deleted_at' => null,
            ],
            [
                'id' => 45,
                'name' => 'Payout Partner Add',
                'slag' => 'backend/master/payout_partner/add',
                'icon' => null,
                'parent_id' => 44,
                'is_visible' => 0,
                'sort_order' => 0,
                'deleted_at' => null,
            ],
            [
                'id' => 46,
                'name' => 'Payout Partner Edit',
                'slag' => 'backend/master/payout_partner/edit/{id}',
                'icon' => null,
                'parent_id' => 44,
                'is_visible' => 0,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 47,
                'name' => 'Merchant IPs Add',
                'slag' => 'Merchant IPs Add',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 49,
                'name' => 'Merchant API Add',
                'slag' => 'Merchant API Add',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 50,
                'name' => 'Merchant Package Add',
                'slag' => 'Merchant Package Add',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 3,
                'deleted_at' => null,
            ],
            [
                'id' => 51,
                'name' => 'Merchant Assign Payout Partner',
                'slag' => 'Merchant Assign Payout Partner',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 4,
                'deleted_at' => null,
            ],
            [
                'id' => 52,
                'name' => 'Merchant IPs View',
                'slag' => 'Merchant IPs View',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 5,
                'deleted_at' => null,
            ],
            [
                'id' => 55,
                'name' => 'Merchant API View',
                'slag' => 'Merchant API View',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 6,
                'deleted_at' => null,
            ],
            [
                'id' => 56,
                'name' => 'Merchant Package View',
                'slag' => 'Merchant Package View',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 7,
                'deleted_at' => null,
            ],
            [
                'id' => 57,
                'name' => 'Merchant Assign Payout Partner View',
                'slag' => 'Merchant Assign Payout Partner View',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 8,
                'deleted_at' => null,
            ],
            [
                'id' => 58,
                'name' => 'Merchants Payouts',
                'slag' => 'backend/merchants/payouts',
                'icon' => null,
                'parent_id' => 11,
                'is_visible' => 1,
                'sort_order' => 3,
                'deleted_at' => null,
            ],
            [
                'id' => 59,
                'name' => 'Earning On PayIns',
                'slag' => 'backend/report/earningOnPayouts',
                'icon' => null,
                'parent_id' => 60,
                'is_visible' => 1,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 60,
                'name' => 'Reports',
                'slag' => 'Backend Report',
                'icon' => 'bx-pie-chart-alt-2',
                'parent_id' => null,
                'is_visible' => 1,
                'sort_order' => 20,
                'deleted_at' => null,
            ],
            [
                'id' => 61,
                'name' => 'Merchant Referral Assign',
                'slag' => 'Merchant Referral Assign',
                'icon' => null,
                'parent_id' => 34,
                'is_visible' => 0,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
            [
                'id' => 62,
                'name' => 'Passbook',
                'slag' => 'backend/merchants/passbook',
                'icon' => null,
                'parent_id' => 11,
                'is_visible' => 1,
                'sort_order' => 4,
                'deleted_at' => null,
            ],
            [
                'id' => 63,
                'name' => 'Notification',
                'slag' => 'backend/notifications',
                'icon' => 'bx-bell',
                'parent_id' => null,
                'is_visible' => 1,
                'sort_order' => 9,
                'deleted_at' => null,
            ],
            [
                'id' => 64,
                'name' => 'GST',
                'slag' => 'backend/report/gst',
                'icon' => null,
                'parent_id' => 60,
                'is_visible' => 1,
                'sort_order' => 2,
                'deleted_at' => null,
            ],
            [
                'id' => 65,
                'name' => 'Notification access',
                'slag' => 'backend/notification/access',
                'icon' => null,
                'parent_id' => 16,
                'is_visible' => 1,
                'sort_order' => 7,
                'deleted_at' => null,
            ],
            [
                'id' => 66,
                'name' => 'Login history',
                'slag' => 'backend/login/logs',
                'icon' => 'bx-history',
                'parent_id' => 60,
                'is_visible' => 1,
                'sort_order' => 3,
                'deleted_at' => null,
            ],
            [
                'id' => 67,
                'name' => 'Table Viwer',
                'slag' => 'backend/table-viewer',
                'icon' => null,
                'parent_id' => 60,
                'is_visible' => 1,
                'sort_order' => 4,
                'deleted_at' => null,
            ],
            [
                'id' => 68,
                'name' => 'Laravel Logs',
                'slag' => 'backend/logs',
                'icon' => null,
                'parent_id' => 60,
                'is_visible' => 1,
                'sort_order' => 5,
                'deleted_at' => null,
            ],
            [
                'id' => 69,
                'name' => 'Download Passbook',
                'slag' => 'backend/report/merchants_wallet_ledger',
                'icon' => null,
                'parent_id' => 62,
                'is_visible' => 0,
                'sort_order' => 1,
                'deleted_at' => null,
            ],
        ];

        // Insert permissions in batches for better performance
        $chunks = array_chunk($permissions, 50);
        foreach ($chunks as $chunk) {
            DB::table('role_permission')->insertOrIgnore($chunk);
        }

        // Main Pay-in Management menu
        $existingPayin = DB::table('role_permission')->where('slag', 'backend/payin')->first();
        if ($existingPayin) {
            $payinParentId = $existingPayin->id;
        } else {
            $payinParentId = DB::table('role_permission')->insertGetId([
                'name' => 'Pay-in Management',
                'slag' => 'backend/payin',
                'icon' => 'bx-credit-card',
                'is_visible' => 1,
                'sort_order' => 10
            ]);
        }

        // Transactions submenu
        $existingTransactions = DB::table('role_permission')->where('slag', 'backend/payin/list')->first();
        if ($existingTransactions) {
            $transactionsMenuId = $existingTransactions->id;
        } else {
            $transactionsMenuId = DB::table('role_permission')->insertGetId([
                'name' => 'All Transactions',
                'slag' => 'backend/payin/list',
                'parent_id' => $payinParentId,
                'sort_order' => 0,
                'is_visible' => 1
            ]);
        }

        // Gateways submenu
        $existingGateways = DB::table('role_permission')->where('slag', 'backend/payin-gateways')->first();
        if ($existingGateways) {
            $gatewaysMenuId = $existingGateways->id;
        } else {
            $gatewaysMenuId = DB::table('role_permission')->insertGetId([
                'name' => 'Gateways',
                'slag' => 'backend/payin-gateways',
                'parent_id' => $payinParentId,
                'sort_order' => 1,
                'is_visible' => 1
            ]);
        }

    // Pay-in Management submenu
    $existingPayinManagement = DB::table('role_permission')->where('slag', 'backend/payin-management')->first();
    if ($existingPayinManagement) {
        $payinManagementMenuId = $existingPayinManagement->id;
    } else {
        $payinManagementMenuId = DB::table('role_permission')->insertGetId([
            'name' => 'Pay-in Management',
            'slag' => 'backend/payin-management',
            'parent_id' => $payinParentId,
            'sort_order' => 2,
            'is_visible' => 1
        ]);
    }

        // Hidden permissions for transactions
        DB::table('role_permission')->insertOrIgnore([
            [
                'name' => 'View Transaction Details',
                'slag' => 'backend/payin/{payin}',
                'parent_id' => $transactionsMenuId,
                'sort_order' => 1,
                'is_visible' => 0
            ],
            [
                'name' => 'Export Transactions',
                'slag' => 'backend/payin/export/csv',
                'parent_id' => $transactionsMenuId,
                'sort_order' => 2,
                'is_visible' => 0
            ],
            [
                'name' => 'Transaction Analytics',
                'slag' => 'backend/payin/analytics/data',
                'parent_id' => $transactionsMenuId,
                'sort_order' => 3,
                'is_visible' => 0
            ]
        ]);

        // Hidden permissions for gateways
        DB::table('role_permission')->insertOrIgnore([
            [
                'name' => 'Create Gateway',
                'slag' => 'backend/payin-gateways/create',
                'parent_id' => $gatewaysMenuId,
                'sort_order' => 1,
                'is_visible' => 0
            ],
            [
                'name' => 'Store Gateway',
                'slag' => 'backend/payin-gateways/store',
                'parent_id' => $gatewaysMenuId,
                'sort_order' => 2,
                'is_visible' => 0
            ],
            [
                'name' => 'Edit Gateway',
                'slag' => 'backend/payin-gateways/{gateway}/edit',
                'parent_id' => $gatewaysMenuId,
                'sort_order' => 3,
                'is_visible' => 0
            ],
            [
                'name' => 'Update Gateway',
                'slag' => 'backend/payin-gateways/{gateway}/update',
                'parent_id' => $gatewaysMenuId,
                'sort_order' => 4,
                'is_visible' => 0
            ],
            [
                'name' => 'Toggle Gateway',
                'slag' => 'backend/payin-gateways/{gateway}/toggle',
                'parent_id' => $gatewaysMenuId,
                'sort_order' => 5,
                'is_visible' => 0
            ],
            [
                'name' => 'Set Default Gateway',
                'slag' => 'backend/payin-gateways/{gateway}/default',
                'parent_id' => $gatewaysMenuId,
                'sort_order' => 6,
                'is_visible' => 0
            ],
            [
                'name' => 'Delete Gateway',
                'slag' => 'backend/payin-gateways/{gateway}/destroy',
                'parent_id' => $gatewaysMenuId,
                'sort_order' => 7,
                'is_visible' => 0
            ]
        ]);
        
    // Hidden permissions for Pay-in Management
    DB::table('role_permission')->insert([
        [
            'name' => 'Create Order',
            'slag' => 'backend/payin-management/orders/create',
            'parent_id' => $payinManagementMenuId,
            'sort_order' => 1,
            'is_visible' => 0
        ],
        [
            'name' => 'Create UPI Order',
            'slag' => 'backend/payin-management/upi-orders/create',
            'parent_id' => $payinManagementMenuId,
            'sort_order' => 2,
            'is_visible' => 0
        ],
        [
            'name' => 'Check Status',
            'slag' => 'backend/payin-management/status-check',
            'parent_id' => $payinManagementMenuId,
            'sort_order' => 3,
            'is_visible' => 0
        ],
        [
            'name' => 'Process Refund',
            'slag' => 'backend/payin-management/refunds/process',
            'parent_id' => $payinManagementMenuId,
            'sort_order' => 4,
            'is_visible' => 0
        ],
        [
            'name' => 'View Callbacks',
            'slag' => 'backend/payin-management/callbacks',
            'parent_id' => $payinManagementMenuId,
            'sort_order' => 5,
            'is_visible' => 0
        ],
        [
            'name' => 'Test Callback',
            'slag' => 'backend/payin-management/callbacks/test',
            'parent_id' => $payinManagementMenuId,
            'sort_order' => 6,
            'is_visible' => 0
        ],
        [
            'name' => 'Export Pay-in Data',
            'slag' => 'backend/payin-management/export',
            'parent_id' => $payinManagementMenuId,
            'sort_order' => 7,
            'is_visible' => 0
        ]
    ]);
}}