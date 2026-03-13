<?php

namespace Tests\Feature;

use App\Enums\InspectionStatus;
use App\Models\Inspection;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InspectionSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_twenty_related_inspections_for_api_listing(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('inspections', 20);
        $this->assertDatabaseCount('inspection_items', 100);

        $inspections = Inspection::query()
            ->with(['scopeOfWork', 'items.lot'])
            ->withCount('items')
            ->orderBy('request_no')
            ->get();

        $this->assertCount(20, $inspections);
        $this->assertCount(20, $inspections->pluck('request_no')->unique());
        $this->assertEqualsCanonicalizing(
            [
                InspectionStatus::Open->value,
                InspectionStatus::ForReview->value,
                InspectionStatus::Completed->value,
            ],
            $inspections->pluck('status')->map->value->unique()->values()->all()
        );

        foreach ($inspections as $inspection) {
            $this->assertSame(5, $inspection->items_count);
            $this->assertNotNull($inspection->scopeOfWork);
            $this->assertSame($inspection->service_type_id, $inspection->scopeOfWork->service_type_id);

            foreach ($inspection->items as $item) {
                $this->assertNotNull($item->lot);
                $this->assertSame($item->inventory_item_id, $item->lot->inventory_item_id);
            }
        }
    }

    public function test_database_seeder_creates_status_distribution_and_customer_charge_pairs(): void
    {
        $this->seed(DatabaseSeeder::class);

        $statusCounts = Inspection::query()
            ->select('status', DB::raw('count(*) as aggregate'))
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $this->assertSame(7, $statusCounts[InspectionStatus::Open->value]);
        $this->assertSame(7, $statusCounts[InspectionStatus::ForReview->value]);
        $this->assertSame(6, $statusCounts[InspectionStatus::Completed->value]);
        $this->assertSame(10, Inspection::query()->where('charge_to_customer', true)->count());
        $this->assertSame(10, Inspection::query()->whereNotNull('customer_id')->count());
    }
}
