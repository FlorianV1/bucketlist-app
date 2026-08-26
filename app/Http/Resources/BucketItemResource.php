<?php

namespace App\Http\Resources;

use App\Models\BucketItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin BucketItem
 */
class BucketItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $isOwner = $request->user()?->id === $this->user_id;

        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category->value,
            'status' => $this->status->value,
            'visibility' => $this->when($isOwner, fn () => $this->visibility->value),
            'cover_url' => $this->cover_image ? asset('storage/'.$this->cover_image) : null,
            'location' => $this->location,
            'target_date' => $this->target_date?->toDateString(),
            'days_until' => $this->target_date
                ? (int) round(now()->startOfDay()->diffInDays($this->target_date->startOfDay()))
                : null,
            'budget_target' => $this->budget_target !== null ? (float) $this->budget_target : null,
            'budget_saved' => $this->budget_saved !== null ? (float) $this->budget_saved : null,
            'note_to_self' => $this->when($isOwner, $this->note_to_self),
            'completed_at' => $this->completed_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'milestones' => $this->whenLoaded('milestones', fn () => $this->milestones->map(fn ($milestone) => [
                'id' => $milestone->id,
                'uuid' => $milestone->uuid,
                'title' => $milestone->title,
                'is_done' => $milestone->is_done,
                'sort' => $milestone->sort,
            ])),
            'milestones_total' => $this->whenCounted('milestones'),
            'milestones_done' => $this->whenCounted('doneMilestones'),
            'memory' => $this->whenLoaded('memory', fn () => $this->memory ? [
                'id' => $this->memory->id,
                'uuid' => $this->memory->uuid,
                'story' => $this->memory->story,
                'completed_on' => $this->memory->completed_on->toDateString(),
                'photo_urls' => array_map(
                    fn (string $path): string => asset('storage/'.$path),
                    $this->memory->photos ?? [],
                ),
            ] : null),
            'user' => $this->whenLoaded('user', fn () => [
                'name' => $this->user->name,
                'username' => $this->user->username,
                'avatar_url' => $this->user->avatar_path ? asset('storage/'.$this->user->avatar_path) : null,
            ]),
        ];
    }
}
