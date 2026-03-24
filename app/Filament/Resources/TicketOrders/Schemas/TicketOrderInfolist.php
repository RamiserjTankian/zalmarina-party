<?php

namespace App\Filament\Resources\TicketOrders\Schemas;

use App\Services\AnalyticsInsightsService;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TicketOrderInfolist
{
    protected static array $attributionCache = [];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Orden')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('public_id')->label('Orden'),
                        TextEntry::make('event.title')->label('Evento'),
                        TextEntry::make('status')->label('Estado'),
                        TextEntry::make('payment_provider')->label('Proveedor'),
                        TextEntry::make('subtotal')->label('Consumible')
                            ->money(fn ($record) => $record->currency ?? 'MXN'),
                        TextEntry::make('fee')->label('Servicio')
                            ->money(fn ($record) => $record->currency ?? 'MXN'),
                        TextEntry::make('total')->label('Total cobrado')
                            ->money(fn ($record) => $record->currency ?? 'MXN'),
                        TextEntry::make('created_at')->label('Creada')
                            ->dateTime('d M Y H:i'),
                    ]),
                Section::make('Comprador')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('buyer_name')->label('Nombre'),
                        TextEntry::make('buyer_email')->label('Email'),
                        TextEntry::make('buyer_whatsapp')->label('WhatsApp'),
                        TextEntry::make('buyer_instagram')->label('Instagram'),
                    ]),
                Section::make('Atribución')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('attribution_diagnosis')
                            ->label('Diagnóstico')
                            ->state(fn ($record): string => static::attributionDiagnosis($record)),
                        TextEntry::make('attribution_source')
                            ->label('Origen detectado')
                            ->state(fn ($record): string => static::attributionSource($record)),
                        TextEntry::make('utm_source')
                            ->label('UTM source')
                            ->placeholder('No capturado'),
                        TextEntry::make('utm_medium')
                            ->label('UTM medium')
                            ->placeholder('No capturado'),
                        TextEntry::make('utm_campaign')
                            ->label('UTM campaign')
                            ->placeholder('No capturado'),
                        TextEntry::make('metadata.referrer')
                            ->label('Referrer')
                            ->placeholder('No capturado'),
                        TextEntry::make('metadata.landing_url')
                            ->label('Landing')
                            ->placeholder('No capturado')
                            ->columnSpanFull(),
                        TextEntry::make('metadata.fbc')
                            ->label('Meta click ID')
                            ->placeholder('No capturado'),
                        TextEntry::make('metadata.analytics_session_id')
                            ->label('Sesión analítica')
                            ->placeholder('No capturado'),
                    ]),
                Section::make('Pago')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('mp_payment_id')->label('Pago MP'),
                        TextEntry::make('mp_preference_id')->label('Preferencia MP'),
                        TextEntry::make('mp_status')->label('Estado MP'),
                        TextEntry::make('mp_status_detail')->label('Detalle'),
                        TextEntry::make('paid_at')->label('Pagado')
                            ->dateTime('d M Y H:i'),
                        TextEntry::make('stripe_session_id')->label('Sesion Stripe'),
                        TextEntry::make('stripe_status')->label('Estado Stripe'),
                    ]),
                Section::make('Items')
                    ->schema([
                        TextEntry::make('items')
                            ->label('Detalle')
                            ->formatStateUsing(function ($record) {
                                return $record->items->map(function ($item) use ($record) {
                                    return "{$item->quantity} x {$item->name} — " . number_format($item->total_price, 2) . " {$record->currency}";
                                })->join("\n");
                            })
                            ->extraAttributes(['style' => 'white-space: pre-line;']),
                    ]),
            ]);
    }

    protected static function attributionSnapshot($record): array
    {
        if (! $record) {
            return [];
        }

        $cacheKey = (string) ($record->getKey() ?? spl_object_id($record));

        return static::$attributionCache[$cacheKey]
            ??= app(AnalyticsInsightsService::class)->orderAttribution($record);
    }

    protected static function attributionSource($record): string
    {
        $snapshot = static::attributionSnapshot($record);
        $utmSource = trim((string) ($record->utm_source ?? ''));
        $utmMedium = trim((string) ($record->utm_medium ?? ''));
        $referrer = trim((string) data_get($record->metadata, 'referrer'));

        if ($utmSource !== '') {
            return trim($utmSource . ($utmMedium !== '' ? ' / ' . $utmMedium : ''));
        }

        if (($snapshot['source_label'] ?? null) && $snapshot['source_label'] !== 'direct') {
            return (string) $snapshot['source_label'];
        }

        if ($referrer !== '') {
            return $referrer;
        }

        return 'Directo';
    }

    protected static function attributionDiagnosis($record): string
    {
        $utmSource = Str::lower(trim((string) ($record->utm_source ?? '')));
        $utmMedium = Str::lower(trim((string) ($record->utm_medium ?? '')));
        $utmCampaign = Str::lower(trim((string) ($record->utm_campaign ?? '')));
        $referrer = Str::lower(trim((string) data_get($record->metadata, 'referrer')));
        $fbc = trim((string) data_get($record->metadata, 'fbc'));

        $socialContext = trim($utmSource . ' ' . $utmCampaign . ' ' . $referrer);
        $hasPaidSignals = $fbc !== ''
            || preg_match('/paid|cpc|ppc|ads|adset|campaign|display|remarketing|retargeting|paid-social/', $utmMedium) === 1;

        if ($hasPaidSignals) {
            if (preg_match('/instagram|ig\b|facebook|meta/', $socialContext) === 1) {
                return 'Probablemente anuncio de Instagram/Meta';
            }

            return 'Probablemente anuncio etiquetado';
        }

        if (preg_match('/instagram|ig\b/', $socialContext) === 1) {
            return 'Instagram orgánico o enlace compartido';
        }

        if ($utmSource !== '') {
            return 'Campaña etiquetada sin señal clara de pago';
        }

        if ($referrer !== '') {
            return 'Referencia web';
        }

        return 'Directo o sin atribución capturada';
    }
}
