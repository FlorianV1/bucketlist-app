<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FollowControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_follows_and_unfollows_another_user(): void
    {
        $user = User::factory()->create();
        $friend = User::factory()->create();

        $this->actingAs($user)->post("/users/{$friend->username}/follow")->assertRedirect();
        $this->assertTrue($user->refresh()->isFollowing($friend));

        $this->actingAs($user)->delete("/users/{$friend->username}/follow")->assertRedirect();
        $this->assertFalse($user->refresh()->isFollowing($friend));
    }

    public function test_following_twice_stores_a_single_row(): void
    {
        $user = User::factory()->create();
        $friend = User::factory()->create();

        $this->actingAs($user)->post("/users/{$friend->username}/follow");
        $this->actingAs($user)->post("/users/{$friend->username}/follow");

        $this->assertDatabaseCount('follows', 1);
    }

    public function test_user_cannot_follow_themselves(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post("/users/{$user->username}/follow")
            ->assertStatus(422);
    }
}
