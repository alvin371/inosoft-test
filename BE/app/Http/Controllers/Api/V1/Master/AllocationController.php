<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreAllocationRequest;
use App\Http\Requests\Master\UpdateAllocationRequest;
use App\Http\Resources\MasterDetailResource;
use App\Http\Traits\ApiResponse;
use App\Models\Allocation;
use App\Services\MasterDataCrudService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Allocations', weight: 3)]
class AllocationController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly MasterDataCrudService $service
    ) {}

    /**
     * Get allocation detail
     *
     * Returns full detail of a single allocation by ID.
     */
    public function show(string $id): JsonResponse
    {
        $record = $this->service->findById(Allocation::class, $id);

        return $this->successDetail(new MasterDetailResource($record), 'Success get allocation detail.');
    }

    /**
     * Create allocation
     *
     * Creates a new allocation. The `code` must be unique.
     */
    public function store(StoreAllocationRequest $request): JsonResponse
    {
        $record = $this->service->create(Allocation::class, $request->validated());

        return $this->successDetail(new MasterDetailResource($record), 'Success create allocation.', 201);
    }

    /**
     * Update allocation
     *
     * Updates an existing allocation. The `code` must remain unique across all records.
     */
    public function update(UpdateAllocationRequest $request, string $id): JsonResponse
    {
        $record = $this->service->findById(Allocation::class, $id);
        $updated = $this->service->update($record, $request->validated());

        return $this->successDetail(new MasterDetailResource($updated), 'Success update allocation.');
    }

    /**
     * Delete allocation
     *
     * Soft-deletes an allocation. The record is retained in the database but excluded from active queries.
     */
    public function destroy(string $id): JsonResponse
    {
        $record = $this->service->findById(Allocation::class, $id);
        $this->service->softDelete($record);

        return $this->successDetail(null, 'Deleted successfully.');
    }
}
