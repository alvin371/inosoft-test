<?php

namespace Tests\Feature;

use App\Models\InspectionParameter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesTestData;
use Tests\TestCase;

class ItemResultTest extends TestCase
{
    use CreatesTestData, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedMasterData();
    }

    public function test_save_results_for_inspection_item(): void
    {
        $inspection = $this->createOpenInspection();
        $item = $inspection->items()->first();
        $parameter = InspectionParameter::create([
            'code' => 'PARAM-01',
            'name' => 'Visual Check',
            'value_type' => 'text',
        ]);

        $response = $this->postJson("/api/v1/inspections/{$inspection->id}/items/{$item->id}/results", [
            'results' => [
                [
                    'inspection_parameter_id' => $parameter->id,
                    'result_value' => 'OK',
                    'result_status' => 'pass',
                    'notes' => 'Looks good',
                ],
            ],
        ]);

        $response->assertOk();
        $this->assertTrue($response->json('success'));
        $this->assertDatabaseHas('inspection_item_results', [
            'inspection_item_id' => $item->id,
            'inspection_parameter_id' => $parameter->id,
            'result_value' => 'OK',
            'result_status' => 'pass',
        ]);
    }

    public function test_save_multiple_results(): void
    {
        $inspection = $this->createOpenInspection();
        $item = $inspection->items()->first();

        $param1 = InspectionParameter::create(['code' => 'P1', 'name' => 'Check 1', 'value_type' => 'text']);
        $param2 = InspectionParameter::create(['code' => 'P2', 'name' => 'Check 2', 'value_type' => 'boolean']);

        $response = $this->postJson("/api/v1/inspections/{$inspection->id}/items/{$item->id}/results", [
            'results' => [
                ['inspection_parameter_id' => $param1->id, 'result_status' => 'pass'],
                ['inspection_parameter_id' => $param2->id, 'result_status' => 'fail'],
            ],
        ]);

        $response->assertOk();
        $this->assertSame(2, $item->results()->count());
    }

    public function test_upsert_updates_existing_result(): void
    {
        $inspection = $this->createOpenInspection();
        $item = $inspection->items()->first();
        $parameter = InspectionParameter::create(['code' => 'P1', 'name' => 'Check 1', 'value_type' => 'text']);

        $this->postJson("/api/v1/inspections/{$inspection->id}/items/{$item->id}/results", [
            'results' => [
                ['inspection_parameter_id' => $parameter->id, 'result_status' => 'pending'],
            ],
        ]);

        $this->postJson("/api/v1/inspections/{$inspection->id}/items/{$item->id}/results", [
            'results' => [
                ['inspection_parameter_id' => $parameter->id, 'result_status' => 'pass'],
            ],
        ]);

        $this->assertSame(1, $item->results()->count());
        $this->assertSame('pass', $item->results()->first()->result_status->value);
    }

    public function test_progress_percentage_updated_after_save(): void
    {
        $inspection = $this->createOpenInspection();
        $item = $inspection->items()->first();

        $param1 = InspectionParameter::create(['code' => 'P1', 'name' => 'Check 1', 'value_type' => 'text']);
        $param2 = InspectionParameter::create(['code' => 'P2', 'name' => 'Check 2', 'value_type' => 'text']);

        $this->postJson("/api/v1/inspections/{$inspection->id}/items/{$item->id}/results", [
            'results' => [
                ['inspection_parameter_id' => $param1->id, 'result_status' => 'pass'],
                ['inspection_parameter_id' => $param2->id, 'result_status' => 'pending'],
            ],
        ]);

        $this->assertSame('50.00', $item->fresh()->progress_percentage);
    }

    public function test_returns_404_for_nonexistent_item(): void
    {
        $inspection = $this->createOpenInspection();
        $parameter = InspectionParameter::create(['code' => 'P1', 'name' => 'Check 1', 'value_type' => 'text']);

        $response = $this->postJson("/api/v1/inspections/{$inspection->id}/items/nonexistent/results", [
            'results' => [
                ['inspection_parameter_id' => $parameter->id, 'result_status' => 'pass'],
            ],
        ]);

        $response->assertStatus(404);
    }

    public function test_validation_fails_when_results_empty(): void
    {
        $inspection = $this->createOpenInspection();
        $item = $inspection->items()->first();

        $response = $this->postJson("/api/v1/inspections/{$inspection->id}/items/{$item->id}/results", [
            'results' => [],
        ]);

        $response->assertStatus(422);
        $this->assertFalse($response->json('success'));
    }
}
