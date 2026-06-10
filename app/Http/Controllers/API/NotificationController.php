<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(protected NotificationService $service)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $notifications = $this->service->listForUser(Auth::id(), $request->query('per_page', 15));

        return response()->json([
            'data' => NotificationResource::collection($notifications),
            'meta' => [
                'current_page' => $notifications->currentPage(),
                'per_page' => $notifications->perPage(),
                'total' => $notifications->total(),
            ],
        ]);
    }

    public function markAsRead(Notification $notification): JsonResponse
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403, 'Accès refusé.');
        }

        $notification = $this->service->markAsRead($notification);

        return response()->json(new NotificationResource($notification));
    }

    public function unreadCount(): JsonResponse
    {
        return response()->json(['count' => $this->service->unreadCount(Auth::id())]);
    }
}
