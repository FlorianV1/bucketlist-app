<?php

namespace App\Http\Controllers;

use App\Models\BucketItem;
use App\Models\Milestone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MilestoneController extends Controller
{
    /**
     * Add a milestone to a dream.
     */
    public function store(Request $request, BucketItem $item): RedirectResponse
    {
        Gate::authorize('update', $item);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
        ]);

        $item->milestones()->create([
            'title' => $validated['title'],
            'sort' => ((int) $item->milestones()->max('sort')) + 1,
        ]);

        return back();
    }

    /**
     * Update or toggle a milestone.
     */
    public function update(Request $request, Milestone $milestone): RedirectResponse
    {
        Gate::authorize('update', $milestone->bucketItem);

        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:120'],
            'is_done' => ['sometimes', 'boolean'],
        ]);

        $milestone->update($validated);

        return back();
    }

    /**
     * Remove a milestone.
     */
    public function destroy(Milestone $milestone): RedirectResponse
    {
        Gate::authorize('update', $milestone->bucketItem);

        $milestone->delete();

        return back();
    }
}
