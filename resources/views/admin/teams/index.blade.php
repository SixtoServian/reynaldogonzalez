@extends('layouts.admin')

@section('title', 'Equipos del CIS')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Club Independencia Star</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Equipos del club</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600">
                Los equipos activos se muestran en la home del CIS y alimentan la tabla de Estadísticas. La foto es una URL externa.
            </p>
        </div>
        <a href="{{ route('admin.teams.create') }}" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
            Nuevo equipo
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Equipo</th>
                        <th class="px-5 py-3">Foto</th>
                        <th class="px-5 py-3">Orden</th>
                        <th class="px-5 py-3">Estado</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($teams as $team)
                        <tr class="align-top">
                            <td class="px-5 py-4 font-bold text-slate-900">{{ $team->name }}</td>
                            <td class="px-5 py-4">
                                @if ($team->photo_url)
                                    <img src="{{ $team->photo_url }}" alt="{{ $team->name }}" class="h-12 w-12 rounded-lg object-cover">
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $team->sort_order }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $team->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $team->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('admin.teams.players.index', $team) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Jugadores</a>
                                    <a href="{{ route('admin.teams.edit', $team) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Editar</a>
                                    <form method="POST" action="{{ route('admin.teams.toggle', $team) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border px-3 py-1.5 text-xs font-bold {{ $team->is_active ? 'border-red-200 text-red-700 hover:bg-red-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                                            {{ $team->is_active ? 'Dar de baja' : 'Reactivar' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Todavía no hay equipos cargados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
