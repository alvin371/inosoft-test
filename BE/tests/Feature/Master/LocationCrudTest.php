<?php

namespace Tests\Feature\Master;

use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_returns_full_detail(): void
    {
        $record = Location::create(['code' => 'LOC-01', 'name' => 'Site A', 'is_active' => true]);

        $response = $this->getJson("/api/v1/master/locations/{$record->id}");

        $response->assertOk();
        $this->assertSame('LOC-01', $response->json('data.code'));
        $this->assertSame('Site A', $response->json('data.name'));
    }

    public function test_show_returns_404_for_unknown_id(): void
    {
        $this->getJson('/api/v1/master/locations/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }

    public function test_store_creates_record_with_valid_data(): void
    {
        $response = $this->postJson('/api/v1/master/locations', [
            'code' => 'LOC-02',
            'name' => 'Site B',
            'is_active' => true,
        ]);

        $response->assertCreated();
        $this->assertSame('LOC-02', $response->json('data.code'));
        $this->assertDatabaseHas('locations', ['code' => 'LOC-02']);
    }

    public function test_store_fails_validation_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/v1/master/locations', []);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
        $this->assertArrayHasKey('name', $response->json('errors'));
    }

    public function test_store_fails_when_code_is_not_unique(): void
    {
        Location::create(['code' => 'LOC-01', 'name' => 'Site A', 'is_active' => true]);

        $response = $this->postJson('/api/v1/master/locations', [
            'code' => 'LOC-01',
            'name' => 'Another Site',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_modifies_existing_record(): void
    {
        $record = Location::create(['code' => 'LOC-01', 'name' => 'Site A', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/locations/{$record->id}", [
            'code' => 'LOC-01',
            'name' => 'Site A Updated',
        ]);

        $response->assertOk();
        $this->assertSame('Site A Updated', $response->json('data.name'));
    }

    public function test_update_fails_when_code_clashes_with_another_record(): void
    {
        Location::create(['code' => 'LOC-01', 'name' => 'Site A', 'is_active' => true]);
        $other = Location::create(['code' => 'LOC-02', 'name' => 'Site B', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/locations/{$other->id}", [
            'code' => 'LOC-01',
            'name' => 'Site B',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_fails_for_unknown_id(): void
    {
        $this->putJson('/api/v1/master/locations/00000000-0000-0000-0000-000000000000', ['name' => 'Test'])
            ->assertNotFound();
    }

    public function test_destroy_soft_deletes_record(): void
    {
        $record = Location::create(['code' => 'LOC-01', 'name' => 'Site A', 'is_active' => true]);

        $response = $this->deleteJson("/api/v1/master/locations/{$record->id}");

        $response->assertOk();
        $this->assertSoftDeleted('locations', ['id' => $record->id]);
    }

    public function test_destroy_fails_for_unknown_id(): void
    {
        $this->deleteJson('/api/v1/master/locations/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }
}
