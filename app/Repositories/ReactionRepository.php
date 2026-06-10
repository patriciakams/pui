<?php

namespace App\Repositories;

use App\Models\Reaction;

class ReactionRepository
{
    public function findForUser(int $publicationId, int $userId): ?Reaction
    {
        return Reaction::where('publication_id', $publicationId)
            ->where('user_id', $userId)
            ->first();
    }

    public function create(array $data): Reaction
    {
        return Reaction::create($data);
    }

    public function update(Reaction $reaction, array $data): Reaction
    {
        $reaction->update($data);
        return $reaction;
    }

    public function delete(Reaction $reaction): void
    {
        $reaction->delete();
    }
}
