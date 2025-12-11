<?php

namespace App\Interfaces\User;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    public function create(array $attributes): User;

    public function findByEmail(string $email): ?User;

    public function find(int $id): ?User;

    public function update(User $user, array $attributes): User;

    public function delete(User $user): void;

    public function paginate(int $perPage = 15): LengthAwarePaginator;
}
