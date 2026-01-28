<?php

namespace App\Contracts;

use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TaskServiceInterface {

	/**
     * Get paginated list of tasks with optional status filter.
     */
	public function list(?string $status = null, int $perPage = 10): LengthAwarePaginator;

	/**
     * Create a new task.
     */
	public function create(array $data): Task;

	/**
     * Update the existing task.
     */
	public function update(Task $task, array $data): Task;

	/**
     * Delete the existing task.
     */
	public function delete(Task $task): void;

}