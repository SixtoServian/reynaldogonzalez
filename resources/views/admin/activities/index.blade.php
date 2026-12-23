@extends('layouts.admin')

@section('title', 'Actividades')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Contenido</p>
            <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Actividades y cursos</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-600">
                La home muestra hasta cuatro actividades activas destacadas. La baja es lógica: no se borran datos.
            </p>
        </div>
        <a href="{{ route('admin.activities.create') }}" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">
            Nueva actividad
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Actividad</th>
                        <th class="px-5 py-3">Tipo / inicio</th>
                        <th class="px-5 py-3">Home</th>
                        <th class="px-5 py-3">Estado</th>
                        <th class="px-5 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($activities as $activity)
                        <tr class="align-top">
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $activity->title }}</p>
                                <p class="mt-1 max-w-md text-xs leading-5 text-slate-500">{{ \Illuminate\Support\Str::limit($activity->description ?? '', 120) }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                <p>{{ $activity->type === 'curso' ? 'Curso' : 'Actividad' }}</p>
                                @if ($activity->starts_at)
                                    <p class="mt-1 text-xs text-slate-500">{{ $activity->starts_at->locale('es')->translatedFormat('d/m/Y H:i') }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-600">
                                @if ($activity->is_featured_home)
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-bold text-emerald-800">Destacada · {{ $activity->home_order }}</span>
                                @else
                                    <span class="text-xs text-slate-400">No</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $activity->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $activity->is_active ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('admin.activities.edit', $activity) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50">Editar</a>
                                    <form method="POST" action="{{ route('admin.activities.toggle', $activity) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-lg border px-3 py-1.5 text-xs font-bold {{ $activity->is_active ? 'border-red-200 text-red-700 hover:bg-red-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }}">
                                            {{ $activity->is_active ? 'Dar de baja' : 'Reactivar' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Todavía no hay actividades cargadas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
