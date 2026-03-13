<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreServiceTypeRequest;
use App\Http\Requests\Master\UpdateServiceTypeRequest;
use App\Http\Resources\MasterDetailResource;
use App\Http\Traits\ApiResponse;
use App\Models\ServiceType;
use App\Services\MasterDataCrudService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Service Types', weight: 3)]
class ServiceTypeController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly MasterDataCrudService $service
    ) {}

    /**
     * Get service type detail
     *
     * Returns full detail of a single service type by ID.
     */
    public function show(string $id): JsonResponse
    {
        $record = $this->service->findById(ServiceType::class, $id);

        return $this->successDetail(new MasterDetailResource($record), 'Success get service type detail.');
    }

    /**
     * Create service type
     *
     * Creates a new service type. The `code` must be unique.
     */
    public function store(StoreServiceTypeRequest $request): JsonResponse
    {
        $record = $this->service->create(ServiceType::class, $request->validated());

        return $this->successDetail(new MasterDetailResource($record), 'Success create service type.', 201);
    }

    /**
     * Update service type
     *
     * Updates an existing service type. The `code` must remain unique across all records.
     */
    public function update(UpdateServiceTypeRequest $request, string $id): JsonResponse
    {
        $record = $this->service->findById(ServiceType::class, $id);
        $updated = $this->service->update($record, $request->validated());

        return $this->successDetail(new MasterDetailResource($updated), 'Success update service type.');
    }

    /**
     * Delete service type
     *
     * Soft-deletes a service type. The record is retained in the database but excluded from active queries.
     */
    public function destroy(string $id): JsonResponse
    {
        $record = $this->service->findById(ServiceType::class, $id);
        $this->service->softDelete($record);

        return $this->successDetail(null, 'Deleted successfully.');
    }
}
