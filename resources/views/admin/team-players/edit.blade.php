@extends('layouts.admin')

@section('title', 'Editar jugador de '.$team->name)

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Equipos</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Editar ficha de {{ $teamPlayer->player->name }}</h1>
    </div>

    @include('admin.team-players.form', [
        'team' => $team,
        'teamPlayer' => $teamPlayer,
        'players' => $players,
        'action' => route('admin.teams.players.update', [$team, $teamPlayer]),
        'method' => 'PUT',
        'submitLabel' => 'Guardar cambios',
    ])
@endsection
