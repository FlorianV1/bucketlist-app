<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Http\Resources\BucketItemResource;
use App\Models\BucketItem;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Show the home dashboard: progress, next-up dream, recent items and a feed teaser.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        $countsByStatus = $user->bucketItems()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $completed = (int) $countsByStatus->get(ItemStatus::Completed->value, 0);
        $total = (int) $countsByStatus->sum();

        $completedThisYear = $user->bucketItems()
            ->completed()
            ->whereBetween('completed_at', [now()->startOfYear(), now()->endOfYear()])
            ->count();

        $nextUp = $user->bucketItems()
            ->with('milestones')
            ->where('status', ItemStatus::Planned)
            ->whereNotNull('target_date')
            ->whereDate('target_date', '>=', today())
            ->orderBy('target_date')
            ->first()
            ?? $user->bucketItems()->with('milestones')->where('status', ItemStatus::Planned)->latest()->first()
            ?? $user->bucketItems()->with('milestones')->where('status', ItemStatus::Dreaming)->latest()->first();

        $recentItems = $user->bucketItems()
            ->withCount(['milestones', 'doneMilestones'])
            ->when($nextUp, fn ($query) => $query->whereKeyNot($nextUp))
            ->whereIn('status', [ItemStatus::Dreaming, ItemStatus::Planned])
            ->latest()
            ->limit(4)
            ->get();

        $feed = BucketItem::query()
            ->completed()
            ->publiclyVisible()
            ->whereIn('user_id', $user->following()->select('users.id'))
            ->with(['user', 'memory'])
            ->latest('completed_at')
            ->limit(3)
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total' => $total,
                'completed' => $completed,
                'planned' => (int) $countsByStatus->get(ItemStatus::Planned->value, 0),
                'dreaming' => (int) $countsByStatus->get(ItemStatus::Dreaming->value, 0),
                'completed_this_year' => $completedThisYear,
                'progress_percent' => $total > 0 ? (int) round($completed / $total * 100) : 0,
            ],
            'nextUp' => $nextUp ? BucketItemResource::make($nextUp) : null,
            'recentItems' => BucketItemResource::collection($recentItems),
            'feed' => BucketItemResource::collection($feed),
        ]);
    }
}
