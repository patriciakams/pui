<?php

namespace App\Services;

use App\Models\OfficialInformation;
use App\Repositories\OfficialInformationRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class OfficialInformationService
{
    public function __construct(protected OfficialInformationRepository $repository)
    {
    }

    public function list(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($filters, $perPage);
    }

    public function create(array $data): OfficialInformation
    {
        return $this->repository->create($data);
    }

    public function find(int $id): ?OfficialInformation
    {
        return $this->repository->find($id);
    }

    public function update(OfficialInformation $information, array $data): OfficialInformation
    {
        return $this->repository->update($information, $data);
    }

    public function delete(OfficialInformation $information): void
    {
        $this->repository->delete($information);
    }
}
