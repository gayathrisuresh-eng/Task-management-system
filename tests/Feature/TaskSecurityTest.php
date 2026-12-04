<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function makeTask(User $owner, array $attrs = []): Task
    {
        return Task::create(array_merge([
            'user_id'  => $owner->id,
            'title'    => 'Sample task',
            'priority' => 'medium',
            'status'   => 'todo',
        ], $attrs));
    }

    private function makeCategory(User $owner, string $name = 'Work'): Category
    {
        return Category::create([
            'user_id' => $owner->id,
            'name'    => $name,
            'color'   => '#3B6FD4',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/tasks')->assertRedirect('/login');
    }

    public function test_user_sees_only_own_tasks(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $this->makeTask($a, ['title' => 'A-only task']);
        $this->makeTask($b, ['title' => 'B-only task']);

        $this->actingAs($a)->get('/tasks')
            ->assertOk()
            ->assertSee('A-only task')
            ->assertDontSee('B-only task');
    }

    public function test_user_cannot_update_another_users_task(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $task = $this->makeTask($a, ['title' => 'A-secret']);

        $this->actingAs($b)
            ->put("/tasks/{$task->id}", ['title' => 'HACKED', 'priority' => 'low', 'status' => 'done'])
            ->assertForbidden();

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'A-secret']);
    }

    public function test_user_cannot_delete_another_users_task(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $task = $this->makeTask($a);

        $this->actingAs($b)->delete("/tasks/{$task->id}")->assertForbidden();

        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
    }

    public function test_user_cannot_toggle_another_users_task(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $task = $this->makeTask($a);

        $this->actingAs($b)->patch("/tasks/{$task->id}/toggle")->assertForbidden();

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'status' => 'todo']);
    }

    public function test_owner_can_create_update_and_delete_task(): void
    {
        $a = User::factory()->create();

        $this->actingAs($a)
            ->post('/tasks', ['title' => 'New task', 'priority' => 'high', 'status' => 'todo'])
            ->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', ['title' => 'New task', 'user_id' => $a->id]);

        $task = Task::where('title', 'New task')->first();

        $this->actingAs($a)
            ->put("/tasks/{$task->id}", ['title' => 'Renamed', 'priority' => 'low', 'status' => 'in_progress'])
            ->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Renamed', 'status' => 'in_progress']);

        $this->actingAs($a)->delete("/tasks/{$task->id}")->assertRedirect('/tasks');
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_toggle_sets_and_clears_completed_at(): void
    {
        $a = User::factory()->create();
        $task = $this->makeTask($a);

        $this->actingAs($a)->patch("/tasks/{$task->id}/toggle");
        $task->refresh();
        $this->assertSame('done', $task->status);
        $this->assertNotNull($task->completed_at);

        $this->actingAs($a)->patch("/tasks/{$task->id}/toggle");
        $task->refresh();
        $this->assertSame('todo', $task->status);
        $this->assertNull($task->completed_at);
    }

    public function test_validation_rejects_bad_input(): void
    {
        $a = User::factory()->create();

        $this->actingAs($a)
            ->post('/tasks', [
                'title'    => '',
                'priority' => 'urgent',
                'status'   => 'finished',
                'due_date' => 'notadate',
            ])
            ->assertSessionHasErrors(['title', 'priority', 'status', 'due_date']);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_cannot_attach_another_users_category(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $aCategory = $this->makeCategory($a);

        $this->actingAs($b)
            ->post('/tasks', [
                'title'       => 'Sneaky',
                'priority'    => 'medium',
                'status'      => 'todo',
                'category_id' => $aCategory->id,
            ])
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseMissing('tasks', ['title' => 'Sneaky']);
    }

    public function test_user_id_cannot_be_injected(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();

        $this->actingAs($b)->post('/tasks', [
            'title'    => 'Injected',
            'priority' => 'low',
            'status'   => 'todo',
            'user_id'  => $a->id,
        ]);

        $this->assertDatabaseHas('tasks', ['title' => 'Injected', 'user_id' => $b->id]);
        $this->assertDatabaseMissing('tasks', ['title' => 'Injected', 'user_id' => $a->id]);
    }

    public function test_deleting_category_keeps_task_with_null_category(): void
    {
        $a = User::factory()->create();
        $category = $this->makeCategory($a);
        $task = $this->makeTask($a, ['category_id' => $category->id]);

        $this->actingAs($a)->delete("/categories/{$category->id}");

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'category_id' => null]);
    }

    public function test_overdue_logic(): void
    {
        $a = User::factory()->create();

        $late = $this->makeTask($a, ['due_date' => today()->subDay()])->fresh();
        $this->assertTrue($late->isOverdue());

        $done = $this->makeTask($a, ['due_date' => today()->subDay(), 'status' => 'done'])->fresh();
        $this->assertFalse($done->isOverdue());

        $future = $this->makeTask($a, ['due_date' => today()->addDay()])->fresh();
        $this->assertFalse($future->isOverdue());
    }

    public function test_deleting_user_deletes_their_tasks(): void
    {
        $a = User::factory()->create();
        $task = $this->makeTask($a);

        $a->delete();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}