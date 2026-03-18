@extends('emails.layout')

@section('title', 'Newsletter · ZAL MARINA')

@section('content')
    <p style="color: #1A2D3D; font-size: 16px; margin: 0 0 20px;">
        ¡Hola <strong style="color: #071E2A;">{{ $customer->name ?? 'amig@' }}</strong>!
    </p>

    <div style="margin: 20px 0; color: #1A2D3D; line-height: 1.7;">
        {!! $emailContent !!}
    </div>

    @if($buttonUrl && $buttonText)
    <div style="text-align: center; margin: 32px 0;">
        <a href="{{ $buttonUrl }}" style="display: inline-block; padding: 13px 32px; background: #1B82A4; color: #ffffff; text-decoration: none; border-radius: 999px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.15em; font-size: 12px;">
            {{ $buttonText }}
        </a>
    </div>
    @endif

    <p style="color: #6B7F8E; font-size: 14px; margin-top: 30px;">
        El equipo de ZAL MARINA
    </p>

    <!-- Tracking Pixel -->
    <img src="{{ $trackingPixelUrl }}" width="1" height="1" style="display: none;" alt="" />
@endsection
