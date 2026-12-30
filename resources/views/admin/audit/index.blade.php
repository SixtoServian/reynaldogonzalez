@extends('layouts.admin')

@section('title', 'Auditoría')

@section('content')
    <div class="mb-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-700">Control</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Auditoría de cambios</h1>
        <p class="mt-2 max-w-3xl text-sm text-slate-600">
            Registro de altas, ediciones, bajas y cargas de archivos. Es solo de lectura: desde el panel no se puede editar ni eliminar.
        </p>
    </div>

    @php
        $typeLabels = [
            'App\Models\Activity' => 'Actividad',
            'App\Models\Advertisement' => 'Publicidad',
            'App\Models\ContactSetting' => 'Contacto',
            'App\Models\Event' => 'Evento',
            'App\Models\HeroSetting' => 'Hero',
            'App\Models\MatchGame' => 'Partido',
            'App\Models\Media' => 'Archivo',
            'App\Models\Player' => 'Jugador',
            'App\Models\Post' => 'Publicación',
            'App\Models\SocialLink' => 'Red social',
            'App\Models\Team' => 'Equipo',
            'App\Models\TeamPlayer' => 'Membresía',
            'App\Models\Tournament' => 'Campeonato',
            'App\Models\TournamentTeam' => 'Participación',
        ];

        $formatValue = function (mixed $value): string {
            if ($value === null || $value === '') {
                return '—';
            }

            if (is_bool($value)) {
                return $value ? 'sí' : 'no';
            }

            if (is_array($value) || is_object($value)) {
                return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '—';
            }

            return (string) $value;
        };
    @endphp

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Fecha</th>
                        <th class="px-5 py-3">Actor</th>
                        <th class="px-5 py-3">Acción</th>
                        <th class="px-5 py-3">Entidad</th>
                        <th class="px-5 py-3">Cambios</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logs as $log)
                        @php
                            $typeLabel = $typeLabels[$log->auditable_type] ?? class_basename($log->auditable_type);
                            $changedFields = $log->changedFields();
                        @endphp
                        <tr class="align-top">
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $log->created_at?->locale('es')->translatedFormat('d/m/Y H:i:s') }}
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $log->user?->name ?? 'Sistema' }}</p>
                                @if ($log->ip)
                                    <p class="mt-1 text-xs text-slate-500">{{ $log->ip }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-700">{{ $log->action }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-semibold text-slate-800">{{ $typeLabel }}</p>
                                <p class="mt-1 text-xs text-slate-500">#{{ $log->auditable_id }}</p>
                            </td>
                            <td class="px-5 py-4">
                                @if ($changedFields !== [])
                                    <details class="max-w-xl">
                                        <summary class="cursor-pointer text-xs font-bold text-emerald-700">{{ count($changedFields) }} campo(s)</summary>
                                        <ul class="mt-2 space-y-1.5 text-xs leading-5 text-slate-600">
                                            @foreach ($changedFields as $field => $values)
                                                <li>
                                                    <code class="font-semibold text-slate-800">{{ $field }}</code>:
                                                    <span class="text-slate-500">{{ \Illuminate\Support\Str::limit($formatValue($values['before']), 80) }}</span>
                                                    →
                                                    <span class="text-slate-700">{{ \Illuminate\Support\Str::limit($formatValue($values['after']), 80) }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </details>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Todavía no hay cambios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $logs->links('pagination.club', ['label' => 'Paginación de auditoría']) }}
    </div>
@endsection
