<?php

namespace Tests\Feature;

use App\Models\Todo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodoControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test mapping root URL redirects to /todos.
     */
    public function test_root_redirects_to_todos_index(): void
    {
        $response = $this->get('/');
        $response->assertRedirect(route('todos.index'));
    }

    /**
     * Test list display and stats.
     */
    public function test_can_list_todos_with_stats(): void
    {
        // Seed some data
        Todo::factory()->create(['priority' => 'High', 'status' => 'Pending']);
        Todo::factory()->create(['priority' => 'Normal', 'status' => 'Completed']);

        $response = $this->get(route('todos.index'));

        $response->assertStatus(200);
        $response->assertViewHas('todos');
        $response->assertViewHas('stats');

        $stats = $response->viewData('stats');
        $this->assertEquals(2, $stats['total']);
        $this->assertEquals(1, $stats['completed']);
        $this->assertEquals(1, $stats['pending']);
        $this->assertEquals(1, $stats['high_priority']);
    }

    /**
     * Test search and filters.
     */
    public function test_can_filter_and_search_todos(): void
    {
        $match = Todo::factory()->create([
            'title' => 'Searchable Specific Target',
            'priority' => 'High',
            'status' => 'Pending',
        ]);
        $nonMatch = Todo::factory()->create([
            'title' => 'Another completely different name',
            'priority' => 'Normal',
            'status' => 'Completed',
        ]);

        // Search by title
        $response = $this->get(route('todos.index', ['search' => 'Specific Target']));
        $response->assertSee('Searchable Specific Target');
        $response->assertDontSee('Another completely different name');

        // Filter by status
        $response = $this->get(route('todos.index', ['status' => 'Completed']));
        $response->assertSee('Another completely different name');
        $response->assertDontSee('Searchable Specific Target');

        // Filter by priority
        $response = $this->get(route('todos.index', ['priority' => 'High']));
        $response->assertSee('Searchable Specific Target');
        $response->assertDontSee('Another completely different name');
    }

    /**
     * Test create page returns status 200.
     */
    public function test_create_returns_successful_response(): void
    {
        $response = $this->get(route('todos.create'));
        $response->assertStatus(200);
    }

    /**
     * Test store action.
     */
    public function test_can_store_todo(): void
    {
        $data = [
            'title' => 'Learn Laravel Livewire',
            'priority' => 'Medium',
            'status' => 'Completed',
            'due_date' => now()->addWeek()->format('Y-m-d H:i:s'),
        ];

        $response = $this->post(route('todos.store'), $data);

        $response->assertRedirect(route('todos.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('todos', [
            'title' => 'Learn Laravel Livewire',
            'priority' => 'Medium',
            'status' => 'Pending',
        ]);
    }

    /**
     * Test store validation.
     */
    public function test_store_validates_required_fields(): void
    {
        $response = $this->post(route('todos.store'), []);

        $response->assertSessionHasErrors(['title', 'priority']);
        $response->assertSessionDoesntHaveErrors(['status']);
    }

    /**
     * Test show page returns status 200.
     */
    public function test_can_show_todo_details(): void
    {
        $todo = Todo::factory()->create(['title' => 'Inspect this exact todo']);

        $response = $this->get(route('todos.show', $todo));

        $response->assertStatus(200);
        $response->assertSee('Inspect this exact todo');
    }

    /**
     * Test edit page returns status 200.
     */
    public function test_edit_returns_successful_response(): void
    {
        $todo = Todo::factory()->create();

        $response = $this->get(route('todos.edit', $todo));
        $response->assertStatus(200);
    }

    /**
     * Test update action.
     */
    public function test_can_update_todo(): void
    {
        $todo = Todo::factory()->create([
            'title' => 'Original Title',
            'priority' => 'Normal',
            'status' => 'Pending',
        ]);

        $data = [
            'title' => 'Updated Title',
            'priority' => 'High',
            'status' => 'Completed',
        ];

        $response = $this->put(route('todos.update', $todo), $data);

        $response->assertRedirect(route('todos.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('todos', [
            'id' => $todo->id,
            'title' => 'Updated Title',
            'priority' => 'High',
            'status' => 'Completed',
        ]);
    }

    /**
     * Test destroy action.
     */
    public function test_can_delete_todo(): void
    {
        $todo = Todo::factory()->create();

        $response = $this->delete(route('todos.destroy', $todo));

        $response->assertRedirect(route('todos.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('todos', [
            'id' => $todo->id,
        ]);
    }
}
