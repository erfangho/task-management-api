<?php

namespace App\Http\Controllers\Api\Task;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\TaskIndexRequest;
use App\Http\Requests\Task\TaskStoreRequest;
use App\Http\Requests\Task\TaskUpdateRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\Task\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    public function __construct(private readonly TaskService $taskService)
    {
        $this->middleware('auth:sanctum');
    }

    public function index(TaskIndexRequest $request): JsonResponse
    {
        $this->authorize('viewAny', Task::class);

        $perPage = $request->validated('per_page', 15);
        $tasks = $this->taskService->list($request->user(), $request->validated(), $perPage);

        return TaskResource::collection($tasks)->response();
    }

    public function store(TaskStoreRequest $request): JsonResponse
    {
        $this->authorize('create', Task::class);

        $task = $this->taskService->create($request->user(), $request->validated());

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        return (new TaskResource($task->load(['creator', 'assignee'])))
            ->response();
    }

    public function update(TaskUpdateRequest $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $updated = $this->taskService->update($task, $request->validated());

        return (new TaskResource($updated))
            ->response();
    }

    public function destroy(Task $task): JsonResponse
    {
        $this->authorize('delete', $task);

        $this->taskService->delete($task);

        return response()->json(['message' => 'Task deleted']);
    }
}
