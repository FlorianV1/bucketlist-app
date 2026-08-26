<?php

namespace App\Http\Controllers;

use App\Http\Resources\BucketItemResource;
use App\Models\BucketItem;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FriendsController extends Controller
{
    /**
     * Friends hub: completion feed, people you follow, and user search.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        $query = $request->string('q')->trim()->toString();

        $followingIds = $user->following()->select('users.id');

        $feed = BucketItem::query()
            ->completed()
            ->publiclyVisible()
            ->whereIn('user_id', $followingIds)
            ->with(['user', 'memory'])
            ->latest('completed_at')
            ->limit(20)
            ->get();

        $following = $user->following()
            ->withCount(['bucketItems as public_items_count' => fn ($q) => $q->publiclyVisible()])
            ->get()
            ->map(fn (User $friend) => $this->presentUser($friend, isFollowing: true));

        $results = collect();

        if ($query !== '') {
            $results = User::query()
                ->where('is_public', true)
                ->whereKeyNot($user)
                ->where(fn ($q) => $q
                    ->where('name', 'like', "%{$query}%")
                    ->orWhere('username', 'like', "%{$query}%"))
                ->withCount(['bucketItems as public_items_count' => fn ($q) => $q->publiclyVisible()])
                ->limit(12)
                ->get()
                ->map(fn (User $found) => $this->presentUser($found, $user->isFollowing($found)));
        }

        return Inertia::render('Friends/Index', [
            'feed' => BucketItemResource::collection($feed),
            'following' => $following,
            'results' => $results,
            'q' => $query,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function presentUser(User $user, bool $isFollowing): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'bio' => $user->bio,
            'avatar_url' => $user->avatar_path ? asset('storage/'.$user->avatar_path) : null,
            'public_items_count' => $user->public_items_count ?? 0,
            'is_following' => $isFollowing,
        ];
    }
}
