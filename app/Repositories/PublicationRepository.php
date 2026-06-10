<?php

namespace App\Repositories;

use App\Enums\IaStatus;
use App\Models\Publication;
use Illuminate\Pagination\LengthAwarePaginator;

class PublicationRepository
{
    public function paginate(array $filters, int $perPage = 12): LengthAwarePaginator
    {
        $query = Publication::with(['author', 'comments', 'reactions']);

        if (!empty($filters['search'])) {
            $query->where(function ($sub) use ($filters) {
                $sub->where('title', 'like', '%'.$filters['search'].'%')
                    ->orWhere('content', 'like', '%'.$filters['search'].'%');
            });
        }

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (!empty($filters['ai_status'])) {
            $query->where('ai_status', $filters['ai_status']);
        }

        if (!empty($filters['author_id'])) {
            $query->where('author_id', $filters['author_id']);
        }

        if (!empty($filters['order_by']) && in_array($filters['order_by'], ['created_at', 'published_at', 'title'], true)) {
            $direction = $filters['direction'] === 'asc' ? 'asc' : 'desc';
            $query->orderBy($filters['order_by'], $direction);
        } else {
            $query->latest();
        }

        return $query->paginate($perPage);
    }

    public function create(array $data): Publication
    {
        return Publication::create($data);
    }

    public function find(int $id): ?Publication
    {
        return Publication::with(['author', 'comments.user', 'reactions', 'aiReports'])->find($id);
    }

    public function update(Publication $publication, array $data): Publication
    {
        $publication->update($data);
        return $publication;
    }

    public function delete(Publication $publication): void
    {
        $publication->delete();
    }
}
