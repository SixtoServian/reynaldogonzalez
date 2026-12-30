@extends('layouts.admin')

@section('title', 'Nueva publicación')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Actualidad</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Nueva publicación</h1>
    </div>

    @include('admin.posts.form', [
        'post' => null,
        'action' => route('admin.posts.store'),
        'method' => 'POST',
        'submitLabel' => 'Crear publicación',
    ])
@endsection
