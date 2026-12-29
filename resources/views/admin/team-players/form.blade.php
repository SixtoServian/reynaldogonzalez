@php($teamPlayer = $teamPlayer ?? null)

<form method="POST" action="{{ $action }}" class="space-y-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm font-semibold text-slate-800">Equipo: {{ $team->name }}</p>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="player_id" class="mb-1.5 block text-sm font-semibold text-slate-800">Jugador</label>
                <select id="player_id" name="player_id" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Elegí un jugador</option>
                    @foreach ($players as $player)
                        <option value="{{ $player->id }}" @selected((string) old('player_id', $teamPlayer?->player_id) === (string) $player->id)>
                            {{ $player->name }}{{ $player->show_name ? '' : ' (nombre oculto)' }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-slate-500">El nombre se publica solo si el jugador tiene “Mostrar nombre” activo. Podés crear jugadores nuevos desde la sección Jugadores.</p>
                @error('player_id')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="number" class="mb-1.5 block text-sm font-semibold text-slate-800">Dorsal</label>
                <input id="number" name="number" type="number" value="{{ old('number', $teamPlayer?->number) }}" min="1" max="99" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('number')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="position" class="mb-1.5 block text-sm font-semibold text-slate-800">Posición</label>
                <input id="position" name="position" type="text" value="{{ old('position', $teamPlayer?->position) }}" maxlength="60" placeholder="Armadora" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('position')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="sort_order" class="mb-1.5 block text-sm font-semibold text-slate-800">Orden</label>
                <input id="sort_order" name="sort_order" type="number" value="{{ old('sort_order', $teamPlayer?->sort_order ?? 0) }}" min="0" max="65535" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('sort_order')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2 md:col-span-2">
                <input type="hidden" name="is_active" value="0">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $teamPlayer?->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                <label for="is_active" class="text-sm font-semibold text-slate-800">Membresía activa</label>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">{{ $submitLabel }}</button>
        <a href="{{ route('admin.teams.players.index', $team) }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-800">Cancelar</a>
    </div>
</form>
