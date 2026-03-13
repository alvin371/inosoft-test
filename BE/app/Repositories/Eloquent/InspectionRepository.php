<?php

namespace App\Repositories\Eloquent;

use App\Models\Inspection;
use App\Repositories\Contracts\InspectionRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class InspectionRepository implements InspectionRepositoryInterface
{
    public function list(array $filters): LengthAwarePaginator
    {
        $query = Inspection::with(['serviceType', 'location', 'scopeOfWork'])
            ->withCount('items');

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['search'])) {
            $query->where('request_no', 'like', '%'.$filters['search'].'%');
        }

        if (! empty($filters['location_id'])) {
            $query->where('location_id', $filters['location_id']);
        }

        if (! empty($filters['service_type_id'])) {
            $query->where('service_type_id', $filters['service_type_id']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $perPage = (int) ($filters['per_page'] ?? 10);
        $page = (int) ($filters['page'] ?? 1);

        return $query->latest()->paginate($perPage, ['*'], 'page', $page);
    }

    public function findById(string $id): Inspection
    {
        return Inspection::with([
            'serviceType',
            'location',
            'scopeOfWork.items',
            'customer',
            'items.inventoryItem',
            'items.lot',
            'items.owner',
            'items.allocation',
            'items.condition',
            'items.results.inspectionParameter',
            'charges',
            'reviews',
            'statusHistories',
        ])->findOrFail($id);
    }

    public function create(array $data): Inspection
    {
        return Inspection::create($data);
    }

    public function update(Inspection $inspection, array $data): Inspection
    {
        $inspection->update($data);

        return $inspection->fresh();
    }

    public function bulkSoftDelete(array $ids): int
    {
        return Inspection::whereIn('id', $ids)->delete();
    }
}
