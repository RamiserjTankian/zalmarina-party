@php
    $eventTitle = $event->title;
    $djName = $dj ? $dj->name : null;
    $rpName = $rp ? $rp->name : null;
    $invitedBy = $djName ?? $rpName ?? 'Lapsique';
    $metaTitle = "Guest List {$eventTitle}" . ($invitedBy ? " - Invitación de {$invitedBy}" : '') . " | " . __('messages.site.brand');
    $metaDescription = "Regístrate en la guest list para {$eventTitle}" . ($invitedBy ? " con invitación de {$invitedBy}" : '') . ". " . ($event->headline ?: ($event->description ? \Illuminate\Support\Str::limit(strip_tags($event->description), 120) : 'Evento de música electrónica'));
    $eventImage = $event->getFirstMediaUrl('cover', 'cover_large') ?: $event->getFirstMediaUrl('cover');
    if ($eventImage && !str_starts_with($eventImage, 'http')) {
        $eventImage = url($eventImage);
    }
    $metaImage = $eventImage ?: asset('images/og-default.jpg');
    $canonicalUrl = route('guestlist.register', ['token' => $inviteLink->token]);
@endphp

@extends('layouts.site')

@section('title', $metaTitle)

@section('meta_title', $metaTitle)
@section('meta_description', $metaDescription)
@section('meta_keywords', "guest list, {$eventTitle}, " . ($djName ? "{$djName}, " : '') . ($rpName ? "{$rpName}, " : '') . "registro, invitación, música electrónica, evento")

@section('og_type', 'event')
@section('og_title', $metaTitle)
@section('og_description', $metaDescription)
@section('og_image', $metaImage)
@section('og_url', $canonicalUrl)

@section('twitter_title', $metaTitle)
@section('twitter_description', $metaDescription)
@section('twitter_image', $metaImage)
@section('twitter_url', $canonicalUrl)

@section('canonical_url', $canonicalUrl)

@section('hide_navbar', '1')
@section('minimal_footer', '1')

@push('og_meta')
    @if($event->starts_at)
    <meta property="event:start_time" content="{{ $event->starts_at->toIso8601String() }}">
    @endif
    @if($event->venue || $event->city)
    <meta property="event:location" content="{{ trim(($event->venue ? $event->venue . ', ' : '') . ($event->city ?? ''), ', ') }}">
    @endif
@endpush

@push('structured_data')
@php
    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'Event',
        'name' => $eventTitle,
        'description' => $metaDescription,
        'url' => route('events.show', $event),
    ];
    
    if ($eventImage) {
        $structuredData['image'] = $eventImage;
    }
    
    if ($event->starts_at) {
        $structuredData['startDate'] = $event->starts_at->toIso8601String();
    }
    
    if ($event->venue || $event->city) {
        $location = [
            '@type' => 'Place',
            'name' => $event->venue ?? $event->city,
        ];
        
        if ($event->city) {
            $location['address'] = [
                '@type' => 'PostalAddress',
                'addressLocality' => $event->city,
            ];
        }
        
        $structuredData['location'] = $location;
    }
    
    $structuredData['organizer'] = [
        '@type' => 'Organization',
        'name' => __('messages.site.brand'),
        'url' => route('home'),
    ];
@endphp
<script type="application/ld+json">
{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')
<div class="min-h-screen bg-[#F7F0E6] py-6 sm:py-10 px-4 sm:px-6">
    <div class="mx-auto max-w-xl">
        <div class="card overflow-hidden">
            {{-- Imagen del evento dentro de la card --}}
            @if($event->getFirstMediaUrl('cover'))
            <div class="w-full aspect-[21/9] sm:aspect-[3/1] min-h-[140px] sm:min-h-[180px] bg-cover bg-center relative" style="background-image: url('{{ $event->getFirstMediaUrl('cover', 'cover_large') ?: $event->getFirstMediaUrl('cover') }}')">
                <div class="absolute inset-0 bg-gradient-to-t from-[#071E2A]/70 to-transparent"></div>
            </div>
            @endif

            <div class="p-5 sm:p-8">
                <p class="label-small text-[var(--marine-500)] mb-1">Guest List</p>
                <h1 class="display text-2xl sm:text-3xl font-semibold text-[#1A2D3D] mb-1">
                    {{ $event->title }}
                </h1>
                @if($event->headline)
                <p class="text-sm text-[var(--muted)] mt-1">
                    {{ $event->headline }}
                </p>
                @endif
                @if($dj)
                <p class="text-xs text-[var(--muted)] mt-2">
                    Invitación de <strong class="text-[#1A2D3D]">{{ $dj->name }}</strong>
                </p>
                @elseif($rp)
                <p class="text-xs text-[var(--muted)] mt-2">
                    Invitación de <strong class="text-[#1A2D3D]">{{ $rp->name }}</strong>
                </p>
                @endif

                {{-- Detalles compactos --}}
                <div class="mt-5 mb-6 py-4 px-4 rounded-xl bg-[var(--beige-100)] border border-[var(--beige-300)]">
                    <div class="flex flex-wrap gap-x-6 gap-y-1 text-sm">
                        <span class="text-[#1A2D3D]"><strong>Fecha:</strong> {{ $event->starts_at?->format('d/m/Y') ?? 'Por confirmar' }}</span>
                        @if($event->venue || $event->city)
                        <span class="text-[var(--muted)]">{{ $event->venue }}{{ $event->venue && $event->city ? ', ' : '' }}{{ $event->city ?? '' }}</span>
                        @endif
                    </div>
                    @if($event->djs()->count() > 0)
                    <div class="mt-3 pt-3 border-t border-[var(--beige-300)]">
                        <p class="text-xs font-semibold text-[#1A2D3D] uppercase tracking-wider mb-1">Lineup</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($event->djs as $eventDj)
                            <span class="pill text-xs">{{ $eventDj->name }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>

                @if(session('success'))
                <div class="alert-success mb-6">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                <div class="alert-error mb-6">
                    @foreach($errors->all() as $error)
                    <p class="text-sm">· {{ $error }}</p>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('guestlist.register.store', $inviteLink->token) }}" class="space-y-4" id="guest-list-form" x-data="{ submitting: false }" @submit="submitting = true">
                    @csrf

                    <div>
                        <label for="name" class="field-label">Nombre completo *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required class="field" placeholder="Tu nombre">
                    </div>

                    <div>
                        <label for="email" class="field-label">Email *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required class="field" placeholder="correo@ejemplo.com">
                    </div>

                    <div>
                        <label for="whatsapp" class="field-label">WhatsApp</label>
                        <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" class="field" placeholder="Opcional">
                    </div>

                    <div>
                        <label for="instagram_handle" class="field-label">Instagram</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[var(--muted)]">@</span>
                            <input type="text" id="instagram_handle" name="instagram_handle" value="{{ old('instagram_handle') }}" class="field pl-8" placeholder="usuario">
                        </div>
                    </div>

                    <div>
                        <label for="gender" class="field-label">Género</label>
                        <select id="gender" name="gender" class="field">
                            <option value="">Seleccionar...</option>
                            <option value="femenino" {{ old('gender') === 'femenino' ? 'selected' : '' }}>Femenino</option>
                            <option value="masculino" {{ old('gender') === 'masculino' ? 'selected' : '' }}>Masculino</option>
                            <option value="otro" {{ old('gender') === 'otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                    </div>

                    <div class="pt-2">
                        <label class="flex items-start gap-3 cursor-pointer">
                            <input type="checkbox" name="consent_marketing" value="1" {{ old('consent_marketing') ? 'checked' : '' }} class="mt-1 h-4 w-4 rounded border-[var(--beige-300)] text-[var(--marine-500)] focus:ring-[var(--marine-400)]">
                            <span class="text-sm text-[#1A2D3D]">Acepto ser contactado por WhatsApp o llamada para promociones de este evento o futuros *</span>
                        </label>
                    </div>

                    <div class="pt-4">
                        <button type="submit" x-bind:disabled="submitting" x-bind:class="submitting ? 'opacity-70 pointer-events-none' : ''" class="btn btn-primary w-full justify-center py-3.5">
                            <span x-show="!submitting">Confirmar registro</span>
                            <span x-show="submitting" x-cloak class="flex items-center justify-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Procesando...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
[x-cloak] { display: none !important; }
</style>
@endsection
