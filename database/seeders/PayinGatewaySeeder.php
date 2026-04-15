<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PayinGatewaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Add sample Pay-in gateways
        DB::table('payin_gateways')->insert([
            [
                'name' => 'ICICI Bank UPI',
                'code' => 'ICICI_UPI',
                'api_endpoint' => 'https://api.icicibank.com/upi',
                'client_id' => 'sample_client_id_icici',
                'client_secret' => 'sample_client_secret_icici',
                'config' => json_encode([
                    'timeout' => 300,
                    'retry_attempts' => 3,
                    'webhook_secret' => 'webhook_secret_icici',
                    'merchant_id' => 'MERCHANT_ICICI_001'
                ]),
                'is_active' => true,
                'is_default' => true,
                'min_amount' => 1.00,
                'max_amount' => 100000.00,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'HDFC Bank UPI',
                'code' => 'HDFC_UPI',
                'api_endpoint' => 'https://api.hdfcbank.com/upi',
                'client_id' => 'sample_client_id_hdfc',
                'client_secret' => 'sample_client_secret_hdfc',
                'config' => json_encode([
                    'timeout' => 300,
                    'retry_attempts' => 3,
                    'webhook_secret' => 'webhook_secret_hdfc',
                    'merchant_id' => 'MERCHANT_HDFC_001'
                ]),
                'is_active' => true,
                'is_default' => false,
                'min_amount' => 1.00,
                'max_amount' => 50000.00,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'SBI UPI Gateway',
                'code' => 'SBI_UPI',
                'api_endpoint' => 'https://api.sbi.co.in/upi',
                'client_id' => 'sample_client_id_sbi',
                'client_secret' => 'sample_client_secret_sbi',
                'config' => json_encode([
                    'timeout' => 300,
                    'retry_attempts' => 3,
                    'webhook_secret' => 'webhook_secr   et_sbi',
                    'merchant_id' => 'MERCHANT_SBI_001'
                ]),
                'is_active' => false,
                'is_default' => false,
                'min_amount' => 1.00,
                'max_amount' => 75000.00,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'PayU Gateway',
                'code' => 'PAYU_BANK',
                'api_endpoint' => 'https://secure.payu.in/payment',
                'client_id' => 'sample_client_id_payu',
                'client_secret' => 'sample_client_secret_payu',
                'config' => json_encode([
                    'timeout' => 600,
                    'retry_attempts' => 2,
                    'webhook_secret' => 'webhook_secret_payu',
                    'merchant_id' => 'MERCHANT_PAYU_001',
                    'supported_banks' => ['ICICI', 'HDFC', 'SBI', 'AXIS']
                ]),
                'is_active' => true,
                'is_default' => false,
                'min_amount' => 10.00,
                'max_amount' => 200000.00,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        echo "Sample Pay-in gateways have been added successfully!\n";
    }
}
