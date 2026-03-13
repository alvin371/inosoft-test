<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreLocationRequest;
use App\Http\Requests\Master\UpdateLocationRequest;
use App\Http\Resources\MasterDetailResource;
use App\Http\Traits\ApiResponse;
use App\Models\Location;
use App\Services\MasterDataCrudService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Locations', weight: 3)]
class LocationController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly MasterDataCrudService $service
    ) {}

    /**
     * Get location detail
     *
     * Returns full detail of a single location by ID.
     */
    public function show(string $id): JsonResponse
    {
        $record = $this->service->findById(Location::class, $id);

        return $this->successDetail(new MasterDetailResource($record), 'Success get location detail.');
    }

    /**
     * Create location
     *
     * Creates a new location. The `code` must be unique.
     */
    public function store(StoreLocationRequest $request): JsonResponse
    {
        $record = $this->service->create(Location::class, $request->validated());

        return $this->successDetail(new MasterDetailResource($record), 'Success create location.', 201);
    }

    /**
     * Update location
     *
     * Updates an existing location. The `code` must remain unique across all records.
     */
    public function update(UpdateLocationRequest $request, string $id): JsonResponse
    {
        $record = $this->service->findById(Location::class, $id);
        $updated = $this->service->update($record, $request->validated());

        return $this->successDetail(new MasterDetailResource($updated), 'Success update location.');
    }

    /**
     * Delete location
     *
     * Soft-deletes a location. The record is retained in the database but excluded from active queries.
     */
    public function destroy(string $id): JsonResponse
    {
        $record = $this->service->findById(Location::class, $id);
        $this->service->softDelete($record);

        return $this->successDetail(null, 'Deleted successfully.');
    }
}
