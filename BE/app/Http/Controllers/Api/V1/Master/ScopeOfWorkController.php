<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreScopeOfWorkItemRequest;
use App\Http\Requests\Master\StoreScopeOfWorkRequest;
use App\Http\Requests\Master\UpdateScopeOfWorkItemRequest;
use App\Http\Requests\Master\UpdateScopeOfWorkRequest;
use App\Http\Resources\ScopeOfWorkDetailResource;
use App\Http\Resources\ScopeOfWorkItemResource;
use App\Http\Traits\ApiResponse;
use App\Models\ScopeOfWorkItem;
use App\Services\ScopeOfWorkService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Scope of Works', weight: 3)]
class ScopeOfWorkController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly ScopeOfWorkService $service
    ) {}

    /**
     * Get scope of work detail
     *
     * Returns full detail of a scope of work, including nested `service_type` and `items`.
     */
    public function show(string $id): JsonResponse
    {
        $record = $this->service->findById($id);

        return $this->successDetail(new ScopeOfWorkDetailResource($record), 'Success get scope of work detail.');
    }

    /**
     * Create scope of work
     *
     * Creates a new scope of work. Optionally accepts an `items` array to create nested items in a single request.
     */
    public function store(StoreScopeOfWorkRequest $request): JsonResponse
    {
        $record = $this->service->create($request->validated());

        return $this->successDetail(new ScopeOfWorkDetailResource($record), 'Success create scope of work.', 201);
    }

    /**
     * Update scope of work
     *
     * Updates the scope of work header fields. To manage items use the nested item endpoints below.
     */
    public function update(UpdateScopeOfWorkRequest $request, string $id): JsonResponse
    {
        $record = $this->service->findById($id);
        $updated = $this->service->update($record, $request->validated());

        return $this->successDetail(new ScopeOfWorkDetailResource($updated), 'Success update scope of work.');
    }

    /**
     * Delete scope of work
     *
     * Soft-deletes a scope of work and all its nested items in a single transaction.
     */
    public function destroy(string $id): JsonResponse
    {
        $record = $this->service->findById($id);
        $this->service->softDelete($record);

        return $this->successDetail(null, 'Deleted successfully.');
    }

    /**
     * List scope of work items
     *
     * Returns all items belonging to the given scope of work.
     */
    public function listItems(string $id): JsonResponse
    {
        $sow = $this->service->findById($id);
        $items = $sow->items;

        return $this->successList(
            ScopeOfWorkItemResource::collection($items),
            [
                'total_page' => 1,
                'total' => $items->count(),
                'page' => 1,
                'per_page' => $items->count(),
            ],
            'Success get scope of work items.'
        );
    }

    /**
     * Create scope of work item
     *
     * Adds a new item to the given scope of work.
     */
    public function storeItem(StoreScopeOfWorkItemRequest $request, string $id): JsonResponse
    {
        $sow = $this->service->findById($id);
        $item = $this->service->storeItem($sow, $request->validated());

        return $this->successDetail(new ScopeOfWorkItemResource($item), 'Success create scope of work item.', 201);
    }

    /**
     * Update scope of work item
     *
     * Updates an existing item within the given scope of work.
     */
    public function updateItem(UpdateScopeOfWorkItemRequest $request, string $id, string $itemId): JsonResponse
    {
        $this->service->findById($id);
        $item = ScopeOfWorkItem::findOrFail($itemId);
        $updated = $this->service->updateItem($item, $request->validated());

        return $this->successDetail(new ScopeOfWorkItemResource($updated), 'Success update scope of work item.');
    }

    /**
     * Delete scope of work item
     *
     * Soft-deletes a single item from the given scope of work.
     */
    public function destroyItem(string $id, string $itemId): JsonResponse
    {
        $this->service->findById($id);
        $item = ScopeOfWorkItem::findOrFail($itemId);
        $this->service->deleteItem($item);

        return $this->successDetail(null, 'Deleted successfully.');
    }
}
