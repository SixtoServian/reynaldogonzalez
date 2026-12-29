@extends('layouts.admin')

@section('title', 'Editar publicación')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Actualidad</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Editar publicación</h1>
    </div>

    @include('admin.posts.form', [
        'post' => $post,
        'action' => route('admin.posts.update', $post),
        'method' => 'PUT',
        'submitLabel' => 'Guardar cambios',
    ])
@endsection
