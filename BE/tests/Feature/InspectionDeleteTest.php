<?php

namespace Tests\Feature;

use App\Models\Inspection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesTestData;
use Tests\TestCase;

class InspectionDeleteTest extends TestCase
{
    use CreatesTestData, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedMasterData();
    }

    public function test_bulk_delete_open_inspections(): void
    {
        $i1 = $this->createOpenInspection();
        $i2 = $this->createOpenInspection(['request_no' => 'REQ-2025-0002']);

        $response = $this->patchJson('/api/v1/inspections/delete', [
            'ids' => [$i1->id, $i2->id],
        ]);

        $response->assertOk();
        $this->assertTrue($response->json('success'));
        $this->assertSame(0, Inspection::count());
        $this->assertSame(2, Inspection::withTrashed()->count());
    }

    public function test_bulk_delete_single_inspection(): void
    {
        $inspection = $this->createOpenInspection();

        $response = $this->patchJson('/api/v1/inspections/delete', [
            'ids' => [$inspection->id],
        ]);

        $response->assertOk();
        $this->assertSame(0, Inspection::count());
    }

    public function test_reject_delete_for_review_inspection(): void
    {
        $inspection = $this->createForReviewInspection();

        $response = $this->patchJson('/api/v1/inspections/delete', [
            'ids' => [$inspection->id],
        ]);

        $response->assertStatus(422);
        $this->assertFalse($response->json('success'));
        $this->assertSame(1, Inspection::count());
    }

    public function test_reject_delete_completed_inspection(): void
    {
        $inspection = $this->createCompletedInspection();

        $response = $this->patchJson('/api/v1/inspections/delete', [
            'ids' => [$inspection->id],
        ]);

        $response->assertStatus(422);
        $this->assertFalse($response->json('success'));
    }

    public function test_validation_fails_when_ids_empty(): void
    {
        $response = $this->patchJson('/api/v1/inspections/delete', [
            'ids' => [],
        ]);

        $response->assertStatus(422);
        $this->assertArrayHasKey('ids', $response->json('errors'));
    }

    public function test_validation_fails_when_ids_missing(): void
    {
        $response = $this->patchJson('/api/v1/inspections/delete', []);

        $response->assertStatus(422);
        $this->assertArrayHasKey('ids', $response->json('errors'));
    }

    public function test_validation_fails_when_id_not_found(): void
    {
        $response = $this->patchJson('/api/v1/inspections/delete', [
            'ids' => ['00000000-0000-0000-0000-000000000000'],
        ]);

        $response->assertStatus(422);
    }

    public function test_bulk_delete_is_transactional_all_or_nothing(): void
    {
        $open = $this->createOpenInspection();
        $forReview = $this->createForReviewInspection(['request_no' => 'REQ-2025-0002']);

        $response = $this->patchJson('/api/v1/inspections/delete', [
            'ids' => [$open->id, $forReview->id],
        ]);

        $response->assertStatus(422);
        // open inspection should NOT be deleted since transaction rolled back
        $this->assertSame(2, Inspection::count());
    }
}
