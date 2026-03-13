<?php

namespace Tests\Feature;

use App\Models\Allocation;
use App\Models\Condition;
use App\Models\InventoryItem;
use App\Models\InventoryStock;
use App\Models\Location;
use App\Models\Lot;
use App\Models\Owner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InspectionOptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_related_to_options_returns_lot_references(): void
    {
        [$location, $inventoryItem, $lot] = $this->seedStockRecords();

        $response = $this->getJson("/api/v1/inspections/related-to-options?location_id={$location->id}&search=LOT");

        $response->assertOk();
        $this->assertSame($lot->id, $response->json('items.0.id'));
        $this->assertSame('LOT-001', $response->json('items.0.label'));
    }

    public function test_order_information_options_filters_and_returns_available_qty(): void
    {
        [$location, $inventoryItem, $lot, $allocation, $owner, $condition] = $this->seedStockRecords();

        $query = http_build_query([
            'field' => 'owner',
            'location_id' => $location->id,
            'inventory_item_id' => $inventoryItem->id,
            'lot_id' => $lot->id,
            'allocation_id' => $allocation->id,
            'condition_id' => $condition->id,
        ]);

        $response = $this->getJson("/api/v1/inspections/order-information/options?{$query}");

        $response->assertOk();
        $this->assertSame($owner->id, $response->json('items.0.id'));
        $this->assertSame(12, $response->json('meta.available_qty'));
    }

    private function seedStockRecords(): array
    {
        $location = Location::create(['code' => 'LOC-01', 'name' => 'Site A', 'is_active' => true]);
        $inventoryItem = InventoryItem::create(['code' => 'INV-001', 'name' => 'Gate Valve', 'unit' => 'EA', 'is_active' => true]);
        $lot = Lot::create(['lot_no' => 'LOT-001', 'inventory_item_id' => $inventoryItem->id, 'available_qty' => 12, 'is_active' => true]);
        $owner = Owner::create(['code' => 'OWN-01', 'name' => 'Owner A', 'is_active' => true]);
        $allocation = Allocation::create(['code' => 'ALLOC-01', 'name' => 'Allocation A', 'is_active' => true]);
        $condition = Condition::create(['code' => 'NEW', 'name' => 'New', 'is_active' => true]);

        InventoryStock::create([
            'location_id' => $location->id,
            'inventory_item_id' => $inventoryItem->id,
            'lot_id' => $lot->id,
            'allocation_id' => $allocation->id,
            'owner_id' => $owner->id,
            'condition_id' => $condition->id,
            'available_qty' => 12,
            'is_active' => true,
        ]);

        return [$location, $inventoryItem, $lot, $allocation, $owner, $condition];
    }
}
