<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('tasks.view');
    }

    public function view(User $user, Task $task): bool
    {
        if ($user->can('tasks.manage')) {
            return true;
        }

        return $user->can('tasks.view') && ($task->created_by === $user->id || $task->assigned_to === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->can('tasks.create') || $user->can('tasks.manage');
    }

    public function update(User $user, Task $task): bool
    {
        if ($user->can('tasks.manage')) {
            return true;
        }

        return $user->can('tasks.update') && $task->created_by === $user->id;
    }

    public function delete(User $user, Task $task): bool
    {
        if ($user->can('tasks.manage')) {
            return true;
        }

        return $user->can('tasks.delete') && $task->created_by === $user->id;
    }
}
