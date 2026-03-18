@extends('layouts.site')

@section('title', 'Mi cuenta | ' . __('messages.site.brand'))
@section('hide_navbar', '1')

@section('content')

{{-- Barra mínima: logo + cerrar sesión --}}
<nav class="sticky top-0 z-50 flex items-center justify-between px-6 py-4 bg-[var(--beige-50)] border-b border-[var(--beige-300)]">
    <a href="{{ route('home') }}" class="text-[var(--ink)] font-semibold tracking-tight">Zal Marina</a>
    <form method="POST" action="{{ route('customers.logout') }}">
        @csrf
        <button type="submit" class="text-sm font-medium text-[var(--muted)] hover:text-[var(--ink)] transition-colors">
            Cerrar sesión
        </button>
    </form>
</nav>

<div class="min-h-screen bg-[var(--beige-100)] pt-10 pb-16">
    <div class="mx-auto max-w-3xl px-6 space-y-8">

        {{-- Tarjeta de perfil --}}
        <div class="card p-6">
            <p class="label-small text-[var(--marine-500)] mb-3">Mi cuenta</p>
            <h1 class="display font-bold text-[var(--ink)]" style="font-size: clamp(1.5rem, 3.5vw, 2rem);">
                {{ $customer->name }}
            </h1>
            <div class="mt-3 space-y-1.5">
                <div class="flex items-center gap-2 text-sm text-[var(--muted)]">
                    <svg class="w-4 h-4 shrink-0 text-[var(--marine-400)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                    <span>{{ $customer->email }}</span>
                </div>
                @if ($customer->phone)
                <div class="flex items-center gap-2 text-sm text-[var(--muted)]">
                    <svg class="w-4 h-4 shrink-0 text-[var(--marine-400)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                    <span>{{ $customer->phone }}</span>
                </div>
                @endif
                @if ($customer->instagram_handle)
                <div class="flex items-center gap-2 text-sm text-[var(--muted)]">
                    <svg class="w-4 h-4 shrink-0 text-[var(--marine-400)]" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    <span>{{ '@' . ltrim($customer->instagram_handle, '@') }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Saldo Consumible --}}
        @if ($customer->eventBalances->isNotEmpty())
        <section>
            <h2 class="display font-semibold text-[var(--ink)] text-xl mb-4">Saldo consumible</h2>
            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($customer->eventBalances->sortByDesc('updated_at') as $balance)
                <div class="card p-5 flex items-center justify-between gap-4">
                    <div>
                        <p class="font-semibold text-[var(--ink)]">{{ $balance->event?->title ?? 'Evento' }}</p>
                        <p class="text-xs text-[var(--muted)] mt-0.5">Crédito abonado: ${{ number_format((float)$balance->total_credited, 0) }} {{ $balance->currency }}</p>
                    </div>
                    <span class="pill text-sm font-bold border-[var(--marine-400)] text-[var(--marine-700)] bg-[var(--marine-50)] whitespace-nowrap">
                        ${{ number_format((float)$balance->balance, 0) }} {{ $balance->currency }}
                    </span>
                </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Mis Tickets --}}
        <section>
            <h2 class="display font-semibold text-[var(--ink)] text-xl mb-4">Mis tickets</h2>
            @if ($customer->ticketAttendees->isEmpty())
                <div class="card p-8 text-center">
                    <p class="text-[var(--muted)] mb-4">Aún no tienes tickets registrados.</p>
                    <a href="{{ route('home') }}" class="btn btn-aggressive">Ver evento</a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($customer->ticketAttendees->sortByDesc('created_at') as $attendee)
                        @php
                            $isActive = in_array($attendee->status, ['registered', 'checked_in']);
                        @endphp
                        <div class="card p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <p class="font-semibold text-[var(--ink)]">{{ $attendee->event?->title ?? 'Evento' }}</p>
                                    <span class="pill text-xs {{ $isActive ? 'border-[var(--marine-300)] text-[var(--marine-600)] bg-[var(--marine-50)]' : 'border-amber-300 text-amber-700 bg-amber-50' }}">
                                        {{ $isActive ? 'Activo' : 'Pendiente' }}
                                    </span>
                                </div>
                                <p class="text-sm text-[var(--muted)] mt-1">{{ $attendee->product?->name ?? 'Ticket' }}</p>
                                @if ($attendee->event?->starts_at)
                                    <p class="text-xs text-[var(--muted)] mt-0.5">{{ $attendee->event->starts_at->translatedFormat('d M Y · H:i') }}</p>
                                @endif
                            </div>
                            <div class="flex flex-wrap gap-2 shrink-0">
                                <a href="{{ $attendee->getCheckInUrl() }}" class="btn btn-aggressive text-sm py-2.5 px-4">Ver QR</a>
                                @if ($attendee->event)
                                    <a href="{{ route('home') }}" class="btn btn-outline text-sm py-2.5 px-4 border-[var(--beige-400)] text-[var(--ink)]">Ver evento</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Mis Compras --}}
        @if ($customer->ticketOrders->isNotEmpty())
        <section>
            <h2 class="display font-semibold text-[var(--ink)] text-xl mb-4">Mis compras</h2>
            <div class="space-y-3">
                @foreach ($customer->ticketOrders->sortByDesc('created_at') as $order)
                    @php
                        $isPaid = $order->status === 'paid';
                    @endphp
                    <div class="card p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="font-semibold text-[var(--ink)]">{{ $order->event?->title ?? 'Evento' }}</p>
                                <span class="pill text-xs {{ $isPaid ? 'border-[var(--marine-300)] text-[var(--marine-600)] bg-[var(--marine-50)]' : 'border-amber-300 text-amber-700 bg-amber-50' }}">
                                    {{ $isPaid ? 'Pagado' : 'Pendiente' }}
                                </span>
                            </div>
                            <p class="text-sm text-[var(--muted)] mt-1">${{ number_format($order->total, 0) }} {{ $order->currency }} · {{ $order->attendees_registered }}/{{ $order->attendees_expected }} registrados</p>
                        </div>
                        <div class="shrink-0">
                            <a href="{{ $order->getManageUrl() }}" class="btn btn-outline text-sm py-2.5 px-4 border-[var(--beige-400)] text-[var(--ink)] hover:bg-[var(--beige-100)]">
                                Gestionar
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Mis Guest Lists --}}
        <section>
            <h2 class="display font-semibold text-[var(--ink)] text-xl mb-4">Mis guest lists</h2>
            @if ($customer->guestListEntries->isEmpty())
                <div class="card p-8 text-center">
                    <p class="text-[var(--muted)] mb-4">No tienes guest lists todavía.</p>
                    <a href="{{ route('home') }}" class="btn btn-outline border-[var(--marine-400)] text-[var(--marine-600)]">Ver evento</a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($customer->guestListEntries->sortByDesc('created_at') as $entry)
                        @php
                            $statusColors = [
                                'pending'   => 'border-amber-300 text-amber-700 bg-amber-50',
                                'confirmed' => 'border-[var(--marine-300)] text-[var(--marine-600)] bg-[var(--marine-50)]',
                                'rejected'  => 'border-red-300 text-red-700 bg-red-50',
                            ];
                            $statusLabels = ['pending' => 'Pendiente', 'confirmed' => 'Confirmado', 'rejected' => 'Rechazado'];
                        @endphp
                        <div class="card p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <p class="font-semibold text-[var(--ink)]">{{ $entry->event?->title ?? 'Guest List General' }}</p>
                                    <span class="pill text-xs {{ $statusColors[$entry->status] ?? '' }}">
                                        {{ $statusLabels[$entry->status] ?? $entry->status }}
                                    </span>
                                </div>
                                @if ($entry->event)
                                    <p class="text-xs text-[var(--muted)] mt-0.5">{{ optional($entry->event->starts_at)->translatedFormat('d M Y') ?? 'Fecha por definir' }}</p>
                                @endif
                                <p class="text-xs text-[var(--muted)] mt-0.5">Registrado el {{ $entry->created_at->translatedFormat('d M Y') }}</p>
                            </div>
                            <div class="flex gap-2 shrink-0">
                                @if ($entry->status === 'confirmed' && $entry->event)
                                    <a href="{{ route('events.show', $entry->event) }}" class="btn btn-outline text-sm py-2.5 px-4 border-[var(--beige-400)] text-[var(--ink)]">Ver evento</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Volver al inicio --}}
        <div class="text-center pt-2">
            <a href="{{ route('home') }}" class="text-sm font-medium text-[var(--marine-600)] hover:text-[var(--marine-800)] underline underline-offset-2 transition-colors">
                Volver al inicio
            </a>
        </div>

    </div>
</div>
@endsection
