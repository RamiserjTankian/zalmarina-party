<?php

namespace App\Filament\Resources\SalesAnalytics\Widgets;

use App\Filament\Resources\SalesAnalytics\Concerns\InteractsWithSalesAnalyticsRecord;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EventSalesOverviewWidget extends BaseWidget
{
    use InteractsWithSalesAnalyticsRecord;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $insights = $this->getSalesInsights();

        if (! $insights) {
            return [];
        }

        $summary = $insights->summary();
        $currency = $this->getSalesAnalyticsRecord()?->currency ?? 'MXN';

        return [
            Stat::make('Clientes que entran', number_format($summary['entry_visitors']))
                ->description(number_format($summary['entry_pageviews']) . ' visitas en ' . number_format($summary['entry_sessions']) . ' sesiones')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),
            Stat::make('Abren modal', number_format($summary['modal_session_visitors']))
                ->description(number_format($summary['modal_session_rate'], 1) . '% de los que entran')
                ->descriptionIcon('heroicon-m-window')
                ->color('info'),
            Stat::make('Llegan a compra', number_format($summary['modal_paid_step_visitors']))
                ->description(number_format($summary['modal_paid_step_rate'], 1) . '% de quienes abren modal')
                ->descriptionIcon('heroicon-m-ticket')
                ->color('warning'),
            Stat::make('Empiezan formulario', number_format($summary['modal_form_started_visitors']))
                ->description(number_format($summary['modal_form_started_rate'], 1) . '% del paso de compra')
                ->descriptionIcon('heroicon-m-pencil-square')
                ->color('gray'),
            Stat::make('Envían checkout', number_format($summary['checkout_submitted_visitors']))
                ->description(number_format($summary['checkout_submit_from_modal_rate'], 1) . '% del paso de compra')
                ->descriptionIcon('heroicon-m-credit-card')
                ->color('gray'),
            Stat::make('Clientes que pagan', number_format($summary['paid_customers']))
                ->description(number_format($summary['paid_orders']) . ' órdenes | ' . number_format($summary['modal_to_paid_rate'], 1) . '% del modal')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Abandonan modal', number_format($summary['modal_abandoned_visitors']))
                ->description(number_format($summary['modal_abandon_rate'], 1) . '% de quienes abren modal')
                ->descriptionIcon('heroicon-m-x-circle')
                ->color('danger'),
            Stat::make('Ingresos', number_format($summary['revenue_total'], 2) . ' ' . $currency)
                ->description(number_format($summary['tickets_sold']) . ' tickets vendidos')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('success'),
        ];
    }
}
