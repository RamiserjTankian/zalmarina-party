@extends('emails.layout')

@section('title', 'Acceso a tu portal — Zal Marina')

@section('content')
    <div style="text-align: center; padding: 10px 0 24px;">
        <h2 style="color: #071E2A; margin: 0 0 8px; font-size: 26px; letter-spacing: 0.04em; font-weight: 700;">
            Tu portal está listo
        </h2>
        <p style="color: #1B82A4; margin: 0; font-size: 13px; letter-spacing: 0.18em; text-transform: uppercase; font-weight: 600;">
            Accede a tus tickets y QR
        </p>
    </div>

    <p style="color: #1A2D3D; font-size: 16px; margin: 0 0 16px;">
        Hola <strong style="color: #071E2A;">{{ $customer->name ?? 'amig@' }}</strong>,
    </p>

    @if ($order?->event)
        <p style="color: #1A2D3D; margin: 0 0 20px;">
            Tu compra de <strong style="color: #0B3749;">{{ $order->event->title }}</strong> ya está confirmada.
            Desde tu portal puedes consultar tus tickets, descargar QR y gestionar guest lists.
        </p>
    @else
        <p style="color: #1A2D3D; margin: 0 0 20px;">
            Hemos creado tu acceso al portal de Zal Marina. Desde aquí podrás consultar tus tickets,
            descargar QR y gestionar tus guest lists.
        </p>
    @endif

    {{-- Credenciales --}}
    <div class="card" style="background-color: #EEF7FB; border: 1px solid #A3D4EA; border-radius: 12px; padding: 24px; margin: 24px 0;">
        <h3 style="margin: 0 0 16px; color: #0B3749; font-size: 15px; letter-spacing: 0.08em; text-transform: uppercase;">
            Datos de acceso
        </h3>
        <p style="color: #1A2D3D; margin: 8px 0;">
            <span style="color: #1B82A4; font-weight: 600;">Usuario</span> &nbsp;
            <strong style="color: #0B3749;">{{ $customer->email }}</strong>
        </p>
        <p style="color: #1A2D3D; margin: 8px 0;">
            <span style="color: #1B82A4; font-weight: 600;">Contraseña temporal</span> &nbsp;
            <strong style="color: #0B3749; letter-spacing: 0.08em;">{{ $temporaryPassword }}</strong>
        </p>
        <p style="color: #6B7F8E; font-size: 12px; margin-top: 14px; padding-top: 12px; border-top: 1px solid #A3D4EA;">
            Guarda estos datos. Te recomendamos cambiar la contraseña después de tu primer acceso.
        </p>
    </div>

    <div style="text-align: center; margin: 28px 0;">
        <a href="{{ $loginUrl }}" style="display: inline-block; padding: 13px 32px; background: #1B82A4; color: #ffffff; text-decoration: none; border-radius: 999px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px;">
            Ir a mi portal
        </a>
    </div>

    @if ($manageOrderUrl)
        <div style="text-align: center; margin-bottom: 24px;">
            <a href="{{ $manageOrderUrl }}" style="display: inline-block; padding: 11px 28px; background: transparent; color: #1B82A4; text-decoration: none; border-radius: 999px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px; border: 2px solid #1B82A4;">
                Gestionar esta compra
            </a>
        </div>
    @endif

    <p style="color: #6B7F8E; font-size: 14px; margin-top: 8px;">El equipo de ZAL MARINA</p>
@endsection
