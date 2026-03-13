<?php

namespace Tests\Feature\Master;

use App\Models\InspectionParameter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InspectionParameterCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_show_returns_full_detail(): void
    {
        $record = InspectionParameter::create([
            'code' => 'PARAM-01',
            'name' => 'Visual Check',
            'value_type' => 'text',
            'is_active' => true,
        ]);

        $response = $this->getJson("/api/v1/master/inspection-parameters/{$record->id}");

        $response->assertOk();
        $data = $response->json('data');
        $this->assertSame('PARAM-01', $data['code']);
        $this->assertSame('text', $data['value_type']);
        $this->assertArrayHasKey('options_json', $data);
        $this->assertArrayHasKey('is_required', $data);
        $this->assertArrayHasKey('sort_order', $data);
    }

    public function test_show_returns_404_for_unknown_id(): void
    {
        $this->getJson('/api/v1/master/inspection-parameters/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }

    public function test_store_creates_record_with_valid_data(): void
    {
        $response = $this->postJson('/api/v1/master/inspection-parameters', [
            'code' => 'PARAM-02',
            'name' => 'Measurement',
            'value_type' => 'number',
        ]);

        $response->assertCreated();
        $this->assertSame('PARAM-02', $response->json('data.code'));
        $this->assertDatabaseHas('inspection_parameters', ['code' => 'PARAM-02']);
    }

    public function test_store_fails_validation_when_required_fields_missing(): void
    {
        $response = $this->postJson('/api/v1/master/inspection-parameters', []);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
        $this->assertArrayHasKey('name', $response->json('errors'));
        $this->assertArrayHasKey('value_type', $response->json('errors'));
    }

    public function test_store_fails_when_code_is_not_unique(): void
    {
        InspectionParameter::create(['code' => 'PARAM-01', 'name' => 'Visual Check', 'value_type' => 'text']);

        $response = $this->postJson('/api/v1/master/inspection-parameters', [
            'code' => 'PARAM-01',
            'name' => 'Another Check',
            'value_type' => 'boolean',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_store_with_select_type_requires_options_json(): void
    {
        $response = $this->postJson('/api/v1/master/inspection-parameters', [
            'code' => 'PARAM-03',
            'name' => 'Rating',
            'value_type' => 'select',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('options_json', $response->json('errors'));
    }

    public function test_store_with_select_type_and_options_json_succeeds(): void
    {
        $response = $this->postJson('/api/v1/master/inspection-parameters', [
            'code' => 'PARAM-03',
            'name' => 'Rating',
            'value_type' => 'select',
            'options_json' => ['Good', 'Fair', 'Poor'],
        ]);

        $response->assertCreated();
        $this->assertSame(['Good', 'Fair', 'Poor'], $response->json('data.options_json'));
    }

    public function test_store_with_non_select_type_clears_options_json(): void
    {
        $response = $this->postJson('/api/v1/master/inspection-parameters', [
            'code' => 'PARAM-04',
            'name' => 'Visual Check',
            'value_type' => 'boolean',
            'options_json' => ['Yes', 'No'],
        ]);

        $response->assertCreated();
        $this->assertNull($response->json('data.options_json'));
    }

    public function test_update_modifies_existing_record(): void
    {
        $record = InspectionParameter::create([
            'code' => 'PARAM-01',
            'name' => 'Visual Check',
            'value_type' => 'text',
        ]);

        $response = $this->putJson("/api/v1/master/inspection-parameters/{$record->id}", [
            'name' => 'Visual Check Updated',
        ]);

        $response->assertOk();
        $this->assertSame('Visual Check Updated', $response->json('data.name'));
    }

    public function test_update_changing_value_type_to_non_select_clears_options_json(): void
    {
        $record = InspectionParameter::create([
            'code' => 'PARAM-01',
            'name' => 'Rating',
            'value_type' => 'select',
            'options_json' => ['Good', 'Fair'],
        ]);

        $response = $this->putJson("/api/v1/master/inspection-parameters/{$record->id}", [
            'value_type' => 'text',
        ]);

        $response->assertOk();
        $this->assertNull($response->json('data.options_json'));
    }

    public function test_update_fails_when_code_clashes_with_another_record(): void
    {
        InspectionParameter::create(['code' => 'PARAM-01', 'name' => 'Visual Check', 'value_type' => 'text']);
        $other = InspectionParameter::create(['code' => 'PARAM-02', 'name' => 'Measurement', 'value_type' => 'number']);

        $response = $this->putJson("/api/v1/master/inspection-parameters/{$other->id}", [
            'code' => 'PARAM-01',
        ]);

        $response->assertUnprocessable();
        $this->assertArrayHasKey('code', $response->json('errors'));
    }

    public function test_update_fails_for_unknown_id(): void
    {
        $this->putJson('/api/v1/master/inspection-parameters/00000000-0000-0000-0000-000000000000', ['name' => 'Test'])
            ->assertNotFound();
    }

    public function test_destroy_soft_deletes_record(): void
    {
        $record = InspectionParameter::create([
            'code' => 'PARAM-01',
            'name' => 'Visual Check',
            'value_type' => 'text',
        ]);

        $response = $this->deleteJson("/api/v1/master/inspection-parameters/{$record->id}");

        $response->assertOk();
        $this->assertSoftDeleted('inspection_parameters', ['id' => $record->id]);
    }

    public function test_destroy_fails_for_unknown_id(): void
    {
        $this->deleteJson('/api/v1/master/inspection-parameters/00000000-0000-0000-0000-000000000000')
            ->assertNotFound();
    }
}
