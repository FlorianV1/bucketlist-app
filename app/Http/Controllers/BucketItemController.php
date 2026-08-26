<?php

namespace App\Http\Controllers;

use App\Enums\Category;
use App\Enums\ItemStatus;
use App\Http\Requests\StoreBucketItemRequest;
use App\Http\Requests\UpdateBucketItemRequest;
use App\Http\Resources\BucketItemResource;
use App\Models\BucketItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class BucketItemController extends Controller
{
    /**
     * Display the user's bucket list with optional status and category filters.
     */
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'status' => ['sometimes', Rule::enum(ItemStatus::class)],
            'category' => ['sometimes', Rule::enum(Category::class)],
        ]);

        $user = $request->user();

        $items = $user->bucketItems()
            ->withCount(['milestones', 'doneMilestones'])
            ->with('memory')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->orderByRaw("case status when 'planned' then 0 when 'dreaming' then 1 else 2 end")
            ->latest()
            ->get();

        $countsByStatus = $user->bucketItems()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return Inertia::render('Items/Index', [
            'items' => BucketItemResource::collection($items),
            'filters' => [
                'status' => $filters['status'] ?? null,
                'category' => $filters['category'] ?? null,
            ],
            'counts' => [
                'all' => (int) $countsByStatus->sum(),
                'dreaming' => (int) $countsByStatus->get(ItemStatus::Dreaming->value, 0),
                'planned' => (int) $countsByStatus->get(ItemStatus::Planned->value, 0),
                'completed' => (int) $countsByStatus->get(ItemStatus::Completed->value, 0),
            ],
        ]);
    }

    /**
     * Show the form for capturing a new dream.
     */
    public function create(): Response
    {
        return Inertia::render('Items/Create');
    }

    /**
     * Store a newly captured dream.
     */
    public function store(StoreBucketItemRequest $request): RedirectResponse
    {
        $validated = $request->safe()->except('cover');

        if ($request->hasFile('cover')) {
            $validated['cover_image'] = $request->file('cover')->store('covers', 'public');
        }

        $item = $request->user()->bucketItems()->create($validated);

        return redirect()
            ->route('items.show', $item)
            ->with('status', 'Added to your list ✨');
    }

    /**
     * Display a single dream with milestones, budget and memory.
     */
    public function show(Request $request, BucketItem $item): Response
    {
        Gate::authorize('view', $item);

        $item->load(['milestones', 'memory', 'user']);

        return Inertia::render('Items/Show', [
            'item' => BucketItemResource::make($item),
            'isOwner' => $request->user()->id === $item->user_id,
        ]);
    }

    /**
     * Show the form for editing a dream.
     */
    public function edit(BucketItem $item): Response
    {
        Gate::authorize('update', $item);

        return Inertia::render('Items/Edit', [
            'item' => BucketItemResource::make($item),
        ]);
    }

    /**
     * Update a dream.
     */
    public function update(UpdateBucketItemRequest $request, BucketItem $item): RedirectResponse
    {
        $validated = $request->safe()->except('cover');

        if ($request->hasFile('cover')) {
            if ($item->cover_image) {
                Storage::disk('public')->delete($item->cover_image);
            }

            $validated['cover_image'] = $request->file('cover')->store('covers', 'public');
        }

        $item->update($validated);

        return redirect()
            ->route('items.show', $item)
            ->with('status', 'Dream updated');
    }

    /**
     * Remove a dream (and its stored images).
     */
    public function destroy(BucketItem $item): RedirectResponse
    {
        Gate::authorize('delete', $item);

        if ($item->cover_image) {
            Storage::disk('public')->delete($item->cover_image);
        }

        if ($item->memory) {
            Storage::disk('public')->delete($item->memory->photos ?? []);
        }

        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('status', 'Dream removed');
    }
}
