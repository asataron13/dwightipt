<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Asata Ron',
                'email' => 'aliloyyana@gmail.com',
                'phone' => '09626622183',
            ],


        ];

        foreach ($customers as $customer) {
            DB::table('customers')->insert($customer);
        }
    }
}
