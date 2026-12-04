<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategorySecurityTest extends TestCase
{
    use RefreshDatabase;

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
        $this->get('/categories')->assertRedirect('/login');
    }

    public function test_user_sees_only_own_categories(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $this->makeCategory($a, 'A-only');
        $this->makeCategory($b, 'B-only');

        $this->actingAs($a)->get('/categories')
            ->assertOk()
            ->assertSee('A-only')
            ->assertDontSee('B-only');
    }

    public function test_user_cannot_update_another_users_category(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $cat = $this->makeCategory($a, 'A-only');

        $this->actingAs($b)
            ->put("/categories/{$cat->id}", ['name' => 'HACKED', 'color' => '#D64550'])
            ->assertForbidden();

        $this->assertDatabaseHas('categories', ['id' => $cat->id, 'name' => 'A-only']);
    }

    public function test_user_cannot_delete_another_users_category(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $cat = $this->makeCategory($a);

        $this->actingAs($b)->delete("/categories/{$cat->id}")->assertForbidden();

        $this->assertDatabaseHas('categories', ['id' => $cat->id]);
    }

    public function test_owner_can_update_and_delete_own_category(): void
    {
        $a = User::factory()->create();
        $cat = $this->makeCategory($a);

        $this->actingAs($a)
            ->put("/categories/{$cat->id}", ['name' => 'Renamed', 'color' => '#1F9D74'])
            ->assertRedirect('/categories');
        $this->assertDatabaseHas('categories', ['id' => $cat->id, 'name' => 'Renamed']);

        $this->actingAs($a)->delete("/categories/{$cat->id}")->assertRedirect('/categories');
        $this->assertDatabaseMissing('categories', ['id' => $cat->id]);
    }

    public function test_validation_rejects_bad_input(): void
    {
        $a = User::factory()->create();

        $this->actingAs($a)
            ->post('/categories', ['name' => '', 'color' => 'red'])
            ->assertSessionHasErrors(['name', 'color']);

        $this->assertDatabaseCount('categories', 0);
    }

    public function test_name_must_be_unique_per_user_only(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $this->makeCategory($a, 'Work');

        // Same user, same name: reject
        $this->actingAs($a)
            ->post('/categories', ['name' => 'Work', 'color' => '#3B6FD4'])
            ->assertSessionHasErrors('name');

        // Different user, same name: allow
        $this->actingAs($b)
            ->post('/categories', ['name' => 'Work', 'color' => '#3B6FD4'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('categories', 2);
    }

    public function test_user_id_cannot_be_injected(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();

        $this->actingAs($b)->post('/categories', [
            'name'    => 'Injected',
            'color'   => '#3B6FD4',
            'user_id' => $a->id,
        ]);

        $this->assertDatabaseHas('categories', ['name' => 'Injected', 'user_id' => $b->id]);
        $this->assertDatabaseMissing('categories', ['name' => 'Injected', 'user_id' => $a->id]);
    }
}