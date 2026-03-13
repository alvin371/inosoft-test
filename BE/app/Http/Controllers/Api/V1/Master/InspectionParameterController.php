<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreInspectionParameterRequest;
use App\Http\Requests\Master\UpdateInspectionParameterRequest;
use App\Http\Resources\InspectionParameterDetailResource;
use App\Http\Traits\ApiResponse;
use App\Services\InspectionParameterService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Inspection Parameters', weight: 3)]
class InspectionParameterController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly InspectionParameterService $service
    ) {}

    /**
     * Get inspection parameter detail
     *
     * Returns full detail of a single inspection parameter by ID, including `value_type` and `options_json`.
     */
    public function show(string $id): JsonResponse
    {
        $record = $this->service->findById($id);

        return $this->successDetail(new InspectionParameterDetailResource($record), 'Success get inspection parameter detail.');
    }

    /**
     * Create inspection parameter
     *
     * Creates a new inspection parameter. When `value_type` is `select`, `options_json` is required. For all other types, `options_json` is automatically cleared.
     */
    public function store(StoreInspectionParameterRequest $request): JsonResponse
    {
        $record = $this->service->create($request->validated());

        return $this->successDetail(new InspectionParameterDetailResource($record), 'Success create inspection parameter.', 201);
    }

    /**
     * Update inspection parameter
     *
     * Updates an existing inspection parameter. Changing `value_type` away from `select` automatically clears `options_json`.
     */
    public function update(UpdateInspectionParameterRequest $request, string $id): JsonResponse
    {
        $record = $this->service->findById($id);
        $updated = $this->service->update($record, $request->validated());

        return $this->successDetail(new InspectionParameterDetailResource($updated), 'Success update inspection parameter.');
    }

    /**
     * Delete inspection parameter
     *
     * Soft-deletes an inspection parameter. The record is retained in the database but excluded from active queries.
     */
    public function destroy(string $id): JsonResponse
    {
        $record = $this->service->findById($id);
        $this->service->softDelete($record);

        return $this->successDetail(null, 'Deleted successfully.');
    }
}
