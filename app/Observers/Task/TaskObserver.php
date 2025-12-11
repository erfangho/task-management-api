<?php

namespace App\Observers\Task;

use App\Models\Task;
use Illuminate\Support\Facades\Cache;

class TaskObserver
{
    public function created(Task $task): void
    {
        Cache::tags(['tasks'])->flush();
    }

    public function updated(Task $task): void
    {
        Cache::tags(['tasks'])->flush();
    }

    public function deleted(Task $task): void
    {
        Cache::tags(['tasks'])->flush();
    }
}
