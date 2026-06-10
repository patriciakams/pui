<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class JwtMiddleware
{
    public function __construct(protected JwtService $jwtService)
    {
    }

    public function handle(Request $request, Closure $next): mixed
    {
        $authorization = $request->header('Authorization', '');

        if (!str_starts_with($authorization, 'Bearer ')) {
            return new JsonResponse(['message' => 'Token JWT manquant'], 401);
        }

        $token = substr($authorization, 7);
        $payload = $this->jwtService->validateToken($token);

        if (!$payload || empty($payload['sub'])) {
            return new JsonResponse(['message' => 'Jeton JWT invalide'], 401);
        }

        $user = User::find($payload['sub']);

        if (!$user) {
            return new JsonResponse(['message' => 'Utilisateur introuvable'], 401);
        }

        Auth::setUser($user);
        $request->attributes->set('jwt_payload', $payload);

        return $next($request);
    }
}
