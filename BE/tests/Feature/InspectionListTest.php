<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\CreatesTestData;
use Tests\TestCase;

class InspectionListTest extends TestCase
{
    use CreatesTestData, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedMasterData();
    }

    public function test_list_returns_paginated_response(): void
    {
        $this->createOpenInspection();
        $this->createOpenInspection(['request_no' => 'REQ-2025-0002']);

        $response = $this->getJson('/api/v1/inspections');

        $response->assertOk();
        $data = $response->json();

        $this->assertTrue($data['success']);
        $this->assertSame('Success get inspection list.', $data['message']);
        $this->assertArrayHasKey('items', $data);
        $this->assertArrayHasKey('meta', $data);
        $this->assertSame('1.0.0', $data['version']);
        $this->assertCount(2, $data['items']);
        $this->assertSame(2, $data['meta']['total']);
        $this->assertSame(1, $data['meta']['page']);
    }

    public function test_list_item_shape(): void
    {
        $this->createOpenInspection();

        $response = $this->getJson('/api/v1/inspections');

        $item = $response->json('items.0');
        $this->assertArrayHasKey('id', $item);
        $this->assertArrayHasKey('request_no', $item);
        $this->assertArrayHasKey('location', $item);
        $this->assertArrayHasKey('status', $item);
        $this->assertArrayHasKey('items_count', $item);
    }

    public function test_filter_by_status(): void
    {
        $this->createOpenInspection();
        $this->createForReviewInspection(['request_no' => 'REQ-2025-0002']);

        $response = $this->getJson('/api/v1/inspections?status=open');

        $response->assertOk();
        $data = $response->json();
        $this->assertCount(1, $data['items']);
        $this->assertSame('open', $data['items'][0]['status']);
    }

    public function test_filter_by_for_review_status(): void
    {
        $this->createOpenInspection();
        $this->createForReviewInspection(['request_no' => 'REQ-2025-0002']);
        $this->createForReviewInspection(['request_no' => 'REQ-2025-0003']);

        $response = $this->getJson('/api/v1/inspections?status=for_review');

        $response->assertOk();
        $data = $response->json();
        $this->assertCount(2, $data['items']);
    }

    public function test_filter_by_search(): void
    {
        $this->createOpenInspection(['request_no' => 'REQ-2025-0001']);
        $this->createOpenInspection(['request_no' => 'REQ-2025-0002']);

        $response = $this->getJson('/api/v1/inspections?search=0001');

        $response->assertOk();
        $data = $response->json();
        $this->assertCount(1, $data['items']);
        $this->assertSame('REQ-2025-0001', $data['items'][0]['request_no']);
    }

    public function test_pagination(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            $this->createOpenInspection(['request_no' => 'REQ-2025-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT)]);
        }

        $response = $this->getJson('/api/v1/inspections?per_page=5&page=2');

        $response->assertOk();
        $data = $response->json();
        $this->assertCount(5, $data['items']);
        $this->assertSame(15, $data['meta']['total']);
        $this->assertSame(3, $data['meta']['total_page']);
        $this->assertSame(2, $data['meta']['page']);
    }

    public function test_empty_list(): void
    {
        $response = $this->getJson('/api/v1/inspections');

        $response->assertOk();
        $data = $response->json();
        $this->assertCount(0, $data['items']);
        $this->assertSame(0, $data['meta']['total']);
    }
}
