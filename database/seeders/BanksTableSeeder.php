<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BanksTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $banks = [
            ['name' => 'State Bank of India', 'IFSC' => 'SBI','account_no' => '1234567890'],
            ['name' => 'Punjab National Bank', 'IFSC' => 'PNB','account_no' => '1234567890'],
            ['name' => 'HDFC Bank', 'IFSC' => 'HDFC','account_no' => '1234567890'],
            ['name' => 'ICICI Bank', 'IFSC' => 'ICIC','account_no' => '1234567890'],
            ['name' => 'Axis Bank', 'IFSC' => 'UTIB','account_no' => '1234567890'],
            ['name' => 'Bank of Baroda', 'IFSC' => 'BARB','account_no' => '1234567890'],
            ['name' => 'Canara Bank', 'IFSC' => 'CNRB','account_no' => '1234567890'],
            ['name' => 'Union Bank of India', 'IFSC' => 'UBIN','account_no' => '1234567890'],
            ['name' => 'Kotak Mahindra Bank', 'IFSC' => 'KKBK','account_no' => '1234567890'],
            ['name' => 'IDBI Bank', 'IFSC' => 'IBKL','account_no' => '1234567890'],
            ['name' => 'Indian Bank', 'IFSC' => 'IDIB','account_no' => '1234567890'],
        ];

        DB::table('banks')->insert($banks);
    }
}
