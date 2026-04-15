<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatesTableSeeder extends Seeder
{
    public function run()
    {
        $states = [
            ['id' => 1, 'name' => 'Andhra Pradesh', 'code' => 'AP', 'numeric_code' => '28'],
            ['id' => 2, 'name' => 'Arunachal Pradesh', 'code' => 'AR', 'numeric_code' => '12'],
            ['id' => 3, 'name' => 'Assam', 'code' => 'AS', 'numeric_code' => '18'],
            ['id' => 4, 'name' => 'Bihar', 'code' => 'BR', 'numeric_code' => '10'],
            ['id' => 5, 'name' => 'Chhattisgarh', 'code' => 'CG', 'numeric_code' => '22'],
            ['id' => 6, 'name' => 'Goa', 'code' => 'GA', 'numeric_code' => '30'],
            ['id' => 7, 'name' => 'Gujarat', 'code' => 'GJ', 'numeric_code' => '24'],
            ['id' => 8, 'name' => 'Haryana', 'code' => 'HR', 'numeric_code' => '06'],
            ['id' => 9, 'name' => 'Himachal Pradesh', 'code' => 'HP', 'numeric_code' => '02'],
            ['id' => 10, 'name' => 'Jharkhand', 'code' => 'JH', 'numeric_code' => '20'],
            ['id' => 11, 'name' => 'Karnataka', 'code' => 'KA', 'numeric_code' => '29'],
            ['id' => 12, 'name' => 'Kerala', 'code' => 'KL', 'numeric_code' => '32'],
            ['id' => 13, 'name' => 'Madhya Pradesh', 'code' => 'MP', 'numeric_code' => '23'],
            ['id' => 14, 'name' => 'Maharashtra', 'code' => 'MH', 'numeric_code' => '27'],
            ['id' => 15, 'name' => 'Manipur', 'code' => 'MN', 'numeric_code' => '14'],
            ['id' => 16, 'name' => 'Meghalaya', 'code' => 'ML', 'numeric_code' => '17'],
            ['id' => 17, 'name' => 'Mizoram', 'code' => 'MZ', 'numeric_code' => '15'],
            ['id' => 18, 'name' => 'Nagaland', 'code' => 'NL', 'numeric_code' => '13'],
            ['id' => 19, 'name' => 'Odisha', 'code' => 'OD', 'numeric_code' => '21'],
            ['id' => 20, 'name' => 'Punjab', 'code' => 'PB', 'numeric_code' => '03'],
            ['id' => 21, 'name' => 'Rajasthan', 'code' => 'RJ', 'numeric_code' => '08'],
            ['id' => 22, 'name' => 'Sikkim', 'code' => 'SK', 'numeric_code' => '11'],
            ['id' => 23, 'name' => 'Tamil Nadu', 'code' => 'TN', 'numeric_code' => '33'],
            ['id' => 24, 'name' => 'Telangana', 'code' => 'TG', 'numeric_code' => '36'],
            ['id' => 25, 'name' => 'Tripura', 'code' => 'TR', 'numeric_code' => '16'],
            ['id' => 26, 'name' => 'Uttar Pradesh', 'code' => 'UP', 'numeric_code' => '09'],
            ['id' => 27, 'name' => 'Uttarakhand', 'code' => 'UK', 'numeric_code' => '05'],
            ['id' => 28, 'name' => 'West Bengal', 'code' => 'WB', 'numeric_code' => '19'],
            ['id' => 29, 'name' => 'Andaman and Nicobar Islands', 'code' => 'AN', 'numeric_code' => '35'],
            ['id' => 30, 'name' => 'Chandigarh', 'code' => 'CH', 'numeric_code' => '04'],
            ['id' => 31, 'name' => 'Dadra and Nagar Haveli and Daman and Diu', 'code' => 'DN', 'numeric_code' => '26'],
            ['id' => 32, 'name' => 'Delhi', 'code' => 'DL', 'numeric_code' => '07'],
            ['id' => 33, 'name' => 'Jammu and Kashmir', 'code' => 'JK', 'numeric_code' => '01'],
            ['id' => 34, 'name' => 'Ladakh', 'code' => 'LA', 'numeric_code' => '37'],
            ['id' => 35, 'name' => 'Lakshadweep', 'code' => 'LD', 'numeric_code' => '31'],
            ['id' => 36, 'name' => 'Puducherry', 'code' => 'PY', 'numeric_code' => '34']
        ];

        DB::table('states')->insert($states);
    }
}
