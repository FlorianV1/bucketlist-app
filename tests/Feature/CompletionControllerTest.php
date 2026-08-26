<?php

namespace Tests\Feature;

use App\Models\BucketItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompletionControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_completing_creates_a_memory_and_flashes_the_celebration(): void
    {
        Storage::fake('public');

        $item = BucketItem::factory()->planned()->create([
            'note_to_self' => 'You finally did it.',
        ]);

        $response = $this->actingAs($item->user)->post("/items/{$item->id}/complete", [
            'completed_on' => now()->toDateString(),
            'story' => 'It was better than the dream.',
            'photos' => [UploadedFile::fake()->image('sunrise.jpg')],
        ]);

        $response->assertRedirect("/items/{$item->id}");
        $response->assertSessionHas('celebrate', fn (array $celebrate) => $celebrate['note_to_self'] === 'You finally did it.');

        $item->refresh()->load('memory');
        $this->assertTrue($item->isCompleted());
        $this->assertNotNull($item->completed_at);
        $this->assertSame('It was better than the dream.', $item->memory->story);
        $this->assertCount(1, $item->memory->photos);
        Storage::disk('public')->assertExists($item->memory->photos[0]);
    }

    public function test_completion_rejects_a_future_date(): void
    {
        $item = BucketItem::factory()->create();

        $this->actingAs($item->user)->post("/items/{$item->id}/complete", [
            'completed_on' => now()->addDay()->toDateString(),
        ])->assertSessionHasErrors('completed_on');
    }

    public function test_completing_another_users_item_is_forbidden(): void
    {
        $item = BucketItem::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->post("/items/{$item->id}/complete", [
            'completed_on' => now()->toDateString(),
        ])->assertForbidden();
    }

    public function test_reverting_removes_the_memory_and_restores_planned(): void
    {
        Storage::fake('public');

        $item = BucketItem::factory()->completed()->create();
        $item->memory()->create([
            'story' => 'Old story',
            'completed_on' => now()->toDateString(),
            'photos' => [],
        ]);

        $this->actingAs($item->user)
            ->delete("/items/{$item->id}/complete")
            ->assertRedirect("/items/{$item->id}");

        $item->refresh();
        $this->assertSame('planned', $item->status->value);
        $this->assertNull($item->completed_at);
        $this->assertDatabaseCount('memories', 0);
    }
}
