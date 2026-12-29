@extends('layouts.admin')

@section('title', 'Asignar jugador a '.$team->name)

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Equipos</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Asignar jugador a {{ $team->name }}</h1>
    </div>

    @if ($players->isEmpty())
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900">
            No hay jugadores disponibles para asignar. Primero creá un jugador desde
            <a href="{{ route('admin.players.create') }}" class="font-bold underline">Jugadores</a>.
        </div>
    @endif

    @include('admin.team-players.form', [
        'team' => $team,
        'teamPlayer' => null,
        'players' => $players,
        'action' => route('admin.teams.players.store', $team),
        'method' => 'POST',
        'submitLabel' => 'Asignar al equipo',
    ])
@endsection
