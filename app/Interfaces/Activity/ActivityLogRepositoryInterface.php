<?php

namespace App\Interfaces\Activity;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ActivityLogRepositoryInterface
{
    public function paginateWithFilters(array $filters = [], int $perPage = 15, int $page = 1): LengthAwarePaginator;
}
