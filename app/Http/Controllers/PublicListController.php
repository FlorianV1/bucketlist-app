<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Models\User;
use Illuminate\View\View;

class PublicListController extends Controller
{
    /**
     * The shareable public bucket list webpage: bucketlist.test/@username
     */
    public function show(User $user): View
    {
        abort_unless($user->is_public, 404);

        $items = $user->bucketItems()
            ->publiclyVisible()
            ->with('memory')
            ->orderByRaw("case status when 'completed' then 0 when 'planned' then 1 else 2 end")
            ->orderByDesc('completed_at')
            ->latest()
            ->get();

        $completed = $items->where('status', ItemStatus::Completed)->count();

        return view('public.list', [
            'user' => $user,
            'items' => $items,
            'stats' => [
                'total' => $items->count(),
                'completed' => $completed,
                'progress_percent' => $items->isNotEmpty()
                    ? (int) round($completed / $items->count() * 100)
                    : 0,
            ],
        ]);
    }
}
