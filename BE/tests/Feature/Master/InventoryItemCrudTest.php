<?php

namespace Tests\Feature\Master;

use App\Models\InventoryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryItemCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_returns_full_detail(): void
    {
        $record = InventoryItem::create([
            'code' => 'INV-001',
            'name' => 'Gate Valve',
            'unit' => 'EA',
            'is_active' => true,
        ]);

        $response = $this->getJson("/api/v1/master/inventory-items/{$record->id}");

        $response->assertOk();
        $this->assertSame('INV-001', $response->json('data.code'));
        $this->assertSame('Gate Valve', $response->json('data.name'));
    }

    public function test_show_returns_404_for_unknown_id(): void
    {
        $this->getJson('/api/v1/master/inventory-items/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }

    public function test_store_creates_record_with_valid_data(): void
    {
        $response = $this->postJson('/api/v1/master/inventory-items', [
            'code' => 'INV-002',
            'name' => 'Ball Valve',
            'unit' => 'EA',
            'category' => 'Valves',
        ]);

        $response->assertCreated();
        $this->assertSame('INV-002', $response->json('data.code'));
        $this->assertDatabaseHas('inventory_items', ['code' => 'INV-002']);
    }

    public function test_store_fails_validation_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/v1/master/inventory-items', []);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
        $this->assertArrayHasKey('name', $response->json('errors'));
    }

    public function test_store_fails_when_code_is_not_unique(): void
    {
        InventoryItem::create(['code' => 'INV-001', 'name' => 'Gate Valve', 'unit' => 'EA', 'is_active' => true]);

        $response = $this->postJson('/api/v1/master/inventory-items', [
            'code' => 'INV-001',
            'name' => 'Another Valve',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_modifies_existing_record(): void
    {
        $record = InventoryItem::create(['code' => 'INV-001', 'name' => 'Gate Valve', 'unit' => 'EA', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/inventory-items/{$record->id}", [
            'code' => 'INV-001',
            'name' => 'Gate Valve Updated',
            'unit' => 'PC',
        ]);

        $response->assertOk();
        $this->assertSame('Gate Valve Updated', $response->json('data.name'));
        $this->assertDatabaseHas('inventory_items', ['id' => $record->id, 'unit' => 'PC']);
    }

    public function test_update_fails_when_code_clashes_with_another_record(): void
    {
        InventoryItem::create(['code' => 'INV-001', 'name' => 'Gate Valve', 'is_active' => true]);
        $other = InventoryItem::create(['code' => 'INV-002', 'name' => 'Ball Valve', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/inventory-items/{$other->id}", [
            'code' => 'INV-001',
            'name' => 'Ball Valve',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_fails_for_unknown_id(): void
    {
        $this->putJson('/api/v1/master/inventory-items/00000000-0000-0000-0000-000000000000', ['name' => 'Test'])
            ->assertNotFound();
    }

    public function test_destroy_soft_deletes_record(): void
    {
        $record = InventoryItem::create(['code' => 'INV-001', 'name' => 'Gate Valve', 'is_active' => true]);

        $response = $this->deleteJson("/api/v1/master/inventory-items/{$record->id}");

        $response->assertOk();
        $this->assertSoftDeleted('inventory_items', ['id' => $record->id]);
    }

    public function test_destroy_fails_for_unknown_id(): void
    {
        $this->deleteJson('/api/v1/master/inventory-items/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }
}
