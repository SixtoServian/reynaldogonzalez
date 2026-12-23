@extends('layouts.admin')

@section('title', 'Panel de administración')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Panel de administración</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Hola, {{ auth()->user()->name }}</h1>
        <p class="mt-3 max-w-2xl text-slate-600">
            Desde acá vas a administrar el contenido del Campus de Vóley y del Club Independencia Star.
            La gestión de contenido se va habilitando por secciones.
        </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Tu cuenta</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Seguridad de acceso</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">
                Podés cambiar tu contraseña cuando quieras. La contraseña actual se solicita para confirmar el cambio.
            </p>
            <a href="{{ route('admin.password.edit') }}" class="mt-5 inline-flex items-center rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
                Cambiar contraseña
            </a>
        </section>

        <section class="rounded-2xl border border-dashed border-slate-300 bg-white/70 p-6">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-slate-500">Próximamente</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Contenido del campus</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">
                En esta misma área se van a administrar actividades, eventos, publicidades, contacto, imágenes del hero y auditoría.
            </p>
        </section>
    </div>
@endsection
