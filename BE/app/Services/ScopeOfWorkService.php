<?php

namespace App\Services;

use App\Models\ScopeOfWork;
use App\Models\ScopeOfWorkItem;
use App\Repositories\Contracts\MasterDataRepositoryInterface;
use Illuminate\Support\Facades\DB;

class ScopeOfWorkService
{
    public function __construct(
        private readonly MasterDataRepositoryInterface $repository
    ) {}

    public function findById(string $id): ScopeOfWork
    {
        /** @var ScopeOfWork $record */
        $record = $this->repository->findById(ScopeOfWork::class, $id);

        return $record->load(['serviceType', 'items']);
    }

    public function create(array $data): ScopeOfWork
    {
        return DB::transaction(function () use ($data) {
            /** @var ScopeOfWork $sow */
            $sow = $this->repository->create(ScopeOfWork::class, [
                'code' => $data['code'] ?? null,
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'service_type_id' => $data['service_type_id'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]);

            if (! empty($data['items'])) {
                foreach ($data['items'] as $index => $itemData) {
                    $sow->items()->create([
                        'name' => $itemData['name'],
                        'description' => $itemData['description'] ?? null,
                        'sort_order' => $itemData['sort_order'] ?? $index,
                        'is_active' => $itemData['is_active'] ?? true,
                    ]);
                }
            }

            return $sow->load(['serviceType', 'items']);
        });
    }

    public function update(ScopeOfWork $sow, array $data): ScopeOfWork
    {
        $sow->update($data);

        return $sow->fresh(['serviceType', 'items']);
    }

    public function softDelete(ScopeOfWork $sow): void
    {
        DB::transaction(function () use ($sow) {
            $sow->items()->delete();
            $sow->delete();
        });
    }

    public function storeItem(ScopeOfWork $sow, array $data): ScopeOfWorkItem
    {
        return $sow->items()->create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'] ?? true,
        ]);
    }

    public function updateItem(ScopeOfWorkItem $item, array $data): ScopeOfWorkItem
    {
        $item->update($data);

        return $item->fresh();
    }

    public function deleteItem(ScopeOfWorkItem $item): void
    {
        $item->delete();
    }
}
