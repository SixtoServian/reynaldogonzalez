@extends('layouts.admin')

@section('title', 'Nuevo jugador')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Jugadores</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Nuevo jugador</h1>
    </div>

    @include('admin.players.form', [
        'player' => null,
        'action' => route('admin.players.store'),
        'method' => 'POST',
        'submitLabel' => 'Crear jugador',
    ])
@endsection
