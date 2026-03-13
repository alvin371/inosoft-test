<?php

namespace Tests\Feature\Master;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_returns_full_detail(): void
    {
        $record = Customer::create(['code' => 'CUST-01', 'name' => 'Acme Corp', 'is_active' => true]);

        $response = $this->getJson("/api/v1/master/customers/{$record->id}");

        $response->assertOk();
        $this->assertSame('CUST-01', $response->json('data.code'));
        $this->assertSame('Acme Corp', $response->json('data.name'));
    }

    public function test_show_returns_404_for_unknown_id(): void
    {
        $this->getJson('/api/v1/master/customers/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }

    public function test_store_creates_record_with_valid_data(): void
    {
        $response = $this->postJson('/api/v1/master/customers', [
            'code' => 'CUST-02',
            'name' => 'Beta Inc',
            'is_active' => true,
        ]);

        $response->assertCreated();
        $this->assertSame('CUST-02', $response->json('data.code'));
        $this->assertDatabaseHas('customers', ['code' => 'CUST-02']);
    }

    public function test_store_fails_validation_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/v1/master/customers', []);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
        $this->assertArrayHasKey('name', $response->json('errors'));
    }

    public function test_store_fails_when_code_is_not_unique(): void
    {
        Customer::create(['code' => 'CUST-01', 'name' => 'Acme Corp', 'is_active' => true]);

        $response = $this->postJson('/api/v1/master/customers', [
            'code' => 'CUST-01',
            'name' => 'Another Corp',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_modifies_existing_record(): void
    {
        $record = Customer::create(['code' => 'CUST-01', 'name' => 'Acme Corp', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/customers/{$record->id}", [
            'code' => 'CUST-01',
            'name' => 'Acme Corp Updated',
        ]);

        $response->assertOk();
        $this->assertSame('Acme Corp Updated', $response->json('data.name'));
    }

    public function test_update_fails_when_code_clashes_with_another_record(): void
    {
        Customer::create(['code' => 'CUST-01', 'name' => 'Acme Corp', 'is_active' => true]);
        $other = Customer::create(['code' => 'CUST-02', 'name' => 'Beta Inc', 'is_active' => true]);

        $response = $this->putJson("/api/v1/master/customers/{$other->id}", [
            'code' => 'CUST-01',
            'name' => 'Beta Inc',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_fails_for_unknown_id(): void
    {
        $this->putJson('/api/v1/master/customers/00000000-0000-0000-0000-000000000000', ['name' => 'Test'])
            ->assertNotFound();
    }

    public function test_destroy_soft_deletes_record(): void
    {
        $record = Customer::create(['code' => 'CUST-01', 'name' => 'Acme Corp', 'is_active' => true]);

        $response = $this->deleteJson("/api/v1/master/customers/{$record->id}");

        $response->assertOk();
        $this->assertSoftDeleted('customers', ['id' => $record->id]);
    }

    public function test_destroy_fails_for_unknown_id(): void
    {
        $this->deleteJson('/api/v1/master/customers/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }
}
