<?php

namespace App\Filament\Widgets;

use App\Models\AnalyticsEvent;
use App\Models\AnalyticsPageview;
use App\Models\AnalyticsSession;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AnalyticsStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $days = (int) config('analytics.dashboard_days', 30);
        $since = now()->subDays($days);

        $sessions = AnalyticsSession::query()
            ->where('created_at', '>=', $since);
        $pageviews = AnalyticsPageview::query()
            ->where('created_at', '>=', $since);
        $events = AnalyticsEvent::query()
            ->where('created_at', '>=', $since);

        $sessionsCount = (clone $sessions)->count();
        $uniqueVisitors = (clone $sessions)->distinct('visitor_id')->count('visitor_id');
        $pageviewsCount = (clone $pageviews)->count();
        $clicksCount = (clone $events)->where('name', 'click')->count();

        $pagesPerSession = $sessionsCount > 0 ? round($pageviewsCount / $sessionsCount, 2) : 0;

        return [
            Stat::make('Sesiones', number_format($sessionsCount))
                ->description("Ultimos {$days} dias")
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('primary'),
            Stat::make('Visitantes unicos', number_format($uniqueVisitors))
                ->description('Basado en visitor_id')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),
            Stat::make('Pageviews', number_format($pageviewsCount))
                ->description("Promedio {$pagesPerSession} por sesion")
                ->descriptionIcon('heroicon-m-document-text')
                ->color('success'),
            Stat::make('Clicks', number_format($clicksCount))
                ->description('Eventos de click')
                ->descriptionIcon('heroicon-m-cursor-arrow-rays')
                ->color('warning'),
        ];
    }
}
