<?php

namespace App\Filament\Widgets;

use App\Models\AnalyticsPageview;
use Filament\Widgets\ChartWidget;

class AnalyticsTopPagesChartWidget extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Top paginas';

    protected function getData(): array
    {
        $since = now()->subDays((int) config('analytics.dashboard_days', 30));

        $pages = AnalyticsPageview::query()
            ->selectRaw('path, COUNT(*) as count')
            ->where('created_at', '>=', $since)
            ->groupBy('path')
            ->orderByDesc('count')
            ->limit(8)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Pageviews',
                    'data' => $pages->pluck('count')->all(),
                    'backgroundColor' => 'rgba(34, 197, 94, 0.6)',
                    'borderColor' => 'rgb(34, 197, 94)',
                ],
            ],
            'labels' => $pages->pluck('path')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
