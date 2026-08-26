<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_returns_a_token_and_201(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Device User',
            'username' => 'device-user',
            'email' => 'device@example.com',
            'password' => 'secret-password',
            'device_name' => 'iPhone 17',
        ]);

        $response->assertCreated()
            ->assertJsonStructure(['token', 'user' => ['id', 'username', 'theme']]);

        $this->assertDatabaseHas('users', ['email' => 'device@example.com']);
    }

    public function test_login_returns_a_token_for_valid_credentials(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'Pixel 11',
        ])->assertOk()->assertJsonStructure(['token']);
    }

    public function test_login_returns_422_for_wrong_credentials(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'wrong',
            'device_name' => 'Pixel 11',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');
    }
}
