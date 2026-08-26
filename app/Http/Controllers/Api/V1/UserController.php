<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ItemStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\BucketItemResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * A user's public profile and shared bucket list, for in-app viewing.
     */
    public function show(Request $request, User $user): JsonResponse
    {
        abort_unless($user->is_public || $user->is($request->user()), 404);

        $items = $user->bucketItems()
            ->publiclyVisible()
            ->with(['memory', 'user'])
            ->latest('completed_at')
            ->latest()
            ->get();

        return response()->json([
            'data' => [
                'name' => $user->name,
                'username' => $user->username,
                'bio' => $user->bio,
                'avatar_url' => $user->avatar_path ? asset('storage/'.$user->avatar_path) : null,
                'followers_count' => $user->followers()->count(),
                'following_count' => $user->following()->count(),
                'is_following' => $request->user()->isFollowing($user),
                'stats' => [
                    'total' => $items->count(),
                    'completed' => $items->where('status', ItemStatus::Completed)->count(),
                ],
                'items' => BucketItemResource::collection($items),
            ],
        ]);
    }
}
