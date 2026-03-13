<?php

namespace Tests\Feature\Master;

use App\Models\Allocation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllocationCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_returns_full_detail(): void
    {
        $record = Allocation::create(['code' => 'ALLOC-01', 'name' => 'Allocation A', 'is_active' => true]);

        $response = $this->getJson("/api/v1/master/allocations/{$record->id}");

        $response->assertOk();
        $this->assertSame('ALLOC-01', $response->json('data.code'));
        $this->assertSame('Allocation A', $response->json('data.name'));
    }

    public function test_show_returns_404_for_unknown_id(): void
    {
        $this->getJson('/api/v1/master/allocations/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }

    public function test_store_creates_record_with_valid_data(): void
    {
        $response = $this->postJson('/api/v1/master/allocations', [
            'code' => 'ALLOC-02',
            'name' => 'Allocation B',
            'is_active' => true,
        ]);

        $response->assertCreated();
        $this->assertSame('ALLOC-02', $response->json('data.code'));
        $this->assertDatabaseHas('allocations', ['code' => 'ALLOC-02']);
    }

    public function test_store_fails_validation_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/v1/master/allocations', []);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
        $this->assertArrayHasKey('name', $response->json('errors'));
    }

    public function test_store_fails_when_code_is_not_unique(): void
    {
        Allocation::create(['code' => 'ALLOC-01', 'name' => 'Allocation A', 'is_active' => true]);

        $response = $this->postJson('/api/v1/master/allocations', [
            'code' => 'ALLOC-01',
            'name' => 'Another Allocation',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_modifies_existing_record(): void
    {
        $record = Allocation::create(['code' => 'ALLOC-01', 'name' => 'Allocation A', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/allocations/{$record->id}", [
            'code' => 'ALLOC-01',
            'name' => 'Allocation A Updated',
        ]);

        $response->assertOk();
        $this->assertSame('Allocation A Updated', $response->json('data.name'));
    }

    public function test_update_fails_when_code_clashes_with_another_record(): void
    {
        Allocation::create(['code' => 'ALLOC-01', 'name' => 'Allocation A', 'is_active' => true]);
        $other = Allocation::create(['code' => 'ALLOC-02', 'name' => 'Allocation B', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/allocations/{$other->id}", [
            'code' => 'ALLOC-01',
            'name' => 'Allocation B',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_fails_for_unknown_id(): void
    {
        $this->putJson('/api/v1/master/allocations/00000000-0000-0000-0000-000000000000', ['name' => 'Test'])
            ->assertNotFound();
    }

    public function test_destroy_soft_deletes_record(): void
    {
        $record = Allocation::create(['code' => 'ALLOC-01', 'name' => 'Allocation A', 'is_active' => true]);

        $response = $this->deleteJson("/api/v1/master/allocations/{$record->id}");

        $response->assertOk();
        $this->assertSoftDeleted('allocations', ['id' => $record->id]);
    }

    public function test_destroy_fails_for_unknown_id(): void
    {
        $this->deleteJson('/api/v1/master/allocations/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }
}
