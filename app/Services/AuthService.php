<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        protected UserRepository $repository,
        protected JwtService $jwtService
    ) {
    }

    public function register(array $data): array
    {
        $data['password'] = Hash::make($data['password']);
        $data['role'] = $data['role'] ?? Role::STUDENT->value;

        $user = $this->repository->create($data);

        return [
            'user' => $user,
            'token' => $this->jwtService->generateToken($user),
        ];
    }

    public function login(string $email, string $password): ?array
    {
        $user = $this->repository->findByEmail($email);

        if (!$user || !Hash::check($password, $user->password)) {
            return null;
        }

        return [
            'user' => $user,
            'token' => $this->jwtService->generateToken($user),
        ];
    }
}
