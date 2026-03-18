<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ZAL MARINA')</title>
    <style>
        body {
            font-family: 'Space Grotesk', 'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #1A2D3D;
            background-color: #F7F0E6;
            margin: 0;
            padding: 0;
        }
        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .email-header {
            background-color: #071E2A;
            padding: 28px 30px 22px;
            text-align: center;
            border-bottom: 3px solid #1B82A4;
        }
        .email-header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 28px;
            letter-spacing: 0.22em;
        }
        .email-body {
            padding: 36px 30px;
            background-color: #ffffff;
        }
        .email-footer {
            background-color: #071E2A;
            padding: 24px 20px;
            text-align: center;
            font-size: 12px;
            color: #C5D9E3;
            border-top: 3px solid #1B82A4;
        }
        .button {
            display: inline-block;
            padding: 13px 32px;
            background: #1B82A4;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 999px;
            font-weight: 600;
            margin: 20px 0;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            font-size: 12px;
        }
        .button:hover {
            background: #156884;
            opacity: 1;
        }
        .card {
            background-color: #EEF7FB;
            border: 1px solid #A3D4EA;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        }
        .card-beige {
            background-color: #FDFAF6;
            border: 1px solid #DED2BB;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        }
        .social-links {
            margin: 16px 0;
        }
        .social-links a {
            color: #A3D4EA;
            text-decoration: none;
            margin: 0 10px;
        }
        @media only screen and (max-width: 600px) {
            .email-body {
                padding: 24px 20px;
            }
        }
    </style>
</head>
<body style="margin: 0; padding: 20px 0; background-color: #F7F0E6; color: #1A2D3D; font-family: 'Space Grotesk', 'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.6;">
    @php($profileImageUrl = $profileImageUrl ?? null)
    <div class="email-wrapper" style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 4px; overflow: hidden; box-shadow: 0 2px 16px rgba(7,30,42,0.10);">
        <div class="email-header" style="background-color: #071E2A; padding: 28px 30px 22px; text-align: center; border-bottom: 3px solid #1B82A4;">
            @if($profileImageUrl)
                <img src="{{ $profileImageUrl }}" width="64" height="64" alt="ZAL MARINA" style="display: block; margin: 0 auto 14px; border-radius: 999px; border: 2px solid #1B82A4;" />
            @endif
            <h1 style="color: #ffffff; margin: 0; font-size: 26px; letter-spacing: 0.22em; font-weight: 700;">ZAL MARINA</h1>
            <p style="margin: 7px 0 0; color: #6BBAD8; font-size: 11px; letter-spacing: 0.2em; text-transform: uppercase;">
                Progreso, Yucatán · Experiencias frente al mar
            </p>
        </div>

        <div class="email-body" style="padding: 36px 30px; background-color: #ffffff; color: #1A2D3D;">
            @yield('content')
        </div>

        <div class="email-footer" style="background-color: #071E2A; padding: 24px 20px; text-align: center; font-size: 12px; color: #C5D9E3; border-top: 3px solid #1B82A4;">
            <div class="social-links" style="margin: 16px 0;">
                <a href="https://www.instagram.com/zalmarina.party/" style="color: #6BBAD8; text-decoration: none; margin: 0 10px;">Instagram</a>
                <span style="color: #3BA0C5;">·</span>
                <a href="{{ route('home') }}" style="color: #6BBAD8; text-decoration: none; margin: 0 10px;">Sitio oficial</a>
            </div>

            <p style="color: #9AB8C8; margin: 0 0 10px; font-size: 11px; letter-spacing: 0.08em; text-transform: uppercase;">
                ZAL MARINA · Progreso, Yucatán
            </p>

            <p style="color: #6B7F8E; margin: 0 0 10px; font-size: 11px;">
                <a href="{{ $unsubscribeUrl ?? '#' }}" style="color: #6B7F8E;">Cancelar suscripción</a>
            </p>

            <p style="font-size: 11px; color: #4A6070; margin: 0;">
                Este email fue enviado a {{ $recipientEmail ?? (isset($customer) ? $customer->email : '') }}<br>
                © {{ date('Y') }} ZAL MARINA. Todos los derechos reservados.
            </p>
        </div>
    </div>

    {{-- Tracking Pixel --}}
    @if(isset($trackingPixelUrl))
        <img src="{{ $trackingPixelUrl }}" width="1" height="1" style="display:none;" alt="">
    @endif
</body>
</html>
