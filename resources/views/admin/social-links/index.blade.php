@extends('layouts.admin')

@section('title', 'Redes sociales')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Contacto</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Redes sociales</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600">
                Los links activos se muestran en el contacto y en el footer del sitio. La baja es lógica.
            </p>
        </div>
        <a href="{{ route('admin.social-links.create') }}" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
            Agregar red
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Red</th>
                        <th class="px-5 py-3">URL</th>
                        <th class="px-5 py-3">Orden</th>
                        <th class="px-5 py-3">Estado</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($socialLinks as $socialLink)
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-900 text-white">
                                        <x-social-icon :platform="$socialLink->platform" />
                                    </span>
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $socialLink->label ?: ucfirst($socialLink->platform) }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $socialLink->platform }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ $socialLink->url }}" target="_blank" rel="noopener noreferrer" class="block max-w-xs truncate text-xs text-emerald-700 hover:underline">{{ $socialLink->url }}</a>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $socialLink->sort_order }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $socialLink->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $socialLink->is_active ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('admin.social-links.edit', $socialLink) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Editar</a>
                                    <form method="POST" action="{{ route('admin.social-links.toggle', $socialLink) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border px-3 py-1.5 text-xs font-bold {{ $socialLink->is_active ? 'border-red-200 text-red-700 hover:bg-red-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                                            {{ $socialLink->is_active ? 'Dar de baja' : 'Reactivar' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Todavía no hay redes cargadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
