<?php

namespace App\Filament\Widgets;

use App\Models\AnalyticsPageview;
use Filament\Widgets\ChartWidget;

class AnalyticsTrafficChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Pageviews por dia';

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $days = (int) config('analytics.dashboard_days', 30);
        $since = now()->subDays($days);

        $pageviews = AnalyticsPageview::query()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', $since)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = [];
        $data = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $labels[] = now()->subDays($i)->format('M d');
            $entry = $pageviews->firstWhere('date', $date);
            $data[] = $entry ? (int) $entry->count : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Pageviews',
                    'data' => $data,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.2)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'borderWidth' => 2,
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
