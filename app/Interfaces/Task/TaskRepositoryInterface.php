<?php

namespace App\Interfaces\Task;

use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

interface TaskRepositoryInterface
{
    public function create(array $attributes): Task;

    public function update(Task $task, array $attributes): Task;

    public function delete(Task $task): void;

    public function find(int $id): ?Task;

    public function queryWithFilters(array $filters = []): Builder;

    public function paginateWithFilters(array $filters = [], int $perPage = 15): LengthAwarePaginator;
}
