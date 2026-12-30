@extends('layouts.admin')

@section('title', 'Nuevo partido')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Agenda</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Nuevo partido</h1>
    </div>

    @include('admin.matches.form', [
        'matchGame' => null,
        'action' => route('admin.matches.store'),
        'method' => 'POST',
        'submitLabel' => 'Crear partido',
    ])
@endsection
