<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_theme_switches_to_a_valid_option(): void
    {
        $user = User::factory()->create(['theme' => 'golden']);

        $this->actingAs($user)
            ->patch('/settings/theme', ['theme' => 'lavender'])
            ->assertRedirect();

        $this->assertSame('lavender', $user->refresh()->theme->value);
    }

    public function test_theme_rejects_an_unknown_value(): void
    {
        $user = User::factory()->create(['theme' => 'golden']);

        $this->actingAs($user)
            ->patch('/settings/theme', ['theme' => 'neon'])
            ->assertSessionHasErrors('theme');

        $this->assertSame('golden', $user->refresh()->theme->value);
    }
}
