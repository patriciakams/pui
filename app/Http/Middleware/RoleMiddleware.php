<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): mixed
    {
        $user = Auth::user();

        if (!$user || $user->role !== $role) {
            return new JsonResponse(['message' => 'Accès refusé'], 403);
        }

        return $next($request);
    }
}
