@extends('layouts.admin-auth')

@section('title', 'Acceso al panel')

@section('content')
    <main class="w-full max-w-md">
        <div class="mb-6 text-center">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Campus de Vóley</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Panel de administración</h1>
            <p class="mt-2 text-sm text-slate-600">Ingresá con tu cuenta para administrar el contenido.</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/60">
            @if (session('status'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-800">Correo electrónico</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 shadow-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    @error('email')
                        <p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-800">Contraseña</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 shadow-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    @error('password')
                        <p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                    Mantener la sesión abierta en este equipo
                </label>

                <button type="submit" class="w-full rounded-lg bg-emerald-800 px-4 py-3 text-sm font-bold text-white transition hover:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
                    Ingresar
                </button>
            </form>

            <p class="mt-6 border-t border-slate-100 pt-5 text-center text-xs leading-5 text-slate-500">
                Si perdés la contraseña, el proveedor técnico puede restablecerla desde el servidor. No hay recuperación automática por correo.
            </p>
        </div>

        <p class="mt-6 text-center text-sm">
            <a href="{{ route('home') }}" class="font-semibold text-slate-600 hover:text-emerald-800">← Volver al sitio</a>
        </p>
    </main>
@endsection
