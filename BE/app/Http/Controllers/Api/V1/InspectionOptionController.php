<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Allocation;
use App\Models\Condition;
use App\Models\InventoryStock;
use App\Models\Lot;
use App\Models\Owner;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

#[Group('Inspection Options', weight: 1)]
class InspectionOptionController extends Controller
{
    use ApiResponse;

    public function relatedToOptions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string'],
            'location_id' => ['nullable', 'uuid', 'exists:locations,id'],
        ]);

        $query = Lot::query()
            ->select('lots.*')
            ->join('inventory_stocks', 'inventory_stocks.lot_id', '=', 'lots.id')
            ->whereNull('inventory_stocks.deleted_at')
            ->where('inventory_stocks.is_active', true)
            ->distinct();

        if (! empty($validated['location_id'])) {
            $query->where('inventory_stocks.location_id', $validated['location_id']);
        }

        if (! empty($validated['search'])) {
            $query->where('lots.lot_no', 'like', '%'.$validated['search'].'%');
        }

        $items = $query->orderBy('lots.lot_no')->get()->map(fn (Lot $lot) => [
            'id' => $lot->id,
            'label' => $lot->lot_no,
            'value' => $lot->id,
            'reference_no' => $lot->lot_no,
        ]);

        return $this->successList(
            $items,
            [
                'total_page' => 1,
                'total' => $items->count(),
                'page' => 1,
                'per_page' => $items->count(),
            ],
            'Success get related reference list.'
        );
    }

    public function orderInformationOptions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'field' => ['required', 'in:lot,allocation,owner,condition'],
            'search' => ['nullable', 'string'],
            'location_id' => ['required', 'uuid', 'exists:locations,id'],
            'inventory_item_id' => ['required', 'uuid', 'exists:inventory_items,id'],
            'lot_id' => ['nullable', 'uuid', 'exists:lots,id'],
            'allocation_id' => ['nullable', 'uuid', 'exists:allocations,id'],
            'owner_id' => ['nullable', 'uuid', 'exists:owners,id'],
            'condition_id' => ['nullable', 'uuid', 'exists:conditions,id'],
        ]);

        $stocks = $this->baseStockQuery($validated)->get();
        $items = match ($validated['field']) {
            'lot' => $this->lotOptions($stocks, $validated['search'] ?? ''),
            'allocation' => $this->relationOptions($stocks, 'allocation', $validated['search'] ?? ''),
            'owner' => $this->relationOptions($stocks, 'owner', $validated['search'] ?? ''),
            'condition' => $this->relationOptions($stocks, 'condition', $validated['search'] ?? ''),
        };

        return $this->successList(
            $items,
            [
                'total_page' => 1,
                'total' => $items->count(),
                'page' => 1,
                'per_page' => $items->count(),
                'available_qty' => $this->resolveAvailableQty($validated),
            ],
            'Success get order information options.'
        );
    }

    private function baseStockQuery(array $validated): Builder
    {
        return InventoryStock::query()
            ->with(['lot', 'allocation', 'owner', 'condition'])
            ->where('is_active', true)
            ->where('location_id', $validated['location_id'])
            ->where('inventory_item_id', $validated['inventory_item_id'])
            ->when(! empty($validated['lot_id']) && $validated['field'] !== 'lot', fn ($query) => $query->where('lot_id', $validated['lot_id']))
            ->when(! empty($validated['allocation_id']) && $validated['field'] !== 'allocation', fn ($query) => $query->where('allocation_id', $validated['allocation_id']))
            ->when(! empty($validated['owner_id']) && $validated['field'] !== 'owner', fn ($query) => $query->where('owner_id', $validated['owner_id']))
            ->when(! empty($validated['condition_id']) && $validated['field'] !== 'condition', fn ($query) => $query->where('condition_id', $validated['condition_id']));
    }

    private function lotOptions(Collection $stocks, string $search): Collection
    {
        return $stocks
            ->map(fn (InventoryStock $stock) => $stock->lot)
            ->filter()
            ->unique('id')
            ->filter(fn (Lot $lot) => $search === '' || str_contains(strtolower($lot->lot_no), strtolower($search)))
            ->sortBy('lot_no')
            ->values()
            ->map(fn (Lot $lot) => [
                'id' => $lot->id,
                'label' => $lot->lot_no,
                'value' => $lot->id,
            ]);
    }

    private function relationOptions(Collection $stocks, string $relation, string $search): Collection
    {
        return $stocks
            ->map(fn (InventoryStock $stock) => $stock->{$relation})
            ->filter()
            ->unique('id')
            ->filter(function ($record) use ($search) {
                if ($search === '') {
                    return true;
                }

                $haystack = strtolower(trim(($record->code ?? '').' '.($record->name ?? '')));

                return str_contains($haystack, strtolower($search));
            })
            ->sortBy('name')
            ->values()
            ->map(fn ($record) => [
                'id' => $record->id,
                'label' => $record->name,
                'value' => $record->id,
                'code' => $record->code,
            ]);
    }

    private function resolveAvailableQty(array $validated): ?float
    {
        $stockQuery = InventoryStock::query()
            ->where('is_active', true)
            ->where('location_id', $validated['location_id'])
            ->where('inventory_item_id', $validated['inventory_item_id'])
            ->when(! empty($validated['lot_id']), fn ($query) => $query->where('lot_id', $validated['lot_id']))
            ->when(! empty($validated['allocation_id']), fn ($query) => $query->where('allocation_id', $validated['allocation_id']))
            ->when(! empty($validated['owner_id']), fn ($query) => $query->where('owner_id', $validated['owner_id']))
            ->when(! empty($validated['condition_id']), fn ($query) => $query->where('condition_id', $validated['condition_id']));

        if ($stockQuery->count() !== 1) {
            return null;
        }

        $qty = $stockQuery->value('available_qty');

        return $qty === null ? null : (float) $qty;
    }
}
