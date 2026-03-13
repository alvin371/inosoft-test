<?php

namespace Tests\Feature\Master;

use App\Models\Condition;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConditionCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_returns_full_detail(): void
    {
        $record = Condition::create(['code' => 'NEW', 'name' => 'New', 'is_active' => true]);

        $response = $this->getJson("/api/v1/master/conditions/{$record->id}");

        $response->assertOk();
        $this->assertSame('NEW', $response->json('data.code'));
        $this->assertSame('New', $response->json('data.name'));
    }

    public function test_show_returns_404_for_unknown_id(): void
    {
        $this->getJson('/api/v1/master/conditions/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }

    public function test_store_creates_record_with_valid_data(): void
    {
        $response = $this->postJson('/api/v1/master/conditions', [
            'code' => 'USED',
            'name' => 'Used',
            'is_active' => true,
        ]);

        $response->assertCreated();
        $this->assertSame('USED', $response->json('data.code'));
        $this->assertDatabaseHas('conditions', ['code' => 'USED']);
    }

    public function test_store_fails_validation_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/v1/master/conditions', []);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
        $this->assertArrayHasKey('name', $response->json('errors'));
    }

    public function test_store_fails_when_code_is_not_unique(): void
    {
        Condition::create(['code' => 'NEW', 'name' => 'New', 'is_active' => true]);

        $response = $this->postJson('/api/v1/master/conditions', [
            'code' => 'NEW',
            'name' => 'Another New',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_modifies_existing_record(): void
    {
        $record = Condition::create(['code' => 'NEW', 'name' => 'New', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/conditions/{$record->id}", [
            'code' => 'NEW',
            'name' => 'New Condition',
        ]);

        $response->assertOk();
        $this->assertSame('New Condition', $response->json('data.name'));
    }

    public function test_update_fails_when_code_clashes_with_another_record(): void
    {
        Condition::create(['code' => 'NEW', 'name' => 'New', 'is_active' => true]);
        $other = Condition::create(['code' => 'USED', 'name' => 'Used', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/conditions/{$other->id}", [
            'code' => 'NEW',
            'name' => 'Used',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_fails_for_unknown_id(): void
    {
        $this->putJson('/api/v1/master/conditions/00000000-0000-0000-0000-000000000000', ['name' => 'Test'])
            ->assertNotFound();
    }

    public function test_destroy_soft_deletes_record(): void
    {
        $record = Condition::create(['code' => 'NEW', 'name' => 'New', 'is_active' => true]);

        $response = $this->deleteJson("/api/v1/master/conditions/{$record->id}");

        $response->assertOk();
        $this->assertSoftDeleted('conditions', ['id' => $record->id]);
    }

    public function test_destroy_fails_for_unknown_id(): void
    {
        $this->deleteJson('/api/v1/master/conditions/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }
}
