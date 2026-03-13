<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreOwnerRequest;
use App\Http\Requests\Master\UpdateOwnerRequest;
use App\Http\Resources\MasterDetailResource;
use App\Http\Traits\ApiResponse;
use App\Models\Owner;
use App\Services\MasterDataCrudService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Owners', weight: 3)]
class OwnerController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly MasterDataCrudService $service
    ) {}

    /**
     * Get owner detail
     *
     * Returns full detail of a single owner by ID.
     */
    public function show(string $id): JsonResponse
    {
        $record = $this->service->findById(Owner::class, $id);

        return $this->successDetail(new MasterDetailResource($record), 'Success get owner detail.');
    }

    /**
     * Create owner
     *
     * Creates a new owner. The `code` must be unique.
     */
    public function store(StoreOwnerRequest $request): JsonResponse
    {
        $record = $this->service->create(Owner::class, $request->validated());

        return $this->successDetail(new MasterDetailResource($record), 'Success create owner.', 201);
    }

    /**
     * Update owner
     *
     * Updates an existing owner. The `code` must remain unique across all records.
     */
    public function update(UpdateOwnerRequest $request, string $id): JsonResponse
    {
        $record = $this->service->findById(Owner::class, $id);
        $updated = $this->service->update($record, $request->validated());

        return $this->successDetail(new MasterDetailResource($updated), 'Success update owner.');
    }

    /**
     * Delete owner
     *
     * Soft-deletes an owner. The record is retained in the database but excluded from active queries.
     */
    public function destroy(string $id): JsonResponse
    {
        $record = $this->service->findById(Owner::class, $id);
        $this->service->softDelete($record);

        return $this->successDetail(null, 'Deleted successfully.');
    }
}
