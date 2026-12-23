@extends('layouts.admin')

@section('title', 'Publicidades')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Contenido</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Publicidades laterales</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600">
                Se comparten entre el campus y el Club Independencia Star. No hay rotación automática: el orden lo defines vos.
            </p>
        </div>
        <a href="{{ route('admin.advertisements.create') }}" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
            Nueva publicidad
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Sponsor</th>
                        <th class="px-5 py-3">Vigencia</th>
                        <th class="px-5 py-3">Orden</th>
                        <th class="px-5 py-3">Estado</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($advertisements as $advertisement)
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <div class="flex items-start gap-3">
                                    @if ($advertisement->media)
                                        <img src="{{ $advertisement->media->url() }}" alt="{{ $advertisement->title }}" class="h-16 w-16 rounded-lg object-cover">
                                    @endif
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $advertisement->title }}</p>
                                        <a href="{{ $advertisement->link_url }}" target="_blank" rel="noopener noreferrer" class="mt-1 block max-w-xs truncate text-xs text-emerald-700 hover:underline">{{ $advertisement->link_url }}</a>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                <p class="text-xs">Inicio: {{ $advertisement->starts_at?->locale('es')->translatedFormat('d/m/Y H:i') ?? 'Sin fecha' }}</p>
                                <p class="mt-1 text-xs">Fin: {{ $advertisement->ends_at?->locale('es')->translatedFormat('d/m/Y H:i') ?? 'Sin fecha' }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ $advertisement->sort_order }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $advertisement->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $advertisement->is_active ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('admin.advertisements.edit', $advertisement) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Editar</a>
                                    <form method="POST" action="{{ route('admin.advertisements.toggle', $advertisement) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border px-3 py-1.5 text-xs font-bold {{ $advertisement->is_active ? 'border-red-200 text-red-700 hover:bg-red-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                                            {{ $advertisement->is_active ? 'Dar de baja' : 'Reactivar' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Todavía no hay publicidades cargadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
