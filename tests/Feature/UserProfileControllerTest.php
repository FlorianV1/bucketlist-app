<?php

namespace Tests\Feature;

use App\Models\BucketItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class UserProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_shows_only_public_items(): void
    {
        $viewer = User::factory()->create();
        $profileUser = User::factory()->create();
        BucketItem::factory()->for($profileUser)->publiclyVisible()->create(['title' => 'Shared dream']);
        BucketItem::factory()->for($profileUser)->create(['title' => 'Secret dream']);

        $this->actingAs($viewer)
            ->get("/u/{$profileUser->username}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Friends/Profile')
                ->has('items.data', 1)
                ->where('items.data.0.title', 'Shared dream'));
    }

    public function test_private_users_profile_returns_404(): void
    {
        $viewer = User::factory()->create();
        $hidden = User::factory()->create(['is_public' => false]);

        $this->actingAs($viewer)->get("/u/{$hidden->username}")->assertNotFound();
    }

    public function test_private_user_can_still_view_their_own_profile(): void
    {
        $hidden = User::factory()->create(['is_public' => false]);

        $this->actingAs($hidden)->get("/u/{$hidden->username}")->assertOk();
    }
}
