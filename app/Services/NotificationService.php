<?php

namespace App\Services;

use App\Models\Notification;
use App\Repositories\NotificationRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class NotificationService
{
    public function __construct(protected NotificationRepository $repository)
    {
    }

    public function listForUser(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginateForUser($userId, $perPage);
    }

    public function unreadCount(int $userId): int
    {
        return $this->repository->unreadCount($userId);
    }

    public function markAsRead(Notification $notification): Notification
    {
        return $this->repository->markAsRead($notification);
    }
}
