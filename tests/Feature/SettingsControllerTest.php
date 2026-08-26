<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_updates_name_username_bio_and_visibility(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch('/settings', [
            'name' => 'New Name',
            'username' => 'new-name',
            'bio' => 'Chasing sunsets.',
            'is_public' => false,
        ])->assertRedirect();

        $user->refresh();
        $this->assertSame('New Name', $user->name);
        $this->assertSame('new-name', $user->username);
        $this->assertSame('Chasing sunsets.', $user->bio);
        $this->assertFalse($user->is_public);
    }

    public function test_username_must_be_unique_across_users(): void
    {
        User::factory()->create(['username' => 'taken']);
        $user = User::factory()->create();

        $this->actingAs($user)->patch('/settings', [
            'name' => $user->name,
            'username' => 'taken',
            'is_public' => true,
        ])->assertSessionHasErrors('username');
    }

    public function test_user_can_keep_their_own_username(): void
    {
        $user = User::factory()->create(['username' => 'keeper']);

        $this->actingAs($user)->patch('/settings', [
            'name' => $user->name,
            'username' => 'keeper',
            'is_public' => true,
        ])->assertSessionDoesntHaveErrors('username');
    }
}
