@extends('layouts.admin')

@section('title', 'Editar actividad')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Actividades</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Editar actividad</h1>
    </div>

    @include('admin.activities.form', [
        'activity' => $activity,
        'action' => route('admin.activities.update', $activity),
        'method' => 'PUT',
        'submitLabel' => 'Guardar cambios',
    ])
@endsection
