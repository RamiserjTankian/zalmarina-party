@extends('layouts.site')

@section('hide_navbar', '1')

@php
    $coverUrl = $featuredEvent
        ? ($featuredEvent->getFirstMediaUrl('cover_horizontal', 'poster_horizontal')
            ?: $featuredEvent->getFirstMediaUrl('cover', 'cover_large')
            ?: $featuredEvent->getFirstMediaUrl('cover_vertical', 'poster_vertical'))
        : null;
    if ($coverUrl && !str_starts_with($coverUrl, 'http')) {
        $coverUrl = url($coverUrl);
    }
    $ogImage = url(asset('images/og-default.jpg'));
    $normalizeBio = function ($text) {
        if (!$text || !is_string($text)) return '';
        $text = trim($text);
        if ($text === '') return '';
        // Solo forzar mayúscula al inicio si el primer carácter es minúscula
        $first = mb_substr($text, 0, 1);
        if ($first === mb_strtolower($first)) {
            $text = mb_strtoupper($first) . mb_substr($text, 1);
        }
        // Capitalizar la primera letra después de punto, cierre de exclamación o interrogación
        $text = preg_replace_callback('/([.!?]\s+)([a-záéíóúñ])/u', fn ($m) => $m[1] . mb_strtoupper($m[2]), $text);
        return $text;
    };
@endphp

@php
    $heroBg = $coverUrl ?: 'https://images.unsplash.com/photo-1506157786151-b8491531f063?w=1920&q=80&fit=crop';

    // Flyer vertical para la sección de lineup
    $flayerVerticalUrl = $featuredEvent
        ? ($featuredEvent->getFirstMediaUrl('cover_vertical', 'poster_vertical')
            ?: $featuredEvent->getFirstMediaUrl('cover_vertical')
            ?: $featuredEvent->getFirstMediaUrl('cover', 'cover_large')
            ?: $coverUrl)
        : $coverUrl;
    if ($flayerVerticalUrl && !str_starts_with($flayerVerticalUrl, 'http')) {
        $flayerVerticalUrl = url($flayerVerticalUrl);
    }

    if ($flayerVerticalUrl && $featuredEvent) {
        $ogImage = rtrim($flayerVerticalUrl, '?') . '?v=' . $featuredEvent->updated_at->timestamp;
    } elseif ($coverUrl && $featuredEvent) {
        $ogImage = rtrim($coverUrl, '?') . '?v=' . $featuredEvent->updated_at->timestamp;
    } elseif ($flayerVerticalUrl) {
        $ogImage = $flayerVerticalUrl;
    } elseif ($coverUrl) {
        $ogImage = $coverUrl;
    }

    $orderedFeaturedLineupDjs = $featuredEvent?->djs?->values() ?? collect();

    $headlinerDj = $orderedFeaturedLineupDjs->first(fn ($dj) => $dj->pivot->role === 'headliner') ?? $orderedFeaturedLineupDjs->first();
    $artistPhoto = $headlinerDj?->getFirstMediaUrl('profile', 'card') ?: $headlinerDj?->getFirstMediaUrl('profile') ?: $coverUrl ?: asset('storage/5/rebolledo-7c447da4-3d54-42b4-8ca8-53877ea136a7.jpg');
    if ($artistPhoto && !str_starts_with($artistPhoto, 'http')) {
        $artistPhoto = url($artistPhoto);
    }
    $headlinerInstagramUrl = $headlinerDj?->instagram_handle ? 'https://instagram.com/' . ltrim($headlinerDj->instagram_handle, '@') : null;
    $headlinerSoundcloudUrl = $headlinerDj?->soundcloud_url ?: null;

    $eventDate = $featuredEvent?->starts_at?->format('d/m/Y') ?? '04/04/2026';
    $eventTime = $featuredEvent?->starts_at?->format('H:i') ?? '16:30';
    $eventVenue = $featuredEvent?->venue ?: 'Zal Marina';
    $eventTitle = $featuredEvent?->title ?? 'REBOLLEDO at Zal Marina';
    $eventHeadline = $featuredEvent?->headline;
    $eventDescription = $featuredEvent?->description ? \Illuminate\Support\Str::limit(strip_tags($featuredEvent->description), 280) : null;

    $title = $eventTitle . ' | Zal Marina';
    $artistName = $eventTitle ? \Illuminate\Support\Str::title(strtolower(explode(' ', trim($eventTitle))[0])) : 'Rebolledo';
    $metaDescShort = $artistName . ' en Zal Marina, Progreso. Registro y accesos consumibles. Fecha, lineup y reserva — zalmarina.party';
    $metaDescLong  = $artistName . ' en Zal Marina, Progreso (Yucatán). Música electrónica, disco y techno al atardecer. Registro gratuito o garantiza tu lugar con acceso consumible en alimentos y bebidas. Mesas premium y VIP. ' . $eventDate . '.';
    $description   = $metaDescShort;

    $hasTickets   = $featuredEvent && $featuredEvent->ticketProducts->isNotEmpty();
    $ticketsUrl   = $featuredEvent ? route('events.show', $featuredEvent) . '#tickets' : '#';
    $canRegister  = (bool) $featuredEvent;
    // Todos los productos activos para el modal de reservación directo
    $modalProducts = $featuredEvent ? $featuredEvent->ticketProducts->sortBy(fn ($p) => match($p->category) {
        'ticket'  => 0,
        'consumo' => 1,
        'table'   => 2,
        default   => 9,
    }) : collect();
    $hasErrors = isset($errors) && $errors->any();
@endphp

@section('title', $title)
@section('meta_description', $description)
@section('og_title', $title)
@section('og_description', $metaDescLong ?? $description)
@section('og_image', $ogImage)
@section('og_url', route('home'))
@section('canonical_url', route('home'))

@push('structured_data')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@type": "Event",
  "name": "{{ $eventTitle }}",
  "startDate": "{{ $featuredEvent?->starts_at?->toIso8601String() ?? '2026-04-04T16:30:00-06:00' }}",
  "location": {
    "@type": "Place",
    "name": "{{ $eventVenue }}",
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Progreso",
      "addressRegion": "Yucatan",
      "addressCountry": "MX"
    }
  },
  "organizer": {
    "@type": "Organization",
    "name": "Zal Marina",
    "url": "{{ route('home') }}"
  }
}
</script>
@endpush

@section('content')

{{-- Floating login icon — fixed top-right, adapts on scroll --}}
<div
    x-data="{ scrolled: false }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 60 })"
    class="fixed top-0 right-0 z-50 flex items-center"
    :class="scrolled
        ? 'top-0 right-0 px-4 py-3 bg-[#FDFAF6]/95 backdrop-blur-md border-b border-r-0 border-l-0 border-[#DED2BB] shadow-sm w-full justify-end'
        : 'top-4 right-4 px-0 py-0 bg-transparent w-auto'"
    style="transition: background 0.3s, box-shadow 0.3s, padding 0.3s;"
>
    <a
        href="{{ route('customers.login') }}"
        aria-label="Ver mis tickets"
        title="Ver mis tickets"
        class="flex items-center gap-2 rounded-full px-3 py-2 transition-all duration-200"
        :class="scrolled
            ? 'text-[#6B7F8E] hover:text-[#1A2D3D] hover:bg-[#F0EBE0]'
            : 'text-white/80 hover:text-white hover:bg-white/10'"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
        </svg>
        <span
            class="text-xs font-semibold uppercase tracking-widest transition-all duration-200"
            :class="scrolled ? 'inline' : 'hidden sm:inline'"
        >Mis tickets</span>
    </a>
</div>

<section id="hero" class="hero-section" data-analytics-section="hero">
    <div class="hero-bg" style="background-image: url('{{ $heroBg }}');"></div>
    <div class="hero-overlay"></div>

    <div class="hero-content pt-20 pb-20 md:pt-24 md:pb-24">
        <div class="mx-auto max-w-6xl px-6">
            <div class="max-w-3xl">
                <h1 class="display text-white font-bold" style="font-size: clamp(3rem, 10vw, 7rem);">
                    {{ $eventTitle }}
                </h1>

                <p class="mt-1 text-white/60 font-semibold uppercase tracking-[0.22em]" style="font-size: clamp(0.7rem, 1.5vw, 0.9rem);">
                    Hippie Dance
                </p>

                <p class="mt-3 text-[#A3D4EA]" style="font-family: 'Cormorant Garamond', serif; font-size: clamp(1.2rem, 3vw, 2rem);">
                    Zal Marina
                </p>

                <div class="mt-7 flex flex-wrap gap-3 text-xs uppercase tracking-[0.2em] text-white/75">
                    <span>{{ $eventDate }}</span>
                    <span>·</span>
                    <span>{{ $eventTime }} hrs</span>
                    <span>·</span>
                    <span>Progreso, Yucatán</span>
                </div>

                <p class="mt-8 max-w-2xl text-white/85 leading-relaxed" style="font-size: 1.05rem;">
                    Garantiza tu acceso con $1,000 MXN consumibles el dia del evento en alimentos y/o bebidas, mas 15% de cargo por servicio.
                </p>

                @if (session('guestlist_success'))
                    <div class="alert-success mt-6">
                        Tu registro quedó guardado. Revisa tu correo para los siguientes pasos.
                    </div>
                @endif

                @if (session('guestlist_info'))
                    <div class="alert-success mt-6">
                        {{ session('guestlist_info') }}
                    </div>
                @endif

                <div class="mt-10 flex flex-wrap items-center gap-4">
                    @if($canRegister)
                    <button type="button" class="btn btn-aggressive" data-open-registro-modal>
                        Reservar
                    </button>
                    @else
                    <a href="{{ $featuredEvent ? route('events.show', $featuredEvent) : '#' }}" class="btn btn-aggressive">
                        Ver evento
                    </a>
                    @endif
                    <a href="{{ route('customers.login') }}" class="text-sm font-medium text-white/80 hover:text-white underline underline-offset-2 transition-colors">
                        ¿Ya compraste? Ver mis tickets
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="lineup" class="bg-[#EEF7FB] py-20 md:py-24" data-analytics-section="lineup">
    <div class="mx-auto max-w-6xl px-6">

        {{-- ── Dos columnas: flyer izq | info der ──────────── --}}
        <div class="grid gap-10 lg:grid-cols-[1fr_1.3fr] lg:items-start">

            {{-- Columna izquierda: flyer VERTICAL del evento --}}
            <div class="min-w-0">
                <div class="rounded-2xl shadow-xl overflow-hidden bg-[#071E2A]" style="aspect-ratio: 3/4; max-width: 460px;">
                    <img
                        src="{{ $flayerVerticalUrl ?: $artistPhoto }}"
                        alt="{{ $eventTitle }}"
                        class="w-full h-full object-cover object-center"
                        loading="eager"
                    >
                </div>
            </div>

            {{-- Columna derecha: headliner grande + support --}}
            <div id="artista">
                @if($headlinerDj)
                @php
                    $headlinerProfileUrl = $headlinerDj->getFirstMediaUrl('profile', 'card')
                        ?: $headlinerDj->getFirstMediaUrl('profile', 'thumb')
                        ?: $headlinerDj->getFirstMediaUrl('profile');
                    if ($headlinerProfileUrl && !str_starts_with($headlinerProfileUrl, 'http')) {
                        $headlinerProfileUrl = url($headlinerProfileUrl);
                    }
                @endphp

                {{-- Headliner: foto grande a la izquierda del bloque --}}
                <div class="flex gap-6 items-start">
                    @if($headlinerProfileUrl)
                    @if($headlinerInstagramUrl)
                    <a href="{{ $headlinerInstagramUrl }}" target="_blank" rel="noopener noreferrer" class="flex-shrink-0 w-36 h-36 sm:w-44 sm:h-44 rounded-2xl overflow-hidden bg-[#C8D8E4] shadow-lg transition-transform duration-300 hover:scale-[1.02]">
                        <img src="{{ $headlinerProfileUrl }}" alt="{{ $headlinerDj->name }}" class="w-full h-full object-cover object-top" loading="lazy">
                    </a>
                    @else
                    <div class="flex-shrink-0 w-36 h-36 sm:w-44 sm:h-44 rounded-2xl overflow-hidden bg-[#C8D8E4] shadow-lg">
                        <img src="{{ $headlinerProfileUrl }}" alt="{{ $headlinerDj->name }}" class="w-full h-full object-cover object-top" loading="lazy">
                    </div>
                    @endif
                    @endif
                    <div class="min-w-0 flex-1 pt-1">
                        <p class="label-small text-[var(--marine-500)]">Headliner</p>
                        <h2 class="display font-bold text-[#1A2D3D] mt-0.5 leading-none" style="font-size: clamp(2rem, 5vw, 3rem);">
                            @if($headlinerInstagramUrl)
                            <a href="{{ $headlinerInstagramUrl }}" target="_blank" rel="noopener noreferrer" class="transition-colors duration-200 hover:text-[var(--marine-500)]">
                                {{ $headlinerDj->name }}
                            </a>
                            @else
                            {{ $headlinerDj->name }}
                            @endif
                        </h2>
                        @if($headlinerDj->tags && count($headlinerDj->tags) > 0)
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach($headlinerDj->tags as $tag)
                            <span class="pill text-xs">{{ is_string($tag) ? $tag : ($tag['name'] ?? $tag) }}</span>
                            @endforeach
                        </div>
                        @endif
                        @if($headlinerInstagramUrl || $headlinerSoundcloudUrl)
                        <div class="mt-4 flex items-center gap-2 text-[#6B7F8E]">
                            @if($headlinerInstagramUrl)
                            <a href="{{ $headlinerInstagramUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#D6E5ED] bg-white hover:border-[var(--marine-500)] hover:text-[var(--marine-500)] transition-colors" aria-label="Instagram de {{ $headlinerDj->name }}">
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true">
                                    <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5Zm8.875 1.125a1.125 1.125 0 1 1 0 2.25 1.125 1.125 0 0 1 0-2.25ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.5A3.5 3.5 0 1 0 12 15.5 3.5 3.5 0 0 0 12 8.5Z"/>
                                </svg>
                            </a>
                            @endif
                            @if($headlinerSoundcloudUrl)
                            <a href="{{ $headlinerSoundcloudUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#D6E5ED] bg-white hover:border-[#F26F23] hover:text-[#F26F23] transition-colors" aria-label="SoundCloud de {{ $headlinerDj->name }}">
                                <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current" aria-hidden="true">
                                    <path d="M9.39 8.62a.75.75 0 0 1 .75.75v6.26a.75.75 0 0 1-1.5 0V9.37a.75.75 0 0 1 .75-.75Zm-2.48 1.5a.75.75 0 0 1 .75.75v4.76a.75.75 0 1 1-1.5 0v-4.76a.75.75 0 0 1 .75-.75Zm-2.48 1.24a.75.75 0 0 1 .75.75v3.52a.75.75 0 1 1-1.5 0v-3.52a.75.75 0 0 1 .75-.75Zm7.44-3.22a.75.75 0 0 1 .75.75v6.74a.75.75 0 1 1-1.5 0V8.89a.75.75 0 0 1 .75-.75Zm2.48.98a.75.75 0 0 1 .75.75v5.76a.75.75 0 0 1-1.5 0v-5.76a.75.75 0 0 1 .75-.75Zm2.48 1.74a3.68 3.68 0 0 1 .82 7.27H4.43a.75.75 0 0 1 0-1.5h12.4a2.18 2.18 0 1 0-.35-4.33 3.6 3.6 0 0 0-2.66-1.55.75.75 0 0 1-.67-.83 3.95 3.95 0 0 1 3.68-3.48 4.02 4.02 0 0 1 4.07 3.78.75.75 0 0 1-1.5.08 2.52 2.52 0 0 0-2.57-2.36 2.44 2.44 0 0 0-2.25 1.53 5.15 5.15 0 0 1 2.25.94Z"/>
                                </svg>
                            </a>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>

                @if($headlinerDj->bio)
                <div class="mt-5 text-[#3D5066] leading-relaxed prose prose-sm max-w-none" style="font-size: 1rem;">
                    {!! nl2br(e($normalizeBio($headlinerDj->bio))) !!}
                </div>
                @endif

                {{-- Support DJs --}}
                @if($featuredEvent?->djs?->count() > 1)
                @php
                    $supportEntries = \App\Support\EventLineup::displayEntries($orderedFeaturedLineupDjs)
                    ->reject(function ($entry) use ($headlinerDj) {
                        return collect($entry['djs'] ?? [])->contains(fn ($dj) => $dj->id === $headlinerDj?->id);
                    })->values();
                @endphp
                @if($supportEntries->isNotEmpty())
                <p class="mt-8 text-xs font-semibold uppercase tracking-wider text-[var(--muted)]">También en el lineup</p>
                <div class="mt-5 relative" style="padding-left: 28px;">
                    {{-- Línea vertical de orden de aparición --}}
                    <div class="absolute top-0 bottom-0 w-px bg-[var(--card-border)]" style="left: 10px;"></div>
                    <div class="space-y-6">
                        @foreach($supportEntries as $entry)
                            <div class="relative">
                                {{-- Punto de posición en el lineup --}}
                                <div class="absolute rounded-full bg-[var(--beige-50)] border-2 border-[var(--marine-500)]"
                                     style="width: 14px; height: 14px; left: -25px; top: 3rem; transform: translateY(-50%); z-index: 1;"></div>
                                <x-home-lineup-entry :entry="$entry" />
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
                @endif

                @else
                {{-- Sin headliner identificado --}}
                <h2 class="display font-bold text-[#1A2D3D]" style="font-size: clamp(2rem, 5vw, 3.5rem);">{{ $eventTitle }}</h2>
                <p class="mt-5 text-[#3D5066] leading-relaxed">{{ $eventHeadline ?? $eventDescription ?? '' }}</p>
                @endif

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    @if($canRegister)
                    <button type="button" class="btn btn-aggressive" data-open-registro-modal>
                        Registrarse
                    </button>
                    @else
                    <a href="{{ $featuredEvent ? route('events.show', $featuredEvent) : '#' }}" class="btn btn-aggressive">
                        Ver evento
                    </a>
                    @endif
                    <a href="{{ route('customers.login') }}" class="text-sm font-medium text-[var(--marine-600)] hover:text-[var(--marine-800)] underline underline-offset-2 transition-colors">
                        ¿Ya compraste? Ver mis tickets
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@if($featuredEvent?->location)
<section id="venue" class="bg-[#F7F0E6] py-20 md:py-24" data-analytics-section="venue">
    @php
        $location = $featuredEvent->location;
        $venueGallery = $location->getMedia('gallery');
        $venueCover = $location->getFirstMedia('cover');
        $venueImages = collect();
        if ($venueCover) {
            $venueImages->push((object)['url' => $venueCover->getUrl('thumb') ?: $venueCover->getUrl(), 'alt' => $location->name]);
        }
        foreach ($venueGallery as $m) {
            $venueImages->push((object)['url' => $m->getUrl('thumb') ?: $m->getUrl(), 'alt' => $location->name]);
        }
        $venueImages = $venueImages->map(fn ($p) => (object)['url' => $p->url && !str_starts_with($p->url, 'http') ? url($p->url) : $p->url, 'alt' => $p->alt]);
    @endphp
    <div class="mx-auto max-w-6xl px-6">
        <h2 class="display font-bold text-[#1A2D3D] text-center" style="font-size: clamp(2rem, 5vw, 3.5rem);">
            Zal Marina
        </h2>
        <p class="mt-4 mx-auto max-w-3xl text-center text-[#3D5066] leading-relaxed">
            En Zal Marina creamos un espacio frente al mar donde la música, la gastronomía y la energía del atardecer se encuentran.
        </p>
        <p class="mt-3 mx-auto max-w-3xl text-center text-[#3D5066] leading-relaxed">
            Nuestra propuesta nace de la costa mexicana: una cocina fresca, ingredientes locales y una mixología tropical pensada para acompañar cada momento.
        </p>

        @if($venueImages->isNotEmpty())
        <div class="venue-gallery mt-10">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                @foreach($venueImages->take(8) as $img)
                <a href="{{ $img->url }}" target="_blank" rel="noopener" class="block rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-shadow aspect-[4/3] bg-[var(--beige-200)]">
                    <img src="{{ $img->url }}" alt="{{ $img->alt }}" class="w-full h-full object-cover" loading="lazy">
                </a>
                @endforeach
            </div>
        </div>
        @endif

        @if ($instagramEmbedUrl)
        <div class="mt-10 flex justify-center">
            <blockquote
                class="instagram-media"
                data-instgrm-permalink="{{ $instagramEmbedUrl }}?utm_source=ig_embed&amp;utm_campaign=loading"
                data-instgrm-version="14"
                style="background:#FFFFFF;border:0;border-radius:28px;box-shadow:0 20px 60px rgba(7,30,42,0.08);margin:0 auto;max-width:540px;min-width:326px;padding:0;width:100%;"
            ></blockquote>
        </div>
        @endif
    </div>
</section>
@endif

{{-- ─── Exit-intent ──────────────────────────────────────── --}}
@if ($canRegister && $featuredEvent)
<div id="exitIntent" class="exit-intent-overlay" aria-hidden="true">
    <div class="exit-intent-overlay__backdrop" id="exitIntentBackdrop"></div>
    <div class="exit-intent-card">
        <button type="button" id="exitIntentClose"
            style="position:absolute;top:0.75rem;right:0.9rem;border:0;background:transparent;font-size:1.5rem;line-height:1;color:#8B9EAB;cursor:pointer;"
            aria-label="Cerrar">×</button>

        <p style="font-size:0.65rem;font-weight:700;letter-spacing:0.18em;text-transform:uppercase;color:#E2572E;margin-bottom:0.4rem;">
            ¡Espera!
        </p>
        <h3 style="font-size:1.25rem;font-weight:700;color:#1A2D3D;line-height:1.25;margin-bottom:0.5rem;">
            Garantiza tu lugar antes de irte
        </h3>
        <p style="font-size:0.82rem;color:#4A6070;line-height:1.55;margin-bottom:1.1rem;">
            Registrate ahora o asegura tu acceso con <strong>$1,000 MXN consumibles</strong> en alimentos y/o bebidas el dia del evento. Capacidad limitada.
        </p>

        {{-- Mini opciones --}}
        <div style="display:flex;flex-direction:column;gap:0.5rem;margin-bottom:1rem;">
            <div style="display:flex;align-items:center;gap:0.6rem;background:#F5FBFD;border:1.5px solid #B8D8E8;border-radius:10px;padding:0.65rem 0.85rem;">
                <span style="font-size:1rem;">✅</span>
                <span style="font-size:0.78rem;color:#1A2D3D;font-weight:500;">Registro gratis · Paga consumo en puerta</span>
            </div>
            <div style="display:flex;align-items:center;gap:0.6rem;background:#FFF8E2;border:1.5px solid #C8A84B;border-radius:10px;padding:0.65rem 0.85rem;">
                <span style="font-size:1rem;">🥃</span>
                <span style="font-size:0.78rem;color:#1A2D3D;font-weight:500;">$1,150 MXN · Acceso garantizado + $1,000 consumibles</span>
            </div>
        </div>

        <div style="display:flex;gap:0.6rem;">
            <button type="button" id="exitIntentDismiss"
                style="flex:1;padding:0.7rem 1rem;border-radius:99px;border:1.5px solid #DED2BB;background:#fff;color:#6B7F8E;font-size:0.75rem;font-weight:600;cursor:pointer;letter-spacing:0.05em;">
                No, gracias
            </button>
            <button type="button" data-open-registro-modal id="exitIntentCta"
                style="flex:2;padding:0.7rem 1rem;border-radius:99px;border:none;background:linear-gradient(135deg,#E2572E,#C83C1A);color:#fff;font-size:0.8rem;font-weight:700;cursor:pointer;letter-spacing:0.12em;text-transform:uppercase;">
                Registrarme ahora
            </button>
        </div>
    </div>
</div>
@endif

{{--
    Modal de reservación/registro desde la landing.
    Flujo:
      Paso 1 – Selección:
        • "Solo registrarme" (free) → Paso 2-Free: formulario guest list
        • Producto pagado          → Paso 2-Paid: datos comprador + pago
--}}
@if($featuredEvent)
@php
    $defaultTicket = $modalProducts->first(fn($p) => $p->category === 'ticket');
@endphp
<div id="registroModal" class="guestlist-modal" aria-hidden="true">
    <div class="guestlist-modal__backdrop" data-close-registro-modal></div>
    <div class="guestlist-modal__panel guestlist-modal__panel--wide" role="dialog" aria-modal="true" aria-labelledby="registro-modal-title">
        <button type="button" class="guestlist-modal__close" aria-label="Cerrar" data-close-registro-modal>&times;</button>
        <div id="registroBusyOverlay" class="guestlist-modal__busy hidden" aria-hidden="true">
            <div class="guestlist-modal__busy-card">
                <div class="guestlist-modal__busy-spinner" aria-hidden="true"></div>
                <p class="guestlist-modal__busy-title">Redirigiendo a Mercado Pago...</p>
                <p class="guestlist-modal__busy-copy">Espera un momento. Estamos preparando tu pago seguro.</p>
            </div>
        </div>

        {{-- ── CABECERA FIJA ─────────────────────────────────── --}}
        <div class="guestlist-modal__head">
            <h2 id="registro-modal-title" class="display text-2xl font-bold text-[#1A2D3D] leading-tight">Selecciona tu acceso</h2>
            <p class="mt-1.5 text-[#6B7F8E] text-sm leading-relaxed">
                Tu pago asegura tu lugar y se convierte en consumible para alimentos y bebidas el día del evento; incluye 15% de cargo por servicio, enviamos tu QR por correo.
            </p>
        </div>

        {{-- ── CUERPO CON SCROLL INTERNO ────────────────────── --}}
        <div class="guestlist-modal__body pt-8 pb-4">

            {{-- ─── PASO 1: opciones ─── --}}
            <div id="registroStep1">
                <div class="space-y-4">

                    {{-- Opciones pagadas --}}
                    @foreach($modalProducts as $product)
                        @php
                            $available  = $product->availableStock();
                            $hasCharge  = $product->service_charge_pct > 0;
                            $basePrice  = $hasCharge ? round((float)$product->price / (1 + $product->service_charge_pct / 100), 0) : (float)$product->price;
                            $chargeAmt  = round((float)$product->price - $basePrice, 0);
                            $isSoldOut  = $available !== null && $available === 0;
                            $isDefault  = $defaultTicket && $product->id === $defaultTicket->id;
                            $tierClass  = match($product->category) {
                                'table' => $product->access_units >= 8 ? 'registro-option--vip' : 'registro-option--gold',
                                default => '',
                            };
                        @endphp
                        <label class="registro-option {{ $tierClass }} {{ $isSoldOut ? 'registro-option--disabled' : '' }}">
                            <input
                                type="radio"
                                name="registro_product"
                                value="{{ $product->id }}"
                                data-is-free="0"
                                data-product-price="{{ $product->price }}"
                                data-product-base="{{ $basePrice }}"
                                data-product-charge="{{ $chargeAmt }}"
                                data-product-charge-pct="{{ $product->service_charge_pct }}"
                                data-product-name="{{ $product->name }}"
                                data-product-access="{{ $product->access_units }}"
                                data-product-category="{{ $product->category }}"
                                class="registro-option__radio"
                                {{ $isSoldOut ? 'disabled' : '' }}
                                {{ $isDefault ? 'checked' : '' }}
                            >
                            <div class="registro-option__body">
                                @if($product->category === 'table')
                                    <div class="mb-2">
                                        @if($product->access_units >= 8)
                                            <span class="ro-tier-badge ro-tier-badge--vip">✦ VIP · Backstage</span>
                                        @else
                                            <span class="ro-tier-badge ro-tier-badge--gold">★ Premium · Frente al DJ</span>
                                        @endif
                                    </div>
                                @endif
                                <div class="ro-price-grid">
                                    <p class="ro-name">{{ $product->name }}</p>
                                    <p class="ro-total text-right">
                                        ${{ number_format((float)$product->price, 0) }} <span class="ro-total-currency">MXN</span>
                                    </p>
                                    <p class="ro-sub col-span-2">
                                        @if($product->category === 'ticket')
                                            Personal · Consumible · Dancefloor
                                        @elseif($product->access_units >= 8)
                                            8 personas · Mesa A/C · Banos privados
                                        @else
                                            6 personas · Mesa frente al DJ
                                        @endif
                                        @if($isSoldOut) · <span class="ro-soldout">Agotado</span>@endif
                                    </p>
                                    @if($hasCharge)
                                        <p class="ro-base col-span-2 mt-0.5">
                                            Consumible ${{ number_format($basePrice, 0) }} + servicio ${{ number_format($chargeAmt, 0) }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- ─── PASO 2-FREE ─── --}}
            <div id="registroStep2Free" class="hidden">
                <button type="button" class="registro-btn-volver">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M9 2L4 7L9 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Volver a opciones
                </button>
                <h3 class="text-xs font-semibold text-[#6B7F8E] mb-3 uppercase tracking-widest">2. Tus datos</h3>
                <p class="text-sm text-[#6B7F8E] mb-4">Te avisaremos del evento. Podrás pagar consumo en puerta ($1,000 MXN mínimo).</p>
                <form method="POST" action="{{ route('guestlist.landing.store') }}" class="space-y-4" data-analytics-label="landing-guestlist-form">
                    @csrf
                    <input type="hidden" name="event_id" value="{{ $featuredEvent->id }}">
                    <div>
                        <label for="free_name" class="field-label">Nombre completo *</label>
                        <input id="free_name" name="name" type="text" class="field" value="{{ old('name') }}" required>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="free_email" class="field-label">Email *</label>
                            <input id="free_email" name="email" type="email" class="field" value="{{ old('email') }}" required>
                        </div>
                        <div>
                            <label for="free_phone" class="field-label">Teléfono / WhatsApp *</label>
                            <input id="free_phone" name="whatsapp" type="tel" class="field" value="{{ old('whatsapp') }}" required>
                        </div>
                    </div>
                    <div class="space-y-2.5">
                        <label class="flex items-start gap-2.5 rounded-lg border border-[#DED2BB] bg-[#FDFAF6] p-3 cursor-pointer hover:border-[#7BAFC4] transition-colors">
                            <input type="checkbox" name="consent_marketing" value="1" class="mt-0.5 h-4 w-4 shrink-0 accent-[#0B3749]" required>
                            <span class="text-xs text-[#3D5066] leading-relaxed">Acepto recibir información, promociones y novedades del evento por correo y WhatsApp.</span>
                        </label>
                        <label class="flex items-start gap-2.5 rounded-lg border border-[#DED2BB] bg-[#FDFAF6] p-3 cursor-pointer hover:border-[#7BAFC4] transition-colors">
                            <input type="checkbox" name="consent_privacy" value="1" class="mt-0.5 h-4 w-4 shrink-0 accent-[#0B3749]" required>
                            <span class="text-xs text-[#3D5066] leading-relaxed">He leído y acepto el <a href="#" target="_blank" class="underline font-medium text-[#0B3749] hover:text-[#1A2D3D]">Aviso de Privacidad</a>.</span>
                        </label>
                        <label class="flex items-start gap-2.5 rounded-lg border border-[#DED2BB] bg-[#FDFAF6] p-3 cursor-pointer hover:border-[#7BAFC4] transition-colors">
                            <input type="checkbox" name="consent_terms" value="1" class="mt-0.5 h-4 w-4 shrink-0 accent-[#0B3749]" required>
                            <span class="text-xs text-[#3D5066] leading-relaxed">Acepto los <a href="#" target="_blank" class="underline font-medium text-[#0B3749] hover:text-[#1A2D3D]">Términos y Condiciones</a> del evento.</span>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-outline w-full justify-center border-[#0B3749] text-[#0B3749] hover:bg-[#0B3749] hover:text-white">
                        Registrarme (sin costo)
                    </button>
                </form>
            </div>

            {{-- ─── PASO 2-PAID ─── --}}
            <div id="registroStep2Paid" class="hidden">
                <button type="button" class="registro-btn-volver">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><path d="M9 2L4 7L9 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Volver a opciones
                </button>
                <h3 class="text-xs font-semibold text-[#6B7F8E] mb-3 uppercase tracking-widest">2. Tus datos</h3>
                <form method="POST" id="registroForm" action="{{ route('tickets.checkout.store', $featuredEvent) }}" class="space-y-4" data-analytics-label="landing-checkout-form">
                    @csrf
                    <input type="hidden" name="payment_provider" value="mercadopago">
                    <input type="hidden" name="invite_token" value="{{ $landingInviteLink?->token }}">
                    <div id="registroItemsFields"></div>
                    <div>
                        <label for="reg2_name" class="field-label">Nombre completo *</label>
                        <input id="reg2_name" name="buyer_name" type="text" class="field" required>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="reg2_email" class="field-label">Email *</label>
                            <input id="reg2_email" name="buyer_email" type="email" class="field" required>
                        </div>
                        <div>
                            <label for="reg2_phone" class="field-label">Teléfono / WhatsApp *</label>
                            <input id="reg2_phone" name="buyer_whatsapp" type="tel" class="field" required>
                        </div>
                    </div>
                    <div>
                        <label for="reg2_instagram" class="field-label">Instagram</label>
                        <input id="reg2_instagram" name="buyer_instagram" type="text" class="field" placeholder="@usuario">
                    </div>
                    <div id="registroResumenFinal" class="rounded-xl border border-[#DED2BB] bg-[#FDFAF6] px-4 py-3 text-sm text-[#3D5066] space-y-1"></div>
                    <div id="registroAttendeesWrap" class="hidden rounded-xl border border-[#DED2BB] bg-white px-4 py-4 space-y-4">
                        <div>
                            <h4 id="registroAttendeesTitle" class="text-sm font-semibold text-[#1A2D3D]">Integrantes adicionales</h4>
                            <p id="registroAttendeesHelp" class="mt-1 text-xs text-[#6B7F8E]"></p>
                        </div>
                        <div id="registroAttendeesToggleWrap" class="hidden rounded-xl border border-[#B8D8E8] bg-[#F0FAFF] px-4 py-3 space-y-3">
                            <p class="text-xs text-[#3D5066] leading-relaxed">
                                Puedes registrar a tus acompañantes ahora o después del pago. Si prefieres avanzar rápido, procede al pago y completa los datos más tarde.
                            </p>
                            <button type="button" id="registroAttendeesToggle" class="btn btn-outline w-full justify-center border-[#0B3749] text-[#0B3749] hover:bg-[#0B3749] hover:text-white">
                                Registrar acompañantes
                            </button>
                        </div>
                        <div id="registroAttendeesFieldsWrap" class="hidden">
                            <div id="registroAttendeesFields" class="space-y-4"></div>
                        </div>
                    </div>

                    <div class="space-y-2.5 pt-1">
                        <label class="flex items-start gap-2.5 rounded-lg border border-[#DED2BB] bg-[#FDFAF6] p-3 cursor-pointer hover:border-[#7BAFC4] transition-colors">
                            <input type="checkbox" name="consent_privacy" value="1" class="mt-0.5 h-4 w-4 shrink-0 accent-[#0B3749]" required>
                            <span class="text-xs text-[#3D5066] leading-relaxed">He leído y acepto el <a href="#" target="_blank" class="underline font-medium text-[#0B3749] hover:text-[#1A2D3D]">Aviso de Privacidad</a>.</span>
                        </label>
                        <label class="flex items-start gap-2.5 rounded-lg border border-[#DED2BB] bg-[#FDFAF6] p-3 cursor-pointer hover:border-[#7BAFC4] transition-colors">
                            <input type="checkbox" name="consent_terms" value="1" class="mt-0.5 h-4 w-4 shrink-0 accent-[#0B3749]" required>
                            <span class="text-xs text-[#3D5066] leading-relaxed">Acepto los <a href="#" target="_blank" class="underline font-medium text-[#0B3749] hover:text-[#1A2D3D]">Términos y Condiciones</a>. Las reservaciones son no reembolsables.</span>
                        </label>
                    </div>

                    <p class="text-xs text-[#6B7F8E] leading-relaxed">Al pagar, el monto se convierte en consumible para alimentos y/o bebidas dentro del evento. Recibirás tu QR por correo.</p>
                </form>
            </div>

        </div>{{-- /body --}}

        {{-- ── PIE FIJO (acción contextual) ─────────────────── --}}
        <div class="guestlist-modal__foot" id="registroFoot">

            {{-- Pie paso 1: cantidad + resumen + continuar --}}
            <div id="registroFootStep1">
                <div id="registroCantidadWrap" class="hidden flex items-center gap-2.5 mb-3">
                    <label for="registroCantidad" class="text-xs font-semibold uppercase tracking-[0.14em] text-[#1A2D3D]">Cant.</label>
                    <input id="registroCantidad" type="number" min="1" max="10" value="1" inputmode="numeric" class="field h-10 w-20 text-sm">
                </div>
                <div id="registroResumen" class="hidden mb-3 rounded-xl border border-[#B8D8E8] bg-[#F0FAFF] px-3 py-2.5 text-xs text-[#2A4D63] space-y-1.5">
                    <div class="flex items-start justify-between gap-3">
                        <p id="registroResumenProducto" class="min-w-0 font-semibold text-[#1A2D3D] leading-snug"></p>
                        <p id="registroResumenTotal" class="shrink-0 font-bold text-[#1A2D3D] whitespace-nowrap"></p>
                    </div>
                    <p id="registroResumenDetalle" class="leading-snug"></p>
                </div>
                <button type="button" id="registroBtnContinuar" class="btn btn-aggressive w-full justify-center">
                    Continuar →
                </button>
            </div>

            {{-- Pie paso 2-paid: botón de pago --}}
            <div id="registroFootPaid" class="hidden">
                <button type="submit" form="registroForm" class="btn btn-aggressive w-full justify-center">
                    Ir a pagar con Mercado Pago →
                </button>
            </div>

            {{-- Pie paso 2-free: vacío (submit dentro del form) --}}
        </div>

    </div>
</div>
@endif

@if (session('guestlist_success') && $featuredEvent)
<script>
    window.LapsiqueTracker.track('guestlist_completed', {
        category: 'lead',
        label: 'landing_guestlist_success',
        metadata: {
            event_id: '{{ $featuredEvent->id }}',
            event_title: @json($featuredEvent->title),
        },
    });
    window.trackMetaPixel('Lead', {
        content_name: @json($featuredEvent->title),
        content_category: 'guest_list',
        content_ids: ['{{ $featuredEvent->id }}'],
    });
    window.trackMetaPixel('CompleteRegistration', {
        content_name: @json($featuredEvent->title),
        content_category: 'guest_list',
        content_ids: ['{{ $featuredEvent->id }}'],
        status: 'confirmed',
    });
</script>
@endif

@if ($featuredEvent)
<script>
    window.LapsiqueTracker.track('landing_viewed', {
        category: 'content',
        label: @json($featuredEvent->title),
        metadata: {
            event_id: '{{ $featuredEvent->id }}',
        },
    });

    window.trackMetaPixel('ViewContent', {
        content_type: 'event',
        content_ids: ['{{ $featuredEvent->id }}'],
        content_name: @json($featuredEvent->title),
        value: Number('{{ (float) ($featuredEvent->ticketProducts->min('price') ?? 0) }}'),
        currency: @json($featuredEvent->ticketProducts->first()?->currency ?? config('mercadopago.currency', 'MXN')),
    });
</script>
@endif

<script>
(function() {
    var modal        = document.getElementById('registroModal');
    var panel        = modal ? modal.querySelector('.guestlist-modal__panel') : null;
    var step1        = document.getElementById('registroStep1');
    var step2Free    = document.getElementById('registroStep2Free');
    var step2Paid    = document.getElementById('registroStep2Paid');
    var footStep1    = document.getElementById('registroFootStep1');
    var footPaid     = document.getElementById('registroFootPaid');
    var busyOverlay  = document.getElementById('registroBusyOverlay');
    var btnCont      = document.getElementById('registroBtnContinuar');
    var cantWrap     = document.getElementById('registroCantidadWrap');
    var cantInput    = document.getElementById('registroCantidad');
    var resumen      = document.getElementById('registroResumen');
    var resProducto  = document.getElementById('registroResumenProducto');
    var resDetalle   = document.getElementById('registroResumenDetalle');
    var resTotal     = document.getElementById('registroResumenTotal');
    var resFinal     = document.getElementById('registroResumenFinal');
    var form         = document.getElementById('registroForm');
    var itemsFields  = document.getElementById('registroItemsFields');
    var attendeesWrap = document.getElementById('registroAttendeesWrap');
    var attendeesToggleWrap = document.getElementById('registroAttendeesToggleWrap');
    var attendeesToggle = document.getElementById('registroAttendeesToggle');
    var attendeesFieldsWrap = document.getElementById('registroAttendeesFieldsWrap');
    var attendeesFields = document.getElementById('registroAttendeesFields');
    var attendeesTitle = document.getElementById('registroAttendeesTitle');
    var attendeesHelp = document.getElementById('registroAttendeesHelp');
    var modalOpened = false;
    var checkoutStarted = false;

    if (!modal) return;

    function setVisible(el, visible) {
        if (!el) return;
        el.hidden = !visible;
        el.classList.toggle('hidden', !visible);
    }

    function setModalBusy(isBusy) {
        modal.classList.toggle('is-busy', isBusy);
        if (panel) panel.classList.toggle('is-busy', isBusy);
        if (busyOverlay) {
            setVisible(busyOverlay, isBusy);
            busyOverlay.setAttribute('aria-hidden', isBusy ? 'false' : 'true');
        }
        modal.setAttribute('aria-busy', isBusy ? 'true' : 'false');
    }

    function setAttendeesExpanded(expanded) {
        setVisible(attendeesFieldsWrap, expanded);

        if (attendeesToggle) {
            attendeesToggle.textContent = expanded ? 'Ocultar acompañantes' : 'Registrar acompañantes';
        }
    }

    function fmt(n) {
        return new Intl.NumberFormat('es-MX', {minimumFractionDigits: 0, maximumFractionDigits: 0}).format(n);
    }

    function trackSiteEvent(name, options) {
        if (window.LapsiqueTracker && typeof window.LapsiqueTracker.track === 'function') {
            window.LapsiqueTracker.track(name, options || {});
        }
    }

    function buildSelectionPayload(sel, qty) {
        if (!sel) {
            return null;
        }

        var price = parseFloat(sel.dataset.productPrice || '0');
        var productName = sel.dataset.productName || 'Acceso';
        var total = price * qty;

        return {
            content_type: 'product',
            content_ids: [sel.value],
            content_name: productName,
            content_category: sel.dataset.productCategory || 'ticket',
            currency: 'MXN',
            value: Number(total.toFixed(2)),
            contents: [{
                id: sel.value,
                quantity: qty,
                item_price: price
            }],
        };
    }

    var bodyScrollTop = 0;
    function openModal() {
        setModalBusy(false);
        bodyScrollTop = window.scrollY || document.documentElement.scrollTop;
        document.body.classList.add('guestlist-modal-open');
        document.body.style.top = '-' + bodyScrollTop + 'px';
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        showStep('step1');
        updateResumen();

        if (!modalOpened) {
            modalOpened = true;
            trackSiteEvent('reservation_modal_opened', {
                category: 'conversion',
                label: 'landing_modal',
            });
            window.trackMetaPixelCustom('OpenReservationModal', {
                page_type: 'landing',
            });
        }
    }
    function closeModal() {
        if (modal.classList.contains('is-busy')) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('guestlist-modal-open');
        document.body.style.top = '';
        window.scrollTo(0, bodyScrollTop);
    }

    document.querySelectorAll('[data-open-registro-modal]').forEach(function(btn) {
        btn.addEventListener('click', openModal);
    });
    modal.querySelectorAll('[data-close-registro-modal]').forEach(function(btn) {
        btn.addEventListener('click', closeModal);
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });


    function getSelected() {
        return modal.querySelector('input[name="registro_product"]:checked');
    }

    function isFree(sel) {
        return sel && sel.dataset.isFree === '1';
    }

    function updateResumen() {
        var sel = getSelected();
        if (!sel) {
            if (cantWrap) cantWrap.classList.add('hidden');
            if (resumen)  resumen.classList.add('hidden');
            return;
        }

        if (isFree(sel)) {
            if (cantWrap) cantWrap.classList.add('hidden');
            if (resumen)  resumen.classList.add('hidden');
            if (btnCont)  { btnCont.disabled = false; btnCont.textContent = 'Continuar →'; }
            return;
        }

        if (cantWrap) cantWrap.classList.remove('hidden');
        if (resumen)  resumen.classList.remove('hidden');

        var qty       = parseInt(cantInput ? cantInput.value : 1, 10) || 1;
        var price     = parseFloat(sel.dataset.productPrice);
        var base      = parseFloat(sel.dataset.productBase);
        var charge    = parseFloat(sel.dataset.productCharge);
        var chargePct = parseFloat(sel.dataset.productChargePct);
        var name      = sel.dataset.productName;
        var total     = price * qty;
        var detail    = '';
        var productLine = qty + ' × ' + name;

        if (chargePct > 0) {
            detail = 'Consumible $' + fmt(base * qty) + ' · Servicio $' + fmt(charge * qty);
        } else {
            detail = 'Pago total sin cargo adicional';
        }

        if (resProducto) resProducto.textContent = productLine;
        if (resDetalle)  resDetalle.textContent  = detail;
        if (resTotal)    resTotal.textContent    = '$' + fmt(total);
        if (btnCont)   { btnCont.disabled = false; btnCont.textContent = 'Continuar →'; }
    }

    modal.querySelectorAll('input[name="registro_product"]').forEach(function(r) {
        r.addEventListener('change', updateResumen);
    });
    if (cantInput) cantInput.addEventListener('input', updateResumen);

    // Disparar para la opción pre-checked al abrir
    openModal = (function(orig) {
        return function() {
            orig();
        };
    })(openModal);
    // Rebind
    document.querySelectorAll('[data-open-registro-modal]').forEach(function(btn) {
        btn.onclick = openModal;
    });

    // Inicializar con la opción marcada por defecto
    updateResumen();
    showStep('step1');

    function showStep(stepName) {
        setVisible(step1, stepName === 'step1');
        setVisible(step2Free, stepName === 'step2free');
        setVisible(step2Paid, stepName === 'step2paid');
        setVisible(footStep1, stepName === 'step1');
        setVisible(footPaid, stepName === 'step2paid');

        // scroll body al inicio
        var body = modal.querySelector('.guestlist-modal__body');
        if (body) body.scrollTop = 0;
    }

    if (btnCont) {
        btnCont.addEventListener('click', function() {
            var sel = getSelected();
            if (!sel) return;

            if (isFree(sel)) {
                trackSiteEvent('guestlist_form_started', {
                    category: 'lead',
                    label: 'landing_free_registration',
                });
                window.trackMetaPixelCustom('OpenGuestListForm', {
                    content_name: 'Guest List',
                });
                showStep('step2free');
                return;
            }

            var qty   = parseInt(cantInput ? cantInput.value : 1, 10) || 1;
            var price = parseFloat(sel.dataset.productPrice);
            var base  = parseFloat(sel.dataset.productBase);
            var chg   = parseFloat(sel.dataset.productCharge);
            var pct   = parseFloat(sel.dataset.productChargePct);
            var name  = sel.dataset.productName;
            var total = price * qty;
            var category = sel.dataset.productCategory;
            var accessUnits = parseInt(sel.dataset.productAccess || '1', 10) || 1;
            var totalAccesses = qty * accessUnits;
            var additionalAttendees = Math.max(totalAccesses - 1, 0);
            var metaPayload = buildSelectionPayload(sel, qty);

            window.trackMetaPixel('AddToCart', metaPayload);
            if (!checkoutStarted) {
                checkoutStarted = true;
                window.trackMetaPixel('InitiateCheckout', metaPayload);
            }

            trackSiteEvent('landing_checkout_started', {
                category: 'commerce',
                label: name,
                value: Number(total.toFixed(2)),
                metadata: {
                    product_id: sel.value,
                    quantity: qty,
                    content_category: category,
                },
            });

            if (resFinal) {
                var html = '<p class="font-semibold text-[#1A2D3D] mb-1">' + qty + ' × ' + name + '</p>';
                if (pct > 0) {
                    html += '<div class="flex justify-between"><span>Consumible</span><span>$' + fmt(base * qty) + ' MXN</span></div>';
                    html += '<div class="flex justify-between"><span>Servicio (' + fmt(pct) + '%)</span><span>$' + fmt(chg * qty) + ' MXN</span></div>';
                }
                html += '<div class="flex justify-between font-bold text-[#1A2D3D] border-t border-[#DED2BB] pt-1 mt-1"><span>Total</span><span>$' + fmt(total) + ' MXN</span></div>';
                resFinal.innerHTML = html;
            }

            if (itemsFields) {
                itemsFields.innerHTML = '';
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'items[' + sel.value + ']';
                input.value = qty;
                itemsFields.appendChild(input);
            }

            if (attendeesWrap && attendeesFields && attendeesTitle && attendeesHelp) {
                attendeesFields.innerHTML = '';

                if (additionalAttendees > 0) {
                    setVisible(attendeesWrap, true);

                    if (category === 'table') {
                        attendeesTitle.textContent = 'Acompañantes de la mesa';
                        attendeesHelp.textContent = 'Puedes registrar a tus acompañantes ahora si quieres, o completar sus datos después del pago.';
                        setVisible(attendeesToggleWrap, true);
                        setAttendeesExpanded(false);
                    } else {
                        attendeesTitle.textContent = 'Integrantes adicionales';
                        attendeesHelp.textContent = 'Como estás comprando más de un acceso, necesitamos los datos de cada integrante antes de enviarte a pagar.';
                        setVisible(attendeesToggleWrap, false);
                        setAttendeesExpanded(true);
                    }

                    for (var i = 0; i < additionalAttendees; i++) {
                        var isTable = category === 'table';
                        var requiredAttr = isTable ? '' : 'required';
                        var block = document.createElement('div');
                        block.className = 'rounded-xl border border-[#E9DFCF] bg-[#FDFAF6] p-4 space-y-3';
                        block.innerHTML =
                            '<p class="text-sm font-semibold text-[#1A2D3D]">Acceso ' + (i + 2) + '</p>' +
                            '<input type="text" name="attendees[' + i + '][name]" placeholder="Nombre completo' + (isTable ? ' (opcional)' : ' *') + '" class="field" ' + requiredAttr + '>' +
                            '<input type="email" name="attendees[' + i + '][email]" placeholder="Email' + (isTable ? ' (opcional)' : ' *') + '" class="field" ' + requiredAttr + '>' +
                            '<input type="tel" name="attendees[' + i + '][whatsapp]" placeholder="WhatsApp' + (isTable ? ' (opcional)' : ' *') + '" class="field" ' + requiredAttr + '>' +
                            '<input type="text" name="attendees[' + i + '][instagram_handle]" placeholder="Instagram @usuario' + (isTable ? ' (opcional)' : '') + '" class="field">';
                        attendeesFields.appendChild(block);
                    }
                } else {
                    setVisible(attendeesWrap, false);
                    setVisible(attendeesToggleWrap, false);
                    setAttendeesExpanded(false);
                }
            }

            showStep('step2paid');
        });
    }

    // "Volver" buttons
    modal.querySelectorAll('.registro-btn-volver').forEach(function(btn) {
        btn.addEventListener('click', function() { showStep('step1'); });
    });

    if (attendeesToggle) {
        attendeesToggle.addEventListener('click', function() {
            var isExpanded = attendeesFieldsWrap && !attendeesFieldsWrap.hidden;
            setAttendeesExpanded(!isExpanded);
        });
    }

    if (form) {
        form.addEventListener('submit', function(event) {
            if (modal.classList.contains('is-busy')) {
                event.preventDefault();
                return;
            }

            var selected = getSelected();
            var quantity = parseInt(cantInput ? cantInput.value : 1, 10) || 1;
            var payload = buildSelectionPayload(selected, quantity);

            if (payload) {
                window.trackMetaPixel('AddPaymentInfo', payload);
                trackSiteEvent('landing_checkout_submitted', {
                    category: 'commerce',
                    label: payload.content_name,
                    value: payload.value,
                    metadata: {
                        product_id: selected.value,
                        quantity: quantity,
                    },
                });
            }

            var submitBtn = document.querySelector('#registroFootPaid button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Redirigiendo a Mercado Pago...';
            }

            setModalBusy(true);
        });
    }
})();
</script>

<script>
/* ── Exit-intent ──────────────────────────────────────── */
(function() {
    var overlay   = document.getElementById('exitIntent');
    var backdrop  = document.getElementById('exitIntentBackdrop');
    var closeBtn  = document.getElementById('exitIntentClose');
    var dismissBtn = document.getElementById('exitIntentDismiss');
    var ctaBtn    = document.getElementById('exitIntentCta');
    if (!overlay) return;

    var shown     = false;
    var dismissed = false;
    var exitScrollTop = 0;

    function showExit() {
        if (shown || dismissed) return;
        // No mostrar si el modal de registro ya está abierto
        var regModal = document.getElementById('registroModal');
        if (regModal && regModal.classList.contains('is-open')) return;
        shown = true;
        exitScrollTop = window.scrollY || document.documentElement.scrollTop;
        document.body.classList.add('guestlist-modal-open');
        document.body.style.top = '-' + exitScrollTop + 'px';
        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        trackSiteEvent('exit_intent_shown', {
            category: 'engagement',
            label: 'landing_exit_intent',
        });
        window.trackMetaPixelCustom('ExitIntentShown', {
            page_type: 'landing',
        });
    }

    function hideExit() {
        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('guestlist-modal-open');
        document.body.style.top = '';
        window.scrollTo(0, exitScrollTop);
        dismissed = true;
    }

    // Desktop: mouse sale por arriba
    document.addEventListener('mouseleave', function(e) {
        if (e.clientY <= 10) showExit();
    });

    // Mobile: botón atrás / pausa larga (30 s sin interacción)
    var idleTimer;
    function resetIdle() {
        clearTimeout(idleTimer);
        idleTimer = setTimeout(function() { showExit(); }, 30000);
    }
    ['touchstart','touchmove','scroll','keydown','mousemove'].forEach(function(ev) {
        document.addEventListener(ev, resetIdle, { passive: true });
    });
    resetIdle();

    if (backdrop)   backdrop.addEventListener('click', hideExit);
    if (closeBtn)   closeBtn.addEventListener('click', hideExit);
    if (dismissBtn) dismissBtn.addEventListener('click', hideExit);
    if (ctaBtn) {
        ctaBtn.addEventListener('click', function() {
            trackSiteEvent('exit_intent_cta_clicked', {
                category: 'conversion',
                label: 'landing_exit_intent',
            });
            window.trackMetaPixelCustom('ExitIntentAccepted', {
                page_type: 'landing',
            });
            hideExit();
            // El modal de registro se abre por el data-open-registro-modal handler
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && overlay.classList.contains('is-open')) hideExit();
    });
})();
</script>

<script>
    (() => {
        const slider = document.getElementById('headlinerSlider');
        if (!slider) return;
        const track = slider.querySelector('.headliner-slider__track');
        const slides = slider.querySelectorAll('.headliner-slider__slide');
        const prevBtn = slider.querySelector('.headliner-slider__btn--prev');
        const nextBtn = slider.querySelector('.headliner-slider__btn--next');
        const dots = slider.querySelectorAll('[data-slider-dot]');
        const total = slides.length;
        if (total <= 1) return;

        function goTo(index) {
            const i = Math.max(0, Math.min(index, total - 1));
            const slide = slides[i];
            if (slide) slide.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'start' });
            dots.forEach((d, j) => d.classList.toggle('is-active', j === i));
        }

        function getCurrentIndex() {
            const scrollLeft = track.scrollLeft;
            const slideWidth = track.offsetWidth;
            return Math.round(scrollLeft / slideWidth);
        }

        if (prevBtn) prevBtn.addEventListener('click', () => goTo(getCurrentIndex() - 1));
        if (nextBtn) nextBtn.addEventListener('click', () => goTo(getCurrentIndex() + 1));
        dots.forEach((dot) => {
            dot.addEventListener('click', () => goTo(parseInt(dot.getAttribute('data-index'), 10)));
        });
        track.addEventListener('scroll', () => {
            dots.forEach((d, j) => d.classList.toggle('is-active', j === getCurrentIndex()));
        });
    })();
</script>
@endsection

@if (! empty($instagramEmbedUrl))
    @push('scripts')
        <script async src="https://www.instagram.com/embed.js"></script>
    @endpush
@endif
