<?php

namespace App\Http\Controllers\Api\Activity;

use App\Http\Controllers\Controller;
use App\Http\Requests\Activity\ActivityIndexRequest;
use App\Http\Resources\ActivityResource;
use App\Services\Activity\ActivityLogService;
use Illuminate\Http\JsonResponse;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function __construct(private readonly ActivityLogService $activityLogService)
    {

    }

    public function index(ActivityIndexRequest $request): JsonResponse
    {
        $this->authorize('viewAny', Activity::class);

        $perPage = $request->validated('per_page', 15);
        $page = (int) $request->query('page', 1);
        $logs = $this->activityLogService->list($request->validated(), $perPage, $page);

        return ActivityResource::collection($logs)->response();
    }
}
