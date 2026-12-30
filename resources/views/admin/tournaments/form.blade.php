@php
    $tournament = $tournament ?? null;
    $selectedTeams = array_map('intval', old('teams', $tournament?->teams?->pluck('id')->all() ?? []));
    $storedPositions = $tournament?->teams?->pluck('pivot.position', 'id')->all() ?? [];
@endphp

<form method="POST" action="{{ $action }}" class="space-y-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-6 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-800">Nombre del campeonato</label>
                <input id="name" name="name" type="text" value="{{ old('name', $tournament?->name) }}" required maxlength="180" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('name')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="year" class="mb-1.5 block text-sm font-semibold text-slate-800">Año / temporada</label>
                <input id="year" name="year" type="number" value="{{ old('year', $tournament?->year ?? now()->year) }}" required min="1900" max="2100" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('year')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="sort_order" class="mb-1.5 block text-sm font-semibold text-slate-800">Orden</label>
                <input id="sort_order" name="sort_order" type="number" value="{{ old('sort_order', $tournament?->sort_order ?? 0) }}" min="0" max="65535" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('sort_order')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-800">Descripción</label>
                <textarea id="description" name="description" rows="4" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">{{ old('description', $tournament?->description) }}</textarea>
                @error('description')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2 md:col-span-2">
                <input type="hidden" name="is_current" value="0">
                <input id="is_current" name="is_current" type="checkbox" value="1" @checked(old('is_current', $tournament?->is_current ?? false)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                <label for="is_current" class="text-sm font-semibold text-slate-800">Campeonato vigente</label>
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Equipos participantes</p>
        <h2 class="mt-1 text-xl font-bold text-slate-900">Equipos y posición final</h2>
        <p class="mt-2 text-sm text-slate-600">
            Marcá los equipos que participan. La posición final es opcional mientras el campeonato está en curso.
        </p>

        @if ($teams->isEmpty())
            <p class="mt-5 text-sm text-slate-500">Todavía no hay equipos cargados.</p>
        @else
            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Equipo</th>
                            <th class="px-4 py-3">Participa</th>
                            <th class="px-4 py-3">Posición final</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($teams as $team)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-800">
                                    {{ $team->name }}
                                    @unless ($team->is_active)
                                        <span class="ml-1 text-xs font-normal text-slate-400">(inactivo)</span>
                                    @endunless
                                </td>
                                <td class="px-4 py-3">
                                    <input type="checkbox" name="teams[]" value="{{ $team->id }}" @checked(in_array($team->id, $selectedTeams, true)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600" aria-label="Participa {{ $team->name }}">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="number" name="positions[{{ $team->id }}]" value="{{ old('positions.'.$team->id, $storedPositions[$team->id] ?? '') }}" min="1" max="999" class="w-28 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100" aria-label="Posición final de {{ $team->name }}">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @error('teams')<p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
        @error('teams.*')<p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
        @error('positions.*')<p class="mt-2 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">{{ $submitLabel }}</button>
        <a href="{{ route('admin.tournaments.index') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-800">Cancelar</a>
    </div>
</form>
