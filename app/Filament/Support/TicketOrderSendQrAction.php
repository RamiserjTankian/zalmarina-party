<?php

namespace App\Filament\Support;

use App\Jobs\SendTicketOrderConfirmationJob;
use App\Models\TicketOrder;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class TicketOrderSendQrAction
{
    public static function make(string $name = 'send_qr'): Action
    {
        return Action::make($name)
            ->label('Enviar QR')
            ->icon('heroicon-o-paper-airplane')
            ->color('info')
            ->visible(fn (TicketOrder $record): bool => $record->status === 'paid' && filled($record->buyer_email))
            ->requiresConfirmation()
            ->modalHeading('Enviar acceso')
            ->modalDescription('Reenvia el correo de compra con el PDF adjunto y los QR de acceso de esta venta.')
            ->modalSubmitActionLabel('Enviar correo')
            ->action(function (TicketOrder $record): void {
                SendTicketOrderConfirmationJob::dispatchAfterResponse($record);

                Notification::make()
                    ->title('Correo enviado')
                    ->body('Se reenvió el PDF con QR al comprador de esta venta.')
                    ->success()
                    ->send();
            });
    }
}
