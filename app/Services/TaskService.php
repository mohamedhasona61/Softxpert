<?php

namespace App\Services;
use App\Models\Task;
use Illuminate\Support\Arr;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskService
{
    public function listTasks($user, array $filters = []): LengthAwarePaginator
    {
        $query = Task::with(['creator', 'assignee', 'dependencies']);

        if ($user->role === 'user') {
            $query->where('assignee_id', $user->id);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['assignee_id'])) {
            $query->where('assignee_id', $filters['assignee_id']);
        }
        if (!empty($filters['due_from'])) {
            $query->whereDate('due_date', '>=', $filters['due_from']);
        }
        if (!empty($filters['due_to'])) {
            $query->whereDate('due_date', '<=', $filters['due_to']);
        }
        return $query->orderBy('due_date')->paginate(15);
    }
    public function createTask($user, array $data): Task
    {
        return Task::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'assignee_id' => $data['assignee_id'] ?? null,
            'created_by_id' => $user->id,
        ]);
    }
    public function getTask(Task $task): Task
    {
        $task->load(['creator', 'assignee', 'dependencies', 'dependents']);
        return $task;
    }
    public function updateTask(Task $task, $user, array $data): Task
    {
        if ($user->role === 'manager') {
            $allowed = Arr::only($data, ['title', 'description', 'due_date', 'assignee_id']);
            $task->fill($allowed);
            if (isset($data['status'])) {
                if ($data['status'] === 'completed' && $this->hasIncompleteDependencies($task)) {
                    throw new \RuntimeException('Cannot complete task: some dependencies are not completed.');
                }
                $task->status = $data['status'];
            }
            $task->save();
            return $task->fresh();
        }
        if ($task->assignee_id !== $user->id) {
            throw new \RuntimeException('Forbidden: you can update only your assigned tasks.');
        }
        if (!isset($data['status'])) {
            throw new \RuntimeException('Users can only update the status of their assigned tasks.');
        }
        if ($data['status'] === 'completed' && $this->hasIncompleteDependencies($task)) {
            throw new \RuntimeException('Cannot complete task: some dependencies are not completed.');
        }
        $task->status = $data['status'];
        $task->save();
        return $task->fresh();
    }
    public function addDependency(Task $task, int $dependencyTaskId): Task
    {
        if ($dependencyTaskId === $task->id) {
            throw new \RuntimeException('A task cannot depend on itself.');
        }
        if ($this->createsCircularDependency($task->id, $dependencyTaskId)) {
            throw new \RuntimeException('Circular dependency detected.');
        }

        $task->dependencies()->syncWithoutDetaching([$dependencyTaskId]);

        return $task->fresh(['dependencies']);
    }

    public function hasIncompleteDependencies(Task $task): bool
    {
        return $task->dependencies()->where('status', '!=', 'completed')->exists();
    }

    /**
     * Detect if adding depId -> taskId creates circular dependency (dep chain leads back to taskId)
     */
    protected function createsCircularDependency(int $taskId, int $depId): bool
    {
        $visited = [];
        $stack = [$depId];

        while (!empty($stack)) {
            $current = array_pop($stack);
            if ($current === $taskId) {
                return true;
            }
            if (isset($visited[$current])) {
                continue;
            }
            $visited[$current] = true;

            $currentTask = Task::find($current);
            if (!$currentTask) continue;

            $nextDeps = $currentTask->dependencies()->pluck('dependency_task_id')->toArray();
            foreach ($nextDeps as $n) {
                if (!isset($visited[$n])) {
                    $stack[] = $n;
                }
            }
        }
        return false;
    }
}
