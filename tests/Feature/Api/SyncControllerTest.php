<?php

namespace Tests\Feature\Api;

use App\Models\BucketItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SyncControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_sync_returns_401_without_a_token(): void
    {
        $this->postJson('/api/v1/sync', ['items' => []])->assertUnauthorized();
    }

    public function test_sync_upserts_a_new_item_with_milestones_and_memory(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $uuid = (string) Str::uuid7();

        $response = $this->postJson('/api/v1/sync', [
            'items' => [[
                'uuid' => $uuid,
                'title' => 'Offline dream',
                'category' => 'adventure',
                'status' => 'completed',
                'visibility' => 'private',
                'completed_at' => now()->toIso8601String(),
                'milestones' => [
                    ['uuid' => (string) Str::uuid7(), 'title' => 'Step one', 'is_done' => true],
                ],
                'memory' => [
                    'story' => 'Synced from the mountain.',
                    'completed_on' => now()->toDateString(),
                ],
            ]],
        ]);

        $response->assertOk()->assertJsonPath('applied', 1);

        $item = $user->bucketItems()->where('uuid', $uuid)->first();
        $this->assertNotNull($item);
        $this->assertSame('Offline dream', $item->title);
        $this->assertCount(1, $item->milestones);
        $this->assertSame('Synced from the mountain.', $item->memory->story);
    }

    public function test_sync_skips_records_older_than_the_server_copy(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $item = BucketItem::factory()->for($user)->create(['title' => 'Fresh server title']);

        $response = $this->postJson('/api/v1/sync', [
            'items' => [[
                'uuid' => $item->uuid,
                'title' => 'Stale device title',
                'category' => $item->category->value,
                'status' => $item->status->value,
                'visibility' => $item->visibility->value,
                'updated_at' => now()->subDay()->toIso8601String(),
            ]],
        ]);

        $response->assertOk()->assertJsonPath('skipped', 1);
        $this->assertSame('Fresh server title', $item->refresh()->title);
    }

    public function test_sync_deletes_items_listed_in_deleted_uuids(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $item = BucketItem::factory()->for($user)->create();

        $this->postJson('/api/v1/sync', ['deleted_uuids' => [$item->uuid]])->assertOk();

        $this->assertDatabaseMissing('bucket_items', ['id' => $item->id]);
    }

    public function test_sync_cannot_touch_another_users_items(): void
    {
        $user = User::factory()->create();
        $victim = User::factory()->create();
        Sanctum::actingAs($user);

        $victimItem = BucketItem::factory()->for($victim)->create(['title' => 'Untouchable']);

        $this->postJson('/api/v1/sync', [
            'items' => [[
                'uuid' => $victimItem->uuid,
                'title' => 'Hijacked',
                'category' => 'travel',
                'status' => 'dreaming',
                'visibility' => 'private',
            ]],
            'deleted_uuids' => [$victimItem->uuid],
        ])->assertOk()->assertJsonPath('skipped', 1);

        $this->assertSame('Untouchable', $victimItem->refresh()->title);
        $this->assertDatabaseMissing('bucket_items', ['title' => 'Hijacked']);
    }

    public function test_sync_rejects_an_invalid_payload(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/v1/sync', [
            'items' => [['uuid' => 'not-a-uuid', 'title' => '']],
        ])->assertUnprocessable();
    }
}
