@extends('emails.layout')

@section('title', 'Bienvenido a Zal Marina')

@section('content')
    <div style="text-align: center; padding: 10px 0 24px;">
        <h2 style="color: #071E2A; margin: 0 0 8px; font-size: 26px; letter-spacing: 0.04em; font-weight: 700;">
            Bienvenido a Zal Marina
        </h2>
        <p style="color: #1B82A4; margin: 0; font-size: 13px; letter-spacing: 0.18em; text-transform: uppercase; font-weight: 600;">
            Experiencias frente al mar
        </p>
    </div>

    <p style="color: #1A2D3D; font-size: 16px; margin: 0 0 16px;">
        ¡Hola <strong style="color: #071E2A;">{{ $customer->name }}</strong>!
    </p>

    <p style="color: #1A2D3D; margin: 0 0 20px;">
        Nos alegra que seas parte de Zal Marina. Somos un restaurante y espacio de experiencias único
        frente al mar en Progreso, Yucatán — donde la música electrónica, la coctelería y la gastronomía
        se encuentran al atardecer.
    </p>

    {{-- Beneficios --}}
    <div class="card" style="background-color: #EEF7FB; border: 1px solid #A3D4EA; border-radius: 12px; padding: 24px; margin: 24px 0;">
        <h3 style="margin: 0 0 16px; color: #0B3749; font-size: 15px; letter-spacing: 0.08em; text-transform: uppercase;">
            Qué encontrarás aquí
        </h3>
        <p style="color: #1A2D3D; margin: 8px 0; padding-left: 4px; border-left: 3px solid #3BA0C5; padding-left: 12px;">
            Eventos de música electrónica, disco y techno al atardecer
        </p>
        <p style="color: #1A2D3D; margin: 8px 0; padding-left: 12px; border-left: 3px solid #3BA0C5;">
            Los mejores DJs y artistas de la escena nacional e internacional
        </p>
        <p style="color: #1A2D3D; margin: 8px 0; padding-left: 12px; border-left: 3px solid #3BA0C5;">
            Acceso anticipado a tickets y guest list exclusiva
        </p>
        <p style="color: #1A2D3D; margin: 8px 0; padding-left: 12px; border-left: 3px solid #3BA0C5;">
            Coctelería y cocina de autor frente al Golfo de México
        </p>
    </div>

    <div style="text-align: center; margin: 28px 0;">
        <a href="{{ route('events.index') }}" style="display: inline-block; padding: 13px 32px; background: #1B82A4; color: #ffffff; text-decoration: none; border-radius: 999px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px;">
            Ver próximos eventos
        </a>
    </div>

    <p style="color: #1A2D3D;">
        ¿Quieres estar en nuestra guest list? Regístrate en nuestros eventos y recibe tu confirmación directa.
    </p>

    <p style="margin-top: 28px; color: #1A2D3D;">
        <strong style="color: #0B3749;">¡Nos vemos frente al mar! 🌊</strong><br>
        <span style="color: #6B7F8E; font-size: 14px;">El equipo de ZAL MARINA</span>
    </p>
@endsection
