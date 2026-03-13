<?php

namespace Tests\Feature\Master;

use App\Models\ScopeOfWork;
use App\Models\ServiceType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScopeOfWorkCrudTest extends TestCase
{
    use RefreshDatabase;

    private function makeServiceType(): ServiceType
    {
        return ServiceType::create(['code' => 'MECH', 'name' => 'Mechanical', 'is_active' => true]);
    }

    private function makeSow(?string $serviceTypeId = null): ScopeOfWork
    {
        return ScopeOfWork::create([
            'code' => 'SOW-01',
            'name' => 'Scope 1',
            'service_type_id' => $serviceTypeId,
            'is_active' => true,
        ]);
    }

    public function test_show_returns_full_detail_with_nested_relations(): void
    {
        $st = $this->makeServiceType();
        $sow = $this->makeSow($st->id);
        $sow->items()->create(['name' => 'Item A', 'sort_order' => 1, 'is_active' => true]);

        $response = $this->getJson("/api/v1/master/scope-of-works/{$sow->id}");

        $response->assertOk();
        $data = $response->json('data');
        $this->assertSame('SOW-01', $data['code']);
        $this->assertArrayHasKey('service_type', $data);
        $this->assertCount(1, $data['items']);
        $this->assertSame('Item A', $data['items'][0]['name']);
    }

    public function test_show_returns_404_for_unknown_id(): void
    {
        $this->getJson('/api/v1/master/scope-of-works/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }

    public function test_store_creates_record_with_valid_data(): void
    {
        $st = $this->makeServiceType();

        $response = $this->postJson('/api/v1/master/scope-of-works', [
            'code' => 'SOW-02',
            'name' => 'Scope 2',
            'service_type_id' => $st->id,
            'is_active' => true,
        ]);

        $response->assertCreated();
        $this->assertSame('SOW-02', $response->json('data.code'));
        $this->assertDatabaseHas('scope_of_works', ['code' => 'SOW-02']);
    }

    public function test_store_creates_record_with_nested_items(): void
    {
        $response = $this->postJson('/api/v1/master/scope-of-works', [
            'name' => 'Scope With Items',
            'items' => [
                ['name' => 'Step 1', 'sort_order' => 1],
                ['name' => 'Step 2', 'sort_order' => 2],
            ],
        ]);

        $response->assertCreated();
        $this->assertCount(2, $response->json('data.items'));
    }

    public function test_store_fails_validation_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/v1/master/scope-of-works', []);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('name', $response->json('errors'));
    }

    public function test_store_fails_when_code_is_not_unique(): void
    {
        $this->makeSow();

        $response = $this->postJson('/api/v1/master/scope-of-works', [
            'code' => 'SOW-01',
            'name' => 'Another Scope',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_modifies_existing_record(): void
    {
        $sow = $this->makeSow();

        $response = $this->putJson("/api/v1/master/scope-of-works/{$sow->id}", [
            'name' => 'Scope Updated',
        ]);

        $response->assertOk();
        $this->assertSame('Scope Updated', $response->json('data.name'));
    }

    public function test_update_fails_when_code_clashes_with_another_record(): void
    {
        $this->makeSow();
        $other = ScopeOfWork::create(['code' => 'SOW-02', 'name' => 'Scope 2', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/scope-of-works/{$other->id}", [
            'code' => 'SOW-01',
            'name' => 'Scope 2',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_fails_for_unknown_id(): void
    {
        $this->putJson('/api/v1/master/scope-of-works/00000000-0000-0000-0000-000000000000', ['name' => 'Test'])
            ->assertNotFound();
    }

    public function test_destroy_soft_deletes_record_and_items(): void
    {
        $sow = $this->makeSow();
        $item = $sow->items()->create(['name' => 'Item A', 'is_active' => true]);

        $response = $this->deleteJson("/api/v1/master/scope-of-works/{$sow->id}");

        $response->assertOk();
        $this->assertSoftDeleted('scope_of_works', ['id' => $sow->id]);
        $this->assertSoftDeleted('scope_of_work_items', ['id' => $item->id]);
    }

    public function test_destroy_fails_for_unknown_id(): void
    {
        $this->deleteJson('/api/v1/master/scope-of-works/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }

    public function test_list_items_returns_items_for_scope(): void
    {
        $sow = $this->makeSow();
        $sow->items()->create(['name' => 'Step 1', 'sort_order' => 1, 'is_active' => true]);
        $sow->items()->create(['name' => 'Step 2', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->getJson("/api/v1/master/scope-of-works/{$sow->id}/items");

        $response->assertOk();
        $this->assertCount(2, $response->json('items'));
    }

    public function test_list_items_returns_404_for_unknown_scope(): void
    {
        $this->getJson('/api/v1/master/scope-of-works/00000000-0000-0000-0000-000000000000/items')
            ->assertNotFound();
    }

    public function test_store_item_creates_nested_item(): void
    {
        $sow = $this->makeSow();

        $response = $this->postJson("/api/v1/master/scope-of-works/{$sow->id}/items", [
            'name' => 'New Step',
            'sort_order' => 5,
        ]);

        $response->assertCreated();
        $this->assertSame('New Step', $response->json('data.name'));
        $this->assertDatabaseHas('scope_of_work_items', ['scope_of_work_id' => $sow->id, 'name' => 'New Step']);
    }

    public function test_update_item_modifies_item(): void
    {
        $sow = $this->makeSow();
        $item = $sow->items()->create(['name' => 'Step 1', 'sort_order' => 1, 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/scope-of-works/{$sow->id}/items/{$item->id}", [
            'name' => 'Step 1 Updated',
        ]);

        $response->assertOk();
        $this->assertSame('Step 1 Updated', $response->json('data.name'));
    }

    public function test_destroy_item_soft_deletes_item(): void
    {
        $sow = $this->makeSow();
        $item = $sow->items()->create(['name' => 'Step 1', 'is_active' => true]);

        $response = $this->deleteJson("/api/v1/master/scope-of-works/{$sow->id}/items/{$item->id}");

        $response->assertOk();
        $this->assertSoftDeleted('scope_of_work_items', ['id' => $item->id]);
    }
}
