@extends('layouts.admin')

@section('title', 'Campeonatos del CIS')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Club Independencia Star</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Campeonatos</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600">
                Campeonatos vigentes e históricos. La asociación con equipos y la posición final se editan dentro de cada campeonato.
            </p>
        </div>
        <a href="{{ route('admin.tournaments.create') }}" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
            Nuevo campeonato
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Campeonato</th>
                        <th class="px-5 py-3">Año</th>
                        <th class="px-5 py-3">Equipos</th>
                        <th class="px-5 py-3">Estado</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($tournaments as $tournament)
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $tournament->name }}</p>
                                @if ($tournament->description)
                                    <p class="mt-1 max-w-md text-xs leading-5 text-slate-500">{{ \Illuminate\Support\Str::limit($tournament->description, 120) }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $tournament->year }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $tournament->teams_count }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $tournament->is_current ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $tournament->is_current ? 'Vigente' : 'Histórico' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end">
                                    <a href="{{ route('admin.tournaments.edit', $tournament) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Editar</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Todavía no hay campeonatos cargados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
