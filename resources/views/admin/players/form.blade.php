@php($player = $player ?? null)

<form method="POST" action="{{ $action }}" class="space-y-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-6">
            <div>
                <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-800">Nombre</label>
                <input id="name" name="name" type="text" value="{{ old('name', $player?->name) }}" required maxlength="160" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('name')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-start gap-2">
                <input type="hidden" name="show_name" value="0">
                <input id="show_name" name="show_name" type="checkbox" value="1" @checked(old('show_name', $player?->show_name ?? false)) class="mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                <label for="show_name" class="text-sm font-semibold text-slate-800">
                    Mostrar nombre públicamente
                    <span class="mt-1 block text-xs font-normal leading-5 text-slate-500">Dejalo desmarcado si no hay autorización para publicar el nombre, especialmente en menores.</span>
                </label>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">{{ $submitLabel }}</button>
        <a href="{{ route('admin.players.index') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-800">Cancelar</a>
    </div>
</form>
