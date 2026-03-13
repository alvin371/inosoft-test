<?php

namespace App\Services;

use App\Enums\InspectionStatus;
use App\Models\Inspection;
use App\Models\InventoryStock;
use App\Models\InventoryItem;
use App\Models\Lot;
use App\Repositories\Contracts\InspectionRepositoryInterface;
use Illuminate\Database\QueryException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class InspectionService
{
    public function __construct(
        private readonly InspectionRepositoryInterface $repository,
        private readonly InspectionWorkflowService $workflowService,
    ) {}

    public function list(array $filters): LengthAwarePaginator
    {
        return $this->repository->list($filters);
    }

    public function findById(string $id): Inspection
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Inspection
    {
        return DB::transaction(function () use ($data) {
            $requestNo = $this->generateRequestNo();

            $inspection = $this->repository->create([
                'request_no' => $requestNo,
                'service_type_id' => $data['service_type_id'],
                'scope_of_work_id' => $data['scope_of_work_id'] ?? null,
                'location_id' => $data['location_id'],
                'related_reference_type' => ! empty($data['related_to_id']) ? 'lot' : null,
                'related_reference_id' => $data['related_to_id'] ?? null,
                'related_reference_no' => $this->resolveRelatedReferenceNo($data['related_to_id'] ?? null),
                'customer_id' => $data['customer_id'] ?? null,
                'charge_to_customer' => $data['charge_to_customer'] ?? false,
                'dc_code' => $data['dc_code'] ?? null,
                'estimated_completion_date' => $data['estimated_completion_date'] ?? null,
                'note_to_yard' => $data['note_to_yard'] ?? null,
                'status' => InspectionStatus::Open->value,
            ]);

            $this->syncItems($inspection, $data['items']);

            if (! empty($data['charges'])) {
                $this->syncCharges($inspection, $data['charges']);
            }

            $inspection->statusHistories()->create([
                'from_status' => null,
                'to_status' => InspectionStatus::Open->value,
                'changed_at' => now(),
            ]);

            if (($data['action'] ?? 'save_open') === 'submit') {
                $inspection = $this->workflowService->submit($inspection, $data['comment'] ?? null);
            }

            return $this->repository->findById($inspection->id);
        });
    }

    public function update(Inspection $inspection, array $data): Inspection
    {
        if (! $inspection->status->isEditable()) {
            throw new \DomainException('Inspection can only be edited when status is open.');
        }

        return DB::transaction(function () use ($inspection, $data) {
            $this->repository->update($inspection, [
                'service_type_id' => $data['service_type_id'] ?? $inspection->service_type_id,
                'scope_of_work_id' => $data['scope_of_work_id'] ?? $inspection->scope_of_work_id,
                'location_id' => $data['location_id'] ?? $inspection->location_id,
                'related_reference_type' => array_key_exists('related_to_id', $data)
                    ? (! empty($data['related_to_id']) ? 'lot' : null)
                    : $inspection->related_reference_type,
                'related_reference_id' => array_key_exists('related_to_id', $data)
                    ? ($data['related_to_id'] ?? null)
                    : $inspection->related_reference_id,
                'related_reference_no' => array_key_exists('related_to_id', $data)
                    ? $this->resolveRelatedReferenceNo($data['related_to_id'] ?? null)
                    : $inspection->related_reference_no,
                'customer_id' => $data['customer_id'] ?? $inspection->customer_id,
                'charge_to_customer' => $data['charge_to_customer'] ?? $inspection->charge_to_customer,
                'dc_code' => $data['dc_code'] ?? $inspection->dc_code,
                'estimated_completion_date' => $data['estimated_completion_date'] ?? $inspection->estimated_completion_date,
                'note_to_yard' => $data['note_to_yard'] ?? $inspection->note_to_yard,
            ]);

            if (isset($data['items'])) {
                $inspection->items()->delete();
                $this->syncItems($inspection, $data['items']);
            }

            if (isset($data['charges'])) {
                $inspection->charges()->delete();
                $this->syncCharges($inspection, $data['charges']);
            }

            return $this->repository->findById($inspection->id);
        });
    }

    public function bulkDelete(array $ids): void
    {
        $inspections = Inspection::whereIn('id', $ids)->get();

        foreach ($inspections as $inspection) {
            if (! $inspection->status->isEditable()) {
                throw new \DomainException(
                    "Inspection {$inspection->request_no} cannot be deleted because its status is not open."
                );
            }
        }

        DB::transaction(function () use ($ids) {
            $this->repository->bulkSoftDelete($ids);
        });
    }

    private function syncItems(Inspection $inspection, array $items): void
    {
        foreach ($items as $index => $itemData) {
            $inventoryItem = InventoryItem::find($itemData['inventory_item_id']);
            foreach ($itemData['lots'] as $lotIndex => $lotData) {
                $inspection->items()->create([
                    'inventory_item_id' => $itemData['inventory_item_id'],
                    'lot_id' => $lotData['lot_id'],
                    'item_description_snapshot' => $inventoryItem?->name ?? $itemData['item_description_snapshot'] ?? '',
                    'owner_id' => $lotData['owner_id'] ?? null,
                    'allocation_id' => $lotData['allocation_id'] ?? null,
                    'condition_id' => $lotData['condition_id'] ?? null,
                    'available_qty' => $this->resolveAvailableQty($inspection, $itemData['inventory_item_id'], $lotData),
                    'qty_required' => $lotData['qty_required'],
                    'inspection_required' => $lotData['inspection_required'] ?? true,
                    'sort_order' => $itemData['sort_order'] ?? (($index * 100) + $lotIndex),
                    'remarks' => $lotData['remarks'] ?? $itemData['remarks'] ?? null,
                ]);
            }
        }
    }

    private function syncCharges(Inspection $inspection, array $charges): void
    {
        foreach ($charges as $index => $chargeData) {
            $qty = $chargeData['qty'];
            $unitPrice = $chargeData['unit_price'];

            $inspection->charges()->create([
                'order_no' => $chargeData['order_no'] ?? ($index + 1),
                'service_code' => $chargeData['service_code'] ?? null,
                'service_description' => $chargeData['service_description'] ?? null,
                'qty' => $qty,
                'unit_price' => $unitPrice,
                'currency' => $chargeData['currency'] ?? 'USD',
                'total_amount' => bcmul((string) $qty, (string) $unitPrice, 2),
            ]);
        }
    }

    private function generateRequestNo(): string
    {
        $year = now()->format('Y');
        $prefix = "REQ-{$year}-";

        $last = Inspection::withTrashed()
            ->where('request_no', 'like', $prefix.'%')
            ->orderByDesc('request_no')
            ->value('request_no');

        $next = $last ? (intval(substr($last, -4)) + 1) : 1;

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    private function resolveRelatedReferenceNo(?string $lotId): ?string
    {
        if ($lotId === null || $lotId === '') {
            return null;
        }

        return Lot::query()->find($lotId)?->lot_no;
    }

    private function resolveAvailableQty(Inspection $inspection, string $inventoryItemId, array $lotData): float
    {
        $stock = $this->resolveInventoryStockQty($inspection, $inventoryItemId, $lotData);

        if ($stock !== null) {
            return $stock;
        }

        $lotQty = Lot::query()
            ->whereKey($lotData['lot_id'] ?? null)
            ->value('available_qty');

        if ($lotQty !== null) {
            return (float) $lotQty;
        }

        return (float) ($lotData['available_qty'] ?? 0);
    }

    private function resolveInventoryStockQty(Inspection $inspection, string $inventoryItemId, array $lotData): ?float
    {
        if (! Schema::hasTable('inventory_stocks')) {
            return null;
        }

        try {
            $stock = InventoryStock::query()
                ->where('location_id', $inspection->location_id)
                ->where('inventory_item_id', $inventoryItemId)
                ->where('lot_id', $lotData['lot_id'])
                ->when(array_key_exists('allocation_id', $lotData), fn ($query) => $query->where('allocation_id', $lotData['allocation_id']))
                ->when(array_key_exists('owner_id', $lotData), fn ($query) => $query->where('owner_id', $lotData['owner_id']))
                ->when(array_key_exists('condition_id', $lotData), fn ($query) => $query->where('condition_id', $lotData['condition_id']))
                ->value('available_qty');
        } catch (QueryException) {
            return null;
        }

        return $stock === null ? null : (float) $stock;
    }
}
