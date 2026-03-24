<?php

namespace Tests\Feature;

use App\Filament\Resources\TicketOrders\Pages\ListTicketOrders;
use App\Jobs\SendTicketOrderConfirmationJob;
use App\Models\Event;
use App\Models\TicketOrder;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Tests\TestCase;

class TicketOrdersSendQrActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_table_can_queue_qr_email_for_paid_order(): void
    {
        Queue::fake();

        Filament::setCurrentPanel('admin');

        $user = User::factory()->create();
        $event = Event::create([
            'title' => 'Venta con QR',
            'slug' => 'venta-con-qr',
        ]);

        $order = TicketOrder::create([
            'event_id' => $event->id,
            'status' => 'paid',
            'payment_provider' => 'mercadopago',
            'currency' => 'MXN',
            'subtotal' => 1000,
            'fee' => 150,
            'total' => 1150,
            'items_quantity' => 1,
            'attendees_expected' => 1,
            'attendees_registered' => 1,
            'buyer_name' => 'Cliente QR',
            'buyer_email' => 'cliente-qr@example.com',
            'buyer_phone' => '9990001111',
            'buyer_whatsapp' => '9990001111',
            'paid_at' => now(),
            'metadata' => [],
        ]);

        $this->actingAs($user);

        Livewire::test(ListTicketOrders::class)
            ->assertTableActionVisible('send_qr', $order)
            ->callTableAction('send_qr', $order);

        Queue::assertPushed(SendTicketOrderConfirmationJob::class, function (SendTicketOrderConfirmationJob $job) use ($order): bool {
            return $job->order->is($order);
        });
    }

    public function test_sales_table_hides_qr_action_for_pending_orders(): void
    {
        Filament::setCurrentPanel('admin');

        $user = User::factory()->create();
        $event = Event::create([
            'title' => 'Venta pendiente',
            'slug' => 'venta-pendiente',
        ]);

        $order = TicketOrder::create([
            'event_id' => $event->id,
            'status' => 'pending',
            'payment_provider' => 'mercadopago',
            'currency' => 'MXN',
            'subtotal' => 1000,
            'fee' => 150,
            'total' => 1150,
            'items_quantity' => 1,
            'attendees_expected' => 1,
            'attendees_registered' => 0,
            'buyer_name' => 'Cliente Pendiente',
            'buyer_email' => 'cliente-pendiente@example.com',
            'buyer_phone' => '9990001111',
            'buyer_whatsapp' => '9990001111',
            'metadata' => [],
        ]);

        $this->actingAs($user);

        Livewire::test(ListTicketOrders::class)
            ->assertTableActionHidden('send_qr', $order);
    }
}
