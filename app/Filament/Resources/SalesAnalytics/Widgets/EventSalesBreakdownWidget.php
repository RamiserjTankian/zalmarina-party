<?php

namespace App\Filament\Resources\SalesAnalytics\Widgets;

use App\Filament\Resources\SalesAnalytics\Concerns\InteractsWithSalesAnalyticsRecord;
use Filament\Widgets\Widget;

class EventSalesBreakdownWidget extends Widget
{
    use InteractsWithSalesAnalyticsRecord;

    protected string $view = 'filament.resources.sales-analytics.widgets.event-sales-breakdown-widget';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $insights = $this->getSalesInsights();

        if (! $insights) {
            return [
                'summary' => [],
                'funnelRows' => [],
                'modalFunnelRows' => [],
                'sourceRows' => collect(),
                'deviceRows' => collect(),
                'referrerRows' => collect(),
                'modalReasonRows' => collect(),
                'modalProgressRows' => collect(),
                'productRows' => collect(),
                'paymentOutcomeRows' => collect(),
            ];
        }

        return [
            'summary' => $insights->summary(),
            'funnelRows' => $insights->funnelRows(),
            'modalFunnelRows' => $insights->modalFunnelRows(),
            'sourceRows' => $insights->sourceBreakdown(),
            'deviceRows' => $insights->deviceBreakdown(),
            'referrerRows' => $insights->referrerBreakdown(),
            'modalReasonRows' => $insights->modalCloseReasonBreakdown(),
            'modalProgressRows' => $insights->modalProgressBreakdown(),
            'productRows' => $insights->productBreakdown(),
            'paymentOutcomeRows' => $insights->paymentOutcomeBreakdown(),
        ];
    }
}
