<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['code' => 'CUST-001', 'name' => 'Petronas Carigali Sdn Bhd'],
            ['code' => 'CUST-002', 'name' => 'Shell Malaysia Trading Sdn Bhd'],
            ['code' => 'CUST-003', 'name' => 'ExxonMobil Exploration and Production Malaysia'],
            ['code' => 'CUST-004', 'name' => 'Murphy Oil Corporation'],
            ['code' => 'CUST-005', 'name' => 'Sarawak Shell Berhad'],
            ['code' => 'CUST-006', 'name' => 'Hess Exploration and Production Malaysia'],
            ['code' => 'CUST-007', 'name' => 'Repsol Oil and Gas Malaysia'],
            ['code' => 'CUST-008', 'name' => 'ConocoPhillips Sabah Ltd'],
            ['code' => 'CUST-009', 'name' => 'Carigali-Triton Operating Company'],
            ['code' => 'CUST-010', 'name' => 'Vestigo Petroleum Sdn Bhd'],
            ['code' => 'CUST-011', 'name' => 'Nippon Oil Exploration Malaysia'],
            ['code' => 'CUST-012', 'name' => 'PTTEP HK Offshore Ltd'],
            ['code' => 'CUST-013', 'name' => 'Eni Malaysia Ltd'],
            ['code' => 'CUST-014', 'name' => 'OMV (Malaysia) Exploration Sdn Bhd'],
            ['code' => 'CUST-015', 'name' => 'Sapura Energy Berhad'],
            ['code' => 'CUST-016', 'name' => 'Yinson Holdings Berhad'],
            ['code' => 'CUST-017', 'name' => 'Dialog Group Berhad'],
            ['code' => 'CUST-018', 'name' => 'Bumi Armada Berhad'],
            ['code' => 'CUST-019', 'name' => 'Serba Dinamik Holdings Berhad'],
            ['code' => 'CUST-020', 'name' => 'TechnipFMC Malaysia'],
        ];

        foreach ($customers as $data) {
            Customer::create($data);
        }
    }
}
