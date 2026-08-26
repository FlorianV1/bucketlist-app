<?php

namespace Tests\Feature\Policies;

use App\Models\BucketItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BucketItemPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_view_update_and_delete_their_item(): void
    {
        $item = BucketItem::factory()->create();

        $this->assertTrue($item->user->can('view', $item));
        $this->assertTrue($item->user->can('update', $item));
        $this->assertTrue($item->user->can('delete', $item));
    }

    public function test_stranger_can_only_view_a_public_item(): void
    {
        $item = BucketItem::factory()->publiclyVisible()->create();
        $stranger = User::factory()->create();

        $this->assertTrue($stranger->can('view', $item));
        $this->assertFalse($stranger->can('update', $item));
        $this->assertFalse($stranger->can('delete', $item));
    }

    public function test_stranger_cannot_view_a_private_item(): void
    {
        $item = BucketItem::factory()->create();
        $stranger = User::factory()->create();

        $this->assertFalse($stranger->can('view', $item));
    }
}
