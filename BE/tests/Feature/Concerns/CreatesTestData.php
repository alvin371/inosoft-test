<?php

namespace Tests\Feature\Concerns;

use App\Enums\InspectionStatus;
use App\Models\Allocation;
use App\Models\Condition;
use App\Models\Customer;
use App\Models\Inspection;
use App\Models\InventoryStock;
use App\Models\InventoryItem;
use App\Models\Location;
use App\Models\Lot;
use App\Models\Owner;
use App\Models\ScopeOfWork;
use App\Models\ServiceType;

trait CreatesTestData
{
    protected ServiceType $serviceType;

    protected Location $location;

    protected InventoryItem $inventoryItem;

    protected Customer $customer;

    protected ScopeOfWork $scopeOfWork;

    protected Lot $lot;

    protected Owner $owner;

    protected Allocation $allocation;

    protected Condition $condition;

    protected function seedMasterData(): void
    {
        $this->serviceType = ServiceType::create(['code' => 'MECH', 'name' => 'Mechanical', 'is_active' => true]);
        $this->location = Location::create(['code' => 'LOC-01', 'name' => 'Site A', 'is_active' => true]);
        $this->inventoryItem = InventoryItem::create(['code' => 'INV-001', 'name' => 'Gate Valve', 'unit' => 'EA', 'is_active' => true]);
        $this->customer = Customer::create(['code' => 'CUST-01', 'name' => 'Acme Corp', 'is_active' => true]);
        $this->scopeOfWork = ScopeOfWork::create(['code' => 'SOW-01', 'name' => 'Scope 1', 'service_type_id' => $this->serviceType->id, 'is_active' => true]);
        $this->owner = Owner::create(['code' => 'OWN-01', 'name' => 'Owner A', 'is_active' => true]);
        $this->allocation = Allocation::create(['code' => 'ALLOC-01', 'name' => 'Allocation A', 'is_active' => true]);
        $this->condition = Condition::create(['code' => 'NEW', 'name' => 'New', 'is_active' => true]);
        $this->lot = Lot::create([
            'lot_no' => 'LOT-001',
            'inventory_item_id' => $this->inventoryItem->id,
            'available_qty' => 12,
            'is_active' => true,
        ]);
        InventoryStock::create([
            'location_id' => $this->location->id,
            'inventory_item_id' => $this->inventoryItem->id,
            'lot_id' => $this->lot->id,
            'allocation_id' => $this->allocation->id,
            'owner_id' => $this->owner->id,
            'condition_id' => $this->condition->id,
            'available_qty' => 12,
            'is_active' => true,
        ]);
    }

    protected function createOpenInspection(array $overrides = []): Inspection
    {
        $inspection = Inspection::create(array_merge([
            'request_no' => 'REQ-'.now()->year.'-'.str_pad((string) rand(1, 9999), 4, '0', STR_PAD_LEFT),
            'service_type_id' => $this->serviceType->id,
            'location_id' => $this->location->id,
            'status' => InspectionStatus::Open->value,
        ], $overrides));

        $inspection->items()->create([
            'inventory_item_id' => $this->inventoryItem->id,
            'lot_id' => $this->lot->id,
            'item_description_snapshot' => $this->inventoryItem->name,
            'owner_id' => $this->owner->id,
            'allocation_id' => $this->allocation->id,
            'condition_id' => $this->condition->id,
            'available_qty' => 12,
            'qty_required' => 5,
            'inspection_required' => true,
        ]);

        $inspection->statusHistories()->create([
            'from_status' => null,
            'to_status' => InspectionStatus::Open->value,
            'changed_at' => now(),
        ]);

        return $inspection;
    }

    protected function createForReviewInspection(array $overrides = []): Inspection
    {
        $inspection = $this->createOpenInspection($overrides);

        $inspection->update(['status' => InspectionStatus::ForReview->value, 'submitted_at' => now()]);

        $inspection->reviews()->create([
            'action' => 'submitted',
            'acted_at' => now(),
        ]);

        $inspection->statusHistories()->create([
            'from_status' => InspectionStatus::Open->value,
            'to_status' => InspectionStatus::ForReview->value,
            'changed_at' => now(),
        ]);

        return $inspection->fresh();
    }

    protected function createCompletedInspection(array $overrides = []): Inspection
    {
        $inspection = $this->createForReviewInspection($overrides);

        $inspection->update(['status' => InspectionStatus::Completed->value, 'completed_at' => now()]);

        $inspection->reviews()->create([
            'action' => 'approved',
            'acted_at' => now(),
        ]);

        $inspection->statusHistories()->create([
            'from_status' => InspectionStatus::ForReview->value,
            'to_status' => InspectionStatus::Completed->value,
            'changed_at' => now(),
        ]);

        return $inspection->fresh();
    }

    protected function validCreatePayload(array $overrides = []): array
    {
        return array_merge([
            'service_type_id' => $this->serviceType->id,
            'location_id' => $this->location->id,
            'action' => 'save_open',
            'items' => [
                [
                    'inventory_item_id' => $this->inventoryItem->id,
                    'lots' => [
                        [
                            'lot_id' => $this->lot->id,
                            'allocation_id' => $this->allocation->id,
                            'owner_id' => $this->owner->id,
                            'condition_id' => $this->condition->id,
                            'available_qty' => 12,
                            'qty_required' => 3,
                            'inspection_required' => true,
                        ],
                    ],
                ],
            ],
        ], $overrides);
    }
}
