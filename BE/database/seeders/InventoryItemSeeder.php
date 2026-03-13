<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use Illuminate\Database\Seeder;

class InventoryItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['code' => 'INV-001', 'name' => 'Gate Valve 2"', 'category' => 'Valve', 'unit' => 'EA', 'description' => 'Gate valve 2 inch 150# ANSI'],
            ['code' => 'INV-002', 'name' => 'Gate Valve 4"', 'category' => 'Valve', 'unit' => 'EA', 'description' => 'Gate valve 4 inch 150# ANSI'],
            ['code' => 'INV-003', 'name' => 'Ball Valve 3"', 'category' => 'Valve', 'unit' => 'EA', 'description' => 'Ball valve 3 inch 300# ANSI'],
            ['code' => 'INV-004', 'name' => 'Check Valve 6"', 'category' => 'Valve', 'unit' => 'EA', 'description' => 'Swing check valve 6 inch'],
            ['code' => 'INV-005', 'name' => 'Safety Relief Valve', 'category' => 'Valve', 'unit' => 'EA', 'description' => 'Pressure safety relief valve'],
            ['code' => 'INV-006', 'name' => 'Pipe 2" SCH40', 'category' => 'Pipe', 'unit' => 'M', 'description' => 'Carbon steel pipe 2 inch schedule 40'],
            ['code' => 'INV-007', 'name' => 'Pipe 4" SCH80', 'category' => 'Pipe', 'unit' => 'M', 'description' => 'Carbon steel pipe 4 inch schedule 80'],
            ['code' => 'INV-008', 'name' => 'Elbow 90° 2"', 'category' => 'Fitting', 'unit' => 'EA', 'description' => '90 degree elbow 2 inch CS'],
            ['code' => 'INV-009', 'name' => 'Flange RF 4"', 'category' => 'Flange', 'unit' => 'EA', 'description' => 'Raised face weld neck flange 4 inch 150#'],
            ['code' => 'INV-010', 'name' => 'Gasket Ring 6"', 'category' => 'Gasket', 'unit' => 'EA', 'description' => 'Spiral wound gasket 6 inch 150#'],
            ['code' => 'INV-011', 'name' => 'Pump Centrifugal 50HP', 'category' => 'Equipment', 'unit' => 'EA', 'description' => 'Centrifugal pump 50HP API 610'],
            ['code' => 'INV-012', 'name' => 'Heat Exchanger Shell & Tube', 'category' => 'Equipment', 'unit' => 'EA', 'description' => 'Shell and tube heat exchanger TEMA B'],
            ['code' => 'INV-013', 'name' => 'Pressure Vessel 500L', 'category' => 'Vessel', 'unit' => 'EA', 'description' => 'Pressure vessel 500 litre ASME VIII'],
            ['code' => 'INV-014', 'name' => 'Control Valve 3"', 'category' => 'Instrumentation', 'unit' => 'EA', 'description' => 'Pneumatic control valve 3 inch'],
            ['code' => 'INV-015', 'name' => 'Pressure Transmitter', 'category' => 'Instrumentation', 'unit' => 'EA', 'description' => 'Smart pressure transmitter 4-20mA'],
            ['code' => 'INV-016', 'name' => 'Level Gauge Glass', 'category' => 'Instrumentation', 'unit' => 'EA', 'description' => 'Transparent level gauge glass'],
            ['code' => 'INV-017', 'name' => 'Motor 75kW 4-pole', 'category' => 'Electrical', 'unit' => 'EA', 'description' => 'AC induction motor 75kW 4-pole IE3'],
            ['code' => 'INV-018', 'name' => 'Cable Tray 300mm', 'category' => 'Electrical', 'unit' => 'M', 'description' => 'Hot dip galvanised cable tray 300mm width'],
            ['code' => 'INV-019', 'name' => 'Structural Beam H200', 'category' => 'Structural', 'unit' => 'M', 'description' => 'H-beam section H200x200 A36'],
            ['code' => 'INV-020', 'name' => 'Grating Steel 25x3', 'category' => 'Structural', 'unit' => 'M2', 'description' => 'Steel bar grating 25x3mm bearing bar'],
        ];

        foreach ($items as $data) {
            InventoryItem::create($data);
        }
    }
}
