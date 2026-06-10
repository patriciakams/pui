<?php

namespace App\Services;

use App\Models\AIReport;
use App\Repositories\AIReportRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class AIReportService
{
    public function __construct(protected AIReportRepository $repository)
    {
    }

    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage);
    }

    public function find(int $id): ?AIReport
    {
        return $this->repository->find($id);
    }
}
