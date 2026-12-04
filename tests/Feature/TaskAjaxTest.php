<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskAjaxTest extends TestCase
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

    public function test_toggle_returns_json_with_task_and_stats(): void
    {
        $a = User::factory()->create();
        $task = $this->task($a);
        $this->task($a, ['status' => 'in_progress']);

        $this->actingAs($a)->patchJson("/tasks/{$task->id}/toggle")
            ->assertOk()
            ->assertJsonPath('task.status', 'done')
            ->assertJsonPath('task.is_done', true)
            ->assertJsonPath('task.status_label', 'Done')
            ->assertJsonPath('stats.done', 1)
            ->assertJsonPath('stats.open', 1)
            ->assertJsonPath('stats.all', 2);
    }

    public function test_toggle_back_clears_completed_at(): void
    {
        $a = User::factory()->create();
        $task = $this->task($a);

        $this->actingAs($a)->patchJson("/tasks/{$task->id}/toggle");
        $this->assertNotNull($task->fresh()->completed_at);

        $this->actingAs($a)->patchJson("/tasks/{$task->id}/toggle")
            ->assertJsonPath('task.status', 'todo');
        $this->assertNull($task->fresh()->completed_at);
    }

    public function test_overdue_flag_in_json(): void
    {
        $a = User::factory()->create();
        $task = $this->task($a, ['status' => 'done', 'due_date' => today()->subDays(2)]);

        // done -> todo: ippo overdue aagidum
        $this->actingAs($a)->patchJson("/tasks/{$task->id}/toggle")
            ->assertJsonPath('task.is_overdue', true);
    }

    public function test_toggle_without_json_still_redirects(): void
    {
        $a = User::factory()->create();
        $task = $this->task($a);

        $this->actingAs($a)->patch("/tasks/{$task->id}/toggle")->assertRedirect();
        $this->assertSame('done', $task->fresh()->status);
    }

    public function test_json_toggle_is_forbidden_for_other_users(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $task = $this->task($a);

        $this->actingAs($b)->patchJson("/tasks/{$task->id}/toggle")->assertForbidden();
        $this->assertSame('todo', $task->fresh()->status);
    }

    public function test_json_toggle_requires_login(): void
    {
        $a = User::factory()->create();
        $task = $this->task($a);

        $this->patchJson("/tasks/{$task->id}/toggle")->assertUnauthorized();
    }
}