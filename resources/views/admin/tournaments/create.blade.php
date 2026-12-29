@extends('layouts.admin')

@section('title', 'Nuevo campeonato')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Campeonatos</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Nuevo campeonato</h1>
    </div>

    @include('admin.tournaments.form', [
        'tournament' => null,
        'teams' => $teams,
        'action' => route('admin.tournaments.store'),
        'method' => 'POST',
        'submitLabel' => 'Crear campeonato',
    ])
@endsection
