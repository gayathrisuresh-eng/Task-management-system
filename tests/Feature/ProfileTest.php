<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_loads(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/profile')->assertOk()->assertSee($user->email);
    }

    public function test_update_name_and_email(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch('/profile', ['name' => 'New Name', 'email' => 'new@example.com'])
            ->assertRedirect('/profile');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'New Name', 'email' => 'new@example.com']);
    }

    public function test_email_must_be_unique_but_own_email_is_allowed(): void
    {
        $other = User::factory()->create(['email' => 'other@example.com']);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch('/profile', ['name' => 'X', 'email' => $other->email])
            ->assertSessionHasErrors('email');

        $this->actingAs($user)
            ->patch('/profile', ['name' => 'X', 'email' => $user->email])
            ->assertSessionHasNoErrors();
    }

    public function test_password_change_requires_correct_current_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put('/profile/password', [
            'current_password'      => 'wrong',
            'password'              => 'NewPassw0rd!',
            'password_confirmation' => 'NewPassw0rd!',
        ])->assertSessionHasErrors('current_password', null, 'password');

        $this->actingAs($user)->put('/profile/password', [
            'current_password'      => 'password',
            'password'              => 'NewPassw0rd!',
            'password_confirmation' => 'NewPassw0rd!',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('NewPassw0rd!', $user->fresh()->password));
    }

    public function test_delete_account_needs_password_and_removes_data(): void
    {
        $user = User::factory()->create();
        $task = Task::create(['user_id' => $user->id, 'title' => 'Mine', 'priority' => 'low', 'status' => 'todo']);

        $this->actingAs($user)->delete('/profile', ['password' => 'wrong'])
            ->assertSessionHasErrors('password', null, 'deletion');
        $this->assertDatabaseHas('users', ['id' => $user->id]);

        $this->actingAs($user)->delete('/profile', ['password' => 'password'])
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}