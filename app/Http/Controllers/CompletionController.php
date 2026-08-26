<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Http\Requests\CompleteBucketItemRequest;
use App\Models\BucketItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class CompletionController extends Controller
{
    /**
     * Mark a dream as completed and attach its memory.
     */
    public function store(CompleteBucketItemRequest $request, BucketItem $item): RedirectResponse
    {
        $validated = $request->validated();

        $photoPaths = collect($request->file('photos', []))
            ->map(fn ($photo) => $photo->store('memories', 'public'))
            ->all();

        DB::transaction(function () use ($item, $validated, $photoPaths): void {
            $memory = $item->memory()->firstOrNew();
            $memory->fill([
                'story' => $validated['story'] ?? null,
                'completed_on' => $validated['completed_on'],
                'photos' => [...($memory->photos ?? []), ...$photoPaths],
            ])->save();

            $item->update([
                'status' => ItemStatus::Completed,
                'completed_at' => Carbon::parse($validated['completed_on'])->setTimeFrom(now()),
            ]);
        });

        return redirect()
            ->route('items.show', $item)
            ->with('celebrate', [
                'title' => $item->title,
                'note_to_self' => $item->note_to_self,
            ]);
    }

    /**
     * Revert a completion (removes the memory and its photos).
     */
    public function destroy(BucketItem $item): RedirectResponse
    {
        Gate::authorize('update', $item);

        if ($item->memory) {
            Storage::disk('public')->delete($item->memory->photos ?? []);
            $item->memory->delete();
        }

        $item->update([
            'status' => ItemStatus::Planned,
            'completed_at' => null,
        ]);

        return redirect()
            ->route('items.show', $item)
            ->with('status', 'Moved back to planned');
    }
}
