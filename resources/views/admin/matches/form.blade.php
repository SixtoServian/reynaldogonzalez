@php($matchGame = $matchGame ?? null)

<form method="POST" action="{{ $action }}" class="space-y-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-6 md:grid-cols-2">
            <div>
                <label for="team_id" class="mb-1.5 block text-sm font-semibold text-slate-800">Equipo</label>
                <select id="team_id" name="team_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Elegí un equipo</option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" @selected((string) old('team_id', $matchGame?->team_id) === (string) $team->id)>
                            {{ $team->name }}{{ $team->is_active ? '' : ' (inactivo)' }}
                        </option>
                    @endforeach
                </select>
                @error('team_id')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="tournament_id" class="mb-1.5 block text-sm font-semibold text-slate-800">Torneo</label>
                <select id="tournament_id" name="tournament_id" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Amistoso / sin torneo</option>
                    @foreach ($tournaments as $tournament)
                        <option value="{{ $tournament->id }}" @selected((string) old('tournament_id', $matchGame?->tournament_id) === (string) $tournament->id)>
                            {{ $tournament->name }} · {{ $tournament->year }}{{ $tournament->is_current ? ' (actual)' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('tournament_id')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="opponent" class="mb-1.5 block text-sm font-semibold text-slate-800">Rival</label>
                <input id="opponent" name="opponent" type="text" value="{{ old('opponent', $matchGame?->opponent) }}" required maxlength="180" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('opponent')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="played_at" class="mb-1.5 block text-sm font-semibold text-slate-800">Fecha y hora</label>
                <input id="played_at" name="played_at" type="datetime-local" value="{{ old('played_at', $matchGame?->played_at?->format('Y-m-d\\TH:i')) }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('played_at')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="location" class="mb-1.5 block text-sm font-semibold text-slate-800">Lugar</label>
                <input id="location" name="location" type="text" value="{{ old('location', $matchGame?->location) }}" maxlength="180" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('location')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="status" class="mb-1.5 block text-sm font-semibold text-slate-800">Estado</label>
                <select id="status" name="status" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    @foreach (['scheduled' => 'Programado', 'played' => 'Jugado', 'cancelled' => 'Cancelado'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $matchGame?->status ?? 'scheduled') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-slate-500">Los programados y futuros se ven en la Agenda; los jugados en Estadísticas.</p>
                @error('status')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="result" class="mb-1.5 block text-sm font-semibold text-slate-800">Resultado</label>
                <select id="result" name="result" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Sin resultado</option>
                    <option value="win" @selected(old('result', $matchGame?->result) === 'win')>Ganado</option>
                    <option value="loss" @selected(old('result', $matchGame?->result) === 'loss')>Perdido</option>
                </select>
                <p class="mt-1 text-xs text-slate-500">Obligatorio solo cuando el estado es Jugado.</p>
                @error('result')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="notes" class="mb-1.5 block text-sm font-semibold text-slate-800">Observaciones</label>
                <textarea id="notes" name="notes" rows="4" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">{{ old('notes', $matchGame?->notes) }}</textarea>
                @error('notes')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">{{ $submitLabel }}</button>
        <a href="{{ route('admin.matches.index') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-800">Cancelar</a>
    </div>
</form>
