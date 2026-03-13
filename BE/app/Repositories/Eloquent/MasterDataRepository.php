<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\MasterDataRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class MasterDataRepository implements MasterDataRepositoryInterface
{
    public function findActive(string $modelClass): Collection
    {
        return $this->searchActive($modelClass);
    }

    public function searchActive(string $modelClass, array $filters = []): Collection
    {
        $instance = new $modelClass;
        $query = $instance->newQuery();

        if (in_array('is_active', $instance->getFillable())) {
            $query->where('is_active', true);
        }

        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $query->where(function ($builder) use ($search, $instance) {
                if (in_array('name', $instance->getFillable())) {
                    $builder->orWhere('name', 'like', '%'.$search.'%');
                }

                if (in_array('code', $instance->getFillable())) {
                    $builder->orWhere('code', 'like', '%'.$search.'%');
                }

                if (in_array('lot_no', $instance->getFillable())) {
                    $builder->orWhere('lot_no', 'like', '%'.$search.'%');
                }
            });
        }

        if (! empty($filters['service_type_id']) && in_array('service_type_id', $instance->getFillable())) {
            $query->where('service_type_id', $filters['service_type_id']);
        }

        $orderColumn = in_array('name', $instance->getFillable())
            ? 'name'
            : (in_array('lot_no', $instance->getFillable()) ? 'lot_no' : 'id');

        return $query->orderBy($orderColumn)->get();
    }

    public function findById(string $modelClass, string $id): Model
    {
        return $modelClass::query()->findOrFail($id);
    }

    public function create(string $modelClass, array $data): Model
    {
        return $modelClass::query()->create($data);
    }

    public function update(Model $record, array $data): Model
    {
        $record->update($data);

        return $record->fresh();
    }

    public function softDelete(Model $record): void
    {
        $record->delete();
    }
}
