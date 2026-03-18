<?php

namespace App\Filament\Resources\SalesAnalytics\Concerns;

use App\Models\TicketOrder;
use App\Support\EventSalesInsights;

trait InteractsWithSalesAnalyticsRecord
{
    public ?TicketOrder $record = null;

    protected ?EventSalesInsights $cachedSalesInsights = null;

    protected function getSalesAnalyticsRecord(): ?TicketOrder
    {
        if (($this->record ?? null) instanceof TicketOrder) {
            return $this->record;
        }

        try {
            $owner = $this->getOwner();

            if ($owner && method_exists($owner, 'getRecord')) {
                $record = $owner->getRecord();

                if ($record instanceof TicketOrder) {
                    return $record;
                }
            }

            if ($owner && ($owner->record ?? null) instanceof TicketOrder) {
                return $owner->record;
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    protected function getSalesInsights(): ?EventSalesInsights
    {
        if ($this->cachedSalesInsights) {
            return $this->cachedSalesInsights;
        }

        $record = $this->getSalesAnalyticsRecord();

        if (! $record) {
            return null;
        }

        return $this->cachedSalesInsights = new EventSalesInsights($record);
    }
}
