@extends('emails.layout')

@section('title', 'Bienvenido a Zal Marina')

@section('content')
    {{-- Hero de bienvenida --}}
    <div style="text-align: center; padding: 10px 0 24px;">
        <h2 style="color: #071E2A; margin: 0 0 8px; font-size: 26px; letter-spacing: 0.04em; font-weight: 700;">
            Bienvenido a Zal Marina
        </h2>
        <p style="color: #1B82A4; margin: 0; font-size: 13px; letter-spacing: 0.18em; text-transform: uppercase; font-weight: 600;">
            Tu lugar está confirmado
        </p>
    </div>

    <p style="color: #1A2D3D; font-size: 16px; margin: 0 0 16px;">
        Hola <strong style="color: #071E2A;">{{ $customer->name }}</strong>,
    </p>

    <p style="color: #1A2D3D; margin: 0 0 20px;">
        Nos alegra mucho tenerte en la lista para <strong style="color: #0B3749;">{{ $event->title }}</strong>.
        Zal Marina es un espacio único frente al mar en Progreso, Yucatán — donde la música, la gastronomía
        y el ambiente se fusionan para crear experiencias que no se olvidan.
    </p>

    {{-- Detalles del evento --}}
    <div class="card" style="background-color: #EEF7FB; border: 1px solid #A3D4EA; border-radius: 12px; padding: 24px; margin: 24px 0;">
        <h3 style="margin: 0 0 16px; color: #0B3749; font-size: 15px; letter-spacing: 0.08em; text-transform: uppercase;">
            Detalles del evento
        </h3>

        @if($event->headline)
            <p style="font-size: 15px; color: #156884; font-style: italic; margin: 0 0 14px; border-left: 3px solid #3BA0C5; padding-left: 12px;">
                {{ $event->headline }}
            </p>
        @endif

        @if($event->starts_at)
            <p style="color: #1A2D3D; margin: 8px 0;">
                <span style="color: #1B82A4; font-weight: 600;">Fecha</span> &nbsp;
                {{ ucfirst($event->starts_at->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY')) }}
            </p>
            <p style="color: #1A2D3D; margin: 8px 0;">
                <span style="color: #1B82A4; font-weight: 600;">Apertura</span> &nbsp; 12:00 hrs
            </p>
        @endif

        @if($event->venue)
            <p style="color: #1A2D3D; margin: 8px 0;">
                <span style="color: #1B82A4; font-weight: 600;">Lugar</span> &nbsp; {{ $event->venue }}
            </p>
        @endif

        @if($event->city)
            <p style="color: #1A2D3D; margin: 8px 0;">
                <span style="color: #1B82A4; font-weight: 600;">Ciudad</span> &nbsp; {{ $event->city }}
            </p>
        @endif

        <div style="margin-top: 16px; padding-top: 14px; border-top: 1px solid #A3D4EA;">
            <p style="color: #1A2D3D; margin: 0 0 6px;">
                <span style="background-color: #1B82A4; color: #ffffff; font-size: 11px; font-weight: 700; letter-spacing: 0.1em; padding: 3px 10px; border-radius: 999px; text-transform: uppercase;">Confirmado</span>
            </p>
            <p style="color: #6B7F8E; font-size: 13px; margin: 10px 0 0;">
                La guest list caduca a las <strong style="color: #0B3749;">6:00 pm</strong>. Te recomendamos llegar antes.
            </p>
        </div>
    </div>

    {{-- QR de Check-in --}}
    <div class="card-beige" style="background-color: #FDFAF6; border: 1px solid #DED2BB; border-radius: 12px; padding: 24px; margin: 24px 0; text-align: center;">
        <h3 style="margin: 0 0 8px; color: #0B3749; font-size: 15px; letter-spacing: 0.08em; text-transform: uppercase;">
            Tu pase de entrada
        </h3>
        <p style="margin: 0 0 20px; color: #6B7F8E; font-size: 14px;">
            Muestra este QR en la entrada. El staff lo escaneará para darte acceso.
        </p>
        <p style="margin: -6px 0 20px; color: #6B7F8E; font-size: 13px;">
            Tu pase oficial va adjunto en PDF. Este acceso corresponde a <strong style="color: #0B3749;">guest list sin consumo</strong>; incluye unicamente la entrada al evento.
        </p>
        <div style="display: inline-block; padding: 14px; background-color: #ffffff; border-radius: 14px; border: 1px solid #DED2BB; box-shadow: 0 2px 8px rgba(7,30,42,0.08);">
            <a href="{{ $checkInUrl }}" style="display: block;">
                <img src="{{ $checkInQrUrl }}" alt="QR de entrada" style="display: block; width: 200px; height: 200px; border-radius: 8px;">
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
                Abrir mi pase
            </a>
        </div>
    </div>

    @if($event->description)
        <div style="margin: 24px 0;">
            <h4 style="color: #0B3749; margin: 0 0 8px; font-size: 14px; letter-spacing: 0.06em; text-transform: uppercase;">La experiencia</h4>
            <p style="color: #1A2D3D; margin: 0;">{{ Str::limit($event->description, 220) }}</p>
        </div>
    @endif

    <div style="text-align: center; margin: 28px 0 8px;">
        <a href="{{ $eventUrl }}" style="display: inline-block; padding: 13px 32px; background: #1B82A4; color: #ffffff; text-decoration: none; border-radius: 999px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px;">
            Ver detalles completos
        </a>
    </div>

    {{-- Tip --}}
    <div style="background-color: #EEF7FB; border-left: 4px solid #1B82A4; padding: 14px 18px; border-radius: 0 8px 8px 0; margin: 24px 0;">
        <p style="margin: 0; color: #1A2D3D; font-size: 14px;">
            <strong style="color: #0B3749;">Recuerda:</strong>
            Guarda este email — es tu acceso al evento. Trae identificación oficial y tu celular con carga.
        </p>
    </div>

    <p style="margin-top: 28px; color: #1A2D3D;">
        Cualquier duda estamos aquí para ayudarte.<br>
        <strong style="color: #0B3749;">¡Nos vemos en Zal Marina! 🌊</strong>
    </p>

    <p style="color: #6B7F8E; font-size: 14px; margin-top: 4px;">
        El equipo de ZAL MARINA
    </p>
@endsection
