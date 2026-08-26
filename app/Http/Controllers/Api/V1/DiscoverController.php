<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\DiscoverItem;
use Illuminate\Http\JsonResponse;

class DiscoverController extends Controller
{
    /**
     * Curated inspiration feed, authored in the admin panel.
     */
    public function index(): JsonResponse
    {
        $items = DiscoverItem::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort')
            ->get()
            ->map(fn (DiscoverItem $item) => [
                'id' => $item->id,
                'title' => $item->title,
                'description' => $item->description,
                'category' => $item->category->value,
                'rarity_note' => $item->rarity_note,
                'season_note' => $item->season_note,
                'is_featured' => $item->is_featured,
            ]);

        return response()->json(['data' => $items]);
    }
}
