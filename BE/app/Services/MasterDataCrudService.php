<?php

namespace App\Services;

use App\Repositories\Contracts\MasterDataRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class MasterDataCrudService
{
    public function __construct(
        private readonly MasterDataRepositoryInterface $repository
    ) {}

    public function findById(string $modelClass, string $id): Model
    {
        return $this->repository->findById($modelClass, $id);
    }

    public function create(string $modelClass, array $data): Model
    {
        return $this->repository->create($modelClass, $data);
    }

    public function update(Model $record, array $data): Model
    {
        return $this->repository->update($record, $data);
    }

    public function softDelete(Model $record): void
    {
        $this->repository->softDelete($record);
    }
}
