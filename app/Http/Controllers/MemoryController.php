<?php

namespace App\Http\Controllers;

use App\Http\Resources\BucketItemResource;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MemoryController extends Controller
{
    /**
     * The life museum: a timeline of everything completed.
     */
    public function index(Request $request): Response
    {
        $completedItems = $request->user()->bucketItems()
            ->completed()
            ->with('memory')
            ->orderByDesc('completed_at')
            ->get();

        return Inertia::render('Memories/Index', [
            'items' => BucketItemResource::collection($completedItems),
        ]);
    }
}
