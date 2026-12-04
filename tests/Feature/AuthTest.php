<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function registerPayload(array $overrides = []): array
    {
        return array_merge([
            'name'                  => 'Gayathri',
            'email'                 => 'gayathri@example.com',
            'password'              => 'Password123',
            'password_confirmation' => 'Password123',
        ], $overrides);
    }

    public function test_landing_page_is_public(): void
    {
        $this->get('/')->assertOk()->assertSee('TaskFlow');
    }

    public function test_register_creates_user_with_hashed_password_and_default_categories(): void
    {
        $this->post('/register', $this->registerPayload())->assertRedirect('/dashboard');

        $user = User::where('email', 'gayathri@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNotSame('Password123', $user->password);
        $this->assertTrue(Hash::check('Password123', $user->password));
        $this->assertSame(3, $user->categories()->count());
        $this->assertAuthenticatedAs($user);
    }

    public function test_register_validation(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->post('/register', $this->registerPayload(['email' => 'taken@example.com']))
            ->assertSessionHasErrors('email');

        $this->post('/register', $this->registerPayload(['password' => 'short', 'password_confirmation' => 'short']))
            ->assertSessionHasErrors('password');

        $this->post('/register', $this->registerPayload(['password_confirmation' => 'Different123']))
            ->assertSessionHasErrors('password');

        $this->post('/register', $this->registerPayload(['name' => '']))
            ->assertSessionHasErrors('name');
    }

    public function test_login_with_correct_and_wrong_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_is_rate_limited(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 6; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertStatus(429);
    }

    public function test_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_guest_and_authenticated_redirects(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/tasks')->assertRedirect('/login');
        $this->get('/board')->assertRedirect('/login');
        $this->get('/categories')->assertRedirect('/login');
        $this->get('/profile')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/login')->assertRedirect('/dashboard');
        $this->actingAs($user)->get('/register')->assertRedirect('/dashboard');
    }
}