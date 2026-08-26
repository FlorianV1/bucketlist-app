<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Enums\Visibility;
use App\Models\DiscoverItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class DiscoverController extends Controller
{
    /**
     * Curated inspiration feed, managed from the admin panel.
     */
    public function index(Request $request): Response
    {
        $discoverItems = DiscoverItem::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort')
            ->get();

        $ownedTitles = $request->user()->bucketItems()
            ->pluck('title')
            ->map(fn (string $title) => Str::lower($title));

        return Inertia::render('Discover/Index', [
            'discoverItems' => $discoverItems->map(fn (DiscoverItem $discoverItem) => [
                'id' => $discoverItem->id,
                'title' => $discoverItem->title,
                'description' => $discoverItem->description,
                'category' => $discoverItem->category->value,
                'rarity_note' => $discoverItem->rarity_note,
                'season_note' => $discoverItem->season_note,
                'is_featured' => $discoverItem->is_featured,
                'is_added' => $ownedTitles->contains(Str::lower($discoverItem->title)),
            ]),
        ]);
    }

    /**
     * Copy a curated idea onto the user's own list.
     */
    public function store(Request $request, DiscoverItem $discoverItem): RedirectResponse
    {
        $request->user()->bucketItems()->create([
            'title' => $discoverItem->title,
            'description' => $discoverItem->description,
            'category' => $discoverItem->category,
            'status' => ItemStatus::Dreaming,
            'visibility' => Visibility::Private,
        ]);

        return back()->with('status', '“'.$discoverItem->title.'” added to your list ✨');
    }
}
