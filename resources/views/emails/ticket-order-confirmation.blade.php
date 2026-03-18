@extends('emails.layout')

@section('title', 'Confirmación de Compra')

@section('content')
    <div style="text-align: center; padding: 10px 0 24px;">
        <h2 style="color: #071E2A; margin: 0 0 8px; font-size: 26px; letter-spacing: 0.04em; font-weight: 700;">
            ¡Compra confirmada!
        </h2>
        <p style="color: #1B82A4; margin: 0; font-size: 13px; letter-spacing: 0.18em; text-transform: uppercase; font-weight: 600;">
            {{ $containsTable ? 'Tu mesa está confirmada' : 'Tus entradas están aseguradas' }}
        </p>
    </div>

    <p style="color: #1A2D3D; font-size: 16px; margin: 0 0 16px;">
        Hola <strong style="color: #071E2A;">{{ $order->buyer_name ?? 'amig@' }}</strong>,
    </p>

    <p style="color: #1A2D3D; margin: 0 0 20px;">
        Tu pago se registró correctamente para <strong style="color: #0B3749;">{{ $event?->title }}</strong>.
        A continuación te dejamos el resumen de tu compra.
    </p>

    @if($containsTable)
        <div style="background-color: #EEF7FB; border-left: 4px solid #1B82A4; padding: 14px 18px; border-radius: 0 8px 8px 0; margin: 24px 0;">
            <p style="margin: 0; color: #1A2D3D; font-size: 14px;">
                <strong style="color: #0B3749;">Tus accesos ya están listos:</strong>
                Los accesos se encuentran dentro del PDF adjunto y cada uno incluye un QR individual.
            </p>
        </div>
    @endif

    {{-- Resumen de compra --}}
    <div class="card" style="background-color: #EEF7FB; border: 1px solid #A3D4EA; border-radius: 12px; padding: 24px; margin: 24px 0;">
        <h3 style="margin: 0 0 16px; color: #0B3749; font-size: 15px; letter-spacing: 0.08em; text-transform: uppercase;">
            Resumen de compra
        </h3>
        @foreach ($items as $item)
            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid rgba(163, 212, 234, 0.4);">
                <span style="color: #1A2D3D; font-weight: 600;">{{ $item->name }}</span>
                <span style="color: #6B7F8E;">{{ $item->quantity }} × {{ number_format($item->unit_price, 2) }} {{ $order->currency }}</span>
            </div>
        @endforeach
        <div style="margin-top: 14px; padding-top: 10px; border-top: 2px solid #1B82A4;">
            <span style="color: #0B3749; font-weight: 700; font-size: 16px;">Total: {{ number_format($order->total, 2) }} {{ $order->currency }}</span>
        </div>
    </div>

    @if($containsTable)
        <div class="card-beige" style="background-color: #FDFAF6; border: 1px solid #DED2BB; border-radius: 12px; padding: 24px; margin: 24px 0;">
            <h3 style="margin: 0 0 10px; color: #0B3749; font-size: 15px; letter-spacing: 0.08em; text-transform: uppercase;">
                Gestiona tu mesa
            </h3>
            <p style="margin: 0 0 18px; color: #6B7F8E; font-size: 14px;">
                Si quieres asignar nombres a los integrantes o completar el registro después, puedes hacerlo
                desde tu compra cuando quieras.
            </p>
            <div style="text-align: center; margin-top: 18px;">
                <a href="{{ $manageUrl }}" style="display: inline-block; padding: 13px 32px; background: #1B82A4; color: #ffffff; text-decoration: none; border-radius: 999px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px;">
                    Gestionar compra
                </a>
            </div>
        </div>
    @else
        <div class="card-beige" style="background-color: #FDFAF6; border: 1px solid #DED2BB; border-radius: 12px; padding: 24px; margin: 24px 0;">
            <h3 style="margin: 0 0 10px; color: #0B3749; font-size: 15px; letter-spacing: 0.08em; text-transform: uppercase;">
                Registra a los asistentes
            </h3>
            <p style="margin: 0 0 18px; color: #6B7F8E; font-size: 14px;">
                Para enviar los accesos con QR, registra a todos los asistentes. Si compraste una mesa
                o multipase puedes hacerlo por partes.
            </p>
            <div style="text-align: center; margin-top: 18px;">
                <a href="{{ $manageUrl }}" style="display: inline-block; padding: 13px 32px; background: #1B82A4; color: #ffffff; text-decoration: none; border-radius: 999px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px;">
                    Gestionar compra
                </a>
            </div>
        </div>
    @endif

    @if($event && $event->starts_at)
        <p style="color: #1A2D3D;">
            Fecha del evento: <strong style="color: #0B3749;">{{ ucfirst($event->starts_at->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY')) }}</strong>
        </p>
    @endif

    <div style="background-color: #EEF7FB; border-left: 4px solid #1B82A4; padding: 14px 18px; border-radius: 0 8px 8px 0; margin: 24px 0;">
        <p style="margin: 0; color: #1A2D3D; font-size: 14px;">
            <strong style="color: #0B3749;">Recuerda:</strong>
            {{ $containsTable
                ? 'Guarda el PDF adjunto: ahí encontrarás los QR individuales de la mesa y podrás compartirlos con tus invitados.'
                : 'Cada asistente recibirá su QR personal en cuanto los registres. Guarda este email para referencias futuras.' }}
        </p>
    </div>

    <p style="margin-top: 28px; color: #1A2D3D;">
        Gracias por ser parte de la experiencia Zal Marina.<br>
        <strong style="color: #0B3749;">¡Nos vemos frente al mar! 🌊</strong>
    </p>
    <p style="color: #6B7F8E; font-size: 14px;">El equipo de ZAL MARINA</p>
@endsection
