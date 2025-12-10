<?php

namespace App\Services\Task;

use App\Interfaces\Task\TaskRepositoryInterface;
use App\Models\Task;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskService
{
    public function __construct(private readonly TaskRepositoryInterface $taskRepository)
    {
    }

    public function list(User $user, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->taskRepository->queryWithFilters($filters);

        if (! $user->can('tasks.manage')) {
            $query->where(function ($builder) use ($user): void {
                $builder->where('created_by', $user->id)
                    ->orWhere('assigned_to', $user->id);
            });
        }

        return $query->paginate($perPage);
    }

    public function create(User $user, array $data): Task
    {
        $task = $this->taskRepository->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'status' => $data['status'] ?? Task::STATUS_PENDING,
            'created_by' => $user->id,
            'assigned_to' => $data['assigned_to'] ?? null,
        ]);

        return $task->load(['creator', 'assignee']);
    }

    public function update(Task $task, array $data): Task
    {
        $updates = array_intersect_key($data, array_flip([
            'title',
            'description',
            'due_date',
            'status',
            'assigned_to',
        ]));

        return $this->taskRepository->update($task, $updates)->load(['creator', 'assignee']);
    }

    public function delete(Task $task): void
    {
        $this->taskRepository->delete($task);
    }
}
