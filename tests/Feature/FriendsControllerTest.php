<?php

namespace Tests\Feature;

use App\Models\BucketItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class FriendsControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_feed_shows_only_public_completions_of_followed_users(): void
    {
        $user = User::factory()->create();
        $friend = User::factory()->create();
        $stranger = User::factory()->create();
        $user->following()->attach($friend);

        BucketItem::factory()->for($friend)->completed()->publiclyVisible()->create(['title' => 'Visible completion']);
        BucketItem::factory()->for($friend)->completed()->create(['title' => 'Private completion']);
        BucketItem::factory()->for($stranger)->completed()->publiclyVisible()->create(['title' => 'Stranger completion']);

        $this->actingAs($user)
            ->get('/friends')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Friends/Index')
                ->has('feed.data', 1)
                ->where('feed.data.0.title', 'Visible completion'));
    }

    public function test_search_finds_public_users_by_name_or_username(): void
    {
        $user = User::factory()->create();
        User::factory()->create(['name' => 'Emma de Vries', 'username' => 'emma', 'is_public' => true]);
        User::factory()->create(['name' => 'Hidden Person', 'username' => 'hidden', 'is_public' => false]);

        $this->actingAs($user)
            ->get('/friends?q=emma')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('results', 1)
                ->where('results.0.username', 'emma'));

        $this->actingAs($user)
            ->get('/friends?q=hidden')
            ->assertInertia(fn (Assert $page) => $page->has('results', 0));
    }
}
