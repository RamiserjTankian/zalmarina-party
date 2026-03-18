@extends('layouts.site')

@section('title', 'Mi cuenta | ' . __('messages.site.brand'))

@section('content')
    <div class="min-h-screen bg-[var(--beige-100)] pt-28 pb-16">
        <div class="mx-auto max-w-md px-6">

            <header class="text-center mb-8">
                <p class="label-small text-[var(--marine-500)] mb-2">Mi cuenta</p>
                <h1 class="display font-bold text-[var(--ink)]" style="font-size: clamp(1.75rem, 4vw, 2.25rem);">
                    Accede a tus tickets
                </h1>
                <p class="mt-2 text-[var(--muted)] text-sm">
                    Usa el email y contraseña que recibiste al comprar.
                </p>
            </header>

            <div class="card p-6 sm:p-8">
                @if ($errors->any())
                    <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800 mb-6">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('customers.login.store') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="login-email" class="field-label">Email</label>
                        <input id="login-email" type="email" name="email" class="field mt-1" placeholder="tu@email.com" value="{{ old('email') }}" required autocomplete="email">
                    </div>
                    <div>
                        <label for="login-password" class="field-label">Contraseña</label>
                        <input id="login-password" type="password" name="password" class="field mt-1" placeholder="Contraseña" required autocomplete="current-password">
                    </div>
                    <label class="flex items-center gap-2.5 cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-[var(--beige-400)] text-[var(--marine-500)] accent-[var(--marine-500)]">
                        <span class="text-sm text-[var(--muted)]">Recordarme</span>
                    </label>
                    <button type="submit" class="btn btn-aggressive w-full justify-center mt-2">
                        Ingresar
                    </button>
                </form>

                <p class="mt-6 pt-5 border-t border-[var(--beige-300)] text-center">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-[var(--marine-600)] hover:text-[var(--marine-800)] underline underline-offset-2">
                        Volver al inicio
                    </a>
                </p>
            </div>

        </div>
    </div>
@endsection
