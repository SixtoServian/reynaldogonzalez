@extends('layouts.admin')

@section('title', 'Editar partido')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Agenda</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Editar partido</h1>
    </div>

    @include('admin.matches.form', [
        'matchGame' => $matchGame,
        'action' => route('admin.matches.update', $matchGame),
        'method' => 'PUT',
        'submitLabel' => 'Guardar cambios',
    ])
@endsection
