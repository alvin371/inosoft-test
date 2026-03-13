<?php

namespace App\Http\Controllers\Api\V1\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Master\StoreCustomerRequest;
use App\Http\Requests\Master\UpdateCustomerRequest;
use App\Http\Resources\MasterDetailResource;
use App\Http\Traits\ApiResponse;
use App\Models\Customer;
use App\Services\MasterDataCrudService;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\JsonResponse;

#[Group('Customers', weight: 3)]
class CustomerController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly MasterDataCrudService $service
    ) {}

    /**
     * Get customer detail
     *
     * Returns full detail of a single customer by ID.
     */
    public function show(string $id): JsonResponse
    {
        $record = $this->service->findById(Customer::class, $id);

        return $this->successDetail(new MasterDetailResource($record), 'Success get customer detail.');
    }

    /**
     * Create customer
     *
     * Creates a new customer. The `code` must be unique.
     */
    public function store(StoreCustomerRequest $request): JsonResponse
    {
        $record = $this->service->create(Customer::class, $request->validated());

        return $this->successDetail(new MasterDetailResource($record), 'Success create customer.', 201);
    }

    /**
     * Update customer
     *
     * Updates an existing customer. The `code` must remain unique across all records.
     */
    public function update(UpdateCustomerRequest $request, string $id): JsonResponse
    {
        $record = $this->service->findById(Customer::class, $id);
        $updated = $this->service->update($record, $request->validated());

        return $this->successDetail(new MasterDetailResource($updated), 'Success update customer.');
    }

    /**
     * Delete customer
     *
     * Soft-deletes a customer. The record is retained in the database but excluded from active queries.
     */
    public function destroy(string $id): JsonResponse
    {
        $record = $this->service->findById(Customer::class, $id);
        $this->service->softDelete($record);

        return $this->successDetail(null, 'Deleted successfully.');
    }
}
