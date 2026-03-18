<?php

namespace App\Services;

use App\Models\AybProduct;
use App\Models\CustomerEventBalance;
use App\Models\PosCharge;
use App\Models\TicketAttendee;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class EventPosService
{
    public function getAvailableProducts(): Collection
    {
        return AybProduct::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function getProduct(int $productId): AybProduct
    {
        $product = AybProduct::query()
            ->active()
            ->find($productId);

        if (! $product) {
            throw new RuntimeException('El producto AyB seleccionado no existe o está inactivo.');
        }

        return $product;
    }

    public function chargeFromAttendee(TicketAttendee $attendee, int $productId, int $quantity, ?int $userId = null): PosCharge
    {
        if ($quantity < 1) {
            throw new RuntimeException('La cantidad debe ser al menos 1.');
        }

        $attendee->loadMissing(['customer', 'event', 'product', 'order']);

        if (! $attendee->customer_id || ! $attendee->event_id) {
            throw new RuntimeException('Este QR no está vinculado a un cliente con saldo.');
        }

        $product = $this->getProduct($productId);
        $unitPrice = round((float) $product->price, 2);
        $total = round($unitPrice * $quantity, 2);

        return DB::transaction(function () use ($attendee, $product, $quantity, $userId, $unitPrice, $total): PosCharge {
            $balance = CustomerEventBalance::query()
                ->where('customer_id', $attendee->customer_id)
                ->where('event_id', $attendee->event_id)
                ->lockForUpdate()
                ->first();

            if (! $balance) {
                throw new RuntimeException('El cliente no tiene saldo para este evento.');
            }

            $currentBalance = round((float) $balance->balance, 2);

            if ($currentBalance < $total) {
                throw new RuntimeException('Saldo insuficiente para completar el cargo.');
            }

            $newBalance = round($currentBalance - $total, 2);

            $charge = PosCharge::create([
                'customer_event_balance_id' => $balance->id,
                'customer_id' => $attendee->customer_id,
                'event_id' => $attendee->event_id,
                'ticket_attendee_id' => $attendee->id,
                'user_id' => $userId,
                'ayb_product_id' => $product->id,
                'item_key' => $product->slug,
                'item_name' => $product->name,
                'item_type' => $product->type,
                'currency' => (string) ($product->currency ?: $balance->currency),
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total' => $total,
                'balance_before' => $currentBalance,
                'balance_after' => $newBalance,
                'metadata' => [
                    'ticket_order_id' => $attendee->ticket_order_id,
                    'ticket_product_id' => $attendee->ticket_product_id,
                    'ticket_code' => $attendee->getCheckInCode(),
                ],
            ]);

            $balance->update([
                'balance' => $newBalance,
                'total_consumed' => round(((float) $balance->total_consumed) + $total, 2),
                'metadata' => array_merge($balance->metadata ?? [], [
                    'last_pos_charge_id' => $charge->id,
                    'last_pos_charge_at' => now()->toIso8601String(),
                ]),
            ]);

            return $charge->fresh(['customer', 'event', 'attendee', 'user', 'aybProduct']);
        });
    }

    public function getBalanceForAttendee(TicketAttendee $attendee): ?CustomerEventBalance
    {
        if (! $attendee->customer_id || ! $attendee->event_id) {
            return null;
        }

        return CustomerEventBalance::query()
            ->where('customer_id', $attendee->customer_id)
            ->where('event_id', $attendee->event_id)
            ->first();
    }
}
