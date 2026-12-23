@extends('layouts.admin')

@section('title', 'Nuevo evento')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Eventos</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Nuevo evento</h1>
    </div>

    @include('admin.events.form', [
        'event' => null,
        'action' => route('admin.events.store'),
        'method' => 'POST',
        'submitLabel' => 'Crear evento',
    ])
@endsection
