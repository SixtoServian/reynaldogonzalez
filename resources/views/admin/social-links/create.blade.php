@extends('layouts.admin')

@section('title', 'Agregar red social')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Redes sociales</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Agregar red social</h1>
    </div>

    @include('admin.social-links.form', [
        'socialLink' => null,
        'action' => route('admin.social-links.store'),
        'method' => 'POST',
        'submitLabel' => 'Agregar red',
    ])
@endsection
