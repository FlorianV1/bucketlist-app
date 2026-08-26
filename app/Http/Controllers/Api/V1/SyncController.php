<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SyncRequest;
use App\Http\Resources\BucketItemResource;
use App\Models\BucketItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class SyncController extends Controller
{
    /**
     * Batch sync: the app pushes local changes (upserted by client UUID),
     * then receives the authoritative server state back.
     *
     * Conflict rule: a pushed record only overwrites the server copy when its
     * updated_at is newer (last-write-wins per record).
     */
    public function store(SyncRequest $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $applied = 0;
        $skipped = 0;

        DB::transaction(function () use ($user, $validated, &$applied, &$skipped): void {
            foreach ($validated['items'] ?? [] as $payload) {
                $existing = BucketItem::query()->where('uuid', $payload['uuid'])->first();

                // A UUID owned by another user can never be claimed or modified.
                if ($existing && $existing->user_id !== $user->id) {
                    $skipped++;

                    continue;
                }

                if ($existing && ! empty($payload['updated_at']) && $existing->updated_at->gte($payload['updated_at'])) {
                    $skipped++;

                    continue;
                }

                $attributes = Arr::only($payload, [
                    'uuid', 'title', 'description', 'category', 'status', 'visibility',
                    'location', 'target_date', 'budget_target', 'budget_saved',
                    'note_to_self', 'completed_at', 'sort',
                ]);

                $item = $user->bucketItems()->updateOrCreate(['uuid' => $payload['uuid']], $attributes);

                $this->syncMilestones($item, $payload['milestones'] ?? null);
                $this->syncMemory($item, $payload['memory'] ?? null);

                $applied++;
            }

            if (! empty($validated['deleted_uuids'])) {
                $user->bucketItems()->whereIn('uuid', $validated['deleted_uuids'])->get()
                    ->each(fn (BucketItem $item) => $item->delete());
            }
        });

        $items = $user->bucketItems()
            ->with(['milestones', 'memory'])
            ->get();

        return response()->json([
            'applied' => $applied,
            'skipped' => $skipped,
            'items' => BucketItemResource::collection($items),
            'server_time' => now()->toIso8601String(),
        ]);
    }

    /**
     * @param  list<array<string, mixed>>|null  $milestones
     */
    protected function syncMilestones(BucketItem $item, ?array $milestones): void
    {
        if ($milestones === null) {
            return;
        }

        $keptUuids = [];

        foreach ($milestones as $index => $payload) {
            $keptUuids[] = $payload['uuid'];

            $item->milestones()->updateOrCreate(['uuid' => $payload['uuid']], [
                'title' => $payload['title'],
                'is_done' => $payload['is_done'] ?? false,
                'sort' => $payload['sort'] ?? $index,
            ]);
        }

        $item->milestones()->whereNotIn('uuid', $keptUuids)->delete();
    }

    /**
     * @param  array<string, mixed>|null  $memory
     */
    protected function syncMemory(BucketItem $item, ?array $memory): void
    {
        if ($memory === null) {
            return;
        }

        $existing = $item->memory()->firstOrNew();
        $existing->fill([
            'story' => $memory['story'] ?? null,
            'completed_on' => $memory['completed_on'],
            'photos' => $existing->photos ?? [],
        ]);

        if (! empty($memory['uuid']) && ! $existing->exists) {
            $existing->uuid = $memory['uuid'];
        }

        $existing->save();
    }
}
