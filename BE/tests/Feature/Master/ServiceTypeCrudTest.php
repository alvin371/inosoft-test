<?php

namespace Tests\Feature\Master;

use App\Models\ServiceType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTypeCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_returns_full_detail(): void
    {
        $record = ServiceType::create(['code' => 'MECH', 'name' => 'Mechanical', 'is_active' => true]);

        $response = $this->getJson("/api/v1/master/service-types/{$record->id}");

        $response->assertOk();
        $data = $response->json();
        $this->assertTrue($data['success']);
        $this->assertSame('MECH', $data['data']['code']);
        $this->assertSame('Mechanical', $data['data']['name']);
        $this->assertArrayHasKey('is_active', $data['data']);
        $this->assertArrayHasKey('created_at', $data['data']);
    }

    public function test_show_returns_404_for_unknown_id(): void
    {
        $response = $this->getJson('/api/v1/master/service-types/00000000-0000-0000-0000-000000000000');

        $response->assertNotFound();
        $this->assertFalse($response->json('success'));
    }

    public function test_store_creates_record_with_valid_data(): void
    {
        $response = $this->postJson('/api/v1/master/service-types', [
            'code' => 'ELEC',
            'name' => 'Electrical',
            'is_active' => true,
        ]);

        $response->assertCreated();
        $data = $response->json();
        $this->assertTrue($data['success']);
        $this->assertSame('ELEC', $data['data']['code']);
        $this->assertDatabaseHas('service_types', ['code' => 'ELEC']);
    }

    public function test_store_fails_validation_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/v1/master/service-types', []);

        $response->assertUnprocessable();
        $data = $response->json();
        $this->assertFalse($data['success']);
        $this->assertArrayHasKey('code', $data['errors']);
        $this->assertArrayHasKey('name', $data['errors']);
    }

    public function test_store_fails_when_code_is_not_unique(): void
    {
        ServiceType::create(['code' => 'MECH', 'name' => 'Mechanical', 'is_active' => true]);

        $response = $this->postJson('/api/v1/master/service-types', [
            'code' => 'MECH',
            'name' => 'Another Mechanical',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_modifies_existing_record(): void
    {
        $record = ServiceType::create(['code' => 'MECH', 'name' => 'Mechanical', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/service-types/{$record->id}", [
            'code' => 'MECH',
            'name' => 'Mechanical Updated',
        ]);

        $response->assertOk();
        $this->assertSame('Mechanical Updated', $response->json('data.name'));
        $this->assertDatabaseHas('service_types', ['id' => $record->id, 'name' => 'Mechanical Updated']);
    }

    public function test_update_fails_when_code_clashes_with_another_record(): void
    {
        ServiceType::create(['code' => 'MECH', 'name' => 'Mechanical', 'is_active' => true]);
        $other = ServiceType::create(['code' => 'ELEC', 'name' => 'Electrical', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/service-types/{$other->id}", [
            'code' => 'MECH',
            'name' => 'Electrical',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_fails_for_unknown_id(): void
    {
        $response = $this->putJson('/api/v1/master/service-types/00000000-0000-0000-0000-000000000000', [
            'name' => 'Test',
        ]);

        $response->assertNotFound();
    }

    public function test_destroy_soft_deletes_record(): void
    {
        $record = ServiceType::create(['code' => 'MECH', 'name' => 'Mechanical', 'is_active' => true]);

        $response = $this->deleteJson("/api/v1/master/service-types/{$record->id}");

        $response->assertOk();
        $this->assertTrue($response->json('success'));
        $this->assertSoftDeleted('service_types', ['id' => $record->id]);
    }

    public function test_destroy_fails_for_unknown_id(): void
    {
        $response = $this->deleteJson('/api/v1/master/service-types/00000000-0000-0000-0000-000000000000');

        $response->assertNotFound();
    }
}
