@extends('emails.layout')

@section('title', 'Recordatorio — Zal Marina')

@section('content')
    <div style="text-align: center; padding: 10px 0 24px;">
        <h2 style="color: #071E2A; margin: 0 0 8px; font-size: 26px; letter-spacing: 0.04em; font-weight: 700;">
            ¡Ya casi es hora!
        </h2>
        <p style="color: #1B82A4; margin: 0; font-size: 13px; letter-spacing: 0.18em; text-transform: uppercase; font-weight: 600;">
            Tu evento en Zal Marina se acerca
        </p>
    </div>

    <p style="color: #1A2D3D; font-size: 16px; margin: 0 0 16px;">
        Hola <strong style="color: #071E2A;">{{ $customer->name }}</strong>,
    </p>

    <p style="color: #1A2D3D; font-size: 16px; margin: 0 0 20px;">
        <strong style="color: #0B3749;">{{ $event->title }}</strong> comienza en
        <span style="color: #1B82A4; font-weight: 700;">{{ $hoursBeforeEvent }} horas</span>.
        ¡Prepárate para una experiencia frente al mar que no olvidarás!
    </p>

    {{-- Info del evento --}}
    <div class="card" style="background-color: #EEF7FB; border: 1px solid #A3D4EA; border-radius: 12px; padding: 24px; margin: 24px 0;">
        <h3 style="margin: 0 0 16px; color: #0B3749; font-size: 15px; letter-spacing: 0.08em; text-transform: uppercase;">
            Información del evento
        </h3>

        @if($event->starts_at)
            <p style="color: #1A2D3D; margin: 8px 0;">
                <span style="color: #1B82A4; font-weight: 600;">Cuándo</span> &nbsp;
                {{ ucfirst($event->starts_at->locale('es')->isoFormat('dddd, D [de] MMMM')) }}
            </p>
            <p style="color: #1A2D3D; margin: 8px 0;">
                <span style="color: #1B82A4; font-weight: 600;">Hora</span> &nbsp; {{ $event->starts_at->format('H:i') }} hrs
            </p>
        @endif

        @if($event->venue)
            <p style="color: #1A2D3D; margin: 8px 0;">
                <span style="color: #1B82A4; font-weight: 600;">Dónde</span> &nbsp; {{ $event->venue }}
            </p>
        @endif

        @if($event->city)
            <p style="color: #1A2D3D; margin: 8px 0;">
                <span style="color: #1B82A4; font-weight: 600;">Ciudad</span> &nbsp; {{ $event->city }}
            </p>
        @endif

        <div style="margin-top: 14px; padding-top: 12px; border-top: 1px solid #A3D4EA;">
            <span style="color: #6B7F8E; font-size: 13px;">Tu estado en guest list:</span>
            <span style="display: inline-block; margin-left: 8px; background-color: #1B82A4; color: #ffffff; font-size: 11px; font-weight: 700; letter-spacing: 0.1em; padding: 3px 10px; border-radius: 999px; text-transform: uppercase;">
                {{ strtoupper($guestListEntry->status ?? 'CONFIRMADO') }}
            </span>
        </div>
    </div>

    <div style="text-align: center; margin: 28px 0;">
        <a href="{{ $eventUrl }}" style="display: inline-block; padding: 13px 32px; background: #1B82A4; color: #ffffff; text-decoration: none; border-radius: 999px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px;">
            Ver mapa y detalles
        </a>
    </div>

    {{-- Checklist --}}
    <div class="card-beige" style="background-color: #FDFAF6; border: 1px solid #DED2BB; border-radius: 12px; padding: 20px; margin: 24px 0;">
        <h4 style="color: #0B3749; margin: 0 0 12px; font-size: 14px; letter-spacing: 0.06em; text-transform: uppercase;">
            Antes de salir, recuerda
        </h4>
        <p style="color: #1A2D3D; margin: 6px 0;">Llegar con 30 minutos de anticipación</p>
        <p style="color: #1A2D3D; margin: 6px 0;">Traer identificación oficial</p>
        <p style="color: #1A2D3D; margin: 6px 0;">Llevar efectivo para bebidas</p>
        <p style="color: #1A2D3D; margin: 6px 0;">Cargar tu celular — necesitarás el QR</p>
        <p style="color: #1A2D3D; margin: 6px 0;">La guest list caduca a las 6:00 pm</p>
    </div>

    <p style="margin-top: 28px; color: #1A2D3D;">
        <strong style="color: #0B3749;">¡Nos vemos muy pronto en Zal Marina! 🌊🎧</strong>
    </p>

    <p style="color: #6B7F8E; font-size: 14px;">
        El equipo de ZAL MARINA
    </p>
@endsection
