<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\DeleteInspectionRequest;
use App\Http\Requests\ReviewInspectionRequest;
use App\Http\Requests\StoreInspectionRequest;
use App\Http\Requests\UpdateInspectionRequest;
use App\Http\Resources\InspectionDetailResource;
use App\Http\Resources\InspectionListResource;
use App\Http\Traits\ApiResponse;
use App\Repositories\Contracts\InspectionRepositoryInterface;
use App\Services\InspectionService;
use App\Services\InspectionWorkflowService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

#[Group('Inspections', weight: 1)]
class InspectionController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly InspectionService $service,
        private readonly InspectionWorkflowService $workflowService,
        private readonly InspectionRepositoryInterface $repository,
    ) {}

    /**
     * List inspections
     *
     * Returns a paginated list of inspections. Supports filtering by status, search term,
     * location, service type, and date range.
     *
     * @queryParam status string Filter by inspection status. Example: open
     * @queryParam search string Search by request number. Example: REQ-2025
     * @queryParam location_id string Filter by location UUID. Example: uuid
     * @queryParam service_type_id string Filter by service type UUID. Example: uuid
     * @queryParam date_from string Filter from date (Y-m-d). Example: 2025-01-01
     * @queryParam date_to string Filter to date (Y-m-d). Example: 2025-12-31
     * @queryParam per_page integer Items per page (default 10). Example: 10
     * @queryParam page integer Page number (default 1). Example: 1
     */
    public function index(Request $request): JsonResponse
    {
        $paginator = $this->service->list($request->all());

        return $this->successList(
            InspectionListResource::collection($paginator->items()),
            [
                'total_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
                'page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
            ],
            'Success get inspection list.'
        );
    }

    /**
     * Get inspection detail
     *
     * Returns the full detail of a single inspection including items, results,
     * charges, reviews, and status history.
     */
    public function show(string $id): JsonResponse
    {
        $inspection = $this->repository->findById($id);

        return $this->successDetail(new InspectionDetailResource($inspection), 'Success get inspection detail.');
    }

    /**
     * Create inspection
     *
     * Creates a new inspection. Use `action = save_open` to save as draft or
     * `action = submit` to immediately submit for review.
     */
    public function store(StoreInspectionRequest $request): JsonResponse
    {
        $inspection = $this->service->create($request->validated());

        return $this->successDetail(new InspectionDetailResource($inspection), 'Success create inspection.', 201);
    }

    /**
     * Update inspection
     *
     * Updates an inspection. Only allowed when the inspection status is `open`.
     * Providing `items` replaces all existing items. Providing `charges` replaces all existing charges.
     */
    public function update(UpdateInspectionRequest $request, string $id): JsonResponse
    {
        $inspection = $this->repository->findById($id);
        $updated = $this->service->update($inspection, $request->validated());

        return $this->successDetail(new InspectionDetailResource($updated), 'Success update inspection.');
    }

    /**
     * Submit inspection for review
     *
     * Transitions the inspection from `open` → `for_review`. Once submitted,
     * the inspection is locked for editing.
     */
    public function submit(ReviewInspectionRequest $request, string $id): JsonResponse
    {
        $inspection = $this->repository->findById($id);
        $updated = $this->workflowService->submit($inspection, $request->input('comment'));

        return $this->successDetail(new InspectionDetailResource($updated), 'Inspection submitted for review.');
    }

    /**
     * Approve inspection
     *
     * Records an approval sign-off on a `for_review` inspection. Status stays `for_review`.
     * Use `/complete` to finalize the inspection.
     */
    public function approve(ReviewInspectionRequest $request, string $id): JsonResponse
    {
        $inspection = $this->repository->findById($id);
        $updated = $this->workflowService->approve($inspection, $request->input('comment'));

        return $this->successDetail(new InspectionDetailResource($updated), 'Inspection approved.');
    }

    /**
     * Return inspection for revision
     *
     * Transitions the inspection from `for_review` → `open`, unlocking it for editing.
     */
    public function returnToOpen(ReviewInspectionRequest $request, string $id): JsonResponse
    {
        $inspection = $this->repository->findById($id);
        $updated = $this->workflowService->returnToOpen($inspection, $request->input('comment'));

        return $this->successDetail(new InspectionDetailResource($updated), 'Inspection returned for revision.');
    }

    /**
     * Complete inspection
     *
     * Transitions the inspection from `for_review` → `completed`. This is the final state.
     * A completed inspection cannot be modified.
     */
    public function complete(ReviewInspectionRequest $request, string $id): JsonResponse
    {
        $inspection = $this->repository->findById($id);
        $updated = $this->workflowService->complete($inspection, $request->input('comment'));

        return $this->successDetail(new InspectionDetailResource($updated), 'Inspection completed.');
    }

    /**
     * Bulk delete inspections
     *
     * Soft-deletes one or more inspections. All target inspections must have status `open`.
     * If any are not `open`, the entire operation is aborted (transactional).
     */
    public function bulkDelete(DeleteInspectionRequest $request): JsonResponse
    {
        $this->service->bulkDelete($request->input('ids'));

        return $this->successDetail(null, 'Inspections deleted successfully.');
    }
}
