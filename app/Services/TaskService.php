<?php

namespace App\Services;

use App\Contracts\TaskServiceInterface;
use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskService implements TaskServiceInterface {

	/**
     * Get paginated list of tasks with optional status filter.
     */
	public function list(?string $status = null, int $perPage = 10): LengthAwarePaginator
	{
        $query = Task::query()->latest();

        if ($status !== null) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage);
    }

	/**
     * Create a new task.
     */
	public function create(array $data): Task
	{
		return Task::create($data);
	}

	/**
     * Update the existing task.
     */
	public function update(Task $task, array $data): Task 
	{
		$task->fill($data);
        $task->save();

        return $task->refresh();
	}

	/**
     * Delete the existing task.
     */
	public function delete(Task $task): void
	{
		$task->delete();
	}
	
}
