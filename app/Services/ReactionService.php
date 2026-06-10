<?php

namespace App\Services;

use App\Enums\ReactionType;
use App\Models\Reaction;
use App\Repositories\ReactionRepository;

class ReactionService
{
    public function __construct(protected ReactionRepository $reactionRepository)
    {
    }

    public function toggle(int $publicationId, int $userId, string $type): Reaction
    {
        $existing = $this->reactionRepository->findForUser($publicationId, $userId);

        if ($existing) {
            if ($existing->type === $type) {
                $this->reactionRepository->delete($existing);
                return new Reaction();
            }

            return $this->reactionRepository->update($existing, ['type' => $type]);
        }

        return $this->reactionRepository->create([
            'publication_id' => $publicationId,
            'user_id' => $userId,
            'type' => $type,
        ]);
    }
}
