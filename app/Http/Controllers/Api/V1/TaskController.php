<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Services\TaskService;
use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\AddDependencyRequest;

class TaskController extends Controller
{
    use ApiResponseTrait;
    protected TaskService $taskService;
    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }
    public function index(Request $request)
    {
        $user = Auth::user();
        $paginator = $this->taskService->listTasks($user, $request->all());
        $resourceCollection = TaskResource::collection($paginator);
        $responseData = $resourceCollection->response()->getData(true);
        return $this->success($responseData, 'Tasks retrieved');
    }
    public function store(StoreTaskRequest $request)
    {
        $user = Auth::user();
        if ($user->role !== 'manager') {
            return $this->error('Only managers can create tasks', 403);
        }
        $task = $this->taskService->createTask($user, $request->validated());
        $task = $this->taskService->getTask($task);
        return $this->success(new TaskResource($task), 'Task created', 201);
    }
    public function show(Task $task)
    {
        $user = Auth::user();
        if ($user->role !== 'manager' && $task->assignee_id !== $user->id) {
            return $this->error('Forbidden', 403);
        }
        $task = $this->taskService->getTask($task);
        return $this->success(new TaskResource($task), 'Task retrieved');
    }
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $user = Auth::user();
        try {
            $updated = $this->taskService->updateTask($task, $user, $request->validated());
            $updated = $this->taskService->getTask($updated);
            return $this->success(new TaskResource($updated), 'Task updated');
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage(), 400);
        } catch (\Exception $e) {
            return $this->error('Update failed', 500, [$e->getMessage()]);
        }
    }
    /**
     * @param \Illuminate\Http\Request $request
     */
    public function addDependency(AddDependencyRequest $request, Task $task)
    {
        $user = $request->user();
        if ($user->role !== 'manager') {
            return $this->error('Only managers can add dependencies', 403);
        }
        $depId = $request->input('dependency_task_id');
        try {
            $task = $this->taskService->addDependency($task, (int)$depId);
            return $this->success(TaskResource::collection(collect([$task->fresh()])), 'Dependency added');
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage(), 400);
        } catch (\Exception $e) {
            return $this->error('Failed to add dependency', 500, [$e->getMessage()]);
        }
    }
}