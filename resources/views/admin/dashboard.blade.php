@extends('layouts.admin')

@section('title', 'Panel de administración')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Panel de administración</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Hola, {{ auth()->user()->name }}</h1>
        <p class="mt-3 max-w-2xl text-slate-600">
            Desde acá vas a administrar el contenido del Campus de Vóley y del Club Independencia Star.
        </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        <a href="{{ route('admin.activities.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Contenido</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Actividades</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Actividades, próximos cursos y las cuatro destacadas de la home.</p>
        </a>

        <a href="{{ route('admin.events.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Contenido</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Eventos</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Agenda de clínicas, torneos y encuentros del campus.</p>
        </a>

        <a href="{{ route('admin.teams.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Club Independencia Star</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Equipos</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Categorías del club, orden y baja lógica. También alimentan Estadísticas.</p>
        </a>

        <a href="{{ route('admin.players.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Club Independencia Star</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Jugadores</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Datos de jugadores y autorización para publicar su nombre.</p>
        </a>

        <a href="{{ route('admin.tournaments.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Club Independencia Star</p>
            <h2 class="mt-2 text-xl font-bold text-slate-950">Campeonatos</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Campeonatos vigentes e históricos, equipos participantes y posiciones.</p>
        </a>

        <a href="{{ route('admin.matches.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Club Independencia Star</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Partidos y agenda</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Partidos programados, jugados y dados de baja. Los jugados suman a las estadísticas.</p>
        </a>

        <a href="{{ route('admin.posts.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Club Independencia Star</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Actualidad</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Publicaciones con enlaces a Instagram, Facebook y YouTube.</p>
        </a>

        <a href="{{ route('admin.advertisements.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Contenido</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Publicidades</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Sponsors de la franja lateral, con imagen, enlace, vigencia y orden.</p>
        </a>

        <a href="{{ route('admin.hero.edit') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Imágenes</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Hero del campus y del CIS</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Logos, escudo y fondos principales.</p>
        </a>

        <a href="{{ route('admin.contact.edit') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Contacto</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Informes e inscripciones</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Datos de contacto, foto del dueño, logo y CV.</p>
        </a>

        <a href="{{ route('admin.social-links.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Contacto</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Redes sociales</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Links de Instagram, Facebook, YouTube y WhatsApp.</p>
        </a>

        <a href="{{ route('admin.audit.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:border-emerald-300 hover:shadow-md">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Control</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Auditoría</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Registro de cambios de contenido, configuraciones y archivos.</p>
        </a>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Tu cuenta</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Seguridad de acceso</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Cambiá tu contraseña cuando quieras.</p>
            <a href="{{ route('admin.password.edit') }}" class="mt-5 inline-flex items-center rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
                Cambiar contraseña
            </a>
        </section>
    </div>
@endsection
