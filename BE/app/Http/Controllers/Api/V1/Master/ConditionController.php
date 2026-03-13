<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreConditionRequest;
use App\Http\Requests\Master\UpdateConditionRequest;
use App\Http\Resources\MasterDetailResource;
use App\Http\Traits\ApiResponse;
use App\Models\Condition;
use App\Services\MasterDataCrudService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Conditions', weight: 3)]
class ConditionController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly MasterDataCrudService $service
    ) {}

    /**
     * Get condition detail
     *
     * Returns full detail of a single item condition by ID.
     */
    public function show(string $id): JsonResponse
    {
        $record = $this->service->findById(Condition::class, $id);

        return $this->successDetail(new MasterDetailResource($record), 'Success get condition detail.');
    }

    /**
     * Create condition
     *
     * Creates a new condition (e.g. New, Used, Damaged). The `code` must be unique.
     */
    public function store(StoreConditionRequest $request): JsonResponse
    {
        $record = $this->service->create(Condition::class, $request->validated());

        return $this->successDetail(new MasterDetailResource($record), 'Success create condition.', 201);
    }

    /**
     * Update condition
     *
     * Updates an existing condition. The `code` must remain unique across all records.
     */
    public function update(UpdateConditionRequest $request, string $id): JsonResponse
    {
        $record = $this->service->findById(Condition::class, $id);
        $updated = $this->service->update($record, $request->validated());

        return $this->successDetail(new MasterDetailResource($updated), 'Success update condition.');
    }

    /**
     * Delete condition
     *
     * Soft-deletes a condition. The record is retained in the database but excluded from active queries.
     */
    public function destroy(string $id): JsonResponse
    {
        $record = $this->service->findById(Condition::class, $id);
        $this->service->softDelete($record);

        return $this->successDetail(null, 'Deleted successfully.');
    }
}
