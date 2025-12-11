<?php

namespace App\Observers\User;

use App\Models\User;
use Illuminate\Support\Facades\Cache;

class UserObserver
{
    public function created(User $user): void
    {
        Cache::tags(['users'])->flush();
    }

    public function updated(User $user): void
    {
        Cache::tags(['users'])->flush();
    }

    public function deleted(User $user): void
    {
        Cache::tags(['users'])->flush();
    }
}
