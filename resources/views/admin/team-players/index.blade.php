@extends('layouts.admin')

@section('title', 'Jugadores de '.$team->name)

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Equipos · Club Independencia Star</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Jugadores de {{ $team->name }}</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600">
                Dorsal, posición y baja lógica se guardan en la membresía del jugador con este equipo. La visibilidad del nombre se controla en Jugadores.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.players.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50">Jugadores</a>
            <a href="{{ route('admin.teams.players.create', $team) }}" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
                Asignar jugador
            </a>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Jugador</th>
                        <th class="px-5 py-3">Dorsal</th>
                        <th class="px-5 py-3">Posición</th>
                        <th class="px-5 py-3">Orden</th>
                        <th class="px-5 py-3">Estado</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($memberships as $teamPlayer)
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $teamPlayer->player->name }}</p>
                                <p class="mt-1 text-xs text-slate-500">{{ $teamPlayer->player->show_name ? 'Nombre público' : 'Nombre oculto en el sitio' }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $teamPlayer->number ?: '—' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $teamPlayer->position ?: '—' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $teamPlayer->sort_order }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $teamPlayer->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $teamPlayer->is_active ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('admin.teams.players.edit', [$team, $teamPlayer]) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Editar</a>
                                    <form method="POST" action="{{ route('admin.teams.players.toggle', [$team, $teamPlayer]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border px-3 py-1.5 text-xs font-bold {{ $teamPlayer->is_active ? 'border-red-200 text-red-700 hover:bg-red-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                                            {{ $teamPlayer->is_active ? 'Dar de baja' : 'Reactivar' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">Este equipo todavía no tiene jugadores asignados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p class="mt-4 text-sm text-slate-500">
        <a href="{{ route('admin.teams.index') }}" class="font-semibold text-emerald-700 hover:underline">← Volver a equipos</a>
    </p>
@endsection
