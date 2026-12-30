@extends('layouts.admin')

@section('title', 'Nueva publicidad')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Publicidades</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Nueva publicidad</h1>
    </div>

    @include('admin.advertisements.form', [
        'advertisement' => null,
        'action' => route('admin.advertisements.store'),
        'method' => 'POST',
        'submitLabel' => 'Crear publicidad',
    ])
@endsection
