<?php

namespace Database\Seeders;

use App\Models\InventoryItem;
use App\Models\Lot;
use Illuminate\Database\Seeder;

class LotSeeder extends Seeder
{
    public function run(): void
    {
        $inventoryItems = InventoryItem::pluck('id')->toArray();

        $lots = [
            ['lot_no' => 'LOT-2025-001', 'available_qty' => 50.0000, 'index' => 0],
            ['lot_no' => 'LOT-2025-002', 'available_qty' => 25.0000, 'index' => 1],
            ['lot_no' => 'LOT-2025-003', 'available_qty' => 100.0000, 'index' => 2],
            ['lot_no' => 'LOT-2025-004', 'available_qty' => 10.0000, 'index' => 3],
            ['lot_no' => 'LOT-2025-005', 'available_qty' => 75.0000, 'index' => 4],
            ['lot_no' => 'LOT-2025-006', 'available_qty' => 30.0000, 'index' => 5],
            ['lot_no' => 'LOT-2025-007', 'available_qty' => 200.0000, 'index' => 6],
            ['lot_no' => 'LOT-2025-008', 'available_qty' => 15.0000, 'index' => 7],
            ['lot_no' => 'LOT-2025-009', 'available_qty' => 5.0000, 'index' => 8],
            ['lot_no' => 'LOT-2025-010', 'available_qty' => 40.0000, 'index' => 9],
            ['lot_no' => 'LOT-2025-011', 'available_qty' => 8.0000, 'index' => 10],
            ['lot_no' => 'LOT-2025-012', 'available_qty' => 3.0000, 'index' => 11],
            ['lot_no' => 'LOT-2025-013', 'available_qty' => 2.0000, 'index' => 12],
            ['lot_no' => 'LOT-2025-014', 'available_qty' => 12.0000, 'index' => 13],
            ['lot_no' => 'LOT-2025-015', 'available_qty' => 20.0000, 'index' => 14],
            ['lot_no' => 'LOT-2025-016', 'available_qty' => 45.0000, 'index' => 15],
            ['lot_no' => 'LOT-2025-017', 'available_qty' => 60.0000, 'index' => 16],
            ['lot_no' => 'LOT-2025-018', 'available_qty' => 18.0000, 'index' => 17],
            ['lot_no' => 'LOT-2025-019', 'available_qty' => 90.0000, 'index' => 18],
            ['lot_no' => 'LOT-2025-020', 'available_qty' => 35.0000, 'index' => 19],
        ];

        foreach ($lots as $data) {
            Lot::create([
                'lot_no' => $data['lot_no'],
                'inventory_item_id' => $inventoryItems[$data['index']] ?? $inventoryItems[0],
                'available_qty' => $data['available_qty'],
            ]);
        }
    }
}
