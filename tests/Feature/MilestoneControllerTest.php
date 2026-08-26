<?php

namespace Tests\Feature;

use App\Models\BucketItem;
use App\Models\Milestone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MilestoneControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_milestone_is_added_to_own_item(): void
    {
        $item = BucketItem::factory()->create();

        $this->actingAs($item->user)
            ->post("/items/{$item->id}/milestones", ['title' => 'Book the flights'])
            ->assertRedirect();

        $this->assertDatabaseHas('milestones', [
            'bucket_item_id' => $item->id,
            'title' => 'Book the flights',
        ]);
    }

    public function test_milestone_toggles_done(): void
    {
        $milestone = Milestone::factory()->create(['is_done' => false]);

        $this->actingAs($milestone->bucketItem->user)
            ->patch("/milestones/{$milestone->id}", ['is_done' => true])
            ->assertRedirect();

        $this->assertTrue($milestone->refresh()->is_done);
    }

    public function test_milestone_of_another_users_item_cannot_be_modified(): void
    {
        $milestone = Milestone::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)
            ->patch("/milestones/{$milestone->id}", ['is_done' => true])
            ->assertForbidden();
    }

    public function test_milestone_is_deleted(): void
    {
        $milestone = Milestone::factory()->create();

        $this->actingAs($milestone->bucketItem->user)
            ->delete("/milestones/{$milestone->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('milestones', ['id' => $milestone->id]);
    }
}
