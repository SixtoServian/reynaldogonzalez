@extends('layouts.admin')

@section('title', 'Editar jugador')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Jugadores</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Editar jugador</h1>
    </div>

    @include('admin.players.form', [
        'player' => $player,
        'action' => route('admin.players.update', $player),
        'method' => 'PUT',
        'submitLabel' => 'Guardar cambios',
    ])
@endsection
