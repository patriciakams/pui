<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Str;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(protected AuthService $service)
    {
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $payload = $this->service->register($request->validated());

        return response()->json([
            'user' => new UserResource($payload['user']),
            'token' => $payload['token'],
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();
        $payload = $this->service->login($credentials['email'], $credentials['password']);

        if (!$payload) {
            return response()->json(['message' => 'Identifiants invalides'], 401);
        }

        return response()->json([
            'user' => new UserResource($payload['user']),
            'token' => $payload['token'],
        ]);
    }

    public function logout(): JsonResponse
    {
        return response()->json(['message' => 'Déconnexion réussie']);
    }

    public function profile(): JsonResponse
    {
        return response()->json(['user' => new UserResource(Auth::user())]);
    }

    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        $email = $request->validated()['email'];
        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        return response()->json([
            'message' => 'Lien de réinitialisation créé. Utilisez le jeton retourné pour la réinitialisation.',
            'reset_token' => $token,
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $data = $request->validated();
        $record = DB::table('password_reset_tokens')->where('email', $data['email'])->first();

        if (!$record || !Hash::check($data['token'], $record->token)) {
            return response()->json(['message' => 'Token de réinitialisation invalide ou expiré.'], 422);
        }

        DB::table('users')->where('email', $data['email'])->update([
            'password' => Hash::make($data['password']),
        ]);

        DB::table('password_reset_tokens')->where('email', $data['email'])->delete();

        return response()->json(['message' => 'Mot de passe réinitialisé avec succès.']);
    }
}
