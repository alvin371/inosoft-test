<?php

namespace App\Services;

use App\Models\InspectionParameter;
use App\Repositories\Contracts\MasterDataRepositoryInterface;

class InspectionParameterService
{
    public function __construct(
        private readonly MasterDataRepositoryInterface $repository
    ) {}

    public function findById(string $id): InspectionParameter
    {
        /** @var InspectionParameter $record */
        $record = $this->repository->findById(InspectionParameter::class, $id);

        return $record;
    }

    public function create(array $data): InspectionParameter
    {
        $data = $this->normalizeOptionsJson($data);

        /** @var InspectionParameter $record */
        $record = $this->repository->create(InspectionParameter::class, $data);

        return $record;
    }

    public function update(InspectionParameter $parameter, array $data): InspectionParameter
    {
        $data = $this->normalizeOptionsJson($data);

        /** @var InspectionParameter $record */
        $record = $this->repository->update($parameter, $data);

        return $record;
    }

    public function softDelete(InspectionParameter $parameter): void
    {
        $this->repository->softDelete($parameter);
    }

    private function normalizeOptionsJson(array $data): array
    {
        if (isset($data['value_type']) && $data['value_type'] !== 'select') {
            $data['options_json'] = null;
        }

        return $data;
    }
}
