<!DOCTYPE html>
<html lang="es" class="overflow-x-hidden">
<head>
    @php
        $dbPixelId = null;

        if (\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
            $dbPixelId = \App\Models\SiteSetting::metaPixelId();
        }

        $resolvedPixelId = filled($dbPixelId) ? $dbPixelId : config('meta-pixel.id');
        $pixelEnabled = filled($resolvedPixelId) || config('meta-pixel.enabled');
        $routeName = request()->route()?->getName() ?? 'unknown';
        $pageType = match (true) {
            request()->routeIs('home') => 'landing',
            request()->routeIs('events.show') => 'event',
            request()->routeIs('customers.login') => 'customer_login',
            request()->routeIs('customers.portal') => 'customer_portal',
            request()->routeIs('guestlist.*') => 'guest_list',
            request()->routeIs('tickets.success') => 'purchase_success',
            request()->routeIs('tickets.pending') => 'purchase_pending',
            request()->routeIs('tickets.failure') => 'purchase_failure',
            request()->routeIs('tickets.*') => 'ticketing',
            default => 'site',
        };
        $analyticsConfig = [
            'enabled' => config('analytics.enabled'),
            'endpoint' => route('analytics.collect'),
            'sampleRate' => config('analytics.sample_rate'),
            'sessionTimeout' => config('analytics.session_timeout'),
            'trackClicks' => config('analytics.track_clicks'),
            'trackForms' => config('analytics.track_forms'),
            'trackEngagement' => config('analytics.track_engagement'),
            'presence' => [
                'heartbeatIntervalSeconds' => config('analytics.presence.heartbeat_interval_seconds'),
                'activeWindowSeconds' => config('analytics.presence.active_window_seconds'),
            ],
        ];
        $pixelConfig = [
            'enabled' => $pixelEnabled,
            'id' => $resolvedPixelId,
            'autoTrack' => config('meta-pixel.auto_track'),
            'trackPageView' => config('meta-pixel.track_pageview'),
        ];
        $pageConfig = [
            'type' => $pageType,
            'name' => $routeName,
            'title' => trim($__env->yieldContent('title', 'REBOLLEDO | Zal Marina · Progreso, Yucatán')),
            'path' => request()->getPathInfo(),
            'url' => url()->current(),
        ];
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'REBOLLEDO | Zal Marina · Progreso, Yucatán')</title>
    <meta name="description" content="@yield('meta_description', 'Rebolledo en Zal Marina, Progreso. Registro y accesos consumibles para el evento. Fecha, lineup y reserva en zalmarina.party')">
    <meta property="og:title" content="@yield('og_title', 'REBOLLEDO | Zal Marina')">
    <meta property="og:description" content="@yield('og_description', 'Rebolledo en Zal Marina, Progreso (Yucatán). Música electrónica, disco y techno al atardecer. Registro gratuito o acceso consumible en alimentos y bebidas. Mesas premium y VIP.')">
    <meta property="og:image" content="@yield('og_image', url(asset('images/og-default.jpg')))">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('og_url', route('home'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'REBOLLEDO | Zal Marina')">
    <meta name="twitter:description" content="@yield('og_description', 'Rebolledo en Zal Marina, Progreso (Yucatán). Música electrónica, disco y techno al atardecer. Registro gratuito o acceso consumible.')">
    <meta name="twitter:image" content="@yield('og_image', url(asset('images/og-default.jpg')))">
    <link rel="canonical" href="@yield('canonical_url', route('home'))">
    <meta name="theme-color" content="#1B82A4">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        window.LapsiqueAnalytics = @json($analyticsConfig);
        window.LapsiquePixel = @json($pixelConfig);
        window.LapsiquePage = @json($pageConfig);
        window.__lapsiqueTrackerQueue = window.__lapsiqueTrackerQueue || [];
        window.__lapsiquePixelQueue = window.__lapsiquePixelQueue || [];

        window.LapsiqueTracker = window.LapsiqueTracker || {
            getContext: function () {
                return window.LapsiqueTrackingContext || {};
            },
            track: function (name, options) {
                window.__lapsiqueTrackerQueue.push({
                    method: 'track',
                    name: name,
                    options: options || {},
                });
            },
            trackPageview: function (options) {
                window.__lapsiqueTrackerQueue.push({
                    method: 'trackPageview',
                    options: options || {},
                });
            },
            syncForms: function () {
                window.__lapsiqueTrackerQueue.push({
                    method: 'syncForms',
                    options: {},
                });
            },
        };

        window.trackMetaPixel = window.trackMetaPixel || function (eventName, payload) {
            window.__lapsiquePixelQueue.push({
                method: 'track',
                eventName: eventName,
                payload: payload || {},
            });
        };

        window.trackMetaPixelCustom = window.trackMetaPixelCustom || function (eventName, payload) {
            window.__lapsiquePixelQueue.push({
                method: 'trackCustom',
                eventName: eventName,
                payload: payload || {},
            });
        };
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('structured_data')
</head>
<body class="min-h-screen antialiased overflow-x-hidden" data-page-type="{{ $pageType }}" data-route-name="{{ $routeName }}">
    @if ($pixelEnabled && $resolvedPixelId)
        <noscript>
            <img
                height="1"
                width="1"
                style="display:none"
                src="https://www.facebook.com/tr?id={{ urlencode((string) $resolvedPixelId) }}&ev=PageView&noscript=1"
                alt=""
            >
        </noscript>
    @endif
    @php
        $hideNavbar = trim($__env->yieldContent('hide_navbar')) === '1';
        $minimalFooter = trim($__env->yieldContent('minimal_footer')) === '1';
    @endphp

    @if (! $hideNavbar)
        {{-- Navigation: sobre cover = texto blanco; al salir = texto azul marino (JS actualiza .nav--over-dark / .nav--over-light) --}}
        <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 nav--over-dark">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
                <a href="{{ route('home') }}" class="nav-link nav-link--brand font-semibold tracking-tight">
                    Zal Marina
                </a>
                <div class="hidden items-center gap-8 md:flex">
                    @if(request()->routeIs('customers.login'))
                        <a href="{{ route('home') }}" class="nav-link">Inicio</a>
                    @else
                        <a href="#artista" class="nav-link">Artista</a>
                        <a href="#lineup" class="nav-link">Line Up</a>
                        <a href="#venue" class="nav-link">Venue</a>
                        <a href="{{ route('customers.login') }}" aria-label="Ver mis tickets" title="Ver mis tickets" class="nav-link nav-link--tickets flex items-center gap-2 rounded-full px-3 py-2 transition-all duration-200">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                            <span class="text-xs font-semibold uppercase tracking-widest nav-link--tickets-label hidden sm:inline">Mis tickets</span>
                        </a>
                        <a href="#reservaciones" class="btn btn-primary py-2 px-5 text-[0.65rem]">Reservar</a>
                    @endif
                </div>
                @if(request()->routeIs('customers.login'))
                <div class="flex items-center gap-2 md:hidden">
                    <a href="{{ route('home') }}" class="nav-link text-sm font-medium">Inicio</a>
                </div>
                @else
                <div class="flex items-center gap-2 md:hidden">
                    <a href="{{ route('customers.login') }}" aria-label="Ver mis tickets" title="Ver mis tickets" class="nav-link nav-link--tickets flex items-center gap-2 rounded-full px-3 py-2 transition-all duration-200">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        <span class="text-xs font-semibold uppercase tracking-widest nav-link--tickets-label">Mis tickets</span>
                    </a>
                    <a href="#reservaciones" class="btn btn-primary py-2 px-5 text-[0.65rem]">Reservar</a>
                </div>
                @endif
            </div>
        </nav>
        <script>
        (function() {
            var nav = document.getElementById('navbar');
            if (!nav) return;
            var threshold = Math.min(520, window.innerHeight * 0.6);
            function update() {
                var y = window.scrollY || document.documentElement.scrollTop;
                threshold = Math.min(520, window.innerHeight * 0.6);
                var overDark = y < threshold;
                nav.classList.toggle('nav--over-dark', overDark);
                nav.classList.toggle('nav--over-light', !overDark);
            }
            update();
            window.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update);
        })();
        </script>
    @endif

    <main class="overflow-x-hidden w-full">
        @yield('content')
    </main>

    {{-- Footer --}}
    @if ($minimalFooter)
        <footer class="bg-[#071E2A] text-white py-8">
            <div class="mx-auto max-w-6xl px-6 text-center space-y-3">
                <p class="text-[11px] uppercase tracking-[0.24em] text-white/45">Evento producido por</p>
                <p class="display text-2xl font-semibold text-white">TRASCENDENTAL</p>
                <a href="https://instagram.com/trascendentalby" target="_blank" rel="noopener noreferrer" class="block text-sm text-white/70 hover:text-white transition-colors">@trascendentalby</a>
                <a href="mailto:Trascendentalby@gmail.com" class="block text-sm text-white/70 hover:text-white transition-colors">Trascendentalby@gmail.com</a>
            </div>
        </footer>
    @else
    <footer class="bg-[#071E2A] text-white">
        <div class="mx-auto max-w-6xl px-6 py-12 text-center">
            <div class="space-y-3">
                <p class="text-[11px] uppercase tracking-[0.24em] text-white/45">Evento producido por</p>
                <p class="display text-3xl font-semibold text-white">TRASCENDENTAL</p>
                <a href="https://instagram.com/trascendentalby" target="_blank" rel="noopener noreferrer" class="block text-sm text-white/70 hover:text-white transition-colors">@trascendentalby</a>
                <a href="mailto:Trascendentalby@gmail.com" class="block text-sm text-white/70 hover:text-white transition-colors">Trascendentalby@gmail.com</a>
            </div>
        </div>
    </footer>
    @endif

    <script>
        // Smooth scroll for anchor links (Alpine not required for this)
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    const offset = 80;
                    const top = target.getBoundingClientRect().top + window.scrollY - offset;
                    window.scrollTo({ top, behavior: 'smooth' });
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
