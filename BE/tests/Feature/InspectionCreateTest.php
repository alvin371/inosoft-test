<?php

namespace Tests\Feature;

use App\Models\Inspection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesTestData;
use Tests\TestCase;

class InspectionCreateTest extends TestCase
{
    use CreatesTestData, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedMasterData();
    }

    public function test_create_inspection_with_save_open_action(): void
    {
        $payload = $this->validCreatePayload(['action' => 'save_open']);

        $response = $this->postJson('/api/v1/inspections', $payload);

        $response->assertStatus(201);
        $data = $response->json();
        $this->assertTrue($data['success']);
        $this->assertSame('open', $data['data']['status']);
        $this->assertStringStartsWith('REQ-', $data['data']['request_no']);
    }

    public function test_create_inspection_persists_to_database(): void
    {
        $payload = $this->validCreatePayload();

        $this->postJson('/api/v1/inspections', $payload);

        $this->assertDatabaseCount('inspections', 1);
        $this->assertDatabaseCount('inspection_items', 1);
    }

    public function test_create_inspection_with_submit_action(): void
    {
        $payload = $this->validCreatePayload(['action' => 'submit']);

        $response = $this->postJson('/api/v1/inspections', $payload);

        $response->assertStatus(201);
        $this->assertSame('for_review', $response->json('data.status'));
    }

    public function test_create_inspection_with_charges(): void
    {
        $payload = $this->validCreatePayload([
            'charges' => [
                [
                    'service_code' => 'SVC-01',
                    'service_description' => 'Inspection fee',
                    'qty' => 2,
                    'unit_price' => 100,
                ],
            ],
        ]);

        $response = $this->postJson('/api/v1/inspections', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseCount('inspection_charges', 1);
    }

    public function test_create_inspection_with_customer_when_charge_to_customer(): void
    {
        $payload = $this->validCreatePayload([
            'charge_to_customer' => true,
            'customer_id' => $this->customer->id,
        ]);

        $response = $this->postJson('/api/v1/inspections', $payload);

        $response->assertStatus(201);
    }

    public function test_validation_fails_when_no_items(): void
    {
        $payload = $this->validCreatePayload(['items' => []]);

        $response = $this->postJson('/api/v1/inspections', $payload);

        $response->assertStatus(422);
        $data = $response->json();
        $this->assertFalse($data['success']);
        $this->assertArrayHasKey('errors', $data);
    }

    public function test_validation_fails_when_location_missing(): void
    {
        $payload = array_merge($this->validCreatePayload(), ['location_id' => null]);
        unset($payload['location_id']);

        $response = $this->postJson('/api/v1/inspections', $payload);

        $response->assertStatus(422);
        $data = $response->json();
        $this->assertFalse($data['success']);
        $this->assertArrayHasKey('location_id', $data['errors']);
    }

    public function test_validation_fails_customer_required_when_charge_to_customer(): void
    {
        $payload = $this->validCreatePayload([
            'charge_to_customer' => true,
        ]);

        $response = $this->postJson('/api/v1/inspections', $payload);

        $response->assertStatus(422);
        $data = $response->json();
        $this->assertFalse($data['success']);
        $this->assertArrayHasKey('customer_id', $data['errors']);
    }

    public function test_validation_fails_when_qty_required_not_positive(): void
    {
        $payload = $this->validCreatePayload([
            'items' => [
                [
                    'inventory_item_id' => $this->inventoryItem->id,
                    'lots' => [
                        [
                            'lot_id' => $this->lot->id,
                            'allocation_id' => $this->allocation->id,
                            'owner_id' => $this->owner->id,
                            'condition_id' => $this->condition->id,
                            'qty_required' => 0,
                        ],
                    ],
                ],
            ],
        ]);

        $response = $this->postJson('/api/v1/inspections', $payload);

        $response->assertStatus(422);
    }

    public function test_create_inspection_persists_related_to_lot(): void
    {
        $payload = $this->validCreatePayload([
            'related_to_id' => $this->lot->id,
        ]);

        $response = $this->postJson('/api/v1/inspections', $payload);

        $response->assertStatus(201);
        $this->assertSame($this->lot->id, $response->json('data.related_to.id'));
        $this->assertSame('LOT-001', $response->json('data.related_to.reference_no'));
    }

    public function test_create_inspection_generates_unique_request_no(): void
    {
        $this->postJson('/api/v1/inspections', $this->validCreatePayload());
        $response2 = $this->postJson('/api/v1/inspections', $this->validCreatePayload());

        $response2->assertStatus(201);
        $this->assertSame(2, Inspection::count());

        $nos = Inspection::pluck('request_no')->toArray();
        $this->assertCount(2, array_unique($nos));
    }

    public function test_status_history_created_on_create(): void
    {
        $this->postJson('/api/v1/inspections', $this->validCreatePayload());

        $this->assertDatabaseCount('inspection_status_histories', 1);
    }

    public function test_response_error_format_on_validation_failure(): void
    {
        $response = $this->postJson('/api/v1/inspections', []);

        $response->assertStatus(422);
        $data = $response->json();
        $this->assertArrayHasKey('success', $data);
        $this->assertArrayHasKey('error_message', $data);
        $this->assertArrayHasKey('errors', $data);
        $this->assertArrayHasKey('status_code', $data);
        $this->assertArrayHasKey('version', $data);
        $this->assertFalse($data['success']);
        $this->assertSame(422, $data['status_code']);
    }
}
