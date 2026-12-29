@extends('layouts.admin')

@section('title', 'Actualidad del CIS')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Club Independencia Star</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Actualidad del club</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600">
                La home muestra las últimas tres publicaciones. La página pública de Actualidad las pagina de 12 en 12. No se guardan fotos ni videos propios.
            </p>
        </div>
        <a href="{{ route('admin.posts.create') }}" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
            Nueva publicación
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Publicación</th>
                        <th class="px-5 py-3">Tipo</th>
                        <th class="px-5 py-3">Fecha</th>
                        <th class="px-5 py-3">Estado</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($posts as $post)
                        @php
                            $providerLabel = [
                                'instagram' => 'Instagram',
                                'facebook' => 'Facebook',
                                'youtube' => 'YouTube',
                            ][$post->provider] ?? ucfirst($post->provider);
                        @endphp
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $post->title }}</p>
                                <p class="mt-1 max-w-md text-xs leading-5 text-slate-500">{{ \Illuminate\Support\Str::limit($post->body ?? '', 120) }}</p>
                                <a href="{{ $post->external_url }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-block text-xs font-semibold text-emerald-700 hover:underline">Ver publicación original</a>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $providerLabel }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $post->published_at->locale('es')->translatedFormat('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $post->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $post->is_active ? 'Publicada' : 'Oculta' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Editar</a>
                                    <form method="POST" action="{{ route('admin.posts.toggle', $post) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border px-3 py-1.5 text-xs font-bold {{ $post->is_active ? 'border-amber-200 text-amber-700 hover:bg-amber-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                                            {{ $post->is_active ? 'Despublicar' : 'Publicar' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Todavía no hay publicaciones cargadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
