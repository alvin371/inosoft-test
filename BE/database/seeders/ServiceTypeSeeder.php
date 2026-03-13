<?php

namespace Database\Seeders;

use App\Models\ServiceType;
use Illuminate\Database\Seeder;

class ServiceTypeSeeder extends Seeder
{
    public function run(): void
    {
        $serviceTypes = [
            ['code' => 'MECH', 'name' => 'Mechanical'],
            ['code' => 'ELEC', 'name' => 'Electrical'],
            ['code' => 'STRU', 'name' => 'Structural'],
            ['code' => 'QC', 'name' => 'Quality Control'],
            ['code' => 'NDT', 'name' => 'NDT'],
            ['code' => 'PRES', 'name' => 'Pressure Testing'],
            ['code' => 'VIS', 'name' => 'Visual'],
            ['code' => 'DIM', 'name' => 'Dimensional'],
            ['code' => 'FUNC', 'name' => 'Functional'],
            ['code' => 'COAT', 'name' => 'Coating'],
            ['code' => 'WELD', 'name' => 'Welding'],
            ['code' => 'MATV', 'name' => 'Material Verification'],
            ['code' => 'HYDR', 'name' => 'Hydrostatic'],
            ['code' => 'UT', 'name' => 'Ultrasonic (UT)'],
            ['code' => 'RT', 'name' => 'Radiographic (RT)'],
            ['code' => 'MPT', 'name' => 'Magnetic Particle (MPT)'],
            ['code' => 'LPT', 'name' => 'Liquid Penetrant (LPT)'],
            ['code' => 'FACC', 'name' => 'Final Acceptance'],
            ['code' => 'PRESHIP', 'name' => 'Pre-shipment'],
            ['code' => 'INCOM', 'name' => 'Incoming Goods'],
        ];

        foreach ($serviceTypes as $data) {
            ServiceType::create($data);
        }
    }
}
