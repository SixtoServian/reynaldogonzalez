@extends('layouts.admin')

@section('title', 'Eventos')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Contenido</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Eventos del campus</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600">
                La home muestra los próximos eventos activos. Los eventos pasados se conservan y se pueden ocultar con la baja lógica.
            </p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
            Nuevo evento
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Evento</th>
                        <th class="px-5 py-3">Fecha y hora</th>
                        <th class="px-5 py-3">Lugar</th>
                        <th class="px-5 py-3">Estado</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($events as $event)
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $event->title }}</p>
                                <p class="mt-1 max-w-md text-xs leading-5 text-slate-500">{{ \Illuminate\Support\Str::limit($event->description ?? '', 120) }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $event->starts_at->locale('es')->translatedFormat('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ $event->location ?: '—' }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $event->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $event->is_active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('admin.events.edit', $event) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Editar</a>
                                    <form method="POST" action="{{ route('admin.events.toggle', $event) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border px-3 py-1.5 text-xs font-bold {{ $event->is_active ? 'border-red-200 text-red-700 hover:bg-red-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                                            {{ $event->is_active ? 'Dar de baja' : 'Reactivar' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Todavía no hay eventos cargados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
