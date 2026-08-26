<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BucketItemResource;
use App\Models\BucketItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedController extends Controller
{
    /**
     * Recent public completions from followed users.
     */
    public function index(Request $request): JsonResponse
    {
        $feed = BucketItem::query()
            ->completed()
            ->publiclyVisible()
            ->whereIn('user_id', $request->user()->following()->select('users.id'))
            ->with(['user', 'memory'])
            ->latest('completed_at')
            ->limit(30)
            ->get();

        return response()->json([
            'data' => BucketItemResource::collection($feed),
        ]);
    }
}
