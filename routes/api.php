<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PublicationController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\ReactionController;
use App\Http\Controllers\API\NotificationController;
use App\Http\Controllers\API\OfficialInformationController;
use App\Http\Controllers\API\AIReportController;
use App\Http\Controllers\API\AdminController;
use App\Http\Controllers\API\UserController;
use App\Http\Middleware\JwtMiddleware;
use App\Http\Middleware\RoleMiddleware;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);
});

Route::middleware([JwtMiddleware::class])->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/profile', [AuthController::class, 'profile']);

    Route::apiResource('publications', PublicationController::class);
    Route::patch('publications/{publication}/ai-status', [PublicationController::class, 'updateAiStatus'])
        ->middleware('role:ADMIN,MODERATOR');
    Route::apiResource('comments', CommentController::class)->only(['store', 'update', 'destroy']);
    Route::apiResource('comments', CommentController::class)->only(['store', 'update', 'destroy']);
    Route::post('reactions', [ReactionController::class, 'toggle']);
    Route::get('notifications', [NotificationController::class, 'index']);
    Route::get('notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('notifications/{notification}/read', [NotificationController::class, 'markAsRead']);

    Route::apiResource('official-information', OfficialInformationController::class)
        ->middleware('role:ADMIN');

    Route::get('ai-reports', [AIReportController::class, 'index']);
    Route::get('ai-reports/{ai_report}', [AIReportController::class, 'show']);

    Route::get('admin/stats', [AdminController::class, 'stats'])->middleware('role:ADMIN');
    Route::get('admin/overview', [AdminController::class, 'overview'])->middleware('role:ADMIN');

    Route::get('users', [UserController::class, 'index']);
    Route::get('users/{user}', [UserController::class, 'show']);
    Route::post('/admin/retrain-model', [OfficialInformationController::class, 'retrainModel']);
});
