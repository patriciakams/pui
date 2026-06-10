<?php

namespace App\Repositories;

use App\Models\AIReport;
use Illuminate\Pagination\LengthAwarePaginator;

class AIReportRepository
{
    public function paginate(int $perPage = 12): LengthAwarePaginator
    {
        return AIReport::with('publication')->latest()->paginate($perPage);
    }

    public function create(array $data): AIReport
    {
        return AIReport::create($data);
    }

    public function find(int $id): ?AIReport
    {
        return AIReport::with('publication')->find($id);
    }
}
