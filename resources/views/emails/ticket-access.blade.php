@extends('emails.layout')

@section('title', 'Tu Acceso a Zal Marina')

@section('content')
    <div style="text-align: center; padding: 10px 0 24px;">
        <h2 style="color: #071E2A; margin: 0 0 8px; font-size: 26px; letter-spacing: 0.04em; font-weight: 700;">
            Tu acceso está listo
        </h2>
        <p style="color: #1B82A4; margin: 0; font-size: 13px; letter-spacing: 0.18em; text-transform: uppercase; font-weight: 600;">
            Zal Marina · Progreso, Yucatán
        </p>
    </div>

    <p style="color: #1A2D3D; font-size: 16px; margin: 0 0 16px;">
        Hola <strong style="color: #071E2A;">{{ $attendee->name ?? 'amig@' }}</strong>,
    </p>

    <p style="color: #1A2D3D; margin: 0 0 20px;">
        Aquí está tu entrada para <strong style="color: #0B3749;">{{ $event?->title }}</strong>.
        Guarda este email y preséntalo en la entrada.
    </p>

    {{-- Detalles del ticket --}}
    <div class="card" style="background-color: #EEF7FB; border: 1px solid #A3D4EA; border-radius: 12px; padding: 24px; margin: 24px 0;">
        <h3 style="margin: 0 0 16px; color: #0B3749; font-size: 15px; letter-spacing: 0.08em; text-transform: uppercase;">
            Detalles del ticket
        </h3>
        @if($product)
            <p style="color: #1A2D3D; margin: 8px 0;">
                <span style="color: #1B82A4; font-weight: 600;">Tipo</span> &nbsp; {{ $product->name }}
            </p>
        @endif
        @if($event?->starts_at)
            <p style="color: #1A2D3D; margin: 8px 0;">
                <span style="color: #1B82A4; font-weight: 600;">Fecha</span> &nbsp;
                {{ ucfirst($event->starts_at->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY')) }}
            </p>
        @endif
        @if($event?->venue)
            <p style="color: #1A2D3D; margin: 8px 0;">
                <span style="color: #1B82A4; font-weight: 600;">Lugar</span> &nbsp; {{ $event->venue }}
            </p>
        @endif
    </div>

    {{-- QR --}}
    <div class="card-beige" style="background-color: #FDFAF6; border: 1px solid #DED2BB; border-radius: 12px; padding: 24px; margin: 24px 0; text-align: center;">
        <h3 style="margin: 0 0 8px; color: #0B3749; font-size: 15px; letter-spacing: 0.08em; text-transform: uppercase;">
            Tu QR de acceso
        </h3>
        <p style="margin: 0 0 20px; color: #6B7F8E; font-size: 14px;">
            Presenta este QR en la entrada. El staff lo escaneará para darte acceso.
        </p>
        <div style="display: inline-block; padding: 14px; background-color: #ffffff; border-radius: 14px; border: 1px solid #DED2BB; box-shadow: 0 2px 8px rgba(7,30,42,0.08);">
            <a href="{{ $checkInUrl }}" style="display: block;">
                <img src="{{ $checkInQrUrl }}" alt="QR de Acceso" style="display: block; width: 200px; height: 200px; border-radius: 8px;">
            </a>
        </div>
        <p style="margin: 14px 0 4px; font-size: 13px; color: #6B7F8E;">
            Código de acceso: <strong style="color: #0B3749; letter-spacing: 0.1em;">{{ $checkInCode }}</strong>
        </p>
        <p style="margin: 4px 0 0; font-size: 12px; color: #9AB8C8;">
            ¿No ves el QR? <a href="{{ $checkInUrl }}" style="color: #1B82A4; text-decoration: underline;">Abre tu pase aquí</a>
        </p>
        <div style="margin-top: 20px;">
            <a href="{{ $checkInUrl }}" style="display: inline-block; padding: 13px 32px; background: #1B82A4; color: #ffffff; text-decoration: none; border-radius: 999px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px;">
                Abrir pase de acceso
            </a>
        </div>
    </div>

    <div style="text-align: center; margin: 28px 0 8px;">
        <a href="{{ $eventUrl }}" style="display: inline-block; padding: 13px 32px; background: #1B82A4; color: #ffffff; text-decoration: none; border-radius: 999px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px;">
            Ver detalles del evento
        </a>
    </div>

    <p style="color: #1A2D3D; margin-top: 24px;">
        También adjuntamos tu pase en PDF para que lo tengas siempre a mano.
    </p>

    <p style="color: #6B7F8E; font-size: 14px;">El equipo de ZAL MARINA</p>
@endsection
