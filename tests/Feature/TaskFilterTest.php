<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskFilterTest extends TestCase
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

    private function index(User $user, array $query = [])
    {
        return $this->actingAs($user)->get('/tasks?' . http_build_query($query));
    }

    public function test_search_matches_title_and_description(): void
    {
        $a = User::factory()->create();
        $this->task($a, ['title' => 'Buy groceries']);
        $this->task($a, ['title' => 'Plan trip', 'description' => 'groceries list']);
        $this->task($a, ['title' => 'Write report']);

        $this->index($a, ['search' => 'groceries'])
            ->assertOk()
            ->assertSee('Buy groceries')
            ->assertSee('Plan trip')
            ->assertDontSee('Write report');
    }

    public function test_search_treats_percent_as_literal_character(): void
    {
        $a = User::factory()->create();
        $this->task($a, ['title' => 'Alpha']);
        $this->task($a, ['title' => 'Beta']);

        $this->index($a, ['search' => '%'])
            ->assertOk()
            ->assertDontSee('Alpha')
            ->assertDontSee('Beta');
    }

    public function test_search_never_leaks_other_users_tasks(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $this->task($a, ['title' => 'Shared keyword mine']);
        $this->task($b, ['title' => 'Shared keyword theirs']);

        $this->index($a, ['search' => 'Shared keyword'])
            ->assertSee('Shared keyword mine')
            ->assertDontSee('Shared keyword theirs');
    }

    public function test_status_filter(): void
    {
        $a = User::factory()->create();
        $this->task($a, ['title' => 'T-todo']);
        $this->task($a, ['title' => 'T-done', 'status' => 'done']);

        $this->index($a, ['status' => 'done'])
            ->assertSee('T-done')
            ->assertDontSee('T-todo');
    }

    public function test_priority_filter(): void
    {
        $a = User::factory()->create();
        $this->task($a, ['title' => 'T-high', 'priority' => 'high']);
        $this->task($a, ['title' => 'T-low', 'priority' => 'low']);

        $this->index($a, ['priority' => 'high'])
            ->assertSee('T-high')
            ->assertDontSee('T-low');
    }

    public function test_category_filter_and_no_category(): void
    {
        $a = User::factory()->create();
        $cat = Category::create(['user_id' => $a->id, 'name' => 'Work', 'color' => '#3B6FD4']);
        $this->task($a, ['title' => 'In-cat', 'category_id' => $cat->id]);
        $this->task($a, ['title' => 'No-cat']);

        $this->index($a, ['category' => $cat->id])
            ->assertSee('In-cat')
            ->assertDontSee('No-cat');

        $this->index($a, ['category' => 'none'])
            ->assertSee('No-cat')
            ->assertDontSee('In-cat');
    }

    public function test_due_filters(): void
    {
        $a = User::factory()->create();
        $this->task($a, ['title' => 'Late-open', 'due_date' => today()->subDays(2)]);
        $this->task($a, ['title' => 'Late-done', 'due_date' => today()->subDays(2), 'status' => 'done']);
        $this->task($a, ['title' => 'Due-today', 'due_date' => today()]);
        $this->task($a, ['title' => 'Due-soon', 'due_date' => today()->addDays(3)]);
        $this->task($a, ['title' => 'Due-far', 'due_date' => today()->addDays(30)]);
        $this->task($a, ['title' => 'No-date']);

        $this->index($a, ['due' => 'overdue'])
            ->assertSee('Late-open')
            ->assertDontSee('Late-done')
            ->assertDontSee('Due-today');

        $this->index($a, ['due' => 'today'])
            ->assertSee('Due-today')
            ->assertDontSee('Due-soon');

        $this->index($a, ['due' => 'week'])
            ->assertSee('Due-today')
            ->assertSee('Due-soon')
            ->assertDontSee('Due-far')
            ->assertDontSee('Late-open');

        $this->index($a, ['due' => 'none'])
            ->assertSee('No-date')
            ->assertDontSee('Due-today');
    }

    public function test_sort_by_priority_orders_high_first(): void
    {
        $a = User::factory()->create();
        $this->task($a, ['title' => 'P-low', 'priority' => 'low']);
        $this->task($a, ['title' => 'P-high', 'priority' => 'high']);
        $this->task($a, ['title' => 'P-medium', 'priority' => 'medium']);

        $this->index($a, ['sort' => 'priority'])
            ->assertSeeInOrder(['P-high', 'P-medium', 'P-low']);
    }

    public function test_pagination_splits_into_pages_of_ten(): void
    {
        $a = User::factory()->create();
        for ($i = 1; $i <= 12; $i++) {
            $this->task($a, ['title' => 'Bulk ' . $i]);
        }

        $page1 = $this->index($a)->viewData('tasks');
        $this->assertSame(12, $page1->total());
        $this->assertCount(10, $page1->items());

        $page2 = $this->index($a, ['page' => 2])->viewData('tasks');
        $this->assertCount(2, $page2->items());
    }

    public function test_pagination_links_keep_filters(): void
    {
        $a = User::factory()->create();
        for ($i = 1; $i <= 12; $i++) {
            $this->task($a, ['priority' => 'high']);
        }

        $this->index($a, ['priority' => 'high'])
            ->assertSee('priority=high&amp;page=2', false);
    }

    public function test_page_beyond_last_redirects_to_last_page(): void
    {
        $a = User::factory()->create();
        for ($i = 1; $i <= 11; $i++) {
            $this->task($a);
        }

        $this->index($a, ['page' => 9])
            ->assertRedirect(route('tasks.index', ['page' => 2]));
    }

    public function test_array_and_invalid_query_values_do_not_crash(): void
    {
        $a = User::factory()->create();
        $this->task($a, ['title' => 'Still visible']);

        $this->actingAs($a)
            ->get('/tasks?status[]=x&search[]=y&sort[]=z&category[]=1')
            ->assertOk();

        $this->index($a, [
            'status'   => 'bogus',
            'priority' => 'bogus',
            'due'      => 'bogus',
            'sort'     => 'bogus',
            'category' => 'abc',
        ])->assertOk()->assertSee('Still visible');
    }
}