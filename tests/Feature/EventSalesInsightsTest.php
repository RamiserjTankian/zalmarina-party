<?php

namespace Tests\Feature;

use App\Models\AnalyticsEvent;
use App\Models\AnalyticsPageview;
use App\Models\AnalyticsSession;
use App\Models\Event;
use App\Models\TicketOrder;
use App\Models\TicketOrderItem;
use App\Models\TicketProduct;
use App\Support\EventSalesInsights;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class EventSalesInsightsTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_builds_event_funnel_and_entry_breakdown(): void
    {
        $event = Event::create([
            'title' => 'Analytics Test Event',
            'slug' => 'analytics-test-event',
        ]);

        $eventPath = parse_url(route('events.show', $event, false), PHP_URL_PATH);
        $product = TicketProduct::create([
            'event_id' => $event->id,
            'name' => 'VIP',
            'category' => 'ticket',
            'currency' => 'MXN',
            'price' => 1150,
            'service_charge_pct' => 15,
            'access_units' => 1,
            'check_in_limit' => 1,
            'is_active' => true,
        ]);
        $productTwo = TicketProduct::create([
            'event_id' => $event->id,
            'name' => 'General',
            'category' => 'ticket',
            'currency' => 'MXN',
            'price' => 690,
            'service_charge_pct' => 15,
            'access_units' => 1,
            'check_in_limit' => 1,
            'is_active' => true,
        ]);

        $visitorOne = (string) Str::uuid();
        $visitorTwo = (string) Str::uuid();
        $sessionOneId = (string) Str::uuid();
        $sessionTwoId = (string) Str::uuid();

        $sessionOne = AnalyticsSession::create([
            'session_id' => $sessionOneId,
            'visitor_id' => $visitorOne,
            'utm_source' => 'instagram',
            'utm_medium' => 'paid-social',
            'device_type' => 'mobile',
            'referrer_domain' => 'instagram.com',
            'landing_path' => $eventPath,
            'last_seen_at' => now(),
        ]);

        $sessionTwo = AnalyticsSession::create([
            'session_id' => $sessionTwoId,
            'visitor_id' => $visitorTwo,
            'device_type' => 'desktop',
            'landing_path' => $eventPath,
            'last_seen_at' => now(),
        ]);

        AnalyticsPageview::create([
            'analytics_session_id' => $sessionOne->id,
            'visitor_id' => $visitorOne,
            'url' => 'https://example.test' . $eventPath,
            'path' => $eventPath,
        ]);

        AnalyticsPageview::create([
            'analytics_session_id' => $sessionTwo->id,
            'visitor_id' => $visitorTwo,
            'url' => 'https://example.test' . $eventPath,
            'path' => $eventPath,
        ]);

        foreach ([
            ['visitor_id' => $visitorOne, 'analytics_session_id' => $sessionOne->id, 'name' => 'reservation_modal_session_started', 'label' => 'landing_modal', 'metadata' => ['event_id' => (string) $event->id, 'product_id' => (string) $product->id, 'product_name' => 'VIP']],
            ['visitor_id' => $visitorOne, 'analytics_session_id' => $sessionOne->id, 'name' => 'reservation_modal_step_viewed', 'label' => 'landing_modal', 'metadata' => ['event_id' => (string) $event->id, 'product_id' => (string) $product->id, 'product_name' => 'VIP', 'viewed_step' => 'step2paid']],
            ['visitor_id' => $visitorOne, 'analytics_session_id' => $sessionOne->id, 'name' => 'reservation_form_started', 'label' => 'landing_modal', 'metadata' => ['event_id' => (string) $event->id, 'product_id' => (string) $product->id, 'product_name' => 'VIP', 'form_type' => 'paid']],
            ['visitor_id' => $visitorOne, 'analytics_session_id' => $sessionOne->id, 'name' => 'reservation_form_progress', 'label' => 'landing_modal', 'metadata' => ['event_id' => (string) $event->id, 'product_id' => (string) $product->id, 'product_name' => 'VIP', 'form_type' => 'paid', 'progress_percent' => 50]],
            ['visitor_id' => $visitorOne, 'analytics_session_id' => $sessionOne->id, 'name' => 'reservation_form_progress', 'label' => 'landing_modal', 'metadata' => ['event_id' => (string) $event->id, 'product_id' => (string) $product->id, 'product_name' => 'VIP', 'form_type' => 'paid', 'progress_percent' => 100]],
            ['visitor_id' => $visitorOne, 'analytics_session_id' => $sessionOne->id, 'name' => 'section_view', 'label' => 'tickets'],
            ['visitor_id' => $visitorTwo, 'analytics_session_id' => $sessionTwo->id, 'name' => 'section_view', 'label' => 'tickets'],
            ['visitor_id' => $visitorTwo, 'analytics_session_id' => $sessionTwo->id, 'name' => 'reservation_modal_session_started', 'label' => 'landing_modal', 'metadata' => ['event_id' => (string) $event->id, 'product_id' => (string) $productTwo->id, 'product_name' => 'General']],
            ['visitor_id' => $visitorTwo, 'analytics_session_id' => $sessionTwo->id, 'name' => 'reservation_modal_closed', 'label' => 'landing_modal', 'metadata' => ['event_id' => (string) $event->id, 'product_id' => (string) $productTwo->id, 'product_name' => 'General', 'reason' => 'close_button', 'duration_seconds' => 7, 'progress_percent' => 25]],
            ['visitor_id' => $visitorTwo, 'analytics_session_id' => $sessionTwo->id, 'name' => 'reservation_modal_abandoned', 'label' => 'landing_modal', 'metadata' => ['event_id' => (string) $event->id, 'product_id' => (string) $productTwo->id, 'product_name' => 'General', 'reason' => 'close_button', 'duration_seconds' => 7, 'progress_percent' => 25]],
            ['visitor_id' => $visitorOne, 'analytics_session_id' => $sessionOne->id, 'name' => 'tickets_added_to_cart', 'label' => 'vip'],
            ['visitor_id' => $visitorOne, 'analytics_session_id' => $sessionOne->id, 'name' => 'checkout_started', 'label' => 'vip'],
            ['visitor_id' => $visitorOne, 'analytics_session_id' => $sessionOne->id, 'name' => 'checkout_submitted', 'label' => 'vip'],
            ['visitor_id' => $visitorOne, 'analytics_session_id' => $sessionOne->id, 'name' => 'reservation_form_submitted', 'label' => 'landing_modal', 'metadata' => ['event_id' => (string) $event->id, 'product_id' => (string) $product->id, 'product_name' => 'VIP', 'form_type' => 'paid']],
            ['visitor_id' => $visitorOne, 'analytics_session_id' => $sessionOne->id, 'name' => 'purchase_completed', 'label' => 'vip', 'metadata' => ['event_id' => (string) $event->id, 'order_id' => 'order-1']],
            ['visitor_id' => $visitorTwo, 'analytics_session_id' => $sessionTwo->id, 'name' => 'payment_failed', 'label' => 'general', 'metadata' => ['event_id' => (string) $event->id]],
        ] as $payload) {
            AnalyticsEvent::create([
                'analytics_session_id' => $payload['analytics_session_id'],
                'visitor_id' => $payload['visitor_id'],
                'name' => $payload['name'],
                'label' => $payload['label'],
                'path' => $eventPath,
                'metadata' => $payload['metadata'] ?? [
                    'event_id' => (string) $event->id,
                ],
            ]);
        }

        $aggregateRecord = TicketOrder::create([
            'event_id' => $event->id,
            'status' => 'paid',
            'buyer_name' => 'Buyer One',
            'buyer_email' => 'buyer1@example.com',
            'currency' => 'MXN',
            'subtotal' => 1000,
            'fee' => 150,
            'total' => 1150,
            'attendees_expected' => 2,
            'attendees_registered' => 1,
            'paid_at' => now(),
            'metadata' => [
                'analytics_visitor_id' => $visitorOne,
                'analytics_session_id' => $sessionOneId,
            ],
        ]);

        TicketOrderItem::create([
            'ticket_order_id' => $aggregateRecord->id,
            'ticket_product_id' => $product->id,
            'name' => $product->name,
            'category' => $product->category,
            'quantity' => 2,
            'unit_price' => 575,
            'total_price' => 1150,
            'access_units' => 1,
            'check_in_limit' => 1,
            'metadata' => [],
        ]);

        $aggregateRecord->forceFill([
            'orders_count' => 1,
            'tickets_sold' => 2,
            'tickets_registered' => 1,
            'revenue_subtotal' => 1000,
            'revenue_fee' => 150,
            'revenue_total' => 1150,
        ]);
        $aggregateRecord->setRelation('event', $event);

        $insights = new EventSalesInsights($aggregateRecord);
        $summary = $insights->summary();

        $this->assertSame(2, $summary['entry_visitors']);
        $this->assertSame(2, $summary['ticket_visitors']);
        $this->assertSame(2, $summary['modal_session_visitors']);
        $this->assertSame(1, $summary['modal_paid_step_visitors']);
        $this->assertSame(1, $summary['modal_form_started_visitors']);
        $this->assertSame(1, $summary['cart_visitors']);
        $this->assertSame(1, $summary['checkout_started_visitors']);
        $this->assertSame(1, $summary['checkout_submitted_visitors']);
        $this->assertSame(1, $summary['modal_abandoned_visitors']);
        $this->assertSame(1, $summary['paid_visitors']);
        $this->assertSame(1, $summary['paid_customers']);
        $this->assertSame(50.0, $summary['modal_paid_step_rate']);
        $this->assertSame(50.0, $summary['modal_abandon_rate']);
        $this->assertSame(1, $summary['payment_completed_events']);
        $this->assertSame(1, $summary['payment_failed_events']);
        $this->assertSame(50.0, $summary['visitor_to_paid_rate']);

        $sourceRow = $insights->sourceBreakdown()->firstWhere('source', 'instagram / paid-social');

        $this->assertNotNull($sourceRow);
        $this->assertSame(1, $sourceRow['visitors']);
        $this->assertSame(1, $sourceRow['modal']);
        $this->assertSame(1, $sourceRow['submitted']);
        $this->assertSame(1, $sourceRow['paid']);
        $this->assertSame(100.0, $sourceRow['conversion']);

        $this->assertCount(6, $insights->funnelRows());
        $this->assertCount(5, $insights->modalFunnelRows());
        $this->assertSame(2, $insights->deviceBreakdown()->sum('visitors'));
        $this->assertSame(1, array_sum($insights->timeline()['paid']));
        $this->assertSame(2, array_sum($insights->timeline()['modal']));
        $this->assertSame(1, array_sum($insights->timeline()['submitted']));

        $reasonRow = $insights->modalCloseReasonBreakdown()->firstWhere('reason', 'close_button');
        $this->assertNotNull($reasonRow);
        $this->assertSame(1, $reasonRow['count']);
        $this->assertSame(7.0, $reasonRow['avg_duration']);

        $progressRow = $insights->modalProgressBreakdown()->firstWhere('progress_percent', 100);
        $this->assertNotNull($progressRow);
        $this->assertSame(1, $progressRow['visitors']);

        $productRow = $insights->productBreakdown()->firstWhere('product_name', 'VIP');
        $this->assertNotNull($productRow);
        $this->assertSame(1, $productRow['modal_visitors']);
        $this->assertSame(1, $productRow['paid_orders']);
        $this->assertSame(2, $productRow['tickets_sold']);
        $this->assertSame(1150.0, $productRow['revenue_total']);

        $paymentRow = $insights->paymentOutcomeBreakdown()->firstWhere('name', 'payment_failed');
        $this->assertNotNull($paymentRow);
        $this->assertSame(1, $paymentRow['count']);
    }
}
