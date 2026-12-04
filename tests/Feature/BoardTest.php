<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoardTest extends TestCase
{
    use RefreshDatabase;

    private function task(User $user, array $attrs = []): Task
    {
        return Task::create(array_merge([
            'user_id'  => $user->id,
            'title'    => 'Task',
            'priority' => 'medium',
            'status'   => 'todo',
        ], $attrs));
    }

    public function test_guest_is_redirected(): void
    {
        $this->get('/board')->assertRedirect('/login');
    }

    public function test_columns_group_only_own_tasks_by_status(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $this->task($a, ['title' => 'A-todo']);
        $this->task($a, ['title' => 'A-progress', 'status' => 'in_progress']);
        $this->task($a, ['title' => 'A-done', 'status' => 'done']);
        $this->task($b, ['title' => 'B-todo']);

        $columns = $this->actingAs($a)->get('/board')->assertOk()->viewData('columns');

        $this->assertSame(['A-todo'], $columns['todo']['tasks']->pluck('title')->all());
        $this->assertSame(['A-progress'], $columns['in_progress']['tasks']->pluck('title')->all());
        $this->assertSame(['A-done'], $columns['done']['tasks']->pluck('title')->all());
    }

    public function test_category_filter(): void
    {
        $a = User::factory()->create();
        $cat = Category::create(['user_id' => $a->id, 'name' => 'Work', 'color' => '#3B6FD4']);
        $this->task($a, ['title' => 'In-cat', 'category_id' => $cat->id]);
        $this->task($a, ['title' => 'No-cat']);

        $columns = $this->actingAs($a)->get('/board?category=' . $cat->id)->viewData('columns');

        $this->assertSame(['In-cat'], $columns['todo']['tasks']->pluck('title')->all());
    }

    public function test_column_is_limited_but_total_is_full(): void
    {
        $a = User::factory()->create();
        for ($i = 1; $i <= 32; $i++) {
            $this->task($a, ['title' => 'Bulk ' . $i]);
        }

        $todo = $this->actingAs($a)->get('/board')->viewData('columns')['todo'];

        $this->assertSame(32, $todo['total']);
        $this->assertCount(30, $todo['tasks']);
    }

    public function test_move_task_sets_and_clears_completed_at(): void
    {
        $a = User::factory()->create();
        $task = $this->task($a);

        $this->actingAs($a)->patchJson("/tasks/{$task->id}/status", ['status' => 'done'])
            ->assertOk()
            ->assertJsonPath('task.status', 'done')
            ->assertJsonPath('stats.done', 1);
        $this->assertNotNull($task->fresh()->completed_at);

        $this->actingAs($a)->patchJson("/tasks/{$task->id}/status", ['status' => 'in_progress'])
            ->assertOk()
            ->assertJsonPath('task.status_label', 'In Progress');
        $this->assertNull($task->fresh()->completed_at);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $a = User::factory()->create();
        $task = $this->task($a);

        $this->actingAs($a)->patchJson("/tasks/{$task->id}/status", ['status' => 'archived'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('status');
        $this->assertSame('todo', $task->fresh()->status);
    }

    public function test_cannot_move_another_users_task(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $task = $this->task($a);

        $this->actingAs($b)->patchJson("/tasks/{$task->id}/status", ['status' => 'done'])->assertForbidden();
        $this->assertSame('todo', $task->fresh()->status);
    }

    public function test_guest_cannot_move_tasks(): void
    {
        $a = User::factory()->create();
        $task = $this->task($a);

        $this->patchJson("/tasks/{$task->id}/status", ['status' => 'done'])->assertUnauthorized();
    }
}