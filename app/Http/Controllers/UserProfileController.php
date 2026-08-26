<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Http\Resources\BucketItemResource;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UserProfileController extends Controller
{
    /**
     * View another user's public bucket list inside the app.
     */
    public function show(Request $request, User $user): Response
    {
        abort_unless($user->is_public || $user->is($request->user()), 404);

        $items = $user->bucketItems()
            ->publiclyVisible()
            ->with(['memory', 'user'])
            ->withCount(['milestones', 'doneMilestones'])
            ->orderByRaw("case status when 'completed' then 0 when 'planned' then 1 else 2 end")
            ->orderByDesc('completed_at')
            ->latest()
            ->get();

        $completed = $items->where('status', ItemStatus::Completed)->count();

        return Inertia::render('Friends/Profile', [
            'profile' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'bio' => $user->bio,
                'avatar_url' => $user->avatar_path ? asset('storage/'.$user->avatar_path) : null,
                'joined' => $user->created_at->format('F Y'),
                'followers_count' => $user->followers()->count(),
                'following_count' => $user->following()->count(),
            ],
            'stats' => [
                'total' => $items->count(),
                'completed' => $completed,
                'progress_percent' => $items->isNotEmpty()
                    ? (int) round($completed / $items->count() * 100)
                    : 0,
            ],
            'items' => BucketItemResource::collection($items),
            'isFollowing' => $request->user()->isFollowing($user),
            'isSelf' => $request->user()->is($user),
        ]);
    }
}
