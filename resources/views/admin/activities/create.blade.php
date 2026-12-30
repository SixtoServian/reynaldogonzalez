@extends('layouts.admin')

@section('title', 'Nueva actividad')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Actividades</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Nueva actividad</h1>
    </div>

    @include('admin.activities.form', [
        'activity' => null,
        'action' => route('admin.activities.store'),
        'method' => 'POST',
        'submitLabel' => 'Crear actividad',
    ])
@endsection
