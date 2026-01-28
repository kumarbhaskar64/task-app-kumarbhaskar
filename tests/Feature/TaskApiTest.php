<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Task;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;
    
    /**
     * A basic feature test example.
     */
    // public function test_example(): void
    // {
    //     $response = $this->get('/');

    //     $response->assertStatus(200);
    // }

    public function test_create_task_success(): void
    {
        //$this->withoutExceptionHandling();

        $payload = [
            'title' => 'My Task',
            'description' => 'Desc',
            'status' => 'pending',
            'due_date' => '2026-02-01',
        ];

        $result = $this->postJson('/api/tasks', $payload);

        $result->assertCreated()
            ->assertJsonPath('data.title', 'My Task')
            ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseHas('tasks', ['title' => 'My Task']);
    }

    public function test_create_task_validation_failure(): void
    {
        //$this->withoutExceptionHandling();

        $result = $this->postJson('/api/tasks', [
            'title' => '',
            'status' => 'invalid_status',
        ]);

        $result->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'status']);
    }

    public function test_list_tasks(): void
    {   
        //$this->withoutExceptionHandling();

        Task::factory()->count(3)->create();

        $result = $this->getJson('/api/tasks');

        $result->assertOk()
            ->assertJsonStructure(['data', 'meta']);
    }

    public function test_update_task(): void
    {   
        //$this->withoutExceptionHandling();

        $task = Task::factory()->create(['status' => 'pending']);

        $result = $this->putJson("/api/tasks/{$task->id}", ['status' => 'completed']);

        $result->assertOk()
            ->assertJsonPath('data.status', 'completed');

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'completed']);
    }

    public function test_delete_task(): void
    {   
        //$this->withoutExceptionHandling();

        $task = Task::factory()->create();

        $result = $this->deleteJson("/api/tasks/{$task->id}");

        $result->assertNoContent();

        // soft delete check
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }
}
