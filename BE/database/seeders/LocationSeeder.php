<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['code' => 'YARD-A', 'name' => 'Yard A'],
            ['code' => 'YARD-B', 'name' => 'Yard B'],
            ['code' => 'YARD-C', 'name' => 'Yard C'],
            ['code' => 'YARD-D', 'name' => 'Yard D'],
            ['code' => 'YARD-E', 'name' => 'Yard E'],
            ['code' => 'YARD-F', 'name' => 'Yard F'],
            ['code' => 'WH-01', 'name' => 'Warehouse 1'],
            ['code' => 'WH-02', 'name' => 'Warehouse 2'],
            ['code' => 'WH-03', 'name' => 'Warehouse 3'],
            ['code' => 'WH-04', 'name' => 'Warehouse 4'],
            ['code' => 'WS-N', 'name' => 'Workshop North'],
            ['code' => 'WS-S', 'name' => 'Workshop South'],
            ['code' => 'WS-E', 'name' => 'Workshop East'],
            ['code' => 'WS-W', 'name' => 'Workshop West'],
            ['code' => 'OFF-ALPHA', 'name' => 'Offshore Platform Alpha'],
            ['code' => 'OFF-BETA', 'name' => 'Offshore Platform Beta'],
            ['code' => 'OFF-GAMMA', 'name' => 'Offshore Platform Gamma'],
            ['code' => 'OFF-DELTA', 'name' => 'Offshore Platform Delta'],
            ['code' => 'DOCK-01', 'name' => 'Dry Dock 1'],
            ['code' => 'DOCK-02', 'name' => 'Dry Dock 2'],
        ];

        foreach ($locations as $data) {
            Location::create($data);
        }
    }
}
