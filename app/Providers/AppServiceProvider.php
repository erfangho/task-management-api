<?php

namespace App\Providers;

use App\Interfaces\User\UserRepositoryInterface;
use App\Interfaces\Task\TaskRepositoryInterface;
use App\Repositories\User\UserRepository;
use App\Repositories\Task\TaskRepository;
use App\Models\Task;
use App\Observers\Task\TaskObserver;
use App\Models\User;
use App\Observers\User\UserObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(TaskRepositoryInterface::class, TaskRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Task::observe(TaskObserver::class);
        User::observe(UserObserver::class);
    }
}
