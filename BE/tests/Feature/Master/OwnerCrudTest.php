<?php

namespace Tests\Feature\Master;

use App\Models\Owner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_returns_full_detail(): void
    {
        $record = Owner::create(['code' => 'OWN-01', 'name' => 'Owner A', 'is_active' => true]);

        $response = $this->getJson("/api/v1/master/owners/{$record->id}");

        $response->assertOk();
        $this->assertSame('OWN-01', $response->json('data.code'));
        $this->assertSame('Owner A', $response->json('data.name'));
    }

    public function test_show_returns_404_for_unknown_id(): void
    {
        $this->getJson('/api/v1/master/owners/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }

    public function test_store_creates_record_with_valid_data(): void
    {
        $response = $this->postJson('/api/v1/master/owners', [
            'code' => 'OWN-02',
            'name' => 'Owner B',
            'is_active' => true,
        ]);

        $response->assertCreated();
        $this->assertSame('OWN-02', $response->json('data.code'));
        $this->assertDatabaseHas('owners', ['code' => 'OWN-02']);
    }

    public function test_store_fails_validation_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/v1/master/owners', []);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
        $this->assertArrayHasKey('name', $response->json('errors'));
    }

    public function test_store_fails_when_code_is_not_unique(): void
    {
        Owner::create(['code' => 'OWN-01', 'name' => 'Owner A', 'is_active' => true]);

        $response = $this->postJson('/api/v1/master/owners', [
            'code' => 'OWN-01',
            'name' => 'Another Owner',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_modifies_existing_record(): void
    {
        $record = Owner::create(['code' => 'OWN-01', 'name' => 'Owner A', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/owners/{$record->id}", [
            'code' => 'OWN-01',
            'name' => 'Owner A Updated',
        ]);

        $response->assertOk();
        $this->assertSame('Owner A Updated', $response->json('data.name'));
    }

    public function test_update_fails_when_code_clashes_with_another_record(): void
    {
        Owner::create(['code' => 'OWN-01', 'name' => 'Owner A', 'is_active' => true]);
        $other = Owner::create(['code' => 'OWN-02', 'name' => 'Owner B', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/owners/{$other->id}", [
            'code' => 'OWN-01',
            'name' => 'Owner B',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_fails_for_unknown_id(): void
    {
        $this->putJson('/api/v1/master/owners/00000000-0000-0000-0000-000000000000', ['name' => 'Test'])
            ->assertNotFound();
    }

    public function test_destroy_soft_deletes_record(): void
    {
        $record = Owner::create(['code' => 'OWN-01', 'name' => 'Owner A', 'is_active' => true]);

        $response = $this->deleteJson("/api/v1/master/owners/{$record->id}");

        $response->assertOk();
        $this->assertSoftDeleted('owners', ['id' => $record->id]);
    }

    public function test_destroy_fails_for_unknown_id(): void
    {
        $this->deleteJson('/api/v1/master/owners/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }
}
