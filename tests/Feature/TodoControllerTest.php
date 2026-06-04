<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

use App\Models\Todo;

class TodoControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_displays_todos(): void
    {
        $todo = Todo::factory()->create([
            'title' => 'Test Task Title',
        ]);

        $response = $this->get('/todos');

        $response->assertStatus(200);
        $response->assertViewIs('todos.index');
        $response->assertSee('Test Task Title');
    }

    public function test_create_view_loads(): void
    {
        $response = $this->get('/todos/create');

        $response->assertStatus(200);
        $response->assertViewIs('todos.create');
    }

    public function test_store_creates_todo_with_validation(): void
    {
        // Test successful creation
        $response = $this->post('/todos', [
            'title' => 'New Valid Task',
            'priority' => 'high',
            'is_completed' => '1',
            'due_date' => '2026-06-15',
        ]);

        $response->assertRedirect('/todos');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('todos', [
            'title' => 'New Valid Task',
            'priority' => 'high',
            'is_completed' => true,
            'due_date' => '2026-06-15 00:00:00',
        ]);

        // Test validation failure (missing title)
        $responseInvalid = $this->post('/todos', [
            'priority' => 'high',
        ]);

        $responseInvalid->assertSessionHasErrors(['title']);
    }

    public function test_show_view_loads(): void
    {
        $todo = Todo::factory()->create();

        $response = $this->get("/todos/{$todo->id}");

        $response->assertStatus(200);
        $response->assertViewIs('todos.show');
        $response->assertSee($todo->title);
    }

    public function test_edit_view_loads(): void
    {
        $todo = Todo::factory()->create();

        $response = $this->get("/todos/{$todo->id}/edit");

        $response->assertStatus(200);
        $response->assertViewIs('todos.edit');
        $response->assertSee($todo->title);
    }

    public function test_update_modifies_todo(): void
    {
        $todo = Todo::factory()->create([
            'title' => 'Old Title',
            'priority' => 'normal',
        ]);

        $response = $this->put("/todos/{$todo->id}", [
            'title' => 'Updated Title',
            'priority' => 'medium',
        ]);

        $response->assertRedirect('/todos');
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'title' => 'Updated Title',
            'priority' => 'medium',
        ]);
    }

    public function test_delete_removes_todo(): void
    {
        $todo = Todo::factory()->create();

        $response = $this->delete("/todos/{$todo->id}");

        $response->assertRedirect('/todos');
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('todos', [
            'id' => $todo->id,
        ]);
    }
}
