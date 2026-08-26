<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_renders(): void
    {
        $this->get('/register')->assertOk();
    }

    public function test_new_user_registers_and_lands_on_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Dreamer',
            'username' => 'test-dreamer',
            'email' => 'dreamer@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'theme' => 'meadow',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'dreamer@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('test-dreamer', $user->username);
        $this->assertSame('meadow', $user->theme->value);
    }

    public function test_registration_rejects_invalid_username(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Test Dreamer',
            'username' => 'Invalid Username!',
            'email' => 'dreamer@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_registration_rejects_duplicate_username(): void
    {
        User::factory()->create(['username' => 'taken']);

        $response = $this->post('/register', [
            'name' => 'Test Dreamer',
            'username' => 'taken',
            'email' => 'dreamer@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);

        $response->assertSessionHasErrors('username');
    }
}
