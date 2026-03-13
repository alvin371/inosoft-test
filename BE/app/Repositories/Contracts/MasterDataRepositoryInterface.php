<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface MasterDataRepositoryInterface
{
    public function findActive(string $modelClass): Collection;

    public function searchActive(string $modelClass, array $filters = []): Collection;

    public function findById(string $modelClass, string $id): Model;

    public function create(string $modelClass, array $data): Model;

    public function update(Model $record, array $data): Model;

    public function softDelete(Model $record): void;
}
