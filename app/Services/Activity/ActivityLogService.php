<?php

namespace App\Services\Activity;

use App\Interfaces\Activity\ActivityLogRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class ActivityLogService
{
    public function __construct(private readonly ActivityLogRepositoryInterface $activityLogRepository)
    {
    }

    public function list(array $filters = [], int $perPage = 15, int $page = 1): LengthAwarePaginator
    {
        ksort($filters);
        $cacheKey = $this->cacheKey($filters, $perPage, $page);

        return Cache::tags(['activity_logs'])->remember($cacheKey, now()->addMinutes(5), function () use ($filters, $perPage, $page) {
            return $this->activityLogRepository->paginateWithFilters($filters, $perPage, $page);
        });
    }

    private function cacheKey(array $filters, int $perPage, int $page): string
    {
        return 'activity_logs:' . md5(json_encode([$filters, $perPage, $page]));
    }
}
