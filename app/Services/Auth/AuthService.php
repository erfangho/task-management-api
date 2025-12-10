<?php

namespace App\Services\Auth;

use App\Interfaces\User\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class AuthService
{
    public function __construct(private readonly UserRepositoryInterface $userRepository)
    {
    }

    public function register(array $payload): array
    {
        $user = $this->userRepository->create([
            'name' => $payload['name'],
            'email' => $payload['email'],
            'password' => Hash::make($payload['password']),
        ]);

        if (Role::whereName('user')->exists()) {
            $user->assignRole('user');
        }

        $token = $user->createToken('api')->plainTextToken;

        return [$user->load(['roles', 'permissions']), $token];
    }

    public function login(array $payload): array
    {
        $user = $this->userRepository->findByEmail($payload['email']);

        if (! $user || ! Hash::check($payload['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $user->createToken('api')->plainTextToken;

        return [$user->load(['roles', 'permissions']), $token];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }

    public function me(User $user): User
    {
        return $user->load(['roles', 'permissions']);
    }
}
