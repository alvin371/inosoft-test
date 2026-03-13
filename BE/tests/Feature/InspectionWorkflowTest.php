<?php

namespace Tests\Feature;

use App\Enums\InspectionStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesTestData;
use Tests\TestCase;

class InspectionWorkflowTest extends TestCase
{
    use CreatesTestData, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedMasterData();
    }

    public function test_submit_open_inspection_moves_to_for_review(): void
    {
        $inspection = $this->createOpenInspection();

        $response = $this->patchJson("/api/v1/inspections/{$inspection->id}/submit");

        $response->assertOk();
        $this->assertSame('for_review', $response->json('data.status'));
        $this->assertSame(InspectionStatus::ForReview->value, $inspection->fresh()->status->value);
    }

    public function test_submit_creates_review_record(): void
    {
        $inspection = $this->createOpenInspection();

        $this->patchJson("/api/v1/inspections/{$inspection->id}/submit", [
            'comment' => 'Ready for review',
        ]);

        $this->assertDatabaseHas('inspection_reviews', [
            'inspection_id' => $inspection->id,
            'action' => 'submitted',
            'comment' => 'Ready for review',
        ]);
    }

    public function test_submit_creates_status_history(): void
    {
        $inspection = $this->createOpenInspection();

        $this->patchJson("/api/v1/inspections/{$inspection->id}/submit");

        $this->assertDatabaseHas('inspection_status_histories', [
            'inspection_id' => $inspection->id,
            'from_status' => 'open',
            'to_status' => 'for_review',
        ]);
    }

    public function test_reject_submit_when_already_for_review(): void
    {
        $inspection = $this->createForReviewInspection();

        $response = $this->patchJson("/api/v1/inspections/{$inspection->id}/submit");

        $response->assertStatus(422);
        $this->assertFalse($response->json('success'));
        $this->assertStringContainsString('Cannot transition', $response->json('error_message'));
    }

    public function test_reject_submit_when_completed(): void
    {
        $inspection = $this->createCompletedInspection();

        $response = $this->patchJson("/api/v1/inspections/{$inspection->id}/submit");

        $response->assertStatus(422);
        $this->assertFalse($response->json('success'));
    }

    public function test_complete_for_review_inspection(): void
    {
        $inspection = $this->createForReviewInspection();

        $response = $this->patchJson("/api/v1/inspections/{$inspection->id}/complete");

        $response->assertOk();
        $this->assertSame('completed', $response->json('data.status'));
        $this->assertSame(InspectionStatus::Completed->value, $inspection->fresh()->status->value);
    }

    public function test_reject_complete_from_open(): void
    {
        $inspection = $this->createOpenInspection();

        $response = $this->patchJson("/api/v1/inspections/{$inspection->id}/complete");

        $response->assertStatus(422);
        $this->assertFalse($response->json('success'));
    }

    public function test_reject_complete_when_already_completed(): void
    {
        $inspection = $this->createCompletedInspection();

        $response = $this->patchJson("/api/v1/inspections/{$inspection->id}/complete");

        $response->assertStatus(422);
        $this->assertFalse($response->json('success'));
    }

    public function test_return_for_review_to_open(): void
    {
        $inspection = $this->createForReviewInspection();

        $response = $this->patchJson("/api/v1/inspections/{$inspection->id}/return", [
            'comment' => 'Needs revision',
        ]);

        $response->assertOk();
        $this->assertSame('open', $response->json('data.status'));
        $this->assertSame(InspectionStatus::Open->value, $inspection->fresh()->status->value);
    }

    public function test_reject_return_from_open(): void
    {
        $inspection = $this->createOpenInspection();

        $response = $this->patchJson("/api/v1/inspections/{$inspection->id}/return");

        $response->assertStatus(422);
        $this->assertFalse($response->json('success'));
    }

    public function test_approve_for_review_inspection(): void
    {
        $inspection = $this->createForReviewInspection();

        $response = $this->patchJson("/api/v1/inspections/{$inspection->id}/approve");

        $response->assertOk();
        $this->assertSame('for_review', $response->json('data.status'));
    }

    public function test_workflow_response_format(): void
    {
        $inspection = $this->createOpenInspection();

        $response = $this->patchJson("/api/v1/inspections/{$inspection->id}/submit");

        $response->assertOk();
        $data = $response->json();
        $this->assertArrayHasKey('success', $data);
        $this->assertArrayHasKey('data', $data);
        $this->assertArrayHasKey('status_code', $data);
        $this->assertArrayHasKey('version', $data);
        $this->assertSame('1.0.0', $data['version']);
    }

    public function test_workflow_error_format(): void
    {
        $inspection = $this->createCompletedInspection();

        $response = $this->patchJson("/api/v1/inspections/{$inspection->id}/submit");

        $response->assertStatus(422);
        $data = $response->json();
        $this->assertArrayHasKey('success', $data);
        $this->assertArrayHasKey('error_message', $data);
        $this->assertArrayHasKey('status_code', $data);
        $this->assertArrayHasKey('version', $data);
        $this->assertFalse($data['success']);
        $this->assertSame(422, $data['status_code']);
    }
}
