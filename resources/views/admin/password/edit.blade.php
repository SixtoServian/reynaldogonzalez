@extends('layouts.admin')

@section('title', 'Cambiar contraseña')

@section('content')
    <div class="max-w-2xl">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Seguridad</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Cambiar contraseña</h1>
        <p class="mt-3 text-slate-600">
            Usá una contraseña de al menos 12 caracteres, con mayúsculas, minúsculas, números y símbolos.
        </p>

        @if (auth()->user()->must_change_password)
            <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900">
                Estás usando una contraseña inicial. Cambiala para continuar usando el panel.
            </div>
        @endif

        <form method="POST" action="{{ route('admin.password.update') }}" class="mt-8 space-y-6 rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="mb-1.5 block text-sm font-semibold text-slate-800">Contraseña actual</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 shadow-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('current_password')
                    <p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-800">Nueva contraseña</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 shadow-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('password')
                    <p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-800">Confirmar nueva contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="block w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 shadow-sm outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('password_confirmation')
                    <p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <button type="submit" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
                    Guardar nueva contraseña
                </button>
                <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-800">Volver al panel</a>
            </div>
        </form>
    </div>
@endsection
