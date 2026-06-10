<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Log;

class JwtService
{
    public function generateToken(User $user): string
    {
        $payload = [
            'iss' => config('app.url'),
            'sub' => $user->id,
            'email' => $user->email,
            'role' => $user->role,
            'iat' => time(),
            'exp' => time() + 60 * 60 * 24,
        ];

        return JWT::encode($payload, env('JWT_SECRET', config('app.key')), 'HS256');
    }

    public function validateToken(string $token): ?array
    {
        try {
            $payload = (array) JWT::decode($token, new Key(env('JWT_SECRET', config('app.key')), 'HS256'));
            return $payload;
        } catch (\Throwable $exception) {
            Log::warning('JWT validation failed: '.$exception->getMessage());
            return null;
        }
    }
}
