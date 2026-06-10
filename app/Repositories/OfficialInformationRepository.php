<?php

namespace App\Repositories;

use App\Models\OfficialInformation;
use Illuminate\Pagination\LengthAwarePaginator;

class OfficialInformationRepository
{
    public function paginate(array $filters, int $perPage = 12): LengthAwarePaginator
    {
        $query = OfficialInformation::with('validator');

        if (!empty($filters['search'])) {
            $query->where('title', 'like', '%'.$filters['search'].'%')
                ->orWhere('content', 'like', '%'.$filters['search'].'%');
        }

        return $query->latest()->paginate($perPage);
    }

    public function getLatestForAI(int $limit = 20): array
    {
        return OfficialInformation::latest('validation_date')
            ->limit($limit)
            ->get(['title', 'content'])
            ->toArray();
    }

    public function create(array $data): OfficialInformation
    {
        return OfficialInformation::create($data);
    }

    public function find(int $id): ?OfficialInformation
    {
        return OfficialInformation::with('validator')->find($id);
    }

    public function update(OfficialInformation $information, array $data): OfficialInformation
    {
        $information->update($data);
        return $information;
    }

    public function delete(OfficialInformation $information): void
    {
        $information->delete();
    }
}
