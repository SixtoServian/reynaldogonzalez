@extends('layouts.admin')

@section('title', 'Editar red social')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Redes sociales</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Editar red social</h1>
    </div>

    @include('admin.social-links.form', [
        'socialLink' => $socialLink,
        'action' => route('admin.social-links.update', $socialLink),
        'method' => 'PUT',
        'submitLabel' => 'Guardar cambios',
    ])
@endsection
