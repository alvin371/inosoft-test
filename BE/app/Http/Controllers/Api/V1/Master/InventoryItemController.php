<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreInventoryItemRequest;
use App\Http\Requests\Master\UpdateInventoryItemRequest;
use App\Http\Resources\MasterDetailResource;
use App\Http\Traits\ApiResponse;
use App\Models\InventoryItem;
use App\Services\MasterDataCrudService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Inventory Items', weight: 3)]
class InventoryItemController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly MasterDataCrudService $service
    ) {}

    /**
     * Get inventory item detail
     *
     * Returns full detail of a single inventory item by ID.
     */
    public function show(string $id): JsonResponse
    {
        $record = $this->service->findById(InventoryItem::class, $id);

        return $this->successDetail(new MasterDetailResource($record), 'Success get inventory item detail.');
    }

    /**
     * Create inventory item
     *
     * Creates a new inventory item. The `code` must be unique.
     */
    public function store(StoreInventoryItemRequest $request): JsonResponse
    {
        $record = $this->service->create(InventoryItem::class, $request->validated());

        return $this->successDetail(new MasterDetailResource($record), 'Success create inventory item.', 201);
    }

    /**
     * Update inventory item
     *
     * Updates an existing inventory item. The `code` must remain unique across all records.
     */
    public function update(UpdateInventoryItemRequest $request, string $id): JsonResponse
    {
        $record = $this->service->findById(InventoryItem::class, $id);
        $updated = $this->service->update($record, $request->validated());

        return $this->successDetail(new MasterDetailResource($updated), 'Success update inventory item.');
    }

    /**
     * Delete inventory item
     *
     * Soft-deletes an inventory item. The record is retained in the database but excluded from active queries.
     */
    public function destroy(string $id): JsonResponse
    {
        $record = $this->service->findById(InventoryItem::class, $id);
        $this->service->softDelete($record);

        return $this->successDetail(null, 'Deleted successfully.');
    }
}
