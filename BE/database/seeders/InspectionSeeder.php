<?php

namespace Database\Seeders;

use App\Enums\InspectionStatus;
use App\Enums\ReviewAction;
use App\Models\Allocation;
use App\Models\Condition;
use App\Models\Customer;
use App\Models\Inspection;
use App\Models\InventoryItem;
use App\Models\Location;
use App\Models\Lot;
use App\Models\Owner;
use App\Models\ScopeOfWork;
use App\Models\ServiceType;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class InspectionSeeder extends Seeder
{
    public function run(): void
    {
        $serviceTypes = ServiceType::query()->orderBy('code')->get()->values();
        $scopeOfWorksByServiceType = ScopeOfWork::query()
            ->orderBy('code')
            ->get()
            ->groupBy('service_type_id');
        $locations = Location::query()->orderBy('code')->get()->values();
        $customers = Customer::query()->orderBy('code')->get()->values();
        $inventoryItems = InventoryItem::query()->orderBy('code')->get()->values();
        $lotsByInventoryItem = Lot::query()->orderBy('lot_no')->get()->keyBy('inventory_item_id');
        $owners = Owner::query()->orderBy('code')->get()->values();
        $allocations = Allocation::query()->orderBy('code')->get()->values();
        $conditions = Condition::query()->orderBy('code')->get()->values();

        $this->ensureSeedDependencies(
            $serviceTypes,
            $locations,
            $customers,
            $inventoryItems,
            $owners,
            $allocations,
            $conditions,
            $scopeOfWorksByServiceType
        );

        $seedActorId = (string) Str::uuid();

        DB::transaction(function () use (
            $serviceTypes,
            $scopeOfWorksByServiceType,
            $locations,
            $customers,
            $inventoryItems,
            $lotsByInventoryItem,
            $owners,
            $allocations,
            $conditions,
            $seedActorId
        ) {
            for ($inspectionIndex = 0; $inspectionIndex < 20; $inspectionIndex++) {
                $serviceType = $serviceTypes[$inspectionIndex];
                $scopeOfWork = $scopeOfWorksByServiceType[$serviceType->id]->first();
                $location = $locations[$inspectionIndex];
                $customer = $customers[19 - $inspectionIndex];
                $status = $this->resolveStatus($inspectionIndex);
                $createdAt = CarbonImmutable::now()
                    ->subDays(20 - $inspectionIndex)
                    ->setTime(8 + ($inspectionIndex % 8), 15, 0);

                $requestNumber = sprintf('REQ-%s-%04d', $createdAt->year, $inspectionIndex + 1);

                Inspection::withTrashed()->where('request_no', $requestNumber)->first()?->forceDelete();

                $primaryInventoryItem = $inventoryItems[$inspectionIndex];
                $primaryLot = $lotsByInventoryItem->get($primaryInventoryItem->id);

                if ($primaryLot === null) {
                    throw new RuntimeException(
                        sprintf('Lot data is missing for inventory item [%s].', $primaryInventoryItem->code)
                    );
                }

                $submittedAt = $status === InspectionStatus::Open ? null : $createdAt->addHours(4);
                $completedAt = $status === InspectionStatus::Completed ? $createdAt->addDays(2) : null;

                $inspection = Inspection::query()->create([
                    'request_no' => $requestNumber,
                    'service_type_id' => $serviceType->id,
                    'scope_of_work_id' => $scopeOfWork->id,
                    'location_id' => $location->id,
                    'related_reference_type' => 'lot',
                    'related_reference_id' => $primaryLot->id,
                    'related_reference_no' => $primaryLot->lot_no,
                    'customer_id' => $inspectionIndex % 2 === 0 ? $customer->id : null,
                    'charge_to_customer' => $inspectionIndex % 2 === 0,
                    'custom_field_header' => sprintf('Batch-%02d', $inspectionIndex + 1),
                    'dc_code' => sprintf('DC-%s-%02d', $createdAt->format('ym'), $inspectionIndex + 1),
                    'date_submitted' => $submittedAt,
                    'estimated_completion_date' => $createdAt->addDays(5 + $inspectionIndex)->toDateString(),
                    'status' => $status->value,
                    'note_to_yard' => sprintf(
                        'Seeded inspection %02d for %s at %s.',
                        $inspectionIndex + 1,
                        $serviceType->name,
                        $location->name
                    ),
                    'submitted_at' => $submittedAt,
                    'reviewed_at' => $status === InspectionStatus::Completed ? $createdAt->addDay() : null,
                    'completed_at' => $completedAt,
                    'created_by' => $seedActorId,
                    'updated_by' => $seedActorId,
                ]);

                $inspection->forceFill([
                    'created_at' => $createdAt,
                    'updated_at' => $completedAt ?? $submittedAt ?? $createdAt,
                ])->saveQuietly();

                $this->seedItems(
                    $inspection,
                    $inspectionIndex,
                    $status,
                    $inventoryItems,
                    $lotsByInventoryItem,
                    $owners,
                    $allocations,
                    $conditions,
                    $createdAt
                );

                $this->seedCharges($inspection, $inspectionIndex, $createdAt);
                $this->seedWorkflowTrail($inspection, $status, $seedActorId, $createdAt);
            }
        });
    }

    private function ensureSeedDependencies(
        Collection $serviceTypes,
        Collection $locations,
        Collection $customers,
        Collection $inventoryItems,
        Collection $owners,
        Collection $allocations,
        Collection $conditions,
        Collection $scopeOfWorksByServiceType
    ): void {
        if ($serviceTypes->count() < 20) {
            throw new RuntimeException('InspectionSeeder requires at least 20 service types.');
        }

        if ($locations->count() < 20) {
            throw new RuntimeException('InspectionSeeder requires at least 20 locations.');
        }

        if ($customers->count() < 20) {
            throw new RuntimeException('InspectionSeeder requires at least 20 customers.');
        }

        if ($inventoryItems->count() < 20) {
            throw new RuntimeException('InspectionSeeder requires at least 20 inventory items.');
        }

        if ($owners->count() < 20) {
            throw new RuntimeException('InspectionSeeder requires at least 20 owners.');
        }

        if ($allocations->count() < 20) {
            throw new RuntimeException('InspectionSeeder requires at least 20 allocations.');
        }

        if ($conditions->count() < 20) {
            throw new RuntimeException('InspectionSeeder requires at least 20 conditions.');
        }

        if ($scopeOfWorksByServiceType->count() < 20) {
            throw new RuntimeException('InspectionSeeder requires a scope of work for every seeded service type.');
        }
    }

    private function seedItems(
        Inspection $inspection,
        int $inspectionIndex,
        InspectionStatus $status,
        Collection $inventoryItems,
        Collection $lotsByInventoryItem,
        Collection $owners,
        Collection $allocations,
        Collection $conditions,
        CarbonImmutable $createdAt
    ): void {
        for ($itemIndex = 0; $itemIndex < 5; $itemIndex++) {
            $masterIndex = ($inspectionIndex + $itemIndex) % $inventoryItems->count();
            $inventoryItem = $inventoryItems[$masterIndex];
            $lot = $lotsByInventoryItem->get($inventoryItem->id);

            if ($lot === null) {
                throw new RuntimeException(
                    sprintf('Lot data is missing for inventory item [%s].', $inventoryItem->code)
                );
            }

            $availableQty = (float) $lot->available_qty;
            $qtyRequired = min($availableQty, (float) (($inspectionIndex + 2) * ($itemIndex + 1)));
            $qtyInspected = $status === InspectionStatus::Open
                ? max($qtyRequired - ($itemIndex + 1), 0.0)
                : $qtyRequired;
            $qtyFailed = $status === InspectionStatus::Completed && $itemIndex === 4 ? min(1.0, $qtyInspected) : 0.0;
            $qtyPassed = max($qtyInspected - $qtyFailed, 0.0);
            $progressPercentage = match ($status) {
                InspectionStatus::Open => 15 + ($itemIndex * 10),
                InspectionStatus::ForReview => 85 + $itemIndex,
                InspectionStatus::Completed => 100,
            };

            $inspectionItem = $inspection->items()->create([
                'inventory_item_id' => $inventoryItem->id,
                'lot_id' => $lot->id,
                'item_description_snapshot' => sprintf(
                    '%s prepared for seeded inspection %02d item %02d',
                    $inventoryItem->name,
                    $inspectionIndex + 1,
                    $itemIndex + 1
                ),
                'owner_id' => $owners[($inspectionIndex + $itemIndex) % $owners->count()]->id,
                'allocation_id' => $allocations[($inspectionIndex + $itemIndex) % $allocations->count()]->id,
                'condition_id' => $conditions[($inspectionIndex + $itemIndex) % $conditions->count()]->id,
                'available_qty' => $availableQty,
                'qty_required' => $qtyRequired,
                'qty_inspected' => $qtyInspected,
                'qty_passed' => $qtyPassed,
                'qty_failed' => $qtyFailed,
                'inspection_required' => true,
                'progress_percentage' => $progressPercentage,
                'remarks' => sprintf(
                    'Seed item %02d.%02d for sorting and pagination checks.',
                    $inspectionIndex + 1,
                    $itemIndex + 1
                ),
                'sort_order' => $itemIndex + 1,
            ]);

            $inspectionItem->forceFill([
                'created_at' => $createdAt->addMinutes($itemIndex * 7),
                'updated_at' => $createdAt->addMinutes(($itemIndex * 7) + 3),
            ])->saveQuietly();
        }
    }

    private function seedCharges(Inspection $inspection, int $inspectionIndex, CarbonImmutable $createdAt): void
    {
        if (! $inspection->charge_to_customer) {
            return;
        }

        for ($chargeIndex = 0; $chargeIndex < 2; $chargeIndex++) {
            $qty = (float) ($chargeIndex + 1);
            $unitPrice = (float) (150 + ($inspectionIndex * 10) + ($chargeIndex * 25));

            $charge = $inspection->charges()->create([
                'order_no' => sprintf('%02d', $chargeIndex + 1),
                'service_code' => sprintf('SRV-%02d-%02d', $inspectionIndex + 1, $chargeIndex + 1),
                'service_description' => sprintf(
                    'Seed charge %02d for inspection %02d',
                    $chargeIndex + 1,
                    $inspectionIndex + 1
                ),
                'qty' => $qty,
                'unit_price' => $unitPrice,
                'currency' => 'USD',
                'total_amount' => number_format($qty * $unitPrice, 2, '.', ''),
            ]);

            $charge->forceFill([
                'created_at' => $createdAt->addMinutes(40 + ($chargeIndex * 5)),
                'updated_at' => $createdAt->addMinutes(40 + ($chargeIndex * 5)),
            ])->saveQuietly();
        }
    }

    private function seedWorkflowTrail(
        Inspection $inspection,
        InspectionStatus $status,
        string $userId,
        CarbonImmutable $createdAt
    ): void {
        $openHistory = $inspection->statusHistories()->create([
            'from_status' => null,
            'to_status' => InspectionStatus::Open->value,
            'reason' => 'Initial seeded inspection state.',
            'changed_by' => $userId,
            'changed_at' => $createdAt,
        ]);

        $openHistory->forceFill([
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ])->saveQuietly();

        if ($status === InspectionStatus::Open) {
            return;
        }

        $submittedAt = CarbonImmutable::instance($inspection->submitted_at);

        $submittedReview = $inspection->reviews()->create([
            'action' => ReviewAction::Submitted->value,
            'comment' => sprintf('Inspection %s submitted by seeder.', $inspection->request_no),
            'acted_by' => $userId,
            'acted_at' => $submittedAt,
        ]);

        $submittedReview->forceFill([
            'created_at' => $submittedAt,
            'updated_at' => $submittedAt,
        ])->saveQuietly();

        $submittedHistory = $inspection->statusHistories()->create([
            'from_status' => InspectionStatus::Open->value,
            'to_status' => InspectionStatus::ForReview->value,
            'reason' => 'Seeder moved the inspection to review.',
            'changed_by' => $userId,
            'changed_at' => $submittedAt,
        ]);

        $submittedHistory->forceFill([
            'created_at' => $submittedAt,
            'updated_at' => $submittedAt,
        ])->saveQuietly();

        if ($status !== InspectionStatus::Completed) {
            return;
        }

        $completedAt = CarbonImmutable::instance($inspection->completed_at);

        $approvedReview = $inspection->reviews()->create([
            'action' => ReviewAction::Approved->value,
            'comment' => sprintf('Inspection %s approved by seeder.', $inspection->request_no),
            'acted_by' => $userId,
            'acted_at' => $completedAt,
        ]);

        $approvedReview->forceFill([
            'created_at' => $completedAt,
            'updated_at' => $completedAt,
        ])->saveQuietly();

        $completedHistory = $inspection->statusHistories()->create([
            'from_status' => InspectionStatus::ForReview->value,
            'to_status' => InspectionStatus::Completed->value,
            'reason' => 'Seeder completed the inspection.',
            'changed_by' => $userId,
            'changed_at' => $completedAt,
        ]);

        $completedHistory->forceFill([
            'created_at' => $completedAt,
            'updated_at' => $completedAt,
        ])->saveQuietly();
    }

    private function resolveStatus(int $inspectionIndex): InspectionStatus
    {
        return match ($inspectionIndex % 3) {
            0 => InspectionStatus::Open,
            1 => InspectionStatus::ForReview,
            default => InspectionStatus::Completed,
        };
    }
}
