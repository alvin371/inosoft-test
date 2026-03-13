<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemResultsRequest;
use App\Http\Traits\ApiResponse;
use App\Models\InspectionItem;
use App\Services\ItemResultService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Inspection Item Results', weight: 3)]
class InspectionItemResultController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly ItemResultService $service
    ) {}

    /**
     * Save item results
     *
     * Creates or updates inspection results for a specific item.
     * Results are upserted by `inspection_parameter_id` — submitting the same parameter
     * again updates the existing result. After saving, `progress_percentage` on the item
     * is recalculated automatically.
     */
    public function store(StoreItemResultsRequest $request, string $inspectionId, string $itemId): JsonResponse
    {
        $item = InspectionItem::where('id', $itemId)
            ->where('inspection_id', $inspectionId)
            ->firstOrFail();

        $this->service->saveResults($item, $request->input('results'));

        return $this->successDetail(null, 'Results saved successfully.');
    }
}
