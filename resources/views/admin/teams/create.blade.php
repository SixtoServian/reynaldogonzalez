@extends('layouts.admin')

@section('title', 'Nuevo equipo')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Equipos</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Nuevo equipo</h1>
    </div>

    @include('admin.teams.form', [
        'team' => null,
        'action' => route('admin.teams.store'),
        'method' => 'POST',
        'submitLabel' => 'Crear equipo',
    ])
@endsection
