<?php

namespace App\Filament\Widgets;

use App\Models\BucketItem;
use Filament\Widgets\ChartWidget;

class CompletionsChart extends ChartWidget
{
    protected ?string $heading = 'Dreams completed per week';

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $labels = [];
        $counts = [];

        for ($weeksAgo = 7; $weeksAgo >= 0; $weeksAgo--) {
            $start = now()->startOfWeek()->subWeeks($weeksAgo);
            $end = $start->copy()->endOfWeek();

            $labels[] = $start->format('j M');
            $counts[] = BucketItem::query()
                ->completed()
                ->whereBetween('completed_at', [$start, $end])
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Completions',
                    'data' => $counts,
                    'borderColor' => '#e1701a',
                    'backgroundColor' => 'rgba(225, 112, 26, 0.15)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
