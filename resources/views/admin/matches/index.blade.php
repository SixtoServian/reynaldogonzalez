@extends('layouts.admin')

@section('title', 'Partidos del CIS')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Club Independencia Star</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Partidos del club</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600">
                Los partidos programados y futuros se muestran en la Agenda. Los jugados alimentan las Estadísticas. Dar de baja un partido no borra su historial.
            </p>
        </div>
        <a href="{{ route('admin.matches.create') }}" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
            Nuevo partido
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Fecha y hora</th>
                        <th class="px-5 py-3">Partido</th>
                        <th class="px-5 py-3">Lugar</th>
                        <th class="px-5 py-3">Torneo</th>
                        <th class="px-5 py-3">Estado</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($matches as $matchGame)
                        @php
                            $statusLabel = [
                                'scheduled' => 'Programado',
                                'played' => 'Jugado',
                                'cancelled' => 'Cancelado',
                            ][$matchGame->status] ?? ucfirst($matchGame->status);
                            $statusClasses = [
                                'scheduled' => 'bg-sky-100 text-sky-800',
                                'played' => 'bg-emerald-100 text-emerald-800',
                                'cancelled' => 'bg-slate-100 text-slate-500',
                            ][$matchGame->status] ?? 'bg-slate-100 text-slate-500';
                            $resultLabel = [
                                'win' => 'Ganado',
                                'loss' => 'Perdido',
                            ][$matchGame->result] ?? null;
                        @endphp
                        <tr class="align-top">
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $matchGame->played_at->locale('es')->translatedFormat('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $matchGame->team->name }} vs {{ $matchGame->opponent }}</p>
                                @if ($resultLabel)
                                    <p class="mt-1 text-xs font-semibold {{ $matchGame->result === 'win' ? 'text-emerald-700' : 'text-red-700' }}">{{ $resultLabel }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $matchGame->location ?: '—' }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $matchGame->tournament?->name ?: 'Amistoso' }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $statusClasses }}">{{ $statusLabel }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('admin.matches.edit', $matchGame) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Editar</a>
                                    <form method="POST" action="{{ route('admin.matches.toggle', $matchGame) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border px-3 py-1.5 text-xs font-bold {{ $matchGame->status === 'cancelled' ? 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' : 'border-red-200 text-red-700 hover:bg-red-50' }}">
                                            {{ $matchGame->status === 'cancelled' ? 'Reactivar' : 'Dar de baja' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">Todavía no hay partidos cargados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
