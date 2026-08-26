<?php

namespace Tests\Feature;

use App\Models\BucketItem;
use App\Models\DiscoverItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DiscoverControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_discover_page_lists_curated_items_and_marks_owned_titles(): void
    {
        $user = User::factory()->create();
        DiscoverItem::factory()->create(['title' => 'Run a marathon']);
        BucketItem::factory()->for($user)->create(['title' => 'Run a Marathon']);

        $this->actingAs($user)
            ->get('/discover')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Discover/Index')
                ->has('discoverItems', 1)
                ->where('discoverItems.0.is_added', true));
    }

    public function test_adding_a_discover_item_copies_it_as_a_private_dream(): void
    {
        $user = User::factory()->create();
        $discoverItem = DiscoverItem::factory()->create(['title' => 'See a solar eclipse', 'category' => 'adventure']);

        $this->actingAs($user)
            ->post("/discover/{$discoverItem->id}")
            ->assertRedirect();

        $this->assertDatabaseHas('bucket_items', [
            'user_id' => $user->id,
            'title' => 'See a solar eclipse',
            'category' => 'adventure',
            'status' => 'dreaming',
            'visibility' => 'private',
        ]);
    }
}
