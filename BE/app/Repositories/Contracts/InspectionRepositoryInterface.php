<?php

namespace App\Repositories\Contracts;

use App\Models\Inspection;
use Illuminate\Pagination\LengthAwarePaginator;

interface InspectionRepositoryInterface
{
    public function list(array $filters): LengthAwarePaginator;

    public function findById(string $id): Inspection;

    public function create(array $data): Inspection;

    public function update(Inspection $inspection, array $data): Inspection;

    public function bulkSoftDelete(array $ids): int;
}
