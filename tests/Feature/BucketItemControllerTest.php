<?php

namespace Tests\Feature;

use App\Models\BucketItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BucketItemControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/items')->assertRedirect('/login');
    }

    public function test_index_lists_only_the_users_own_items(): void
    {
        $user = User::factory()->create();
        BucketItem::factory()->for($user)->create(['title' => 'Mine']);
        BucketItem::factory()->create(['title' => 'Someone else’s']);

        $this->actingAs($user)
            ->get('/items')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Items/Index')
                ->has('items.data', 1)
                ->where('items.data.0.title', 'Mine'));
    }

    public function test_store_creates_an_item_and_redirects_to_it(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/items', [
            'title' => 'See the Northern Lights',
            'category' => 'travel',
            'status' => 'planned',
            'visibility' => 'public',
            'target_date' => now()->addMonths(3)->toDateString(),
            'budget_target' => 2000,
        ]);

        $item = BucketItem::query()->where('title', 'See the Northern Lights')->first();

        $this->assertNotNull($item);
        $this->assertSame($user->id, $item->user_id);
        $this->assertNotNull($item->uuid);
        $response->assertRedirect("/items/{$item->id}");
    }

    public function test_store_rejects_a_missing_title(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/items', ['category' => 'travel', 'visibility' => 'private'])
            ->assertSessionHasErrors('title');
    }

    public function test_update_edits_the_users_own_item(): void
    {
        $item = BucketItem::factory()->create();

        $this->actingAs($item->user)->put("/items/{$item->id}", [
            'title' => 'Renamed dream',
            'category' => 'health',
            'visibility' => 'public',
        ])->assertRedirect("/items/{$item->id}");

        $item->refresh();
        $this->assertSame('Renamed dream', $item->title);
        $this->assertSame('health', $item->category->value);
    }

    public function test_update_is_forbidden_for_another_users_item(): void
    {
        $item = BucketItem::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->put("/items/{$item->id}", [
            'title' => 'Hijacked',
            'category' => 'travel',
            'visibility' => 'private',
        ])->assertForbidden();
    }

    public function test_destroy_deletes_the_item(): void
    {
        $item = BucketItem::factory()->create();

        $this->actingAs($item->user)
            ->delete("/items/{$item->id}")
            ->assertRedirect('/items');

        $this->assertDatabaseMissing('bucket_items', ['id' => $item->id]);
    }

    public function test_show_is_forbidden_for_another_users_private_item(): void
    {
        $item = BucketItem::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->get("/items/{$item->id}")->assertForbidden();
    }

    public function test_show_renders_another_users_public_item(): void
    {
        $item = BucketItem::factory()->publiclyVisible()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)
            ->get("/items/{$item->id}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Items/Show')
                ->where('isOwner', false));
    }
}
