<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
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

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_new_user_sees_empty_state(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('Unga first task create pannunga');
    }

    public function test_stats_are_calculated_correctly(): void
    {
        $a = User::factory()->create();

        $this->task($a, ['status' => 'todo', 'due_date' => today()->subDays(3)]);    // overdue
        $this->task($a, ['status' => 'todo', 'due_date' => today()]);                 // due today
        $this->task($a, ['status' => 'in_progress']);
        $this->task($a, ['status' => 'done', 'due_date' => today()->subDays(3)]);     // done: overdue illa
        $this->task($a, ['status' => 'done']);
        $this->task($a, ['status' => 'done']);

        $stats = $this->actingAs($a)->get('/dashboard')->viewData('stats');

        $this->assertSame(6, $stats['all']);
        $this->assertSame(2, $stats['todo']);
        $this->assertSame(1, $stats['in_progress']);
        $this->assertSame(3, $stats['done']);
        $this->assertSame(3, $stats['open']);
        $this->assertSame(1, $stats['overdue']);
        $this->assertSame(1, $stats['due_today']);
        $this->assertSame(50, $stats['completion']);
    }

    public function test_stats_ignore_other_users_tasks(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();

        $this->task($a);
        $this->task($b);
        $this->task($b, ['status' => 'done']);

        $stats = $this->actingAs($a)->get('/dashboard')->viewData('stats');

        $this->assertSame(1, $stats['all']);
        $this->assertSame(0, $stats['done']);
    }

    public function test_week_chart_counts_only_last_seven_days(): void
    {
        $a = User::factory()->create();

        $this->task($a, ['status' => 'done']);                                           // today
        $this->task($a, ['status' => 'done']);                                           // today
        $this->task($a, ['status' => 'done', 'completed_at' => now()->subDays(3)]);      // 3 days ago
        $this->task($a, ['status' => 'done', 'completed_at' => now()->subDays(10)]);     // too old

        $week = $this->actingAs($a)->get('/dashboard')->viewData('chart')['week'];

        $this->assertCount(7, $week['labels']);
        $this->assertCount(7, $week['values']);
        $this->assertSame(2, $week['values'][6]);              // today
        $this->assertSame(1, $week['values'][3]);              // 3 days ago
        $this->assertSame(3, array_sum($week['values']));      // 10 days ago count aagala
    }

    public function test_category_chart_skips_empty_categories_and_adds_uncategorised(): void
    {
        $a = User::factory()->create();
        $used = Category::create(['user_id' => $a->id, 'name' => 'Used', 'color' => '#3B6FD4']);
        Category::create(['user_id' => $a->id, 'name' => 'Empty', 'color' => '#1F9D74']);

        $this->task($a, ['category_id' => $used->id]);
        $this->task($a);

        $cats = $this->actingAs($a)->get('/dashboard')->viewData('chart')['categories'];

        $this->assertSame(['Used', 'No category'], $cats['labels']);
        $this->assertSame([1, 1], $cats['values']);
    }

    public function test_upcoming_lists_open_tasks_by_due_date(): void
    {
        $a = User::factory()->create();

        $this->task($a, ['title' => 'Later', 'due_date' => today()->addDays(5)]);
        $this->task($a, ['title' => 'Soon', 'due_date' => today()->addDay()]);
        $this->task($a, ['title' => 'Overdue-one', 'due_date' => today()->subDays(2)]);
        $this->task($a, ['title' => 'Done-with-date', 'status' => 'done', 'due_date' => today()->addDays(2)]);
        $this->task($a, ['title' => 'No-date']);

        $upcoming = $this->actingAs($a)->get('/dashboard')->viewData('upcoming');

        $this->assertSame(['Overdue-one', 'Soon', 'Later'], $upcoming->pluck('title')->all());
    }

    public function test_recently_completed_is_newest_first(): void
    {
        $a = User::factory()->create();

        $this->task($a, ['title' => 'Old', 'status' => 'done', 'completed_at' => now()->subDays(2)]);
        $this->task($a, ['title' => 'New', 'status' => 'done', 'completed_at' => now()->subHour()]);

        $recent = $this->actingAs($a)->get('/dashboard')->viewData('recentDone');

        $this->assertSame(['New', 'Old'], $recent->pluck('title')->all());
    }

    public function test_chart_payload_is_html_escaped(): void
    {
        $a = User::factory()->create();
        $cat = Category::create([
            'user_id' => $a->id,
            'name'    => '</script><b>x</b>',
            'color'   => '#3B6FD4',
        ]);
        $this->task($a, ['category_id' => $cat->id]);

        $this->actingAs($a)->get('/dashboard')
            ->assertOk()
            ->assertSee('data-chart', false)
            ->assertDontSee('<b>x</b>', false);
    }
}