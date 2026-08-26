<?php

namespace App\Filament\Widgets;

use App\Enums\ItemStatus;
use App\Models\BucketItem;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $completionsThisWeek = BucketItem::query()
            ->completed()
            ->where('completed_at', '>=', now()->startOfWeek())
            ->count();

        $mostPopular = BucketItem::query()
            ->selectRaw('lower(title) as normalized_title, count(*) as total')
            ->groupBy('normalized_title')
            ->orderByDesc('total')
            ->first();

        return [
            Stat::make('Dreamers', User::count())
                ->description('registered users'),
            Stat::make('Dreams', BucketItem::count())
                ->description(BucketItem::query()->where('status', ItemStatus::Completed)->count().' completed all-time'),
            Stat::make('Completed this week', $completionsThisWeek)
                ->description($mostPopular ? 'Most dreamed: “'.str($mostPopular->normalized_title)->title().'”' : null),
        ];
    }
}
