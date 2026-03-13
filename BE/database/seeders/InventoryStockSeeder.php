<?php

namespace Database\Seeders;

use App\Models\Allocation;
use App\Models\Condition;
use App\Models\InventoryItem;
use App\Models\InventoryStock;
use App\Models\Location;
use App\Models\Lot;
use App\Models\Owner;
use Illuminate\Database\Seeder;

class InventoryStockSeeder extends Seeder
{
    public function run(): void
    {
        $locations = Location::query()->orderBy('code')->get()->values();
        $lots = Lot::query()->orderBy('lot_no')->get()->values();
        $owners = Owner::query()->orderBy('code')->get()->values();
        $allocations = Allocation::query()->orderBy('code')->get()->values();
        $conditions = Condition::query()->orderBy('code')->get()->values();

        if ($locations->isEmpty() || $lots->isEmpty() || $owners->isEmpty() || $allocations->isEmpty() || $conditions->isEmpty()) {
            return;
        }

        $lots->each(function (Lot $lot, int $index) use ($locations, $owners, $allocations, $conditions) {
            InventoryStock::query()->updateOrCreate(
                [
                    'location_id' => $locations[$index % $locations->count()]->id,
                    'inventory_item_id' => $lot->inventory_item_id,
                    'lot_id' => $lot->id,
                    'allocation_id' => $allocations[$index % $allocations->count()]->id,
                    'owner_id' => $owners[$index % $owners->count()]->id,
                    'condition_id' => $conditions[$index % $conditions->count()]->id,
                ],
                [
                    'available_qty' => $lot->available_qty,
                    'is_active' => true,
                ]
            );
        });
    }
}
