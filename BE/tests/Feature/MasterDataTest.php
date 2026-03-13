<?php

namespace Tests\Feature;

use App\Models\Allocation;
use App\Models\Condition;
use App\Models\Customer;
use App\Models\InspectionParameter;
use App\Models\InventoryItem;
use App\Models\Lot;
use App\Models\Location;
use App\Models\Owner;
use App\Models\ScopeOfWork;
use App\Models\ServiceType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    private function assertMasterListShape(array $response, string $message): void
    {
        $this->assertTrue($response['success']);
        $this->assertSame($message, $response['message']);
        $this->assertArrayHasKey('items', $response);
        $this->assertArrayHasKey('meta', $response);
        $this->assertSame('1.0.0', $response['version']);
    }

    private function assertMasterItemShape(array $item): void
    {
        $this->assertArrayHasKey('id', $item);
        $this->assertArrayHasKey('label', $item);
        $this->assertArrayHasKey('value', $item);
    }

    public function test_service_types_returns_correct_structure(): void
    {
        ServiceType::create(['code' => 'MECH', 'name' => 'Mechanical', 'is_active' => true]);

        $response = $this->getJson('/api/v1/master/service-types');

        $response->assertOk();
        $data = $response->json();
        $this->assertMasterListShape($data, 'Success get service type list.');
        $this->assertCount(1, $data['items']);
        $this->assertMasterItemShape($data['items'][0]);
    }

    public function test_locations_returns_correct_structure(): void
    {
        Location::create(['code' => 'LOC-01', 'name' => 'Site A', 'is_active' => true]);

        $response = $this->getJson('/api/v1/master/locations');

        $response->assertOk();
        $data = $response->json();
        $this->assertMasterListShape($data, 'Success get location list.');
        $this->assertCount(1, $data['items']);
    }

    public function test_scope_of_works_returns_correct_structure(): void
    {
        $serviceType = ServiceType::create(['code' => 'MECH', 'name' => 'Mechanical', 'is_active' => true]);
        ScopeOfWork::create(['code' => 'SOW-01', 'name' => 'Scope 1', 'service_type_id' => $serviceType->id, 'is_active' => true]);

        $response = $this->getJson('/api/v1/master/scope-of-works');

        $response->assertOk();
        $data = $response->json();
        $this->assertMasterListShape($data, 'Success get scope of work list.');
        $this->assertCount(1, $data['items']);
    }

    public function test_scope_of_works_supports_search_and_service_type_filter(): void
    {
        $serviceTypeA = ServiceType::create(['code' => 'MECH', 'name' => 'Mechanical', 'is_active' => true]);
        $serviceTypeB = ServiceType::create(['code' => 'ELEC', 'name' => 'Electrical', 'is_active' => true]);
        ScopeOfWork::create(['code' => 'SOW-01', 'name' => 'Valve Check', 'service_type_id' => $serviceTypeA->id, 'is_active' => true]);
        ScopeOfWork::create(['code' => 'SOW-02', 'name' => 'Cable Check', 'service_type_id' => $serviceTypeB->id, 'is_active' => true]);

        $response = $this->getJson("/api/v1/master/scope-of-works?service_type_id={$serviceTypeA->id}&search=Valve");

        $response->assertOk();
        $this->assertCount(1, $response->json('items'));
        $this->assertSame('Valve Check', $response->json('items.0.label'));
    }

    public function test_customers_returns_correct_structure(): void
    {
        Customer::create(['code' => 'CUST-01', 'name' => 'Acme Corp', 'is_active' => true]);

        $response = $this->getJson('/api/v1/master/customers');

        $response->assertOk();
        $data = $response->json();
        $this->assertMasterListShape($data, 'Success get customer list.');
        $this->assertCount(1, $data['items']);
    }

    public function test_conditions_returns_correct_structure(): void
    {
        Condition::create(['code' => 'NEW', 'name' => 'New']);

        $response = $this->getJson('/api/v1/master/conditions');

        $response->assertOk();
        $data = $response->json();
        $this->assertMasterListShape($data, 'Success get condition list.');
        $this->assertCount(1, $data['items']);
    }

    public function test_owners_returns_correct_structure(): void
    {
        Owner::create(['code' => 'OWN-01', 'name' => 'Owner A']);

        $response = $this->getJson('/api/v1/master/owners');

        $response->assertOk();
        $data = $response->json();
        $this->assertMasterListShape($data, 'Success get owner list.');
        $this->assertCount(1, $data['items']);
    }

    public function test_allocations_returns_correct_structure(): void
    {
        Allocation::create(['code' => 'ALLOC-01', 'name' => 'Allocation A']);

        $response = $this->getJson('/api/v1/master/allocations');

        $response->assertOk();
        $data = $response->json();
        $this->assertMasterListShape($data, 'Success get allocation list.');
        $this->assertCount(1, $data['items']);
    }

    public function test_inventory_items_returns_correct_structure(): void
    {
        InventoryItem::create(['code' => 'INV-001', 'name' => 'Gate Valve', 'unit' => 'EA', 'is_active' => true]);

        $response = $this->getJson('/api/v1/master/inventory-items');

        $response->assertOk();
        $data = $response->json();
        $this->assertMasterListShape($data, 'Success get inventory item list.');
        $this->assertCount(1, $data['items']);
    }

    public function test_inspection_parameters_returns_correct_structure(): void
    {
        InspectionParameter::create(['code' => 'PARAM-01', 'name' => 'Visual Check', 'value_type' => 'text']);

        $response = $this->getJson('/api/v1/master/inspection-parameters');

        $response->assertOk();
        $data = $response->json();
        $this->assertMasterListShape($data, 'Success get inspection parameter list.');
        $this->assertCount(1, $data['items']);
    }

    public function test_lots_returns_correct_structure(): void
    {
        $inventoryItem = InventoryItem::create(['code' => 'INV-001', 'name' => 'Gate Valve', 'unit' => 'EA', 'is_active' => true]);
        Lot::create(['lot_no' => 'LOT-001', 'inventory_item_id' => $inventoryItem->id, 'available_qty' => 5, 'is_active' => true]);

        $response = $this->getJson('/api/v1/master/lots?search=LOT');

        $response->assertOk();
        $data = $response->json();
        $this->assertMasterListShape($data, 'Success get lot list.');
        $this->assertCount(1, $data['items']);
        $this->assertSame('LOT-001', $data['items'][0]['label']);
    }
}
