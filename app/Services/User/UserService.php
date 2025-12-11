<?php

namespace App\Services\User;

use App\Interfaces\User\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function __construct(private readonly UserRepositoryInterface $userRepository)
    {
    }

    public function list(int $perPage = 15): LengthAwarePaginator
    {
        $cacheKey = $this->cacheKeyForList($perPage);

        return Cache::tags(['users'])->remember($cacheKey, now()->addMinutes(5), function () use ($perPage) {
            return $this->userRepository->paginate($perPage);
        });
    }

    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = $this->userRepository->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            if (! empty($data['roles'])) {
                $user->syncRoles($data['roles']);
            }

            return $user->load(['roles', 'permissions']);
        });
    }

    public function update(User $user, array $data): User
    {
        $updates = array_intersect_key($data, array_flip([
            'name',
            'email',
        ]));

        if (! empty($data['password'])) {
            $updates['password'] = Hash::make($data['password']);
        }

        $user = $this->userRepository->update($user, $updates)->load(['roles', 'permissions']);

        if (array_key_exists('roles', $data)) {
            $user->syncRoles($data['roles'] ?? []);
        }

        return $user->load(['roles', 'permissions']);
    }

    public function delete(User $user): void
    {
        $this->userRepository->delete($user);
    }

    private function cacheKeyForList(int $perPage): string
    {
        return 'users:list:' . $perPage;
    }
}
