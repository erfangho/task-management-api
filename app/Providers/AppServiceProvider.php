<?php

namespace App\Providers;

use App\Interfaces\User\UserRepositoryInterface;
use App\Interfaces\Task\TaskRepositoryInterface;
use App\Repositories\User\UserRepository;
use App\Repositories\Task\TaskRepository;
use App\Interfaces\Activity\ActivityLogRepositoryInterface;
use App\Repositories\Activity\ActivityLogRepository;
use App\Models\Task;
use App\Observers\Task\TaskObserver;
use App\Models\User;
use App\Observers\User\UserObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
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
        $this->app->bind(ActivityLogRepositoryInterface::class, ActivityLogRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Task::observe(TaskObserver::class);
        User::observe(UserObserver::class);

        RateLimiter::for('login', function ($request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('register', function ($request) {
            return Limit::perMinute(3)->by($request->ip());
        });
    }
}
