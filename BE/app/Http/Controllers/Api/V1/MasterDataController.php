<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MasterDataResource;
use App\Http\Traits\ApiResponse;
use App\Models\Allocation;
use App\Models\Condition;
use App\Models\Customer;
use App\Models\InspectionParameter;
use App\Models\InventoryItem;
use App\Models\Location;
use App\Models\Lot;
use App\Models\Owner;
use App\Models\ScopeOfWork;
use App\Models\ServiceType;
use App\Repositories\Contracts\MasterDataRepositoryInterface;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

#[Group('Master Data — Dropdowns', weight: 2)]
class MasterDataController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly MasterDataRepositoryInterface $repository
    ) {}

    /**
     * List service types
     *
     * Returns all active service types for use in inspection creation dropdowns.
     */
    public function serviceTypes(Request $request): JsonResponse
    {
        $items = $this->repository->searchActive(ServiceType::class, $request->only('search'));

        return $this->masterList($items, 'Success get service type list.');
    }

    /**
     * List locations
     *
     * Returns all active locations.
     */
    public function locations(Request $request): JsonResponse
    {
        $items = $this->repository->searchActive(Location::class, $request->only('search'));

        return $this->masterList($items, 'Success get location list.');
    }

    /**
     * List scope of works
     *
     * Returns all active scope-of-work templates.
     */
    public function scopeOfWorks(Request $request): JsonResponse
    {
        $items = $this->repository->searchActive(
            ScopeOfWork::class,
            $request->only('search', 'service_type_id')
        );

        return $this->masterList($items, 'Success get scope of work list.');
    }

    /**
     * List customers
     *
     * Returns all active customers. Used when `charge_to_customer = true`.
     */
    public function customers(Request $request): JsonResponse
    {
        $items = $this->repository->searchActive(Customer::class, $request->only('search'));

        return $this->masterList($items, 'Success get customer list.');
    }

    /**
     * List conditions
     *
     * Returns all active item conditions (e.g. New, Used, Damaged).
     */
    public function conditions(Request $request): JsonResponse
    {
        $items = $this->repository->searchActive(Condition::class, $request->only('search'));

        return $this->masterList($items, 'Success get condition list.');
    }

    /**
     * List owners
     *
     * Returns all active owners.
     */
    public function owners(Request $request): JsonResponse
    {
        $items = $this->repository->searchActive(Owner::class, $request->only('search'));

        return $this->masterList($items, 'Success get owner list.');
    }

    /**
     * List allocations
     *
     * Returns all active allocations.
     */
    public function allocations(Request $request): JsonResponse
    {
        $items = $this->repository->searchActive(Allocation::class, $request->only('search'));

        return $this->masterList($items, 'Success get allocation list.');
    }

    /**
     * List inventory items
     *
     * Returns all active inventory items for use as inspection line items.
     */
    public function inventoryItems(Request $request): JsonResponse
    {
        $items = $this->repository->searchActive(InventoryItem::class, $request->only('search'));

        return $this->masterList($items, 'Success get inventory item list.');
    }

    /**
     * List inspection parameters
     *
     * Returns all active inspection parameters used to record item results.
     */
    public function inspectionParameters(Request $request): JsonResponse
    {
        $items = $this->repository->searchActive(InspectionParameter::class, $request->only('search'));

        return $this->masterList($items, 'Success get inspection parameter list.');
    }

    /**
     * List lots
     *
     * Returns active lots for dropdown use.
     */
    public function lots(Request $request): JsonResponse
    {
        $items = $this->repository->searchActive(Lot::class, $request->only('search'));

        return $this->masterList($items, 'Success get lot list.');
    }

    private function masterList(mixed $items, string $message): JsonResponse
    {
        return $this->successList(
            MasterDataResource::collection($items),
            [
                'total_page' => 1,
                'total' => $items->count(),
                'page' => 1,
                'per_page' => $items->count(),
            ],
            $message
        );
    }
}
