<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AIReport;
use App\Models\Comment;
use App\Models\Notification;
use App\Models\Publication;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function stats(): JsonResponse
    {
        return response()->json([
            'users_count' => User::count(),
            'publications_count' => Publication::count(),
            'publications_confirmed' => Publication::where('ai_status', 'CONFIRMEE')->count(),
            'publications_rejected' => Publication::where('ai_status', 'FAUSSE_INFO')->count(),
            'comments_count' => Comment::count(),
            'notifications_count' => Notification::count(),
        ]);
    }

    public function overview(): JsonResponse
    {
        $publicationsByMonth = Publication::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, count(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $usersByRole = User::select('role', DB::raw('count(*) as total'))
            ->groupBy('role')
            ->get();

        $decisions = AIReport::select('decision', DB::raw('count(*) as total'))
            ->groupBy('decision')
            ->get();

        return response()->json([
            'publications_by_month' => $publicationsByMonth,
            'users_by_role' => $usersByRole,
            'ai_decisions' => $decisions,
        ]);
    }
}
