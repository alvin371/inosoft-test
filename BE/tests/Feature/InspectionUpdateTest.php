<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\Feature\Concerns\CreatesTestData;
use Tests\TestCase;

class InspectionUpdateTest extends TestCase
{
    use CreatesTestData, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedMasterData();
    }

    public function test_update_open_inspection(): void
    {
        $inspection = $this->createOpenInspection();

        $response = $this->putJson("/api/v1/inspections/{$inspection->id}", [
            'note_to_yard' => 'Updated note',
        ]);

        $response->assertOk();
        $data = $response->json();
        $this->assertTrue($data['success']);
        $this->assertSame('Updated note', $data['data']['note_to_yard']);
    }

    public function test_update_items_on_open_inspection(): void
    {
        $inspection = $this->createOpenInspection();

        $response = $this->putJson("/api/v1/inspections/{$inspection->id}", [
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
                            'qty_required' => 10,
                            'inspection_required' => true,
                        ],
                    ],
                ],
                [
                    'inventory_item_id' => $this->inventoryItem->id,
                    'lots' => [
                        [
                            'lot_id' => $this->lot->id,
                            'allocation_id' => $this->allocation->id,
                            'owner_id' => $this->owner->id,
                            'condition_id' => $this->condition->id,
                            'available_qty' => 12,
                            'qty_required' => 5,
                            'inspection_required' => false,
                        ],
                    ],
                ],
            ],
        ]);

        $response->assertOk();
        $this->assertSame(2, $inspection->fresh()->items()->count());
    }

    public function test_update_items_falls_back_when_inventory_stocks_table_is_unavailable(): void
    {
        $inspection = $this->createOpenInspection();

        Schema::dropIfExists('inventory_stocks');

        $response = $this->putJson("/api/v1/inspections/{$inspection->id}", [
            'items' => [
                [
                    'inventory_item_id' => $this->inventoryItem->id,
                    'lots' => [
                        [
                            'lot_id' => $this->lot->id,
                            'allocation_id' => $this->allocation->id,
                            'owner_id' => $this->owner->id,
                            'condition_id' => $this->condition->id,
                            'qty_required' => 10,
                            'inspection_required' => true,
                        ],
                    ],
                ],
            ],
        ]);

        $response->assertOk();
        $this->assertSame('12.0000', $inspection->fresh()->items()->first()->available_qty);
    }

    public function test_update_related_to_lot_on_open_inspection(): void
    {
        $inspection = $this->createOpenInspection();

        $response = $this->putJson("/api/v1/inspections/{$inspection->id}", [
            'related_to_id' => $this->lot->id,
        ]);

        $response->assertOk();
        $this->assertSame($this->lot->id, $response->json('data.related_to.id'));
    }

    public function test_reject_update_when_status_is_for_review(): void
    {
        $inspection = $this->createForReviewInspection();

        $response = $this->putJson("/api/v1/inspections/{$inspection->id}", [
            'note_to_yard' => 'Attempt to update',
        ]);

        $response->assertStatus(422);
        $data = $response->json();
        $this->assertFalse($data['success']);
        $this->assertStringContainsString('open', $data['error_message']);
    }

    public function test_reject_update_when_status_is_completed(): void
    {
        $inspection = $this->createCompletedInspection();

        $response = $this->putJson("/api/v1/inspections/{$inspection->id}", [
            'note_to_yard' => 'Attempt to update',
        ]);

        $response->assertStatus(422);
        $this->assertFalse($response->json('success'));
    }

    public function test_update_returns_404_for_nonexistent_inspection(): void
    {
        $response = $this->putJson('/api/v1/inspections/nonexistent-id', [
            'note_to_yard' => 'test',
        ]);

        $response->assertStatus(404);
    }

    public function test_update_charges_on_open_inspection(): void
    {
        $inspection = $this->createOpenInspection();

        $response = $this->putJson("/api/v1/inspections/{$inspection->id}", [
            'charges' => [
                [
                    'service_code' => 'SVC-01',
                    'service_description' => 'Fee',
                    'qty' => 1,
                    'unit_price' => 50,
                ],
            ],
        ]);

        $response->assertOk();
        $this->assertSame(1, $inspection->fresh()->charges()->count());
    }
}
