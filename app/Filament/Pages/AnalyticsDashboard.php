<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AnalyticsDeviceChartWidget;
use App\Filament\Widgets\AnalyticsStatsWidget;
use App\Filament\Widgets\AnalyticsTopClicksChartWidget;
use App\Filament\Widgets\AnalyticsTopPagesChartWidget;
use App\Filament\Widgets\AnalyticsTopReferrersChartWidget;
use App\Filament\Widgets\AnalyticsTrafficChartWidget;
use BackedEnum;
use Filament\Pages\Dashboard;
use UnitEnum;

class AnalyticsDashboard extends Dashboard
{
    protected static string $routePath = 'analytics';

    protected static ?string $navigationLabel = 'Analítica web';

    protected static ?string $title = 'Analítica del sitio';

    protected static UnitEnum|string|null $navigationGroup = 'Reportes';

    protected static ?int $navigationSort = 0;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-chart-bar';

    public function getWidgets(): array
    {
        return [
            AnalyticsStatsWidget::class,
            AnalyticsTrafficChartWidget::class,
            AnalyticsTopPagesChartWidget::class,
            AnalyticsTopReferrersChartWidget::class,
            AnalyticsDeviceChartWidget::class,
            AnalyticsTopClicksChartWidget::class,
        ];
    }
}
