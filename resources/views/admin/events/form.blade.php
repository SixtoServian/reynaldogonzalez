@php($event = $event ?? null)

<form method="POST" action="{{ $action }}" class="space-y-8">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-6 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-800">Título</label>
                <input id="title" name="title" type="text" value="{{ old('title', $event?->title) }}" required maxlength="180" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('title')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="mb-1.5 block text-sm font-semibold text-slate-800">Descripción</label>
                <textarea id="description" name="description" rows="4" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">{{ old('description', $event?->description) }}</textarea>
                @error('description')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label for="image_url" class="mb-1.5 block text-sm font-semibold text-slate-800">URL de imagen (externa)</label>
                <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $event?->image_url) }}" maxlength="500" placeholder="https://..." class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                <p class="mt-1 text-xs text-slate-500">Enlace de Instagram, Facebook o YouTube; no se guarda la imagen en el servidor.</p>
                @error('image_url')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="starts_at" class="mb-1.5 block text-sm font-semibold text-slate-800">Fecha y hora</label>
                <input id="starts_at" name="starts_at" type="datetime-local" value="{{ old('starts_at', $event?->starts_at?->format('Y-m-d\\TH:i')) }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('starts_at')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="location" class="mb-1.5 block text-sm font-semibold text-slate-800">Lugar</label>
                <input id="location" name="location" type="text" value="{{ old('location', $event?->location) }}" maxlength="180" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('location')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="sort_order" class="mb-1.5 block text-sm font-semibold text-slate-800">Orden</label>
                <input id="sort_order" name="sort_order" type="number" value="{{ old('sort_order', $event?->sort_order ?? 0) }}" min="0" max="65535" class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-100">
                @error('sort_order')<p class="mt-1.5 text-sm font-medium text-red-700">{{ $message }}</p>@enderror
            </div>

            <div class="flex items-center gap-2 md:col-span-2">
                <input type="hidden" name="is_active" value="0">
                <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $event?->is_active ?? true)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                <label for="is_active" class="text-sm font-semibold text-slate-800">Activo</label>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button type="submit" class="rounded-lg bg-emerald-800 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-900">{{ $submitLabel }}</button>
        <a href="{{ route('admin.events.index') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-800">Cancelar</a>
    </div>
</form>
