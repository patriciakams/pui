<?php

namespace App\Services;

use App\Models\Comment;
use App\Repositories\CommentRepository;
use App\Repositories\NotificationRepository;

class CommentService
{
    public function __construct(
        protected CommentRepository $commentRepository,
        protected NotificationRepository $notificationRepository
    ) {
    }

    public function create(array $data): Comment
    {
        $comment = $this->commentRepository->create($data);

        $this->notificationRepository->create([
            'user_id' => $comment->publication->author_id,
            'type' => 'commentaire_reçu',
            'message' => 'Un nouveau commentaire a été ajouté à votre publication.',
            'payload' => ['publication_id' => $comment->publication_id, 'comment_id' => $comment->id],
        ]);

        return $comment;
    }

    public function update(Comment $comment, array $data): Comment
    {
        return $this->commentRepository->update($comment, $data);
    }

    public function delete(Comment $comment): void
    {
        $this->commentRepository->delete($comment);
    }
}
