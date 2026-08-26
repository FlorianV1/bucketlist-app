<?php

namespace App\Http\Controllers;

use App\Models\BucketItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BudgetController extends Controller
{
    /**
     * Update the savings progress for a dream.
     */
    public function update(Request $request, BucketItem $item): RedirectResponse
    {
        Gate::authorize('update', $item);

        $validated = $request->validate([
            'budget_saved' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'budget_target' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:9999999'],
        ]);

        $item->update($validated);

        return back();
    }
}
